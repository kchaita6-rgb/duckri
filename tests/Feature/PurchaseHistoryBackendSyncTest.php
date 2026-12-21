<?php

namespace Tests\Feature;

use App\Models\product;
use App\Models\purchase_order;
use App\Models\quatation;
use App\Models\relate_order_product;
use App\Models\solution;
use App\Models\users;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * ทดสอบการซิงก์สถานะคำสั่งซื้อ (PO) และใบเสนอราคา (QT) จากหลังบ้านมาแสดงผลหน้า /purchase_history
 * ครอบคลุมการค้นหาแบบไม่สนตัวพิมพ์เล็ก/ใหญ่, การปิดบัง PII สำหรับลูกค้าทั่วไป (guest),
 * รหัส #OR-/#PO- alias และการแสดงความคืบหน้าโครงการ DRD ที่เชื่อมอยู่สำหรับสมาชิก
 */
class PurchaseHistoryBackendSyncTest extends TestCase
{
    use RefreshDatabase;

    /** สร้างผู้ใช้จำลองตาม user_type (1 = ลูกค้า, 4 = แอดมิน) */
    protected function createUser(int $userType = 1): users
    {
        return users::create([
            'name' => '',
            'username' => 'user_sync_' . uniqid(),
            'email' => 'user_sync_' . uniqid() . '@duckriders.test',
            'password' => Hash::make('SecretPass123!'),
            'prefix' => 'คุณ',
            'firstname' => 'User',
            'surname' => 'Tester',
            'phone' => '0811111111',
            'level' => 1,
            'user_type' => $userType,
            'status' => 1,
            'email_verify' => 1,
        ]);
    }

    /** ทดสอบอัปเดตสถานะ เลขพัสดุ และหมายเหตุจากหลังบ้าน แล้วค้นหาในฐานะ guest (ไม่สนพิมพ์เล็ก-ใหญ่, ซ่อนอีเมล, รองรับ #OR-, กรณีไม่พบ) */
    public function test_backend_quotation_and_order_updates_reflect_on_purchase_history_lookup(): void
    {
        $admin = $this->createUser(4);

        $sol = solution::create([
            'name' => 'Auto Assembly Cell',
            'price' => 250000,
            'about' => 'Turnkey automation cell',
            'status' => 1,
        ]);

        $prod = product::create([
            'product_type_id' => 0,
            'product_brand_id' => 0,
            'name' => 'FujiMAC 40R II',
            'model_name' => 'MAC-40RII',
            'amount_units' => 10,
            'original_price' => 5000,
            'sale_price' => 4500,
            'status' => 1,
        ]);

        $quote = quatation::create([
            'user_id' => 0,
            'name' => 'Somchai Factory',
            'email' => 'somchai@factory.co.th',
            'phone' => '0899998888',
            'company' => 'Somchai Manufacturing',
            'quote_type' => 'solution',
            'solution_id' => $sol->id,
            'detail' => 'Need 2 units',
            'status' => 0,
        ]);
        $quote->quote_number = 'QT-' . str_pad((string) $quote->id, 5, '0', STR_PAD_LEFT);
        $quote->save();

        $order = purchase_order::create([
            'user_id' => 0,
            'order_number' => '',
            'first_name' => 'Wichai',
            'last_name' => 'Tech',
            'address1' => '88 Industrial Estate',
            'phone' => '0812345678',
            'email' => 'wichai@tech.co.th',
            'sub_total' => 4500,
            'vat' => 315,
            'total_cost' => 4815,
            'status' => 0,
        ]);
        $order->order_number = 'PO-' . str_pad((string) $order->id, 5, '0', STR_PAD_LEFT);
        $order->save();

        relate_order_product::create([
            'purchase_order_id' => $order->id,
            'product_id' => $prod->id,
            'amount' => 1,
            'price' => 4500,
        ]);

        // Admin updates Quotation status & note via /backend/update_quotation
        $this->withSession([
            'backend_user_id' => $admin->id,
            'backend_username' => $admin->username,
            'backend_user_type' => 4,
            'backend_email' => $admin->email,
            'backend_logined' => true,
        ])->post('/backend/update_quotation', [
            'id' => $quote->id,
            'status' => 1,
            'quote_number' => $quote->quote_number,
            'admin_note' => 'ส่งใบเสนอราคาทางอีเมลเรียบร้อยแล้ว',
        ])->assertRedirect('/backend/list_quotation');

        // Admin updates PO status, tracking_number & admin_note via /backend/purchaseorder_update
        $this->withSession([
            'backend_user_id' => $admin->id,
            'backend_username' => $admin->username,
            'backend_user_type' => 4,
            'backend_email' => $admin->email,
            'backend_logined' => true,
        ])->post('/backend/purchaseorder_update', [
            'id' => $order->id,
            'order_number' => $order->order_number,
            'status' => 3,
            'tracking_number' => 'KERRY-TH-998877',
            'admin_note' => 'จัดส่งสินค้าแล้ว รอบบ่าย',
        ])->assertRedirect('/backend/list_purchaseorder');

        // Clear backend session and query as guest on /purchase_history
        $this->flushSession();

        // Case-insensitive lookup for QT code & verify PII is masked for guests
        $qtRes = $this->get('/purchase_history?code=' . strtolower($quote->quote_number));
        $qtRes->assertStatus(200)
            ->assertSee($quote->quote_number)
            ->assertSee('ส่งใบเสนอราคาแล้ว')
            ->assertSee('ส่งใบเสนอราคาทางอีเมลเรียบร้อยแล้ว')
            ->assertSee('Auto Assembly Cell')
            ->assertDontSee('somchai@factory.co.th');

        $poRes = $this->get('/purchase_history?code=' . $order->order_number);
        $poRes->assertStatus(200)
            ->assertSee($order->order_number)
            ->assertSee('จัดส่งแล้ว')
            ->assertSee('KERRY-TH-998877')
            ->assertSee('จัดส่งสินค้าแล้ว รอบบ่าย')
            ->assertSee('FujiMAC 40R II')
            ->assertDontSee('wichai@tech.co.th');

        // Also searchable by #PO-0000X or #OR-0000X alias
        $orAliasRes = $this->getJson('/purchase_history?code=' . urlencode('#OR-' . str_pad((string) $order->id, 5, '0', STR_PAD_LEFT)));
        $orAliasRes->assertStatus(200)
            ->assertJsonPath('ok', true)
            ->assertJsonPath('results.0.id', $order->id)
            ->assertJsonPath('results.0.tracking_number', 'KERRY-TH-998877');

        // Unknown code returns empty results cleanly
        $this->get('/purchase_history?code=QT-999999')
            ->assertStatus(200)
            ->assertSee('ไม่พบข้อมูลเลขที่');
    }

    /** ทดสอบสมาชิกที่ล็อกอินแล้วเห็นออเดอร์ ใบเสนอราคา และความคืบหน้าโครงการ drd_projects ที่ผูกกันครบถ้วน */
    public function test_logged_in_member_sees_own_orders_quotations_and_linked_drd_project(): void
    {
        $member = $this->createUser(1);

        $order = purchase_order::create([
            'user_id' => $member->id,
            'order_number' => 'OR-00042',
            'first_name' => 'Kitti',
            'last_name' => 'Engineer',
            'address1' => '123 Sukhumvit',
            'phone' => '0822223333',
            'email' => $member->email,
            'sub_total' => 10000,
            'vat' => 700,
            'total_cost' => 10700,
            'status' => 2,
            'tracking_number' => 'EMS-112233',
            'admin_note' => 'กำลังประกอบและทดสอบ QC',
        ]);

        $quote = quatation::create([
            'user_id' => $member->id,
            'quote_number' => 'QT-00088',
            'name' => 'Kitti Engineer',
            'email' => $member->email,
            'phone' => '0822223333',
            'company' => 'DRD Partner Co.',
            'quote_type' => 'product',
            'solution_id' => 0,
            'items_json' => json_encode([
                ['id' => 1, 'name' => 'TOYO GTH4', 'brand' => 'TOYO', 'type' => 'Actuator', 'amount' => 3],
            ], JSON_UNESCAPED_UNICODE),
            'status' => 1,
            'admin_note' => 'ออกใบเสนอราคาและเปิดโครงการแล้ว',
        ]);

        // Create drd_projects table in SQLite test DB to verify linked project progress display
        if (!Schema::hasTable('drd_projects')) {
            Schema::create('drd_projects', function ($table) {
                $table->string('id', 64)->primary();
                $table->string('name', 255);
                $table->string('sourceType', 32)->nullable();
                $table->unsignedInteger('sourceRefId')->nullable();
                $table->string('status', 32)->default('ACTIVE');
                $table->integer('progress')->default(0);
                $table->date('dueDate')->nullable();
                $table->date('deliveryDate')->nullable();
                $table->timestamp('updatedAt')->nullable();
                $table->tinyInteger('isArchived')->default(0);
            });
        }

        DB::table('drd_projects')->insert([
            'id' => 'proj-qt-88',
            'name' => 'QT-88: TOYO GTH4 Assembly',
            'sourceType' => 'QUOTATION',
            'sourceRefId' => $quote->id,
            'status' => 'ACTIVE',
            'progress' => 65,
            'dueDate' => '2026-12-25',
            'isArchived' => 0,
        ]);

        $res = $this->withSession([
            'logined' => 'true',
            'user_id' => $member->id,
            'user_type' => 1,
            'email' => $member->email,
            'first_name' => 'Kitti',
            'last_name' => 'Engineer',
        ])->get('/purchase_history?code=QT-00088');

        $res->assertStatus(200)
            ->assertSee('OR-00042')
            ->assertSee('EMS-112233')
            ->assertSee('กำลังประกอบและทดสอบ QC')
            ->assertSee('QT-00088')
            ->assertSee('TOYO GTH4')
            ->assertSee('QT-88: TOYO GTH4 Assembly')
            ->assertSee('กำลังดำเนินการ (65%)')
            ->assertSee('/order_detail/' . $order->id);
    }
}
