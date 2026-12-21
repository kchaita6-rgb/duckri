<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\product;
use App\Models\purchase_order;
use App\Models\quatation;
use App\Models\users;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * ทดสอบระบบผู้ช่วย Typhoon AI ฝั่งหลังบ้าน (/backend/ai-assistant)
 * ครอบคลุมการบังคับล็อกอิน, การไม่ปล่อย API key หลุดไปยัง HTML/error response,
 * การปิดบังข้อมูลส่วนบุคคล (PDPA masking) ก่อนส่งให้ API และการจัดการเมื่อ upstream ล่ม
 */
class BackendTyphoonAiTest extends TestCase
{
    use RefreshDatabase;

    /** สร้างบัญชีพนักงานจำลองสำหรับทดสอบฟีเจอร์ Typhoon AI */
    protected function createStaff(int $userType = 4): users
    {
        return users::create([
            'name' => '',
            'username' => 'typhoon_admin_' . uniqid(),
            'email' => 'typhoon_' . uniqid() . '@duckriders.test',
            'password' => Hash::make('SecretPass123!'),
            'prefix' => 'คุณ',
            'firstname' => 'Somchai',
            'surname' => 'Admin',
            'phone' => '0812345678',
            'level' => 1,
            'user_type' => $userType,
            'status' => 1,
            'email_verify' => 1,
        ]);
    }

    /** คืนค่า session ล็อกอินหลังบ้าน */
    protected function backendSession(users $user): array
    {
        return [
            'backend_user_id' => $user->id,
            'backend_username' => $user->username,
            'backend_user_type' => (int) $user->user_type,
            'backend_email' => $user->email,
            'backend_logined' => true,
        ];
    }

    /** ทดสอบว่า endpoint ทั้งหมดของ Typhoon AI ต้องล็อกอินหลังบ้านก่อนจึงเรียกใช้ได้ */
    public function test_typhoon_routes_require_backend_authentication(): void
    {
        $this->get('/backend/ai-assistant')->assertRedirect('/backend-login');
        $this->post('/backend/ai-assistant/briefing')->assertRedirect('/backend-login');
        $this->post('/backend/ai-assistant/draft-note')->assertRedirect('/backend-login');
        $this->post('/backend/ai-assistant/generate-copy')->assertRedirect('/backend-login');
        $this->post('/backend/ai-assistant/chat', ['message' => 'test'])->assertRedirect('/backend-login');
    }

    /** ทดสอบหน้า AI Assistant และปุ่มร่างหมายเหตุส่วนกลางแสดงผลครบโดยไม่ปล่อย API key หลุดในหน้าเว็บ */
    public function test_ai_assistant_and_global_draft_button_render_without_leaking_api_key(): void
    {
        Config::set('services.typhoon.api_key', 'sk-secret-unit-test-token-do-not-leak');
        $admin = $this->createStaff(4);
        $session = $this->backendSession($admin);

        $res = $this->withSession($session)->get('/backend/ai-assistant');
        $res->assertStatus(200)
            ->assertSee('ผู้ช่วย Typhoon AI')
            ->assertSee('typhoon-v2.5-30b-a3b-instruct')
            ->assertSee('Typhoon API Connected')
            ->assertSee('renderSafeMarkdown')
            ->assertDontSee('sk-secret-unit-test-token-do-not-leak');

        // Global button appears on every other /backend page
        $this->withSession($session)->get('/backend/manual')
            ->assertStatus(200)
            ->assertSee('⚡ ร่างหมายเหตุด้วย Typhoon AI')
            ->assertSee('drTyphoonDrawerBackdrop')
            ->assertDontSee('sk-secret-unit-test-token-do-not-leak');

        $this->withSession($session)->get('/backend/dashboard')
            ->assertStatus(200)
            ->assertSee('⚡ ร่างหมายเหตุด้วย Typhoon AI');
    }

    /** ทดสอบ Daily Briefing และ Draft Note: ยืนยันว่าอีเมล/เบอร์โทร/ที่อยู่ถูกตัดออกตาม PDPA และมีบันทึก AuditLog */
    public function test_daily_briefing_and_draft_note_mask_pii_and_log_audit(): void
    {
        Config::set('services.typhoon.api_key', 'sk-fake-typhoon-key');
        Config::set('services.typhoon.base_url', 'https://api.opentyphoon.ai/v1');

        Http::fake([
            'https://api.opentyphoon.ai/v1/chat/completions' => Http::response([
                'model' => 'typhoon-v2.5-30b-a3b-instruct',
                'choices' => [
                    ['message' => ['content' => 'สรุป: มีใบเสนอราคารอตอบกลับ 1 รายการ และคำสั่งซื้อค้าง 1 รายการ']],
                ],
                'usage' => ['total_tokens' => 140],
            ], 200),
        ]);

        $admin = $this->createStaff(4);
        $session = $this->backendSession($admin);

        $quote = quatation::create([
            'user_id' => 0,
            'quote_number' => 'QT-00901',
            'name' => 'Secret Person',
            'email' => 'private_customer_email@secret.test',
            'phone' => '0899997777',
            'company' => 'Siam Factory Co.',
            'quote_type' => 'product',
            'detail' => 'ขอราคา FujiMAC 40RII จำนวน 2 ตัว',
            'status' => 0,
        ]);

        purchase_order::create([
            'user_id' => 0,
            'order_number' => 'PO-00901',
            'first_name' => 'Somying',
            'last_name' => 'Buyer',
            'address1' => '999 Secret Road',
            'phone' => '0811112222',
            'email' => 'order_secret@secret.test',
            'sub_total' => 4850,
            'vat' => 339.5,
            'total_cost' => 5189.5,
            'status' => 0,
        ]);

        $briefing = $this->withSession($session)->postJson('/backend/ai-assistant/briefing', [
            'model' => 'typhoon-v2.5-30b-a3b-instruct',
            'focus' => 'เน้นใบเสนอราคาเร่งด่วน',
        ]);
        $briefing->assertStatus(200)
            ->assertJson([
                'ok' => true,
                'model' => 'typhoon-v2.5-30b-a3b-instruct',
            ]);

        $draft = $this->withSession($session)->postJson('/backend/ai-assistant/draft-note', [
            'model' => 'typhoon-v2.5-30b-a3b-instruct',
            'record_type' => 'quotation',
            'record_id' => $quote->id,
            'tone' => 'formal_b2b',
            'instruction' => 'แจ้งว่าส่งใบเสนอราคาทางอีเมลแล้ว',
        ]);
        $draft->assertStatus(200)->assertJson(['ok' => true]);

        // Assert PDPA: personal email and phone were never sent to Typhoon API
        Http::assertSent(function ($request) {
            $body = (string) $request->body();
            return strpos($body, 'private_customer_email@secret.test') === false
                && strpos($body, '0899997777') === false
                && strpos($body, 'order_secret@secret.test') === false
                && strpos($body, '999 Secret Road') === false;
        });

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $admin->id,
            'action' => 'typhoon_ai_assist',
            'target_type' => 'quotation',
            'target_id' => (string) $quote->id,
        ]);
    }

    /** ทดสอบฟีเจอร์เขียนบทความ (copywriter), แชต และการคืนสถานะ 502 แบบไม่หลุด API key เมื่อ upstream error */
    public function test_copywriter_chat_and_upstream_error_handling(): void
    {
        Config::set('services.typhoon.api_key', 'sk-fake-typhoon-key');
        Config::set('services.typhoon.base_url', 'https://api.opentyphoon.ai/v1');

        $admin = $this->createStaff(8);
        $session = $this->backendSession($admin);

        $product = product::create([
            'product_type_id' => 0,
            'product_brand_id' => 0,
            'name' => 'FujiMAC 40RII',
            'model_name' => 'DRD-FM-40RII',
            'amount_units' => 5,
            'original_price' => 5200,
            'sale_price' => 4850,
            'status' => 1,
        ]);

        Http::fake([
            'https://api.opentyphoon.ai/v1/chat/completions' => Http::sequence()
                ->push([
                    'model' => 'typhoon-v2.5-30b-a3b-instruct',
                    'choices' => [['message' => ['content' => '[ภาษาไทย] บทความทดสอบ FujiMAC']]],
                ], 200)
                ->push([
                    'model' => 'typhoon-v2.5-30b-a3b-instruct',
                    'choices' => [['message' => ['content' => 'ขั้นตอนแปลง QT เป็น Project ทำได้ในหน้า Sales']]],
                ], 200)
                ->push(['error' => ['message' => 'Unauthorized']], 401),
        ]);

        $this->withSession($session)->postJson('/backend/ai-assistant/generate-copy', [
            'copy_mode' => 'bilingual_article',
            'product_id' => $product->id,
            'topic' => 'บำรุงรักษาปั๊มลม',
        ])->assertStatus(200)->assertJsonFragment(['ok' => true]);

        $this->withSession($session)->postJson('/backend/ai-assistant/chat', [
            'message' => 'แปลง QT เป็น Project ยังไง',
        ])->assertStatus(200)->assertJsonFragment(['ok' => true]);

        $err = $this->withSession($session)->postJson('/backend/ai-assistant/chat', [
            'message' => 'test error',
        ]);
        $err->assertStatus(502)
            ->assertJson(['ok' => false])
            ->assertDontSee('sk-fake-typhoon-key');
    }
}
