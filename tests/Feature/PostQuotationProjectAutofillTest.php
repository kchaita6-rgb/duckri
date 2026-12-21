<?php

namespace Tests\Feature;

use App\Models\quatation;
use App\Models\solution;
use App\Models\users;
use App\Services\TyphoonService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Mockery;
use Tests\TestCase;

/**
 * ทดสอบขั้นตอนต่อเนื่องหลังส่งใบเสนอราคา Canvas เพื่อไปสร้างโครงการใหม่
 * และ endpoint AI autofill-project ที่ใช้ Typhoon ช่วยเติมฟิลด์โครงการอัตโนมัติ (พร้อม fallback เมื่อ AI ล่ม)
 */
class PostQuotationProjectAutofillTest extends TestCase
{
    use RefreshDatabase;

    /** สร้างบัญชีแอดมินจำลอง */
    protected function createAdmin(): users
    {
        return users::create([
            'name' => '',
            'username' => 'admin_proj_' . uniqid(),
            'email' => 'admin_proj_' . uniqid() . '@duckriders.test',
            'password' => Hash::make('SecretPass123!'),
            'prefix' => 'คุณ',
            'firstname' => 'Admin',
            'surname' => 'Project',
            'phone' => '0812345678',
            'level' => 1,
            'user_type' => 4,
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

    /** ทดสอบว่าหน้า quotation-builder มีป๊อปอัป/ลิงก์ถามหลังส่งใบเสนอราคาว่าต้องการสร้างโครงการใหม่เลยหรือไม่ */
    public function test_quotation_builder_includes_post_send_create_project_prompt(): void
    {
        $admin = $this->createAdmin();
        $sol = solution::create(['name' => 'FujiMAC 40RII', 'price' => 12500]);
        $qt = quatation::create([
            'user_id' => 0,
            'quote_number' => 'QT-00050',
            'name' => 'Somchai',
            'company' => 'Acme Industrial',
            'email' => 'somchai@acme.test',
            'phone' => '0891112222',
            'solution_id' => $sol->id,
            'status' => 0,
        ]);

        $res = $this->withSession($this->adminSession($admin))
            ->get('/backend/quotation-builder/' . $qt->id);

        $res->assertStatus(200);
        $res->assertSee('สร้างโครงการใหม่', false);
        $res->assertSee('ภายหลัง', false);
        $res->assertSee('/backend/dashboard?view=projects&open_project=1&from_qt=', false);
    }

    /** ทดสอบ AI autofill-project เมื่อ Typhoon คืน JSON ถูกต้อง ระบบต้องส่งฟิลด์โครงการที่มีโครงสร้างครบกลับไป */
    public function test_ai_autofill_project_returns_structured_fields_from_typhoon(): void
    {
        $admin = $this->createAdmin();
        $sol = solution::create(['name' => 'FujiMAC 40RII', 'price' => 12500]);
        $qt = quatation::create([
            'user_id' => 0,
            'quote_number' => 'QT-00051',
            'name' => 'Somchai',
            'company' => 'Acme Industrial',
            'email' => 'somchai@acme.test',
            'phone' => '0891112222',
            'solution_id' => $sol->id,
            'total_amount' => 13375,
            'admin_note' => 'ส่งภายใน 14 วัน',
            'status' => 1,
        ]);

        $mockTyphoon = Mockery::mock(TyphoonService::class);
        $mockTyphoon->shouldReceive('resolveModel')->once()->andReturn('typhoon-v2.1-12b-instruct');
        $mockTyphoon->shouldReceive('chat')->once()->andReturn([
            'model' => 'typhoon-v2.1-12b-instruct',
            'usage' => ['total_tokens' => 320],
            'content' => json_encode([
                'name' => 'QT-00051: ติดตั้ง FujiMAC 40RII (Acme Industrial)',
                'drawingNo' => 'DRW-QT-00051',
                'customerName' => 'Acme Industrial',
                'projectType' => 'งานติดตั้งระบบปั๊มลม',
                'projectManagerId' => 'emp-1',
                'status' => 'PLANNING',
                'priority' => 'HIGH',
                'source' => 'QT-00051',
                'bomTarget' => 'SOLUTION:' . $sol->id,
                'bomMode' => 'RESERVE',
                'startDate' => '2026-12-11',
                'dueDate' => '2026-12-25',
                'quantity' => 2,
                'unit' => 'ชุด',
                'budget' => 13375,
                'estimatedHours' => 24,
                'description' => 'ติดตั้งและทดสอบระบบ FujiMAC 40RII ตามใบเสนอราคา QT-00051',
            ], JSON_UNESCAPED_UNICODE),
        ]);
        $this->app->instance(TyphoonService::class, $mockTyphoon);

        $res = $this->withSession($this->adminSession($admin))
            ->postJson('/backend/ai-assistant/autofill-project', [
                'quotation_id' => $qt->id,
                'bom_targets' => [
                    ['value' => 'SOLUTION:' . $sol->id, 'label' => 'เครื่องจักร/โซลูชัน: FujiMAC 40RII'],
                ],
                'employees' => [
                    ['id' => 'emp-1', 'name' => 'Admin Project', 'role' => 'ADMIN'],
                ],
            ]);

        $res->assertStatus(200)
            ->assertJson([
                'ok' => true,
                'fields' => [
                    'name' => 'QT-00051: ติดตั้ง FujiMAC 40RII (Acme Industrial)',
                    'drawingNo' => 'DRW-QT-00051',
                    'customerName' => 'Acme Industrial',
                    'projectManagerId' => 'emp-1',
                    'priority' => 'HIGH',
                    'bomTarget' => 'SOLUTION:' . $sol->id,
                    'bomMode' => 'RESERVE',
                    'quantity' => 2,
                    'budget' => 13375,
                ],
            ]);
    }

    /** ทดสอบ fallback เมื่อ TyphoonService เกิด error: ระบบต้องยังคืนค่าพื้นฐานจากใบเสนอราคาได้ (ไม่ล่ม 500) */
    public function test_ai_autofill_project_falls_back_gracefully_when_ai_fails(): void
    {
        $admin = $this->createAdmin();
        $qt = quatation::create([
            'user_id' => 0,
            'quote_number' => 'QT-00052',
            'name' => 'Narin',
            'company' => ' Siam Plant Co.',
            'email' => 'narin@siam.test',
            'phone' => '0810000000',
            'total_amount' => 5000,
            'status' => 1,
        ]);

        $mockTyphoon = Mockery::mock(TyphoonService::class);
        $mockTyphoon->shouldReceive('resolveModel')->once()->andReturn('typhoon-v2.1-12b-instruct');
        $mockTyphoon->shouldReceive('chat')->once()->andThrow(new \RuntimeException('API unavailable'));
        $this->app->instance(TyphoonService::class, $mockTyphoon);

        $res = $this->withSession($this->adminSession($admin))
            ->postJson('/backend/ai-assistant/autofill-project', [
                'quotation_id' => $qt->id,
            ]);

        $res->assertStatus(200)
            ->assertJson([
                'ok' => true,
                'fallback' => true,
                'fields' => [
                    'customerName' => 'Siam Plant Co.',
                    'source' => 'QT-00052',
                    'budget' => 5000,
                ],
            ]);
    }
}
