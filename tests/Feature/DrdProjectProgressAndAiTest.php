<?php

namespace Tests\Feature;

use App\Models\users;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * ทดสอบการอัปเดตความคืบหน้าโครงการ การแตกงานย่อย (Batch Tasks) การส่งมอบงานที่มีผลต่อ KPI
 * และผู้ช่วย AI สำหรับวางแผน/ปรับสถานะโครงการในหน้า DRD Dashboard
 */
class DrdProjectProgressAndAiTest extends TestCase
{
    use RefreshDatabase;

    /** สร้างตาราง drd_* ที่จำเป็นในฐานข้อมูลทดสอบ SQLite */
    protected function ensureDrdSchemaForTest(): void
    {
        if (!Schema::hasTable('drd_users')) {
            Schema::create('drd_users', function ($table) {
                $table->string('id', 36)->primary();
                $table->string('email', 191)->default('');
                $table->string('fullName', 191);
                $table->string('departmentId', 36)->default('');
                $table->string('departmentName', 191)->default('');
                $table->string('role', 50)->default('STAFF');
                $table->tinyInteger('isActive')->default(1);
                $table->string('position', 150)->default('');
                $table->dateTime('createdAt')->nullable();
                $table->dateTime('updatedAt')->nullable();
            });
        }
        if (!Schema::hasTable('drd_departments')) {
            Schema::create('drd_departments', function ($table) {
                $table->string('id', 36)->primary();
                $table->string('name', 191);
                $table->string('managerEmail', 191)->default('');
                $table->tinyInteger('isActive')->default(1);
            });
        }
        if (!Schema::hasTable('drd_projects')) {
            Schema::create('drd_projects', function ($table) {
                $table->string('id', 36)->primary();
                $table->string('name', 255);
                $table->string('drawingNo', 120)->default('');
                $table->string('customerId', 36)->default('');
                $table->string('customerName', 191);
                $table->string('projectType', 120)->default('');
                $table->string('source', 120)->default('');
                $table->string('sourceType', 32)->nullable();
                $table->unsignedInteger('sourceRefId')->nullable();
                $table->string('bomTargetType', 32)->nullable();
                $table->unsignedInteger('bomTargetId')->nullable();
                $table->tinyInteger('bomAutoDeduct')->default(1);
                $table->string('bomStatus', 32)->default('NONE');
                $table->string('status', 40)->default('PLANNING');
                $table->string('priority', 20)->default('MEDIUM');
                $table->string('health', 20)->default('GREEN');
                $table->string('projectManagerEmail', 191)->default('');
                $table->date('startDate')->nullable();
                $table->date('dueDate');
                $table->date('deliveryDate')->nullable();
                $table->decimal('quantity', 12, 2)->default(0);
                $table->string('unit', 50)->default('ชิ้น');
                $table->decimal('budget', 14, 2)->nullable();
                $table->string('currency', 10)->default('THB');
                $table->decimal('estimatedHours', 10, 2)->default(0);
                $table->integer('progress')->default(0);
                $table->text('description')->nullable();
                $table->string('driveFolderUrl', 500)->default('');
                $table->dateTime('closedAt')->nullable();
                $table->dateTime('createdAt')->nullable();
                $table->dateTime('updatedAt')->nullable();
                $table->tinyInteger('isArchived')->default(0);
                $table->string('projectManagerId', 36)->default('');
                $table->string('projectManagerName', 191)->default('');
            });
        }
        if (!Schema::hasTable('drd_tasks')) {
            Schema::create('drd_tasks', function ($table) {
                $table->string('id', 36)->primary();
                $table->string('projectId', 36);
                $table->string('title', 255);
                $table->string('phase', 120)->default('');
                $table->text('description')->nullable();
                $table->string('status', 40)->default('NOT_STARTED');
                $table->string('priority', 20)->default('MEDIUM');
                $table->string('assigneeEmail', 191)->default('');
                $table->string('reviewerEmail', 191)->default('');
                $table->date('startDate')->nullable();
                $table->date('dueDate');
                $table->dateTime('completedAt')->nullable();
                $table->decimal('estimatedHours', 10, 2)->default(0);
                $table->decimal('actualHours', 10, 2)->default(0);
                $table->integer('progress')->default(0);
                $table->tinyInteger('isBlocked')->default(0);
                $table->text('blockerSummary')->nullable();
                $table->string('dependencyTaskId', 36)->default('');
                $table->decimal('targetQuantity', 12, 2)->default(0);
                $table->decimal('completedQuantity', 12, 2)->default(0);
                $table->string('unit', 50)->default('ชิ้น');
                $table->string('assigneeId', 36)->default('');
                $table->string('assigneeName', 191)->default('');
            });
        }
        if (!Schema::hasTable('drd_task_updates')) {
            Schema::create('drd_task_updates', function ($table) {
                $table->string('id', 36)->primary();
                $table->string('taskId', 36);
                $table->string('authorEmail', 191)->default('');
                $table->integer('progress')->default(0);
                $table->string('status', 40)->default('IN_PROGRESS');
                $table->decimal('actualHoursAdded', 10, 2)->default(0);
                $table->text('note')->nullable();
                $table->decimal('quantityCompletedAdded', 12, 2)->default(0);
                $table->decimal('completedQuantity', 12, 2)->default(0);
                $table->string('reportedByEmail', 191)->default('');
                $table->string('reportedByUserId', 36)->default('');
                $table->string('reportedByName', 191)->default('');
                $table->dateTime('createdAt')->nullable();
            });
        }
        if (!Schema::hasTable('drd_activity_log')) {
            Schema::create('drd_activity_log', function ($table) {
                $table->string('id', 36)->primary();
                $table->string('actorEmail', 191)->default('');
                $table->string('entityType', 50);
                $table->string('entityId', 36);
                $table->string('action', 50);
                $table->string('summary', 500)->default('');
                $table->longText('beforeJson')->nullable();
                $table->longText('afterJson')->nullable();
                $table->dateTime('createdAt')->nullable();
            });
        }
        if (!Schema::hasTable('drd_notifications')) {
            Schema::create('drd_notifications', function ($table) {
                $table->string('id', 36)->primary();
                $table->string('recipientEmail', 191);
                $table->string('type', 50);
                $table->string('title', 255);
                $table->text('message')->nullable();
                $table->string('entityType', 50)->default('');
                $table->string('entityId', 36)->default('');
                $table->tinyInteger('isRead')->default(0);
                $table->dateTime('createdAt')->nullable();
                $table->dateTime('readAt')->nullable();
            });
        }
        if (!Schema::hasTable('drd_issues')) {
            Schema::create('drd_issues', function ($table) {
                $table->string('id', 36)->primary();
                $table->string('projectId', 36);
                $table->string('taskId', 36)->default('');
                $table->string('title', 255);
                $table->string('status', 30)->default('OPEN');
                $table->string('ownerEmail', 191)->default('');
            });
        }
    }

    /** เตรียม schema และสร้างบัญชีแอดมินทั้งฝั่ง Laravel และ drd_users */
    protected function actingAsBackendAdmin(): array
    {
        $this->ensureDrdSchemaForTest();

        $email = 'admin_prog_' . uniqid() . '@duckriders.test';
        $admin = users::create([
            'name' => 'Progress Admin',
            'username' => 'prog_admin_' . uniqid(),
            'email' => $email,
            'password' => Hash::make('SecretPass123!'),
            'prefix' => 'คุณ',
            'firstname' => 'Progress',
            'surname' => 'Admin',
            'phone' => '0812345678',
            'level' => 1,
            'user_type' => 4,
            'status' => 1,
            'email_verify' => 1,
        ]);

        DB::table('drd_users')->insert([
            'id' => '00000000-0000-4000-8000-000000000055',
            'email' => $email,
            'fullName' => 'Progress Admin',
            'departmentName' => 'Engineering',
            'role' => 'ADMIN',
            'isActive' => 1,
            'position' => 'วิศวกรเครื่องกล',
        ]);

        return [
            'backend_user_id' => $admin->id,
            'backend_username' => $admin->username,
            'backend_user_type' => 4,
            'backend_email' => $email,
            'backend_logined' => true,
        ];
    }

    /** Helper สำหรับเรียก DRD API ด้วย action และ payload ที่กำหนด */
    protected function drdApi(array $session, string $action, array $payload = [])
    {
        return $this->withSession($session)->postJson('/backend/api?action=' . urlencode($action), $payload);
    }

    /** ทดสอบอัปเดตความคืบหน้าโครงการโดยตรง (กันปิดงาน DELIVERED ถ้า <100%), สร้าง Task เป็นชุด และดึงไทม์ไลน์ประวัติ */
    public function test_quick_update_project_progress_and_batch_tasks_and_timeline(): void
    {
        $session = $this->actingAsBackendAdmin();

        $createRes = $this->drdApi($session, 'createProject', [
            'name' => 'QT-00024: FujiMAC 200RII (duckri)',
            'customerName' => 'duckri',
            'dueDate' => date('Y-m-d', strtotime('+14 days')),
            'status' => 'PLANNING',
            'priority' => 'MEDIUM',
            'description' => 'งานติดตั้งปั๊มลม FujiMAC 200RII',
        ]);
        $createRes->assertStatus(200);
        $projectId = $createRes->json('id');
        $this->assertNotEmpty($projectId);

        // 1. Direct progress update when 0 tasks
        $quickRes = $this->drdApi($session, 'quickUpdateProjectProgress', [
            'id' => $projectId,
            'status' => 'ACTIVE',
            'priority' => 'HIGH',
            'progress' => 65,
            'progressNote' => 'ประกอบโครงสร้างแล้ว 65%',
        ]);
        $quickRes->assertStatus(200)
            ->assertJsonPath('status', 'ACTIVE')
            ->assertJsonPath('priority', 'HIGH')
            ->assertJsonPath('progress', 65);

        // 2. Reject DELIVERED when progress < 100
        $badDeliver = $this->drdApi($session, 'quickUpdateProjectProgress', [
            'id' => $projectId,
            'status' => 'DELIVERED',
            'progress' => 65,
        ]);
        $badDeliver->assertStatus(400);

        // 3. Batch create tasks -> project progress resets to task average (0%)
        $batchRes = $this->drdApi($session, 'batchCreateTasks', [
            'projectId' => $projectId,
            'tasks' => [
                [
                    'title' => 'เตรียมอุปกรณ์และตรวจสอบ BOM',
                    'phase' => 'Phase 1',
                    'priority' => 'HIGH',
                    'estimatedHours' => 4,
                ],
                [
                    'title' => 'ประกอบและทดสอบระบบ',
                    'phase' => 'Phase 2',
                    'priority' => 'MEDIUM',
                    'estimatedHours' => 8,
                ],
            ],
        ]);
        $batchRes->assertStatus(200)
            ->assertJsonCount(2, 'tasks')
            ->assertJsonPath('project.progress', 0);

        $firstTaskId = $batchRes->json('tasks.0.id');

        // 4. Update first task to 100% -> project average becomes 50%
        $taskUpd = $this->drdApi($session, 'updateTaskByAdmin', [
            'id' => $firstTaskId,
            'status' => 'COMPLETED',
            'progress' => 100,
            'actualHoursAdded' => 3.5,
            'note' => 'ตรวจสอบครบถ้วนแล้ว',
        ]);
        $taskUpd->assertStatus(200)->assertJsonPath('progress', 100);

        // 5. Fetch timeline logs + task updates
        $timelineRes = $this->drdApi($session, 'getProjectUpdates', [
            'projectId' => $projectId,
        ]);
        $timelineRes->assertStatus(200);
        $this->assertNotEmpty($timelineRes->json('logs'));
        $this->assertNotEmpty($timelineRes->json('taskUpdates'));
    }

    /** ทดสอบ endpoint project-assist ของ AI: บังคับล็อกอิน, คืนโครงสร้าง JSON ทั้ง 3 โหมด และมี fallback เมื่อ API ล่ม */
    public function test_project_assist_requires_auth_and_returns_structured_ai_suggestions(): void
    {
        $this->post('/backend/ai-assistant/project-assist', ['mode' => 'project_adjust'])
            ->assertRedirect('/backend-login');

        Config::set('services.typhoon.api_key', 'sk-fake-typhoon-test-key');
        Config::set('services.typhoon.base_url', 'https://api.opentyphoon.ai/v1');

        $session = $this->actingAsBackendAdmin();

        Http::fake([
            'https://api.opentyphoon.ai/v1/chat/completions' => Http::sequence()
                ->push([
                    'model' => 'typhoon-v2.5-30b-a3b-instruct',
                    'usage' => ['total_tokens' => 210],
                    'choices' => [[
                        'message' => [
                            'content' => json_encode([
                                'summary' => 'ปรับความคืบหน้าเป็น 60% และตั้งสถานะเป็นกำลังดำเนินการ',
                                'updates' => [
                                    'status' => 'ACTIVE',
                                    'progress' => 60,
                                    'priority' => 'HIGH',
                                    'progressNote' => 'ติดตั้งชุดท่อลมแล้ว 60% อยู่ระหว่างรอเทสต์แรงดัน',
                                ],
                            ], JSON_UNESCAPED_UNICODE),
                        ],
                    ]],
                ], 200)
                ->push([
                    'model' => 'typhoon-v2.5-30b-a3b-instruct',
                    'usage' => ['total_tokens' => 310],
                    'choices' => [[
                        'message' => [
                            'content' => json_encode([
                                'summary' => 'แตกงาน 2 ขั้นตอนหลัก',
                                'tasks' => [
                                    [
                                        'title' => 'ตรวจสเปคและเตรียมอะไหล่',
                                        'phase' => 'Phase 1',
                                        'assigneeId' => '00000000-0000-4000-8000-000000000055',
                                        'priority' => 'HIGH',
                                        'estimatedHours' => 4,
                                    ],
                                    [
                                        'title' => 'เดินระบบและทดสอบ',
                                        'phase' => 'Phase 2',
                                        'assigneeId' => '00000000-0000-4000-8000-000000000055',
                                        'priority' => 'MEDIUM',
                                        'estimatedHours' => 8,
                                    ],
                                ],
                            ], JSON_UNESCAPED_UNICODE),
                        ],
                    ]],
                ], 200)
                ->push([
                    'model' => 'typhoon-v2.5-30b-a3b-instruct',
                    'usage' => ['total_tokens' => 190],
                    'choices' => [[
                        'message' => [
                            'content' => json_encode([
                                'summary' => 'อัปเดตสถานะ Task เป็นติดปัญหาและบันทึกเหตุผล',
                                'updates' => [
                                    'status' => 'BLOCKED',
                                    'progress' => 40,
                                    'actualHoursAdded' => 2,
                                    'note' => 'ประกอบโครงเสร็จ 40% แต่พบสายไฟคอนโทรลไม่เพียงพอ',
                                    'blockerSummary' => 'รอเบิกสายไฟคอนโทรลเพิ่มจากคลัง',
                                ],
                            ], JSON_UNESCAPED_UNICODE),
                        ],
                    ]],
                ], 200)
                ->push(['error' => ['message' => 'upstream down']], 500),
        ]);

        $res1 = $this->withSession($session)->postJson('/backend/ai-assistant/project-assist', [
            'mode' => 'project_adjust',
            'instruction' => 'คืบหน้า 60% กำลังรอเทสต์แรงดัน',
            'project' => ['id' => 'p-1', 'name' => 'FujiMAC 200RII', 'status' => 'PLANNING', 'progress' => 0],
            'employees' => [['id' => '00000000-0000-4000-8000-000000000055', 'name' => 'Progress Admin']],
        ]);
        $res1->assertStatus(200)
            ->assertJsonPath('ok', true);
        $this->assertNull($res1->json('warning'), (string) $res1->json('warning'));
        $res1->assertJsonPath('data.updates.status', 'ACTIVE')
            ->assertJsonPath('data.updates.progress', 60);

        $res2 = $this->withSession($session)->postJson('/backend/ai-assistant/project-assist', [
            'mode' => 'generate_tasks',
            'instruction' => 'แตกงานติดตั้ง',
            'project' => ['id' => 'p-1', 'name' => 'FujiMAC 200RII'],
            'employees' => [['id' => '00000000-0000-4000-8000-000000000055', 'name' => 'Progress Admin']],
        ]);
        $res2->assertStatus(200)
            ->assertJsonPath('ok', true);
        $this->assertNull($res2->json('warning'), (string) $res2->json('warning'));
        $res2->assertJsonCount(2, 'data.tasks');

        $res3 = $this->withSession($session)->postJson('/backend/ai-assistant/project-assist', [
            'mode' => 'task_update_assist',
            'instruction' => 'ติดปัญหาสายไฟไม่พอ ทำไป 2 ชม.',
            'task' => ['id' => 't-1', 'title' => 'เดินสายไฟ', 'status' => 'IN_PROGRESS', 'progress' => 40],
        ]);
        $res3->assertStatus(200)
            ->assertJsonPath('ok', true)
            ->assertJsonPath('data.updates.status', 'BLOCKED')
            ->assertJsonPath('data.updates.actualHoursAdded', 2);

        // 4th call hits 500 -> graceful fallback
        $res4 = $this->withSession($session)->postJson('/backend/ai-assistant/project-assist', [
            'mode' => 'project_adjust',
            'instruction' => 'คืบหน้า 80% เร่งด่วน',
            'project' => ['id' => 'p-1', 'name' => 'FujiMAC 200RII', 'status' => 'ACTIVE', 'progress' => 20],
        ]);
        $res4->assertStatus(200)
            ->assertJsonPath('ok', true)
            ->assertJsonPath('fallback', true)
            ->assertJsonPath('data.updates.progress', 80)
            ->assertJsonPath('data.updates.priority', 'CRITICAL');
    }

    /** ทดสอบการส่งต่อผู้รับผิดชอบโครงการ (handover) พร้อมสัดส่วนแบ่ง KPI, แจ้งเตือน, log และผลคำนวณใน getKpiReport */
    public function test_project_ownership_handover_and_kpi_impact(): void
    {
        $session = $this->actingAsBackendAdmin();

        $receiverId = '00000000-0000-4000-8000-000000000066';
        $receiverEmail = 'leader_recv@duckriders.test';
        DB::table('drd_users')->insert([
            'id' => $receiverId,
            'email' => $receiverEmail,
            'fullName' => 'Somchai Receiver',
            'departmentName' => 'Assembly',
            'role' => 'TEAM_LEADER',
            'isActive' => 1,
            'position' => 'โฟร์แมน / หัวหน้าช่าง',
        ]);

        $succId = '00000000-0000-4000-8000-000000000077';
        $succEmail = 'tech_succ@duckriders.test';
        DB::table('drd_users')->insert([
            'id' => $succId,
            'email' => $succEmail,
            'fullName' => 'Suda Successor',
            'departmentName' => 'Field',
            'role' => 'STAFF',
            'isActive' => 1,
            'position' => 'ช่างเทคนิค',
        ]);

        // Create project with PM (Admin) and Receiver (Team Leader)
        $projRes = $this->drdApi($session, 'createProject', [
            'name' => 'Handover KPI Project',
            'customerName' => 'Acme Co',
            'dueDate' => date('Y-m-d', strtotime('+10 days')),
            'status' => 'ACTIVE',
            'projectManagerId' => '00000000-0000-4000-8000-000000000055',
            'assigneeUserId' => $receiverId,
        ]);
        $projRes->assertStatus(200)
            ->assertJsonPath('assigneeUserId', $receiverId)
            ->assertJsonPath('isHandedOver', false);

        $projectId = $projRes->json('id');

        // Hand over project to Suda Successor with 70% KPI split + progress 80%
        $hoRes = $this->drdApi($session, 'quickUpdateProjectProgress', [
            'id' => $projectId,
            'status' => 'ACTIVE',
            'progress' => 80,
            'isHandedOver' => '1',
            'handoverToUserId' => $succId,
            'handoverKpiSplit' => 70,
            'handoverNote' => 'ส่งต่อทีมหน้างานติดตั้งระบบ',
            'progressNote' => 'ส่งต่อช่วงต่อพร้อมความคืบหน้า 80%',
        ]);
        $hoRes->assertStatus(200)
            ->assertJsonPath('isHandedOver', true)
            ->assertJsonPath('handoverToUserId', $succId)
            ->assertJsonPath('handoverToName', 'Suda Successor')
            ->assertJsonPath('handoverKpiSplit', 70)
            ->assertJsonPath('progress', 80);

        // Verify notification and handover activity log were recorded
        $this->assertDatabaseHas('drd_notifications', [
            'recipientEmail' => $succEmail,
            'type' => 'PROJECT_HANDOVER',
            'entityId' => $projectId,
        ]);
        $this->assertDatabaseHas('drd_activity_log', [
            'entityType' => 'PROJECT',
            'entityId' => $projectId,
            'action' => 'HANDOVER',
        ]);

        // Verify KPI report reflects project responsibility & handover split
        $kpiRes = $this->drdApi($session, 'getKpiReport', []);
        $kpiRes->assertStatus(200);
        $rows = collect($kpiRes->json('rows'));

        $succRow = $rows->first(function ($r) use ($succId) {
            return ($r['user']['id'] ?? '') === $succId;
        });
        $this->assertNotNull($succRow);
        $this->assertSame(1, $succRow['managedProjects']);
        $this->assertSame(1, $succRow['handoverInCount']);
        $this->assertEquals(0.7, $succRow['projectWeight']);
        $this->assertGreaterThan(0, $succRow['projectScore']);
        $this->assertGreaterThan(0, $succRow['score']);
        $this->assertSame(70, $succRow['projectItems'][0]['kpiWeightPct']);

        $recvRow = $rows->first(function ($r) use ($receiverId) {
            return ($r['user']['id'] ?? '') === $receiverId;
        });
        $this->assertNotNull($recvRow);
        $this->assertSame(1, $recvRow['handoverOutCount']);
        $this->assertEquals(0.18, $recvRow['projectWeight']); // 30% * 60%
    }

    /** ทดสอบว่าหน้า Dashboard มุมมอง projects เรนเดอร์ UI สำหรับอัปเดตความคืบหน้า ส่งต่อโครงการ และ AI Assist ครบ */
    public function test_dashboard_renders_inline_progress_and_ai_assist_hooks(): void
    {
        $session = $this->actingAsBackendAdmin();

        $res = $this->withSession($session)->get('/backend/dashboard?view=projects');
        $res->assertStatus(200)
            ->assertSee('อัปเดตความคืบหน้าโครงการจากตรงนี้', false)
            ->assertSee('Typhoon AI ช่วยเขียน ปรับค่า และวางแผนงาน', false)
            ->assertSee('quickUpdateProjectProgress', false)
            ->assertSee('/backend/ai-assistant/project-assist', false)
            ->assertSee('ผู้รับช่วงต่อโครงการ', false)
            ->assertSee('handoverKpiSplit', false);
    }
}
