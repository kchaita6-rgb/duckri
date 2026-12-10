<?php

namespace Tests\Feature\NewBackend;

use App\Models\AuditLog;
use App\Models\InventoryStock;
use App\Models\MachineSchedule;
use App\Models\ProductionQueue;
use App\Models\product;
use App\Models\users;
use App\Services\NewBackend\AuditLogger;
use App\Services\NewBackend\UploadHardeningService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class FoundationAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        $testUploadDir = public_path('backend/img/_test_m1');
        if (File::isDirectory($testUploadDir)) {
            File::deleteDirectory($testUploadDir);
        }

        parent::tearDown();
    }

    protected function createUser(array $overrides = []): users
    {
        $defaults = [
            'name' => '',
            'username' => 'staff_user',
            'email' => 'staff_' . uniqid() . '@duckriders.test',
            'password' => Hash::make('SecretPass123!'),
            'prefix' => 'คุณ',
            'firstname' => 'สมชาย',
            'surname' => 'ใจดี',
            'phone' => '0812345678',
            'level' => 1,
            'user_type' => 4,
            'status' => 1,
            'email_verify' => 1,
        ];

        return users::create(array_merge($defaults, $overrides));
    }

    protected function actingAsStaff(users $user): self
    {
        return $this->withSession([
            'backend_user_id' => $user->id,
            'backend_username' => $user->username,
            'backend_user_type' => (int) $user->user_type,
            'backend_email' => $user->email,
            'backend_logined' => true,
        ]);
    }

    public function test_login_succeeds_for_role_4_and_role_8_regenerates_session_and_audits()
    {
        $master = $this->createUser([
            'username' => 'master_admin',
            'email' => 'master@duckriders.test',
            'user_type' => 4,
        ]);
        $programmer = $this->createUser([
            'username' => 'prog_admin',
            'email' => 'prog@duckriders.test',
            'user_type' => 8,
        ]);

        // Role 4 web login
        $this->get('/new-backend-login')->assertStatus(200);
        $oldSessionId = session()->getId();

        $res4 = $this->post('/new-backend-login', [
            'email' => $master->email,
            'password' => 'SecretPass123!',
        ]);
        $res4->assertRedirect('/new-backend/dashboard');
        $this->assertNotSame($oldSessionId, session()->getId());
        $this->assertSame($master->id, session('backend_user_id'));
        $this->assertSame('master_admin', session('backend_username'));
        $this->assertSame(4, session('backend_user_type'));
        $this->assertSame($master->email, session('backend_email'));
        $this->assertTrue(session('backend_logined'));

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $master->id,
            'user_type' => 4,
            'action' => 'backend_login_success',
        ]);

        // Logout
        $this->post('/new-backend-logout')->assertRedirect('/new-backend-login');
        $this->assertNull(session('backend_user_id'));
        $this->assertNull(session('backend_logined'));
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $master->id,
            'action' => 'backend_logout',
        ]);

        // Role 8 JSON login
        $res8 = $this->postJson('/new-backend-login', [
            'email' => $programmer->email,
            'password' => 'SecretPass123!',
        ]);
        $res8->assertStatus(200)->assertJson([
            'ok' => true,
            'redirect' => '/new-backend/dashboard',
        ]);
        $this->assertSame(8, session('backend_user_type'));
    }

    public function test_legacy_sha256_password_auto_rehashes_to_bcrypt_on_login()
    {
        $legacyUser = $this->createUser([
            'email' => 'legacy@duckriders.test',
            'password' => hash('sha256', 'LegacyPass99!'),
            'user_type' => 4,
        ]);

        $this->post('/new-backend-login', [
            'email' => $legacyUser->email,
            'password' => 'LegacyPass99!',
        ])->assertRedirect('/new-backend/dashboard');

        $legacyUser->refresh();
        $this->assertNotSame(hash('sha256', 'LegacyPass99!'), $legacyUser->password);
        $this->assertTrue(Hash::check('LegacyPass99!', $legacyUser->password));
    }

    public function test_invalid_credentials_customer_and_inactive_staff_are_denied_and_audited()
    {
        $staff = $this->createUser([
            'email' => 'staff@duckriders.test',
            'user_type' => 4,
            'status' => 1,
        ]);
        $customer = $this->createUser([
            'email' => 'customer@duckriders.test',
            'user_type' => 1,
            'status' => 1,
        ]);
        $inactive = $this->createUser([
            'email' => 'inactive@duckriders.test',
            'user_type' => 4,
            'status' => 0,
        ]);

        // Wrong password
        $this->postJson('/new-backend-login', [
            'email' => $staff->email,
            'password' => 'WrongPassword!',
        ])->assertStatus(401)->assertJson(['ok' => false]);

        $failedLog = AuditLog::where('action', 'backend_login_failed')->latest('id')->first();
        $this->assertNotNull($failedLog);
        $this->assertSame('[REDACTED]', $failedLog->details['email']);

        // Customer login rejected
        $this->post('/new-backend-login', [
            'email' => $customer->email,
            'password' => 'SecretPass123!',
        ])->assertRedirect('/new-backend-login');
        $this->assertNull(session('backend_logined'));

        // Inactive admin rejected
        $this->post('/new-backend-login', [
            'email' => $inactive->email,
            'password' => 'SecretPass123!',
        ])->assertRedirect('/new-backend-login');
        $this->assertNull(session('backend_logined'));

        // Unauthenticated and customer session access to protected routes
        $this->get('/new-backend/dashboard')->assertRedirect('/new-backend-login');
        $this->getJson('/new-backend/dashboard')->assertStatus(401);

        $this->actingAsStaff($customer)
            ->get('/new-backend/dashboard')
            ->assertRedirect('/new-backend-login');
        $this->actingAsStaff($customer)
            ->getJson('/new-backend/dashboard')
            ->assertStatus(403);
    }

    public function test_logout_get_does_not_logout_and_csrf_has_no_exceptions()
    {
        $staff = $this->createUser(['user_type' => 4]);

        // GET /new-backend-logout redirects to dashboard without clearing session
        $this->actingAsStaff($staff)
            ->get('/new-backend-logout')
            ->assertRedirect('/new-backend/dashboard');
        $this->assertTrue(session('backend_logined'));

        // Verify POST route exists for logout
        $logoutRoute = Route::getRoutes()->getByName('new-backend.logout');
        $this->assertNotNull($logoutRoute);
        $this->assertContains('POST', $logoutRoute->methods());
        $this->assertNotContains('GET', $logoutRoute->methods());

        // Verify POST /new-backend-logout logs out and regenerates CSRF token
        $oldToken = session()->token();
        $this->actingAsStaff($staff)
            ->post('/new-backend-logout')
            ->assertRedirect('/new-backend-login');
        $this->assertNull(session('backend_logined'));
        $this->assertNotSame($oldToken, session()->token());
    }

    public function test_role_separation_allows_role_4_operational_routes_and_blocks_role_8_routes()
    {
        $role4 = $this->createUser(['user_type' => 4, 'username' => 'ops_master']);
        $role8 = $this->createUser(['user_type' => 8, 'username' => 'sys_prog']);

        $sharedRoutes = [
            '/new-backend/dashboard',
            '/new-backend/production',
            '/new-backend/orders',
            '/new-backend/members',
            '/new-backend/products',
            '/new-backend/settings',
            '/new-backend/staff-profile',
        ];

        foreach ($sharedRoutes as $uri) {
            $this->actingAsStaff($role4)->get($uri)->assertStatus(200);
        }

        $role8Routes = [
            '/new-backend/settings/links',
            '/new-backend/settings/mail',
            '/new-backend/audit-logs',
        ];

        foreach ($role8Routes as $uri) {
            $this->actingAsStaff($role4)->get($uri)->assertStatus(403);
            $this->actingAsStaff($role4)->getJson($uri)->assertStatus(403);
        }

        $this->assertGreaterThanOrEqual(
            3,
            AuditLog::where('action', 'unauthorized_role_access')->where('user_id', $role4->id)->count()
        );

        foreach (array_merge($sharedRoutes, $role8Routes) as $uri) {
            $this->actingAsStaff($role8)->get($uri)->assertStatus(200);
        }
    }

    public function test_staff_profile_update_password_validation_and_idor_protection()
    {
        $staff = $this->createUser([
            'username' => 'staff_one',
            'user_type' => 4,
            'password' => Hash::make('OldPassword1!'),
        ]);
        $otherStaff = $this->createUser([
            'username' => 'staff_two',
            'user_type' => 8,
        ]);

        // View profile
        $this->actingAsStaff($staff)
            ->get('/new-backend/staff-profile')
            ->assertStatus(200)
            ->assertSee('Role 4');

        // Strict HTTP method check (GET/POST to password endpoint should not succeed)
        $this->actingAsStaff($staff)
            ->post('/new-backend/staff-profile/password', [])
            ->assertStatus(405);

        // Update profile
        $this->actingAsStaff($staff)
            ->put('/new-backend/staff-profile', [
                'username' => 'staff_updated',
                'prefix' => 'นาย',
                'firstname' => 'สมปอง',
                'surname' => 'ทดสอบ',
                'phone' => '0899999999',
                'user_type' => 8, // must be ignored (no privilege escalation)
            ])
            ->assertRedirect('/new-backend/staff-profile');

        $staff->refresh();
        $this->assertSame('staff_updated', $staff->username);
        $this->assertSame(4, (int) $staff->user_type);
        $this->assertSame('staff_updated', session('backend_username'));

        // IDOR attempt on updateProfile
        $this->actingAsStaff($staff)
            ->put('/new-backend/staff-profile', [
                'id' => $otherStaff->id,
                'username' => 'hacked',
            ])
            ->assertStatus(403);

        // Wrong current_password rejected
        $this->actingAsStaff($staff)
            ->from('/new-backend/staff-profile')
            ->put('/new-backend/staff-profile/password', [
                'current_password' => 'WrongCurrent1!',
                'password' => 'NewPassword2!',
                'password_confirmation' => 'NewPassword2!',
            ])
            ->assertSessionHasErrors('current_password');

        // Mismatched confirmation rejected
        $this->actingAsStaff($staff)
            ->from('/new-backend/staff-profile')
            ->put('/new-backend/staff-profile/password', [
                'current_password' => 'OldPassword1!',
                'password' => 'NewPassword2!',
                'password_confirmation' => 'Mismatch999!',
            ])
            ->assertSessionHasErrors('password');

        // IDOR attempt on updatePassword
        $this->actingAsStaff($staff)
            ->put('/new-backend/staff-profile/password', [
                'id' => $otherStaff->id,
                'current_password' => 'OldPassword1!',
                'password' => 'NewPassword2!',
                'password_confirmation' => 'NewPassword2!',
            ])
            ->assertStatus(403);

        // Valid password update
        $this->actingAsStaff($staff)
            ->put('/new-backend/staff-profile/password', [
                'current_password' => 'OldPassword1!',
                'password' => 'NewPassword2!',
                'password_confirmation' => 'NewPassword2!',
            ])
            ->assertRedirect('/new-backend/staff-profile');

        $staff->refresh();
        $this->assertTrue(Hash::check('NewPassword2!', $staff->password));
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $staff->id,
            'action' => 'staff_password_updated',
        ]);
    }

    public function test_audit_logger_redacts_sensitive_fields_recursively()
    {
        $staff = $this->createUser(['user_type' => 8]);
        $this->actingAsStaff($staff);

        $log = AuditLogger::log('sensitive_action', 'users', 99, [
            'password' => 'secret123',
            'current_password' => 'old123',
            'email' => 'person@example.com',
            'phone' => '0812345678',
            'address' => '123 Bangkok',
            'address1' => 'Line 1',
            'token' => 'tok_abc',
            'body' => 'Private mail body',
            'nested' => [
                'shipping_address' => '999 Street',
                'shippingAddress' => '888 CamelCase Ave',
                'billingAddress' => '777 Billing Rd',
                'safe_note' => 'kept',
            ],
            'safe_flag' => true,
        ]);

        $fresh = AuditLog::findOrFail($log->id);
        $this->assertSame('[REDACTED]', $fresh->details['password']);
        $this->assertSame('[REDACTED]', $fresh->details['current_password']);
        $this->assertSame('[REDACTED]', $fresh->details['email']);
        $this->assertSame('[REDACTED]', $fresh->details['phone']);
        $this->assertSame('[REDACTED]', $fresh->details['address']);
        $this->assertSame('[REDACTED]', $fresh->details['address1']);
        $this->assertSame('[REDACTED]', $fresh->details['token']);
        $this->assertSame('[REDACTED]', $fresh->details['body']);
        $this->assertSame('[REDACTED]', $fresh->details['nested']['shipping_address']);
        $this->assertSame('[REDACTED]', $fresh->details['nested']['shippingAddress']);
        $this->assertSame('[REDACTED]', $fresh->details['nested']['billingAddress']);
        $this->assertSame('kept', $fresh->details['nested']['safe_note']);
        $this->assertTrue($fresh->details['safe_flag']);
    }

    public function test_upload_hardening_service_accepts_valid_files_rejects_malicious_and_blocks_traversal()
    {
        $service = new UploadHardeningService();

        // Valid fake JPEG image
        $jpg = UploadedFile::fake()->image('product.jpg', 80, 80);
        $storedName = $service->storeUploadedFile($jpg, 'backend/img/_test_m1');
        $this->assertRegExp('/^[0-9a-f\-]{36}\.jpg$/', $storedName);
        $this->assertFileExists(public_path('backend/img/_test_m1/' . $storedName));

        // Valid fake PDF spec
        $pdf = UploadedFile::fake()->create('spec.pdf', 100, 'application/pdf');
        $storedPdf = $service->storeUploadedFile($pdf, 'backend/img/_test_m1', ['jpg', 'jpeg', 'png', 'webp', 'pdf']);
        $this->assertRegExp('/^[0-9a-f\-]{36}\.pdf$/', $storedPdf);
        $this->assertFileExists(public_path('backend/img/_test_m1/' . $storedPdf));

        // Delete valid file inside backend/img
        $this->assertTrue($service->deletePublicFile('backend/img/_test_m1/' . $storedName));
        $this->assertFileNotExists(public_path('backend/img/_test_m1/' . $storedName));

        // Block path traversal & paths outside backend/img
        $this->assertFalse($service->deletePublicFile('../../.env'));
        $this->assertFalse($service->deletePublicFile('backend/img/../../.env'));

        // Reject PHP payload disguised as .jpg
        $phpPayload = UploadedFile::fake()->createWithContent('shell.jpg', '<?php system($_GET["c"]); ?>');
        try {
            $service->storeUploadedFile($phpPayload, 'backend/img/_test_m1');
            $this->fail('Expected ValidationException for PHP payload.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('file', $e->errors());
        }

        // Reject SVG upload
        $svg = UploadedFile::fake()->createWithContent('xss.svg', '<svg onload="alert(1)"></svg>');
        try {
            $service->storeUploadedFile($svg, 'backend/img/_test_m1');
            $this->fail('Expected ValidationException for SVG upload.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('file', $e->errors());
        }

        // Reject oversized upload (> 5120 KB)
        $oversize = UploadedFile::fake()->create('huge.pdf', 6000, 'application/pdf');
        try {
            $service->storeUploadedFile($oversize, 'backend/img/_test_m1', ['pdf'], 5120);
            $this->fail('Expected ValidationException for oversized upload.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('file', $e->errors());
        }

        // Reject dangerous double-extension filename even with valid JPEG bytes
        $realJpg = UploadedFile::fake()->image('valid.jpg', 10, 10);
        $validJpegBytes = file_get_contents($realJpg->getRealPath());
        $doubleExt = UploadedFile::fake()->createWithContent('shell.php.jpg', $validJpegBytes);
        try {
            $service->storeUploadedFile($doubleExt, 'backend/img/_test_m1');
            $this->fail('Expected ValidationException for double-extension shell.php.jpg.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('file', $e->errors());
        }

        // Reject polyglot valid PNG with <?php appended after byte 512
        $realPng = UploadedFile::fake()->image('valid.png', 10, 10);
        $validPngBytes = file_get_contents($realPng->getRealPath());
        $polyglotPng = UploadedFile::fake()->createWithContent(
            'polyglot.png',
            $validPngBytes . str_repeat("\0", 600) . '<?php echo 1; ?>'
        );
        try {
            $service->storeUploadedFile($polyglotPng, 'backend/img/_test_m1');
            $this->fail('Expected ValidationException for polyglot PNG with trailing PHP payload.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('file', $e->errors());
        }
    }

    public function test_dashboard_does_not_auto_seed_and_orders_queues_by_priority_while_seeder_is_idempotent()
    {
        $staff = $this->createUser(['user_type' => 4]);

        // Dashboard GET on empty DB must NOT auto-seed
        $this->actingAsStaff($staff)
            ->get('/new-backend/dashboard')
            ->assertStatus(200);

        $this->assertSame(0, ProductionQueue::count());
        $this->assertSame(0, InventoryStock::count());
        $this->assertSame(0, MachineSchedule::count());

        // Seeder creates expected rows and is idempotent
        $this->seed(\OperationalSeeder::class);
        $this->assertSame(4, ProductionQueue::count());
        $this->assertSame(1, InventoryStock::count());
        $this->assertSame(4, MachineSchedule::count());

        $this->seed(\OperationalSeeder::class);
        $this->assertSame(4, ProductionQueue::count());
        $this->assertSame(1, InventoryStock::count());
        $this->assertSame(4, MachineSchedule::count());

        // Dashboard renders with priority ordering (urgent -> high -> normal)
        $response = $this->actingAsStaff($staff)->get('/new-backend/dashboard');
        $response->assertStatus(200);
        $queues = $response->viewData('queues');
        $this->assertSame(['urgent', 'high', 'normal', 'normal'], $queues->pluck('priority')->all());
    }

    public function test_production_crud_endpoints_preserve_behavior_and_record_audit_logs()
    {
        $staff = $this->createUser(['user_type' => 4]);
        $prod = product::create([
            'name' => 'Air Pump Test',
            'amount_units' => 10,
            'status' => 1,
        ]);

        $this->actingAsStaff($staff)->get('/new-backend/production')->assertStatus(200);

        // Queue CRUD
        $qRes = $this->actingAsStaff($staff)->postJson('/new-backend/queue/save', [
            'title' => 'Build Diffuser Batch',
            'qty' => 20,
            'status' => 'queued',
            'priority' => 'high',
        ])->assertStatus(200)->assertJson(['ok' => true]);
        $queueId = $qRes->json('queue.id');

        $this->actingAsStaff($staff)->postJson('/new-backend/queue/' . $queueId . '/status', [
            'status' => 'completed',
        ])->assertStatus(200)->assertJsonPath('queue.completed_qty', 20);

        $this->actingAsStaff($staff)->deleteJson('/new-backend/queue/' . $queueId)
            ->assertStatus(200)->assertJson(['ok' => true]);
        $this->assertDatabaseMissing('production_queues', ['id' => $queueId]);

        // Stock CRUD + product amount_units sync
        $stock = InventoryStock::create([
            'product_id' => $prod->id,
            'sku' => 'DR-9999',
            'item_name' => 'Air Pump Test',
            'current_qty' => 10,
            'min_qty' => 5,
            'unit' => 'ชิ้น',
            'location' => 'A1',
        ]);

        $this->actingAsStaff($staff)->postJson('/new-backend/stock/' . $stock->id . '/adjust', [
            'delta' => 5,
        ])->assertStatus(200)->assertJsonPath('stock.current_qty', 15);
        $this->assertSame(15, (int) $prod->fresh()->amount_units);

        // Machine schedule CRUD
        $mRes = $this->actingAsStaff($staff)->postJson('/new-backend/machine/save', [
            'machine_code' => 'MC-99',
            'machine_name' => 'CNC Test',
            'task_title' => 'Test Job',
            'task_type' => 'production',
            'status' => 'scheduled',
        ])->assertStatus(200)->assertJson(['ok' => true]);
        $machineId = $mRes->json('schedule.id');

        $this->actingAsStaff($staff)->postJson('/new-backend/machine/' . $machineId . '/status', [
            'status' => 'maintenance',
        ])->assertStatus(200)->assertJsonPath('schedule.utilization_pct', 0);

        $this->actingAsStaff($staff)->deleteJson('/new-backend/machine/' . $machineId)
            ->assertStatus(200)->assertJson(['ok' => true]);
        $this->assertDatabaseMissing('machine_schedules', ['id' => $machineId]);
    }

    public function test_check_new_master_clears_all_backend_session_keys_for_invalid_user_types_and_logout_get_does_not_redirect_to_dashboard()
    {
        $customer = $this->createUser(['user_type' => 1, 'username' => 'cust_user']);
        $unknownRole = $this->createUser(['user_type' => 99, 'username' => 'unknown_role_user']);

        foreach ([$customer, $unknownRole] as $user) {
            // Web request rejected and all 5 backend_* session keys cleared
            $this->actingAsStaff($user)
                ->get('/new-backend/dashboard')
                ->assertRedirect('/new-backend-login');

            $this->assertNull(session('backend_logined'));
            $this->assertNull(session('backend_user_id'));
            $this->assertNull(session('backend_user_type'));
            $this->assertNull(session('backend_username'));
            $this->assertNull(session('backend_email'));

            // Subsequent GET /new-backend-logout must NOT redirect to /new-backend/dashboard
            $this->get('/new-backend-logout')
                ->assertRedirect('/new-backend-login');

            // JSON request returns 403 and clears all 5 backend_* session keys
            $this->actingAsStaff($user)
                ->getJson('/new-backend/dashboard')
                ->assertStatus(403)
                ->assertJson([
                    'ok' => false,
                    'message' => 'Forbidden.',
                ]);

            $this->assertNull(session('backend_logined'));
            $this->assertNull(session('backend_user_id'));
            $this->assertNull(session('backend_user_type'));
            $this->assertNull(session('backend_username'));
            $this->assertNull(session('backend_email'));
        }
    }

    public function test_login_rate_limit_returns_429_after_five_failed_attempts()
    {
        $staff = $this->createUser([
            'email' => 'throttle@duckriders.test',
            'user_type' => 4,
            'status' => 1,
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->withServerVariables(['REMOTE_ADDR' => '10.99.88.77'])
                ->postJson('/new-backend-login', [
                    'email' => $staff->email,
                    'password' => 'WrongPassword!',
                ])
                ->assertStatus(401);
        }

        $this->withServerVariables(['REMOTE_ADDR' => '10.99.88.77'])
            ->postJson('/new-backend-login', [
                'email' => $staff->email,
                'password' => 'WrongPassword!',
            ])
            ->assertStatus(429);
    }

    public function test_session_role_tampering_is_rejected_and_clears_session_on_protected_and_role8_routes()
    {
        $role4User = $this->createUser([
            'username' => 'tamper_target',
            'user_type' => 4,
            'status' => 1,
        ]);

        $tamperedSession = [
            'backend_user_id' => $role4User->id,
            'backend_username' => $role4User->username,
            'backend_user_type' => 8,
            'backend_email' => $role4User->email,
            'backend_logined' => true,
        ];

        // Protected route (web) rejects tampered session and clears all 5 backend_* keys
        $this->withSession($tamperedSession)
            ->get('/new-backend/dashboard')
            ->assertRedirect('/new-backend-login');
        $this->assertNull(session('backend_logined'));
        $this->assertNull(session('backend_user_id'));
        $this->assertNull(session('backend_user_type'));
        $this->assertNull(session('backend_username'));
        $this->assertNull(session('backend_email'));

        // Role-8 route (web) rejects tampered session and clears all 5 backend_* keys
        $this->withSession($tamperedSession)
            ->get('/new-backend/settings/links')
            ->assertRedirect('/new-backend-login');
        $this->assertNull(session('backend_logined'));
        $this->assertNull(session('backend_user_type'));

        // Role-8 routes (JSON) reject tampered session with 403 and clear session
        foreach (['/new-backend/settings/mail', '/new-backend/audit-logs'] as $role8Uri) {
            $this->withSession($tamperedSession)
                ->getJson($role8Uri)
                ->assertStatus(403)
                ->assertJson(['ok' => false]);
            $this->assertNull(session('backend_logined'));
            $this->assertNull(session('backend_user_id'));
            $this->assertNull(session('backend_user_type'));
        }

        // Direct CheckNewRole:8 invocation also rejects DB role 4 with tampered session role 8
        $this->withSession($tamperedSession);
        $middleware = new \App\Http\Middleware\CheckNewRole();
        $req = \Illuminate\Http\Request::create('/new-backend/settings/links', 'GET');
        $req->headers->set('Accept', 'application/json');
        $res = $middleware->handle($req, function () {
            $this->fail('CheckNewRole should not pass for tampered session role.');
        }, '8');
        $this->assertSame(403, $res->getStatusCode());
        $this->assertNull(session('backend_logined'));
        $this->assertNull(session('backend_user_type'));
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'unauthorized_role_access',
        ]);
    }
}
