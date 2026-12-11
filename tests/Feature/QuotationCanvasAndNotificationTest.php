<?php

namespace Tests\Feature;

use App\Mail\QuotationSentMail;
use App\Models\CustomerNotification;
use App\Models\quatation;
use App\Models\solution;
use App\Models\users;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class QuotationCanvasAndNotificationTest extends TestCase
{
    use RefreshDatabase;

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
}
