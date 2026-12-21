<?php

namespace Tests\Feature;

use App\Mail\DuckMail;
use App\Models\users;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/**
 * ทดสอบระบบส่งอีเมลฝั่งหลังบ้าน (/backend/mail และ /backend/sendmail)
 * ครอบคลุมโครงสร้างฟอร์ม, การกัน GET และ validation, เทมเพลต Light/Dark ของ DRD
 * และกรณีไม่ได้กรอกหัวข้อ (title) ให้ fallback ไปใช้ subject แทน
 */
class BackendMailTest extends TestCase
{
    use RefreshDatabase;

    /** สร้างบัญชีแอดมินจำลองสำหรับทดสอบระบบเมล */
    protected function createAdmin(int $userType = 4): users
    {
        return users::create([
            'name' => '',
            'username' => 'mail_admin_' . uniqid(),
            'email' => 'mail_admin_' . uniqid() . '@duckriders.test',
            'password' => Hash::make('SecretPass123!'),
            'prefix' => 'คุณ',
            'firstname' => 'Somchai',
            'surname' => 'MailAdmin',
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

    /** ทดสอบว่าหน้าฟอร์มส่งเมลใช้ method POST และมีช่อง subject, tomail, title, body พร้อมตัวอย่าง DRD UI */
    public function test_backend_mail_form_uses_post_and_has_named_body_textarea(): void
    {
        $admin = $this->createAdmin();

        $response = $this->withSession($this->adminSession($admin))
            ->get('/backend/mail');

        $response->assertStatus(200)
            ->assertSee('action="/backend/sendmail" method="POST"', false)
            ->assertSee('name="subject"', false)
            ->assertSee('name="tomail"', false)
            ->assertSee('name="title"', false)
            ->assertSee('name="body"', false)
            ->assertSee('ตัวอย่างหน้าอีเมลที่ลูกค้าได้รับ (DRD UI)');
    }

    /** ทดสอบว่า /backend/sendmail ปฏิเสธ GET (404/405) และ validate อีเมล/หัวข้อ/เนื้อหาไม่ให้ส่งเมลเปล่า */
    public function test_backend_sendmail_rejects_get_and_validates_required_fields(): void
    {
        Mail::fake();
        $admin = $this->createAdmin();
        $session = $this->adminSession($admin);

        $getRes = $this->withSession($session)
            ->get('/backend/sendmail?tomail=a@b.com&subject=Test&body=Hello');
        $this->assertTrue(in_array($getRes->getStatusCode(), [404, 405], true));

        $this->withSession($session)
            ->from('/backend/mail')
            ->post('/backend/sendmail', [
                'tomail' => 'not-an-email',
                'subject' => '',
                'body' => '',
            ])
            ->assertRedirect('/backend/mail')
            ->assertSessionHasErrors(['tomail', 'subject', 'body']);

        Mail::assertNothingSent();
    }

    /** ทดสอบส่งเมลจริงผ่าน array driver ว่าเนื้อหาถูกแปลงเป็น HTML ในเทมเพลต DRD ที่รองรับทั้ง Light/Dark mode */
    public function test_backend_sendmail_sends_body_and_renders_drd_light_dark_template(): void
    {
        config(['mail.default' => 'array']);
        $admin = $this->createAdmin();

        $bodyText = "เรียนท่านผู้ใช้งาน,\n\nข้อความทดสอบระบบ DuckRiders Industrial Console\nกรุณาตรวจสอบข้อมูลก่อนดำเนินการ";

        $response = $this->withSession($this->adminSession($admin))
            ->post('/backend/sendmail', [
                'subject' => 'เทสระบบ',
                'tomail' => 'customer@example.com',
                'title' => 'Hi, Mundo',
                'body' => $bodyText,
            ]);

        $response->assertRedirect('/backend/mail')
            ->assertSessionHas('red_status');

        $messages = Mail::getSwiftMailer()->getTransport()->messages();
        $this->assertCount(1, $messages);

        $html = (string) $messages[0]->getBody();
        $this->assertSame('เทสระบบ', $messages[0]->getSubject());
        $this->assertArrayHasKey('customer@example.com', $messages[0]->getTo());
        $this->assertStringContainsString('Hi, Mundo', $html);
        $this->assertStringContainsString('เรียนท่านผู้ใช้งาน,', $html);
        $this->assertStringContainsString('ข้อความทดสอบระบบ DuckRiders Industrial Console<br />', $html);
        $this->assertStringContainsString('Duck Riders Development Co., Ltd.', $html);
        $this->assertStringContainsString('DRD SERVICE NOTICE', $html);
        $this->assertStringContainsString('<meta name="color-scheme" content="light dark">', $html);
        $this->assertStringContainsString('@media (prefers-color-scheme: dark)', $html);
    }

    /** ทดสอบกรณีเว้นว่างช่อง title ระบบจะนำค่า subject มาแสดงเป็นหัวเรื่องในอีเมลแทน */
    public function test_backend_sendmail_falls_back_title_to_subject_when_title_is_blank(): void
    {
        config(['mail.default' => 'array']);
        $admin = $this->createAdmin();

        $this->withSession($this->adminSession($admin))
            ->post('/backend/sendmail', [
                'subject' => 'แจ้งอัปเดตสถานะงาน',
                'tomail' => 'client@example.com',
                'title' => '',
                'body' => 'รายละเอียดงานเรียบร้อยแล้ว',
            ])
            ->assertRedirect('/backend/mail')
            ->assertSessionHas('red_status');

        $messages = Mail::getSwiftMailer()->getTransport()->messages();
        $this->assertCount(1, $messages);

        $html = (string) $messages[0]->getBody();
        $this->assertStringContainsString('แจ้งอัปเดตสถานะงาน', $html);
        $this->assertStringContainsString('รายละเอียดงานเรียบร้อยแล้ว', $html);
    }
}
