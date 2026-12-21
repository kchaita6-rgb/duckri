<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\users;
use App\Support\BackendRole;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * ทดสอบระบบยืนยันตัวตน จัดการบัญชีพนักงาน และสิทธิ์การเข้าถึงตามบทบาท (RBAC) ฝั่งหลังบ้าน
 * ครอบคลุมการล็อกอินด้วย Username/Email, การซิงก์ข้อมูลระหว่าง users กับ drd_users,
 * การกันสิทธิ์ STAFF/STORE/PROJECT_MANAGER, การกันยกระดับสิทธิ์ตัวเอง และการตัด session เมื่อถูกปิดใช้งาน
 */
class BackendStaffAuthAndPermissionsTest extends TestCase
{
    use RefreshDatabase;

    /** สร้างตาราง drd_users และ drd_activity_log ใน SQLite ชั่วคราวสำหรับทดสอบการซิงก์ */
    protected function ensureDrdUsersTable(): void
    {
        if (!Schema::hasTable('drd_users')) {
            Schema::create('drd_users', function (Blueprint $table) {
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
        if (!Schema::hasTable('drd_activity_log')) {
            Schema::create('drd_activity_log', function (Blueprint $table) {
                $table->string('id', 36)->primary();
                $table->string('actorEmail', 191)->default('');
                $table->string('entityType', 60)->default('');
                $table->string('entityId', 64)->default('');
                $table->string('action', 60)->default('');
                $table->text('summary')->nullable();
                $table->text('beforeJson')->nullable();
                $table->text('afterJson')->nullable();
                $table->dateTime('createdAt')->nullable();
            });
        }
    }

    /** สร้างบัญชีพนักงานจำลองตามบทบาทที่กำหนดใน BackendRole */
    protected function createStaffUser(string $role = BackendRole::ADMIN, array $overrides = []): users
    {
        $uid = uniqid();
        return users::create(array_merge([
            'name' => 'Staff ' . $uid,
            'username' => 'staff_' . $uid,
            'email' => 'staff_' . $uid . '@duckriders.test',
            'password' => Hash::make('SecretPass123!'),
            'prefix' => 'คุณ',
            'firstname' => 'สมชาย',
            'surname' => 'ทดสอบ',
            'phone' => '0812345678',
            'level' => 1,
            'user_type' => BackendRole::userTypeForRole($role),
            'backend_role' => $role,
            'position' => 'วิศวกรไฟฟ้า',
            'department_name' => 'วิศวกรรม',
            'status' => 1,
            'email_verify' => 1,
        ], $overrides));
    }

    /** สร้าง session ล็อกอินหลังบ้านพร้อม role/position ที่ตรงกับผู้ใช้ */
    protected function sessionFor(users $user): array
    {
        $role = BackendRole::resolveForUser($user);
        return [
            'backend_user_id' => $user->id,
            'backend_username' => $user->username,
            'backend_display_name' => BackendRole::displayName($user),
            'backend_user_type' => (int) $user->user_type,
            'backend_role' => $role,
            'backend_position' => (string) ($user->position ?? ''),
            'backend_email' => $user->email,
            'backend_logined' => true,
        ];
    }

    /** ทดสอบล็อกอินหลังบ้านได้ทั้ง username และ email, บล็อกลูกค้าทั่วไปและพนักงานที่ถูกปิดใช้งาน พร้อมบันทึก AuditLog */
    public function test_backend_login_supports_both_username_and_email_and_blocks_inactive_or_customers(): void
    {
        $admin = $this->createStaffUser(BackendRole::ADMIN, [
            'username' => 'master.somchai',
            'email' => 'master.somchai@duckriders.test',
            'password' => Hash::make('MyPass@2026'),
        ]);

        // Login with username (JSON)
        $resUser = $this->postJson('/backend-login', [
            'login' => 'master.somchai',
            'password' => 'MyPass@2026',
        ]);
        $resUser->assertStatus(200)
            ->assertJson(['ok' => true, 'redirect' => '/backend/dashboard']);
        $this->assertTrue((bool) session('backend_logined'));
        $this->assertSame('master.somchai', session('backend_username'));
        $this->assertSame(BackendRole::ADMIN, session('backend_role'));

        // Logout & login with email using legacy `email` field
        $this->post('/backend-logout')->assertRedirect('/backend-login');
        $resEmail = $this->postJson('/backend-login', [
            'email' => 'master.somchai@duckriders.test',
            'password' => 'MyPass@2026',
        ]);
        $resEmail->assertStatus(200)->assertJson(['ok' => true]);

        // Customer (user_type = 1) cannot log into /backend-login
        $this->post('/backend-logout');
        $customer = users::create([
            'name' => 'Customer',
            'username' => 'cust01',
            'email' => 'cust01@example.com',
            'password' => Hash::make('MyPass@2026'),
            'phone' => '0899998888',
            'level' => 1,
            'user_type' => 1,
            'status' => 1,
            'email_verify' => 1,
        ]);
        $this->postJson('/backend-login', [
            'login' => 'cust01',
            'password' => 'MyPass@2026',
        ])->assertStatus(401);

        // Inactive staff cannot log in
        $admin->status = 0;
        $admin->save();
        $this->postJson('/backend-login', [
            'login' => 'master.somchai',
            'password' => 'MyPass@2026',
        ])->assertStatus(401);

        $this->assertGreaterThanOrEqual(2, AuditLog::where('action', 'backend_login_success')->count());
        $this->assertGreaterThanOrEqual(2, AuditLog::where('action', 'backend_login_failed')->count());
    }

    /** ทดสอบวงจรจัดการพนักงานโดย Admin: สร้าง/กันชื่อซ้ำ/แก้ไข/รีเซ็ตรหัส/เปิด-ปิดสถานะ/กันปิดตัวเอง และซิงก์ไป drd_users */
    public function test_admin_can_create_edit_reset_password_toggle_status_and_sync_to_drd_users(): void
    {
        $this->ensureDrdUsersTable();

        $admin = $this->createStaffUser(BackendRole::ADMIN, [
            'username' => 'superadmin',
            'email' => 'superadmin@duckriders.test',
        ]);
        $session = $this->sessionFor($admin);

        // Create staff without email -> auto-generates internal email & syncs to drd_users
        $createRes = $this->withSession($session)->post('/backend/staff', [
            'username' => 'wichai.store',
            'password' => 'StorePass99!',
            'password_confirmation' => 'StorePass99!',
            'prefix' => 'นาย',
            'firstname' => 'วิชัย',
            'surname' => 'คลังสินค้า',
            'position' => 'เจ้าหน้าที่คลังชิ้นงาน/Product',
            'department_name' => 'คลังสินค้า',
            'email' => '',
            'phone' => '081-555-6677',
            'backend_role' => BackendRole::STORE,
            'status' => '1',
        ]);
        $createRes->assertRedirect('/backend/staff');

        $created = users::where('username', 'wichai.store')->first();
        $this->assertNotNull($created);
        $this->assertSame('wichai.store@staff.duckriders.local', $created->email);
        $this->assertSame(4, (int) $created->user_type);
        $this->assertSame(BackendRole::STORE, $created->backend_role);
        $this->assertSame('เจ้าหน้าที่คลังชิ้นงาน/Product', $created->position);
        $this->assertSame('0815556677', $created->phone);
        $this->assertTrue(Hash::check('StorePass99!', $created->password));

        $drdRow = DB::table('drd_users')->where('email', 'wichai.store@staff.duckriders.local')->first();
        $this->assertNotNull($drdRow);
        $this->assertSame(BackendRole::STORE, $drdRow->role);
        $this->assertSame('วิชัย คลังสินค้า', $drdRow->fullName);
        $this->assertSame(1, (int) $drdRow->isActive);

        // Duplicate username rejected
        $this->withSession($session)
            ->from('/backend/staff/create')
            ->post('/backend/staff', [
                'username' => 'WICHAI.STORE',
                'password' => 'AnotherPass99!',
                'password_confirmation' => 'AnotherPass99!',
                'firstname' => 'ซ้ำ',
                'position' => 'ช่างเทคนิค',
                'backend_role' => BackendRole::STAFF,
                'status' => '1',
            ])
            ->assertRedirect('/backend/staff/create')
            ->assertSessionHasErrors(['username']);

        // Update user to PROGRAMMER + custom position
        $this->withSession($session)->post('/backend/staff/' . $created->id, [
            'username' => 'wichai.dev',
            'prefix' => 'นาย',
            'firstname' => 'วิชัย',
            'surname' => 'พัฒนา',
            'position' => '__custom__',
            'position_custom' => 'หัวหน้าพัฒนาระบบอัตโนมัติ',
            'department_name' => 'IT & Automation',
            'email' => 'wichai.dev@duckriders.test',
            'phone' => '0820001111',
            'backend_role' => BackendRole::PROGRAMMER,
            'status' => '1',
        ])->assertRedirect('/backend/staff');

        $created->refresh();
        $this->assertSame('wichai.dev', $created->username);
        $this->assertSame(8, (int) $created->user_type);
        $this->assertSame(BackendRole::PROGRAMMER, $created->backend_role);
        $this->assertSame('หัวหน้าพัฒนาระบบอัตโนมัติ', $created->position);

        $drdUpdated = DB::table('drd_users')->where('email', 'wichai.dev@duckriders.test')->first();
        $this->assertNotNull($drdUpdated);
        $this->assertSame(BackendRole::PROGRAMMER, $drdUpdated->role);

        // Reset password
        $this->withSession($session)->post('/backend/staff/' . $created->id . '/password', [
            'password' => 'ResetNewPass88!',
            'password_confirmation' => 'ResetNewPass88!',
        ])->assertRedirect('/backend/staff/' . $created->id . '/edit');
        $created->refresh();
        $this->assertTrue(Hash::check('ResetNewPass88!', $created->password));

        // Toggle status to inactive -> blocks login & syncs drd_users.isActive = 0
        $this->withSession($session)->post('/backend/staff/' . $created->id . '/toggle-status')
            ->assertRedirect('/backend/staff');
        $created->refresh();
        $this->assertSame(0, (int) $created->status);
        $this->assertSame(0, (int) DB::table('drd_users')->where('email', 'wichai.dev@duckriders.test')->value('isActive'));

        // Self-deactivation blocked
        $this->withSession($session)
            ->from('/backend/staff')
            ->post('/backend/staff/' . $admin->id . '/toggle-status')
            ->assertSessionHasErrors(['status']);

        // Staff index renders properly
        $this->withSession($session)->get('/backend/staff')
            ->assertStatus(200)
            ->assertSee('wichai.dev')
            ->assertSee('superadmin');

        // Updated manual & sandbox guide render new /backend/staff & 6-role simulator content
        $this->withSession($session)->get('/backend/manual')
            ->assertStatus(200)
            ->assertSee('/backend/staff')
            ->assertSee('Username หรือ Email')
            ->assertSee('403 Forbidden');

        $this->withSession($session)->get('/backend/sandbox-guide')
            ->assertStatus(200)
            ->assertSee('ผู้ใช้งาน สิทธิ์ & Audit Logs', false)
            ->assertSee('openCreateStaffModal')
            ->assertSee('PROGRAMMER')
            ->assertSee('TEAM_LEADER');
    }

    /** ทดสอบการจำกัดสิทธิ์ตามบทบาท (STAFF, STORE, PROJECT_MANAGER) ทั้งการซ่อนเมนู Sidebar และการคืน 403 */
    public function test_role_based_access_enforced_across_backend_routes_and_sidebar(): void
    {
        $tech = $this->createStaffUser(BackendRole::STAFF, ['username' => 'tech01']);
        $techSession = $this->sessionFor($tech);

        // STAFF allowed pages
        $dashRes = $this->withSession($techSession)->get('/backend/dashboard');
        $dashRes->assertStatus(200)
            ->assertSee('งานที่รับผิดชอบ')
            ->assertDontSee('<span>ผู้ใช้งานหลังบ้าน</span>', false)
            ->assertDontSee('href="/backend/member"', false)
            ->assertDontSee('href="/backend/listproduct"', false);

        $this->withSession($techSession)->get('/backend/staff_profile')
            ->assertStatus(200)
            ->assertDontSee('href="/backend/staff"', false)
            ->assertDontSee('href="/backend/audit-logs"', false)
            ->assertDontSee('href="/backend/list_article"', false);
        $this->withSession($techSession)->get('/backend/manual')->assertStatus(200);
        $this->withSession($techSession)->get('/backend/sandbox-guide')->assertStatus(200);

        // STAFF blocked pages return 403
        $this->withSession($techSession)->get('/backend/staff')->assertStatus(403);
        $this->withSession($techSession)->get('/backend/audit-logs')->assertStatus(403);
        $this->withSession($techSession)->get('/backend/member')->assertStatus(403);
        $this->withSession($techSession)->get('/backend/listproduct')->assertStatus(403);
        $this->withSession($techSession)->get('/backend/list_purchaseorder')->assertStatus(403);
        $this->withSession($techSession)->get('/backend/list_article')->assertStatus(403);
        $this->withSession($techSession)->get('/backend/ai-assistant')->assertStatus(403);
        $this->withSession($techSession)->getJson('/backend/staff')->assertStatus(403);

        // STORE permissions
        $store = $this->createStaffUser(BackendRole::STORE, ['username' => 'store01']);
        $storeSession = $this->sessionFor($store);
        $this->withSession($storeSession)->get('/backend/listproduct')->assertStatus(200);
        $this->withSession($storeSession)->get('/backend/list_purchaseorder')->assertStatus(200);
        $this->withSession($storeSession)->get('/backend/game-gifts')->assertStatus(200);
        $this->withSession($storeSession)->get('/backend/staff')->assertStatus(403);
        $this->withSession($storeSession)->get('/backend/audit-logs')->assertStatus(403);
        $this->withSession($storeSession)->get('/backend/member')->assertStatus(403);
        $this->withSession($storeSession)->get('/backend/list_article')->assertStatus(403);

        // PROJECT_MANAGER permissions
        $pm = $this->createStaffUser(BackendRole::PROJECT_MANAGER, ['username' => 'pm01']);
        $pmSession = $this->sessionFor($pm);
        $this->withSession($pmSession)->get('/backend/list_quotation')->assertStatus(200);
        $this->withSession($pmSession)->get('/backend/listproduct')->assertStatus(200);
        $this->withSession($pmSession)->get('/backend/ai-assistant')->assertStatus(200);
        $this->withSession($pmSession)->get('/backend/staff')->assertStatus(403);
        $this->withSession($pmSession)->get('/backend/audit-logs')->assertStatus(403);
        $this->withSession($pmSession)->get('/backend/member')->assertStatus(403);
    }

    /** ทดสอบพนักงานแก้โปรไฟล์ตัวเองได้แต่แอบเปลี่ยน backend_role เป็น ADMIN ไม่ได้ และ CheckMaster ต้องเด้งออกทันทีเมื่อถูกปิดบัญชี */
    public function test_staff_can_update_own_profile_without_escalating_role_and_checkmaster_revokes_disabled_session(): void
    {
        $this->ensureDrdUsersTable();

        $staff = $this->createStaffUser(BackendRole::STAFF, [
            'username' => 'worker01',
            'email' => 'worker01@duckriders.test',
        ]);
        $session = $this->sessionFor($staff);

        // Attempt to tamper backend_role to ADMIN while updating own profile
        $this->withSession($session)->post('/backend/staff_profile/update', [
            'username' => 'worker01_updated',
            'prefix' => 'นาย',
            'firstname' => 'เอกพล',
            'surname' => 'ช่างเก่ง',
            'position' => 'วิศวกรเครื่องกล',
            'department_name' => 'ประกอบ',
            'email' => 'worker01@duckriders.test',
            'phone' => '0891112233',
            'backend_role' => BackendRole::ADMIN,
        ])->assertRedirect('/backend/staff_profile');

        $staff->refresh();
        $this->assertSame('worker01_updated', $staff->username);
        $this->assertSame('เอกพล', $staff->firstname);
        $this->assertSame('วิศวกรเครื่องกล', $staff->position);
        $this->assertSame(BackendRole::STAFF, $staff->backend_role);

        // Disable user mid-session -> CheckMaster redirects to /backend-login
        $staff->status = 0;
        $staff->save();
        $this->withSession($this->sessionFor($staff))
            ->get('/backend/dashboard')
            ->assertRedirect('/backend-login');
    }

    /** ทดสอบว่า DRD API (saveUser และ deactivateUser) ซิงก์ข้อมูลและการปิดใช้งานกลับมาที่ตาราง users ของ Laravel */
    public function test_drd_api_save_user_and_deactivate_sync_with_laravel_users(): void
    {
        $this->ensureDrdUsersTable();

        $admin = $this->createStaffUser(BackendRole::ADMIN, [
            'username' => 'drd_master',
            'email' => 'drd_master@duckriders.test',
        ]);
        DB::table('drd_users')->insert([
            'id' => '00000000-0000-4000-8000-000000000010',
            'email' => 'drd_master@duckriders.test',
            'fullName' => 'DRD Master',
            'role' => 'ADMIN',
            'isActive' => 1,
            'position' => 'ผู้บริหาร / ผู้ดูแลระบบ',
        ]);

        $session = $this->sessionFor($admin);

        $saveRes = $this->withSession($session)->postJson('/backend/api?action=saveUser', [
            'fullName' => 'นพดล ประกอบ',
            'username' => 'noppadol.pm',
            'position' => 'ผู้จัดการโครงการ',
            'role' => 'PROJECT_MANAGER',
            'departmentName' => 'Engineering',
            'email' => 'noppadol@duckriders.test',
            'password' => 'DrdPm2026!',
        ]);
        $saveRes->assertStatus(200)
            ->assertJsonFragment(['username' => 'noppadol.pm', 'role' => 'PROJECT_MANAGER']);

        $created = users::where('email', 'noppadol@duckriders.test')->first();
        $this->assertNotNull($created);
        $this->assertSame('noppadol.pm', $created->username);
        $this->assertSame(BackendRole::PROJECT_MANAGER, $created->backend_role);
        $this->assertSame(4, (int) $created->user_type);

        $drdId = $saveRes->json('id');
        $this->withSession($session)->postJson('/backend/api?action=deactivateUser', [
            'userId' => $drdId,
        ])->assertStatus(200);

        $created->refresh();
        $this->assertSame(0, (int) $created->status);
    }
}
