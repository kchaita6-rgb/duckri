<?php

namespace Tests\Feature;

use App\Mail\QuotationSentMail;
use App\Models\CustomerNotification;
use App\Models\product;
use App\Models\purchase_order;
use App\Models\quatation;
use App\Models\relate_order_product;
use App\Models\solution;
use App\Models\users;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/**
 * ทดสอบระบบสร้างใบเสนอราคาแบบ Canvas (Quotation Builder) และการแจ้งเตือนลูกค้า
 * ครอบคลุมการคำนวณส่วนลดบาท/% และ VAT ฝั่ง server, การส่ง PDF ทางอีเมล,
 * การแจ้งเตือนเฉพาะสมาชิกที่สมัครไว้พร้อมกันดาวน์โหลดข้ามบัญชี (403) และการสร้างใบเสนอราคาจาก PO
 */
class QuotationCanvasAndNotificationTest extends TestCase
{
    use RefreshDatabase;

    /** สร้างบัญชีผู้ใช้จำลอง (ลูกค้าหรือแอดมิน) */
    protected function createUser(int $userType = 1, ?string $email = null): users
    {
        return users::create([
            'name' => '',
            'username' => 'qt_user_' . uniqid(),
            'email' => $email ?: ('qt_user_' . uniqid() . '@duckriders.test'),
            'password' => Hash::make('SecretPass123!'),
            'prefix' => 'คุณ',
            'firstname' => 'Somchai',
            'surname' => 'Tester',
            'phone' => '0812345678',
            'level' => 1,
            'user_type' => $userType,
            'status' => 1,
            'email_verify' => 1,
        ]);
    }

    /** คืนค่า session ล็อกอินหลังบ้านของแอดมิน */
    protected function adminSession(users $admin): array
    {
        return [
            'backend_user_id' => $admin->id,
            'backend_username' => $admin->username,
            'backend_user_type' => (int) $admin->user_type,
            'backend_email' => $admin->email,
            'backend_logined' => true,
        ];
    }

    /** ทดสอบหน้ารายการใบเสนอราคามีลิงก์ดูรายละเอียดและคลิกเลข QT เพื่อเข้าสู่ Canvas Builder ได้ถูกต้อง */
    public function test_list_quotation_has_working_edit_link_and_clickable_qt_number_to_canvas_builder(): void
    {
        $admin = $this->createUser(4);
        $sol = solution::create(['name' => 'FujiMAC 40RII', 'price' => 12000]);
        $qt = quatation::create([
            'user_id' => 0,
            'quote_number' => 'QT-00021',
            'name' => 'K Chaita',
            'company' => 'DuckRiders Co',
            'email' => 'guest@example.com',
            'phone' => '0640000000',
            'solution_id' => $sol->id,
            'detail' => 'Need quote',
            'status' => 0,
        ]);

        $response = $this->withSession($this->adminSession($admin))
            ->get('/backend/list_quotation');

        $response->assertStatus(200);
        $response->assertSee('/backend/view_quatation/' . $qt->id, false);
        $response->assertSee('/backend/quotation-builder/' . $qt->id, false);
        $response->assertSee('QT-00021');
    }

    /** ทดสอบเปิดหน้า Canvas Builder และบันทึกร่าง (canvas_json, total_amount, admin_note) ได้สำเร็จ */
    public function test_admin_can_open_canvas_builder_and_save_draft(): void
    {
        $admin = $this->createUser(4);
        $sol = solution::create(['name' => 'Auto Brazing', 'price' => 50000]);
        $qt = quatation::create([
            'user_id' => 0,
            'quote_number' => 'QT-00022',
            'name' => 'Client A',
            'email' => 'clienta@example.com',
            'solution_id' => $sol->id,
            'detail' => 'Test',
            'status' => 0,
        ]);

        $this->withSession($this->adminSession($admin))
            ->get('/backend/quotation-builder/' . $qt->id)
            ->assertStatus(200)
            ->assertSee('QT-00022')
            ->assertSee('ส่วนลด (บาท / %)')
            ->assertSee('data-toggle-discount-type')
            ->assertSee('Export .DOCX')
            ->assertSee('Export .PDF');

        $canvasPayload = json_encode([['id' => 'obj_1', 'type' => 'text', 'x' => 40, 'y' => 40]]);
        $saveRes = $this->withSession($this->adminSession($admin))
            ->postJson('/backend/quotation-builder/' . $qt->id . '/save', [
                'canvas_json' => $canvasPayload,
                'total_amount' => 10700.00,
                'admin_note' => 'Draft saved',
            ]);

        $saveRes->assertStatus(200)->assertJson(['ok' => true]);
        $qt->refresh();
        $this->assertSame($canvasPayload, $qt->canvas_json);
        $this->assertEquals(10700.00, (float) $qt->total_amount);
    }

    /** ทดสอบการคำนวณยอดรวมฝั่ง server (กันยอดปลอมจาก client): รองรับส่วนลดบาท/% ป้องกันติดลบ/เกิน 100% และคำนวณ VAT 7% */
    public function test_save_and_send_recompute_table_totals_for_baht_and_percent_discounts(): void
    {
        Mail::fake();
        $admin = $this->createUser(4);
        $sol = solution::create(['name' => 'FujiMAC 200RII', 'price' => 12300]);
        $qt = quatation::create([
            'user_id' => 0,
            'quote_number' => 'QT-00024',
            'name' => 'Kitti Chaita',
            'email' => 'kitti@example.com',
            'solution_id' => $sol->id,
            'detail' => 'Discount calculation test',
            'status' => 0,
        ]);

        // Table with:
        // Row 1: qty 1 * 12300 - 5 THB = 12295.00
        // Row 2: qty 2 * 1000 - 10% (200.00) = 1800.00
        // Row 3: qty 0 * 500 - 100 THB = 0.00
        // Row 4: negative discount should clamp to 0 -> 1 * 10.215 = 10.22
        // Subtotal = 12295.00 + 1800.00 + 0.00 + 10.22 = 14105.22
        // VAT 7% = round(14105.22 * 0.07, 2) = 987.37
        // Grand total = 14105.22 + 987.37 = 15092.59
        $tableCanvas = json_encode([
            [
                'id' => 'tbl_1',
                'type' => 'table',
                'includeVat' => true,
                'rows' => [
                    ['name' => 'Item 1', 'qty' => 1, 'unit_price' => 12300, 'discount' => 5, 'discount_type' => 'amount'],
                    ['name' => 'Item 2', 'qty' => 2, 'unit_price' => 1000, 'discount' => 10, 'discount_type' => 'percent'],
                    ['name' => 'Item 3', 'qty' => 0, 'unit_price' => 500, 'discount' => 100, 'discount_type' => 'amount'],
                    ['name' => 'Item 4', 'qty' => 1, 'unit_price' => 10.215, 'discount' => -50, 'discount_type' => 'amount'],
                ],
            ],
        ]);

        $saveRes = $this->withSession($this->adminSession($admin))
            ->postJson('/backend/quotation-builder/' . $qt->id . '/save', [
                'canvas_json' => $tableCanvas,
                'total_amount' => 1.00, // tampered client value must be overridden
                'admin_note' => 'Recompute check',
            ]);

        $saveRes->assertStatus(200)->assertJson([
            'ok' => true,
            'total_amount' => 15092.59,
        ]);
        $qt->refresh();
        $this->assertEquals(15092.59, (float) $qt->total_amount);

        // Negative total_amount without table is rejected by validation
        $this->withSession($this->adminSession($admin))
            ->postJson('/backend/quotation-builder/' . $qt->id . '/save', [
                'canvas_json' => '[]',
                'total_amount' => -100,
            ])
            ->assertStatus(422);

        // Send with VAT disabled and >100% discount clamped to 100%
        $noVatCanvas = json_encode([
            [
                'id' => 'tbl_2',
                'type' => 'table',
                'includeVat' => false,
                'rows' => [
                    ['name' => 'Item A', 'qty' => 1, 'unit_price' => 12300, 'discount' => 5, 'discount_type' => 'percent'],
                    ['name' => 'Item B', 'qty' => 1, 'unit_price' => 500, 'discount' => 150, 'discount_type' => 'percent'],
                ],
            ],
        ]);

        // 12300 - 5% (615.00) = 11685.00; Item B clamped to 100% = 0.00; no VAT => 11685.00
        $sendRes = $this->withSession($this->adminSession($admin))
            ->post('/backend/quotation-builder/' . $qt->id . '/send', [
                'canvas_json' => $noVatCanvas,
                'total_amount' => 99999,
                'quote_number' => 'QT-00024',
            ]);

        $sendRes->assertStatus(200)->assertJson(['ok' => true]);
        $qt->refresh();
        $this->assertEquals(11685.00, (float) $qt->total_amount);
    }

    /** ทดสอบส่งใบเสนอราคา PDF ทางอีเมล: แจ้งเตือนเฉพาะสมาชิก (guest ไม่สร้างแจ้งเตือน), ดาวน์โหลดได้เฉพาะเจ้าของ (คนอื่น 403) และอ่านแจ้งเตือนได้ */
    public function test_send_quotation_emails_pdf_and_notifies_only_signed_up_users(): void
    {
        Mail::fake();
        $admin = $this->createUser(4);
        $member = $this->createUser(1, 'member_qt@duckriders.test');
        $otherMember = $this->createUser(1, 'other_qt@duckriders.test');
        $sol = solution::create(['name' => 'Gripper CHG2', 'price' => 25000]);

        $memberQuote = quatation::create([
            'user_id' => $member->id,
            'quote_number' => 'QT-00030',
            'name' => 'Member Buyer',
            'email' => $member->email,
            'solution_id' => $sol->id,
            'detail' => 'Please send QT',
            'status' => 0,
        ]);

        $guestQuote = quatation::create([
            'user_id' => 0,
            'quote_number' => 'QT-00031',
            'name' => 'Guest Buyer',
            'email' => 'not_registered@example.com',
            'solution_id' => $sol->id,
            'detail' => 'Guest QT',
            'status' => 0,
        ]);

        $pdf1 = UploadedFile::fake()->createWithContent('QT-00030.pdf', '%PDF-1.4 fake pdf content');
        $sendMemberRes = $this->withSession($this->adminSession($admin))
            ->post('/backend/quotation-builder/' . $memberQuote->id . '/send', [
                'pdf_file' => $pdf1,
                'canvas_json' => '[{"id":"1","type":"text"}]',
                'total_amount' => 26750.00,
                'admin_note' => 'Valid 15 days',
                'quote_number' => 'QT-00030',
            ]);

        $sendMemberRes->assertStatus(200)->assertJson([
            'ok' => true,
            'mail_sent' => true,
            'notified_user' => true,
        ]);

        Mail::assertSent(QuotationSentMail::class, function ($mail) use ($member) {
            return $mail->hasTo($member->email);
        });

        $memberQuote->refresh();
        $this->assertEquals(1, (int) $memberQuote->status);
        $this->assertNotEmpty($memberQuote->pdf_path);
        $this->assertTrue(is_file(public_path($memberQuote->pdf_path)));

        $notif = CustomerNotification::where('user_id', $member->id)->first();
        $this->assertNotNull($notif);
        $this->assertSame('QT-00030', $notif->reference_code);
        $this->assertFalse($notif->is_read);

        // Guest quotation should NOT create any CustomerNotification
        $pdf2 = UploadedFile::fake()->createWithContent('QT-00031.pdf', '%PDF-1.4 fake guest pdf');
        $sendGuestRes = $this->withSession($this->adminSession($admin))
            ->post('/backend/quotation-builder/' . $guestQuote->id . '/send', [
                'pdf_file' => $pdf2,
                'total_amount' => 5000.00,
                'quote_number' => 'QT-00031',
            ]);

        $sendGuestRes->assertStatus(200)->assertJson([
            'ok' => true,
            'mail_sent' => true,
            'notified_user' => false,
        ]);
        $this->assertEquals(1, CustomerNotification::count());

        // Signed-up member sees notification on /profile, can download PDF, and mark read
        $memberSession = [
            'user_id' => $member->id,
            'logined' => 1,
            'user_type' => 1,
            'email' => $member->email,
        ];
        $this->withSession($memberSession)
            ->get('/profile')
            ->assertStatus(200)
            ->assertSee('QT-00030')
            ->assertSee('/quotation/download/' . $memberQuote->id, false);

        $this->withSession($memberSession)
            ->get('/quotation/download/' . $memberQuote->id)
            ->assertStatus(200);

        // Other member cannot download someone else's quotation PDF
        $this->withSession([
            'user_id' => $otherMember->id,
            'logined' => 1,
            'user_type' => 1,
            'email' => $otherMember->email,
        ])->get('/quotation/download/' . $memberQuote->id)->assertStatus(403);

        // Mark notification read
        $this->withSession($memberSession)
            ->post('/notifications/read/' . $notif->id)
            ->assertStatus(200)
            ->assertJson(['ok' => true]);
        $notif->refresh();
        $this->assertTrue($notif->is_read);

        // Cleanup generated test PDFs
        @unlink(public_path($memberQuote->pdf_path));
        $guestQuote->refresh();
        if (!empty($guestQuote->pdf_path)) {
            @unlink(public_path($guestQuote->pdf_path));
        }
    }

    /** ทดสอบว่าหน้าคู่มือและ Sandbox Guide มีเนื้อหาอัปเดตเกี่ยวกับการออกใบเสนอราคาแบบ Canvas */
    public function test_sandbox_and_manual_include_canvas_quotation_updates(): void
    {
        $admin = $this->createUser(4);

        $this->withSession($this->adminSession($admin))
            ->get('/backend/sandbox-guide')
            ->assertStatus(200)
            ->assertSee('ออกใบเสนอราคา Canvas');

        $this->withSession($this->adminSession($admin))
            ->get('/backend/manual')
            ->assertStatus(200)
            ->assertSee('การออกใบเสนอราคาแบบ Canvas (Word + Canva)');
    }

    /** ทดสอบหน้ารายละเอียดและหน้ารายการใบเสนอราคาว่าแก้คำสะกดภาษาไทย/อังกฤษแล้ว และมีลิงก์เข้าสู่ Canvas ส่งอีเมล */
    public function test_quotation_detail_page_has_fixed_spelling_and_canvas_email_links(): void
    {
        $admin = $this->createUser(4);
        $sol = solution::create(['name' => 'FujiMAC 60RII', 'price' => 14000]);
        $qt = quatation::create([
            'user_id' => 0,
            'quote_number' => 'QT-00024',
            'name' => 'Kitti Chaitai',
            'company' => 'duck1',
            'email' => 'kittichai@duckriders.co.th',
            'phone' => '0641565446',
            'solution_id' => $sol->id,
            'detail' => 'Quotation detail check',
            'status' => 0,
        ]);

        $response = $this->withSession($this->adminSession($admin))
            ->get('/backend/view_quatation/' . $qt->id);

        $response->assertStatus(200)
            ->assertSee('รายละเอียดใบเสนอราคา')
            ->assertSee('Quotation View')
            ->assertSee('Quotation')
            ->assertSee('/backend/quotation-builder/' . $qt->id, false)
            ->assertSee('เข้าสู่ Canvas ส่งใบเสนอราคาทางอีเมล')
            ->assertDontSee('ลายละเอียดใบเสนอราคา')
            ->assertDontSee('Quatation View');

        $listResponse = $this->withSession($this->adminSession($admin))
            ->get('/backend/list_quotation');

        $listResponse->assertStatus(200)
            ->assertSee('รายการคำร้องขอใบเสนอราคา')
            ->assertDontSee('รายการคำรองขอใบสั่งซื้อ');
    }

    /** ทดสอบหน้าคำสั่งซื้อ (PO) มีช่องทางเปิด Canvas ส่งใบเสนอราคาทางอีเมล และกดซ้ำต้องใช้ QT-PO เดิมไม่สร้างซ้ำ */
    public function test_purchase_order_pages_expose_canvas_email_quotation_channel_and_reuse_linked_quotation(): void
    {
        $admin = $this->createUser(4);
        $prod = product::create([
            'product_type_id' => 0,
            'product_brand_id' => 0,
            'name' => 'FujiMAC 80R II',
            'model_name' => 'MAC-80RII',
            'amount_units' => 5,
            'original_price' => 9500,
            'sale_price' => 9000,
            'status' => 1,
        ]);

        $order = purchase_order::create([
            'user_id' => 0,
            'order_number' => 'PO-00099',
            'first_name' => 'Somying',
            'last_name' => 'Buyer',
            'address1' => '99 Bangna',
            'phone' => '0819990000',
            'email' => 'somying@buyer.test',
            'sub_total' => 18000,
            'vat' => 1260,
            'total_cost' => 19260,
            'status' => 0,
        ]);

        relate_order_product::create([
            'purchase_order_id' => $order->id,
            'product_id' => $prod->id,
            'amount' => 2,
            'price' => 9000,
        ]);

        $orderViewRes = $this->withSession($this->adminSession($admin))
            ->get('/backend/purchaseorder_view/' . $order->id);

        $orderViewRes->assertStatus(200)
            ->assertSee('/backend/purchaseorder/' . $order->id . '/quotation-builder', false)
            ->assertSee('เปิด Canvas ส่งใบเสนอราคาทางอีเมล')
            ->assertSee('สลิปแนบเป็นหลักฐานการโอนเงิน')
            ->assertDontSee('สลิปแนบเป็นหลังฐานการโอนเงิน');

        $orderListRes = $this->withSession($this->adminSession($admin))
            ->get('/backend/list_purchaseorder');

        $orderListRes->assertStatus(200)
            ->assertSee('/backend/purchaseorder/' . $order->id . '/quotation-builder', false);

        // First click creates a linked quotation with the order's items and redirects to Canvas
        $redirectRes = $this->withSession($this->adminSession($admin))
            ->get('/backend/purchaseorder/' . $order->id . '/quotation-builder');

        $linkedQuote = quatation::where('quote_number', 'QT-PO-00099')->first();
        $this->assertNotNull($linkedQuote);
        $this->assertSame('somying@buyer.test', $linkedQuote->email);
        $this->assertEquals(19260.00, (float) $linkedQuote->total_amount);
        $redirectRes->assertRedirect('/backend/quotation-builder/' . $linkedQuote->id);

        // Second click reuses the same linked quotation rather than creating duplicates
        $secondRedirectRes = $this->withSession($this->adminSession($admin))
            ->get('/backend/purchaseorder/' . $order->id . '/quotation-builder');

        $secondRedirectRes->assertRedirect('/backend/quotation-builder/' . $linkedQuote->id);
        $this->assertEquals(1, quatation::where('quote_number', 'QT-PO-00099')->count());

        // Canvas builder renders the linked order's products, customer email, and back-link to the order
        $this->withSession($this->adminSession($admin))
            ->get('/backend/quotation-builder/' . $linkedQuote->id)
            ->assertStatus(200)
            ->assertSee('QT-PO-00099')
            ->assertSee('FujiMAC 80R II')
            ->assertSee('somying@buyer.test')
            ->assertSee('/backend/purchaseorder_view/' . $order->id, false);
    }
}
