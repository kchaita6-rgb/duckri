<?php

namespace Tests\Feature;

use App\Models\users;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class BackendIITest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->ensureUsersColumns();
    }

    protected function ensureUsersColumns(): void
    {
        if (!Schema::hasColumn('users', 'backend_role')) {
            Schema::table('users', function ($table) {
                $table->string('backend_role', 50)->nullable();
            });
        }
        if (!Schema::hasColumn('users', 'position')) {
            Schema::table('users', function ($table) {
                $table->string('position', 150)->nullable();
            });
        }
        if (!Schema::hasColumn('users', 'username')) {
            Schema::table('users', function ($table) {
                $table->string('username', 100)->nullable();
            });
        }
        if (!Schema::hasColumn('users', 'user_type')) {
            Schema::table('users', function ($table) {
                $table->integer('user_type')->default(1);
            });
        }
        if (!Schema::hasColumn('users', 'status')) {
            Schema::table('users', function ($table) {
                $table->integer('status')->default(1);
            });
        }
    }

    protected function makeBackendUser(string $email, string $username, string $password, int $userType = 4, ?string $role = 'ADMIN'): users
    {
        $id = DB::table('users')->insertGetId([
            'username' => $username,
            'email' => $email,
            'password' => Hash::make($password),
            'user_type' => $userType,
            'status' => 1,
            'backend_role' => $role,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return users::findOrFail($id);
    }

    public function test_guest_is_redirected_to_backend_ii_login(): void
    {
        $this->get('/backend_II')->assertRedirect('/backend_II/login');
        $this->get('/backend_II/')->assertRedirect('/backend_II/login');
        $this->get('/backendII')->assertRedirect('/backend_II/login');
        $this->get('/backend_II/dashboard')->assertRedirect('/backend_II/login');
        $this->get('/backend_II/login')->assertStatus(200)->assertSee('DRD Backend II');
    }

    public function test_authenticated_user_hitting_entry_redirects_to_dashboard(): void
    {
        $admin = $this->makeBackendUser('admin@duckriders.local', 'drd_admin', 'DrdTest@2026', 8, 'ADMIN');

        $this->withSession([
            'backend_logined' => true,
            'backend_user_id' => $admin->id,
            'backend_user_type' => 8,
            'backend_role' => 'ADMIN',
            'backend_email' => $admin->email,
        ]);

        $this->get('/backend_II')->assertRedirect('/backend_II/dashboard');
        $this->get('/backend_II/')->assertRedirect('/backend_II/dashboard');
        $this->get('/backendII')->assertRedirect('/backend_II/dashboard');
    }

    public function test_login_with_email_and_wrong_password(): void
    {
        $this->makeBackendUser('admin@duckriders.local', 'drd_admin', 'DrdTest@2026', 8, 'ADMIN');

        $bad = $this->postJson('/backend_II/login', [
            'login' => 'admin@duckriders.local',
            'password' => 'wrong-pass',
        ]);
        $bad->assertStatus(401)->assertJson(['ok' => false]);

        $ok = $this->postJson('/backend_II/login', [
            'login' => 'ADMIN@DUCKRIDERS.LOCAL',
            'password' => 'DrdTest@2026',
        ]);
        $ok->assertStatus(200)->assertJson([
            'ok' => true,
            'redirect' => '/backend_II/dashboard',
        ]);

        $this->get('/backend_II/dashboard')
            ->assertStatus(200)
            ->assertSee('เป้าหมายส่งมอบ')
            ->assertSee('ต้องติดตามด่วน');
    }

    public function test_staff_cannot_view_budget_or_save_target(): void
    {
        $staff = $this->makeBackendUser('staff@duckriders.local', 'staff_u', 'Pass@1234', 4, 'STAFF');

        $this->withSession([
            'backend_logined' => true,
            'backend_user_id' => $staff->id,
            'backend_user_type' => 4,
            'backend_role' => 'STAFF',
            'backend_email' => $staff->email,
        ]);

        $this->get('/backend_II/dashboard')
            ->assertStatus(200)
            ->assertDontSee('id="targetGaugeCard"', false);

        $this->postJson('/backend_II/target', [
            'mode' => 'custom',
            'targetValue' => 50000000,
        ])->assertStatus(403);
    }

    public function test_store_role_can_adjust_target_and_edit_inline(): void
    {
        $store = $this->makeBackendUser('store@duckriders.local', 'store_u', 'Pass@1234', 4, 'STORE');

        $this->withSession([
            'backend_logined' => true,
            'backend_user_id' => $store->id,
            'backend_user_type' => 4,
            'backend_role' => 'STORE',
            'backend_email' => $store->email,
        ]);

        $this->get('/backend_II/dashboard')
            ->assertStatus(200)
            ->assertSee('id="targetGaugeCard"', false);

        $this->postJson('/backend_II/target', [
            'mode' => 'custom',
            'targetValue' => 50000000,
        ])->assertStatus(200)->assertJson([
            'ok' => true,
            'mode' => 'custom',
            'targetValue' => 50000000,
        ]);

        $this->postJson('/backend_II/target', [
            'mode' => 'auto',
        ])->assertStatus(200)->assertJson([
            'ok' => true,
            'mode' => 'auto',
            'targetValue' => null,
        ]);
    }
}
