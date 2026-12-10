<?php

namespace Tests\E2E\Foundation;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Tests\E2E\E2ETestCase;
use Tests\E2E\Fixtures\FoundationFixtures;

class Tier1FoundationTest extends E2ETestCase
{
    /* =========================================================================
     *  FEATURE #1: Controller Decomposition & Route Integrity (6 tests)
     * ========================================================================= */

    public function test_modular_new_backend_routes_resolve_for_authenticated_programmer(): void
    {
        $this->actingAsProgrammer();

        $this->get('/new-backend')->assertStatus(302)->assertRedirect('/new-backend/dashboard');

        $pages = [
            '/new-backend/dashboard',
            '/new-backend/production',
            '/new-backend/products',
            '/new-backend/orders',
            '/new-backend/members',
            '/new-backend/settings',
            $this->resolveRouteUrl(['new-backend.staff_profile', 'new-backend.staff-profile', 'staff_profile'], '/new-backend/staff-profile'),
            $this->resolveRouteUrl(['new-backend.audit_logs', 'new-backend.audit-logs'], '/new-backend/audit-logs'),
        ];

        foreach ($pages as $uri) {
            $this->get($uri)->assertStatus(200);
        }
    }

    public function test_named_routes_exist_for_core_new_backend_endpoints(): void
    {
        $expectedNamedRoutes = [
            'new-backend.login',
            'new-backend.logout',
            'new-backend.dashboard',
            'new-backend.production',
            'new-backend.products',
            'new-backend.orders',
            'new-backend.members',
            'new-backend.settings',
        ];

        foreach ($expectedNamedRoutes as $routeName) {
            $this->assertTrue(Route::has($routeName), "Expected named route '{$routeName}' to exist.");
            $this->assertNotEmpty(route($routeName, [], false));
        }
    }

    public function test_nav_badge_composer_renders_live_counts_and_admin_user_across_pages(): void
    {
        $programmer = $this->actingAsProgrammer([
            'username' => 'NavComposerAdmin',
            'email' => 'nav.composer@duckriders.test',
        ]);

        FoundationFixtures::seedOperationalData();

        $dashboard = $this->get('/new-backend/dashboard');
        $dashboard->assertStatus(200);
        $dashboard->assertSee('NavComposerAdmin');
        $dashboard->assertSee($programmer->email);
        $dashboard->assertViewHas('navBadges');
        $dashboard->assertViewHas('adminUser');

        $production = $this->get('/new-backend/production');
        $production->assertStatus(200);
        $production->assertSee('NavComposerAdmin');
        $production->assertViewHas('navBadges');
    }

    public function test_all_new_backend_routes_are_protected_by_web_csrf_and_auth_middleware(): void
    {
        $csrfMiddleware = $this->app->make(\App\Http\Middleware\VerifyCsrfToken::class);
        $reflection = new \ReflectionProperty($csrfMiddleware, 'except');
        $reflection->setAccessible(true);
        $exceptList = (array) $reflection->getValue($csrfMiddleware);

        foreach ($exceptList as $excluded) {
            $this->assertFalse(
                strpos($excluded, 'new-backend') !== false,
                "VerifyCsrfToken::\$except must not exclude new-backend route: {$excluded}"
            );
        }

        $protectedRoutes = 0;
        foreach (Route::getRoutes() as $route) {
            $uri = $route->uri();
            if (strpos($uri, 'new-backend/') === 0) {
                $middlewares = $route->gatherMiddleware();
                $hasAuthMiddleware = false;
                foreach ($middlewares as $mw) {
                    if (is_string($mw) && strpos($mw, 'CheckNewMaster') !== false) {
                        $hasAuthMiddleware = true;
                        break;
                    }
                }
                $this->assertTrue($hasAuthMiddleware, "Route '{$uri}' must be protected by CheckNewMaster middleware.");
                $protectedRoutes++;
            }
        }

        $this->assertGreaterThanOrEqual(10, $protectedRoutes);
    }

    public function test_no_new_backend_route_points_to_missing_controller_or_method(): void
    {
        $decomposedControllers = [];

        foreach (Route::getRoutes() as $route) {
            $uri = $route->uri();
            if (strpos($uri, 'new-backend') !== 0) {
                continue;
            }

            $action = $route->getAction('controller');
            if (!$action || strpos($action, '@') === false) {
                continue;
            }

            list($controllerClass, $method) = explode('@', $action, 2);
            $this->assertTrue(class_exists($controllerClass), "Controller class '{$controllerClass}' missing for '{$uri}'.");
            $this->assertTrue(method_exists($controllerClass, $method), "Method '{$controllerClass}@{$method}' missing for '{$uri}'.");

            if (strpos($controllerClass, 'App\\Http\\Controllers\\NewBackend\\') === 0) {
                $decomposedControllers[$controllerClass] = true;
            }
        }

        $this->assertNotEmpty($decomposedControllers, 'Expected /new-backend routes to be decomposed into App\\Http\\Controllers\\NewBackend\\* controllers.');
    }

    public function test_new_backend_fallback_returns_404_view(): void
    {
        $this->actingAsProgrammer();

        $this->get('/new-backend/non-existent-route-xyz')->assertStatus(404);
    }

    /* =========================================================================
     *  FEATURE #2: Seeder Extraction (5 tests)
     * ========================================================================= */

    public function test_get_dashboard_on_empty_database_does_not_insert_operational_rows(): void
    {
        $this->actingAsProgrammer();

        $this->get('/new-backend/dashboard')->assertStatus(200);

        $this->assertSame(0, DB::table('production_queues')->count());
        $this->assertSame(0, DB::table('inventory_stocks')->count());
        $this->assertSame(0, DB::table('machine_schedules')->count());
    }

    public function test_get_production_on_empty_database_does_not_insert_operational_rows(): void
    {
        $this->actingAsProgrammer();

        $this->get('/new-backend/production')->assertStatus(200);

        $this->assertSame(0, DB::table('production_queues')->count());
        $this->assertSame(0, DB::table('inventory_stocks')->count());
        $this->assertSame(0, DB::table('machine_schedules')->count());
    }

    public function test_get_other_new_backend_pages_do_not_seed_database(): void
    {
        $this->actingAsProgrammer();

        foreach (['/new-backend/orders', '/new-backend/members', '/new-backend/products', '/new-backend/settings'] as $uri) {
            $this->get($uri)->assertStatus(200);
        }

        $this->assertSame(0, DB::table('production_queues')->count());
        $this->assertSame(0, DB::table('inventory_stocks')->count());
        $this->assertSame(0, DB::table('machine_schedules')->count());
    }

    public function test_operational_seeder_populates_queues_stocks_and_machines(): void
    {
        $exitCode = Artisan::call('db:seed', ['--class' => 'OperationalSeeder']);
        $this->assertSame(0, $exitCode);

        $this->assertGreaterThanOrEqual(4, DB::table('production_queues')->count());
        $this->assertGreaterThanOrEqual(1, DB::table('inventory_stocks')->count());
        $this->assertGreaterThanOrEqual(4, DB::table('machine_schedules')->count());
    }

    public function test_operational_seeder_is_idempotent_across_repeated_runs(): void
    {
        Artisan::call('db:seed', ['--class' => 'OperationalSeeder']);
        $queuesFirst = DB::table('production_queues')->count();
        $stocksFirst = DB::table('inventory_stocks')->count();
        $machinesFirst = DB::table('machine_schedules')->count();

        Artisan::call('db:seed', ['--class' => 'OperationalSeeder']);
        $this->assertSame($queuesFirst, DB::table('production_queues')->count());
        $this->assertSame($stocksFirst, DB::table('inventory_stocks')->count());
        $this->assertSame($machinesFirst, DB::table('machine_schedules')->count());
    }

    /* =========================================================================
     *  FEATURE #3: SQLite / Migration Schema Compatibility (5 tests)
     * ========================================================================= */

    public function test_fresh_migrations_run_cleanly_on_sqlite_in_memory(): void
    {
        $exitCode = Artisan::call('migrate:fresh');
        $this->assertSame(0, $exitCode);

        $requiredTables = [
            'users',
            'audit_logs',
            'production_queues',
            'inventory_stocks',
            'machine_schedules',
            'purchase_order',
            'quatation',
            'relate_order_product',
            'product',
            'product_type',
            'product_category',
            'product_brand',
            'product_picture',
            'solution',
            'solution_picture',
            'address',
            'blog',
            'link_program',
            'contacts',
        ];

        foreach ($requiredTables as $table) {
            $this->assertTableExists($table);
        }
    }

    public function test_users_table_has_all_legacy_and_auth_columns(): void
    {
        $this->assertTrue(Schema::hasColumns('users', [
            'id',
            'username',
            'email',
            'password',
            'prefix',
            'firstname',
            'surname',
            'phone',
            'level',
            'user_type',
            'status',
        ]));
    }

    public function test_quatation_table_has_legacy_and_extended_quote_columns(): void
    {
        $this->assertTrue(Schema::hasColumns('quatation', [
            'id',
            'user_id',
            'name',
            'email',
            'solution_id',
            'detail',
            'status',
            'phone',
            'company',
            'quote_type',
            'items_json',
        ]));
    }

    public function test_dashboard_priority_ordering_works_on_sqlite_without_mysql_field_function(): void
    {
        $this->actingAsProgrammer();

        DB::table('production_queues')->insert([
            [
                'queue_code' => 'PQ-PRIO-NORMAL',
                'title' => 'Normal Task',
                'qty' => 5,
                'completed_qty' => 0,
                'status' => 'queued',
                'priority' => 'normal',
                'due_date' => '2026-12-10',
            ],
            [
                'queue_code' => 'PQ-PRIO-URGENT',
                'title' => 'Urgent Task',
                'qty' => 5,
                'completed_qty' => 0,
                'status' => 'in_progress',
                'priority' => 'urgent',
                'due_date' => '2026-12-12',
            ],
            [
                'queue_code' => 'PQ-PRIO-HIGH',
                'title' => 'High Task',
                'qty' => 5,
                'completed_qty' => 0,
                'status' => 'queued',
                'priority' => 'high',
                'due_date' => '2026-12-11',
            ],
        ]);

        $response = $this->get('/new-backend/dashboard');
        $response->assertStatus(200);

        $queues = $response->viewData('queues');
        $this->assertNotNull($queues);
        $codes = $queues->pluck('queue_code')->values()->all();
        $this->assertSame(['PQ-PRIO-URGENT', 'PQ-PRIO-HIGH', 'PQ-PRIO-NORMAL'], $codes);
    }

    public function test_audit_logs_table_schema_supports_insert_and_query(): void
    {
        $this->assertTableExists('audit_logs');
        $this->assertTrue(Schema::hasColumns('audit_logs', [
            'id',
            'user_id',
            'user_type',
            'action',
            'target_type',
            'target_id',
            'details',
            'ip_address',
            'user_agent',
        ]));

        $id = DB::table('audit_logs')->insertGetId([
            'user_id' => 1,
            'user_type' => 8,
            'action' => 'schema_probe',
            'target_type' => null,
            'target_id' => null,
            'details' => json_encode(['ok' => true]),
            'ip_address' => '127.0.0.1',
            'user_agent' => 'PHPUnit',
        ]);

        $this->assertGreaterThan(0, $id);
        $this->assertAuditLogExists('schema_probe', ['id' => $id]);
    }

    /* =========================================================================
     *  FEATURE #4: Auth & Session Hardening (7 tests)
     * ========================================================================= */

    public function test_get_new_backend_login_renders_form_with_csrf_token(): void
    {
        $response = $this->get('/new-backend-login');
        $response->assertStatus(200);
        $response->assertSee('name="email"', false);
        $response->assertSee('name="password"', false);
        $response->assertSee('name="_token"', false);
    }

    public function test_valid_bcrypt_programmer_login_sets_session_regenerates_id_and_redirects(): void
    {
        $programmer = FoundationFixtures::createProgrammer([
            'email' => 'prog.login@duckriders.test',
            'plain_password' => 'ProgPass123!',
            'username' => 'ProgUser',
        ]);

        $this->startSession();
        $preLoginSessionId = $this->app['session']->getId();

        $response = $this->loginViaHttp($programmer->email, 'ProgPass123!');

        $response->assertStatus(302)->assertRedirect('/new-backend/dashboard');
        $response->assertSessionHas('backend_logined', true);
        $response->assertSessionHas('backend_user_id', $programmer->id);
        $response->assertSessionHas('backend_user_type', 8);
        $this->assertNotSame($preLoginSessionId, $this->app['session']->getId());
    }

    public function test_valid_master_login_via_json_returns_ok_and_redirect(): void
    {
        $master = FoundationFixtures::createMaster([
            'email' => 'master.json@duckriders.test',
            'plain_password' => 'MasterPass123!',
        ]);

        $response = $this->loginViaHttp(
            $master->email,
            'MasterPass123!',
            ['Accept' => 'application/json']
        );

        $response->assertStatus(200)->assertJson([
            'ok' => true,
            'redirect' => '/new-backend/dashboard',
        ]);
        $response->assertSessionHas('backend_user_type', 4);
    }

    public function test_legacy_sha256_password_logs_in_and_auto_rehashes_to_bcrypt(): void
    {
        $legacyPlain = 'LegacyShaPass99!';
        $legacyHash = hash('sha256', $legacyPlain);

        $admin = FoundationFixtures::createMaster([
            'email' => 'legacy.sha@duckriders.test',
            'sha256_password' => $legacyPlain,
        ]);

        $response = $this->loginViaHttp($admin->email, $legacyPlain);
        $response->assertStatus(302)->assertRedirect('/new-backend/dashboard');

        $reloaded = DB::table('users')->where('id', $admin->id)->first();
        $this->assertNotSame($legacyHash, $reloaded->password);
        $this->assertTrue(Hash::check($legacyPlain, $reloaded->password));
    }

    public function test_post_logout_clears_session_invalidates_and_redirects_to_login(): void
    {
        $this->actingAsProgrammer();
        $oldCsrf = $this->csrfToken();

        $response = $this->post('/new-backend-logout', ['_token' => $oldCsrf]);
        $response->assertStatus(302)->assertRedirect('/new-backend-login');

        $this->assertNull(session('backend_logined'));
        $this->assertNull(session('backend_user_id'));
        $this->assertNotSame($oldCsrf, csrf_token());

        $this->get('/new-backend/dashboard')->assertStatus(302)->assertRedirect('/new-backend-login');
    }

    public function test_get_new_backend_logout_is_non_destructive_and_redirects(): void
    {
        $this->actingAsProgrammer();

        $response = $this->get('/new-backend-logout');
        $response->assertStatus(302)->assertRedirect('/new-backend/dashboard');
        $this->assertTrue(session('backend_logined') === true);

        $this->get('/new-backend/dashboard')->assertStatus(200);
    }

    public function test_valid_csrf_token_allows_login_and_logout_with_csrf_enforced(): void
    {
        $admin = FoundationFixtures::createProgrammer([
            'email' => 'csrf.valid@duckriders.test',
            'plain_password' => 'CsrfPass123!',
        ]);

        $this->withCsrfProtection();

        $loginResponse = $this->post('/new-backend-login', [
            '_token' => $this->csrfToken(),
            'email' => $admin->email,
            'password' => 'CsrfPass123!',
        ]);
        $loginResponse->assertStatus(302)->assertRedirect('/new-backend/dashboard');

        $logoutResponse = $this->post('/new-backend-logout', [
            '_token' => $this->csrfToken(),
        ]);
        $logoutResponse->assertStatus(302)->assertRedirect('/new-backend-login');
    }

    /* =========================================================================
     *  FEATURE #5: Role Separation (4 vs 8 vs 1) (6 tests)
     * ========================================================================= */

    public function test_programmer_role_8_can_access_all_operational_and_restricted_routes(): void
    {
        $this->actingAsProgrammer();

        $allowedForProgrammer = [
            '/new-backend/dashboard',
            '/new-backend/production',
            $this->resolveRouteUrl(['new-backend.staff_profile', 'new-backend.staff-profile', 'staff_profile'], '/new-backend/staff-profile'),
            '/new-backend/settings',
            '/new-backend/settings/links',
            '/new-backend/settings/mail',
            $this->resolveRouteUrl(['new-backend.audit_logs', 'new-backend.audit-logs'], '/new-backend/audit-logs'),
        ];

        foreach ($allowedForProgrammer as $uri) {
            $this->get($uri)->assertStatus(200);
        }
    }

    public function test_master_role_4_can_access_operational_and_manager_routes(): void
    {
        $this->actingAsMaster();

        $allowedForMaster = [
            '/new-backend/dashboard',
            '/new-backend/production',
            $this->resolveRouteUrl(['new-backend.staff_profile', 'new-backend.staff-profile', 'staff_profile'], '/new-backend/staff-profile'),
            '/new-backend/orders',
            '/new-backend/members',
            '/new-backend/products',
            '/new-backend/settings',
        ];

        foreach ($allowedForMaster as $uri) {
            $this->get($uri)->assertStatus(200);
        }
    }

    public function test_master_role_4_is_forbidden_403_on_programmer_only_routes(): void
    {
        $this->actingAsMaster();

        $restricted = [
            '/new-backend/settings/links',
            '/new-backend/settings/mail',
            $this->resolveRouteUrl(['new-backend.audit_logs', 'new-backend.audit-logs'], '/new-backend/audit-logs'),
        ];

        foreach ($restricted as $uri) {
            $this->get($uri)->assertStatus(403);
        }
    }

    public function test_master_role_4_receives_403_json_on_programmer_only_ajax_routes(): void
    {
        $this->actingAsMaster();

        $restricted = [
            '/new-backend/settings/links',
            '/new-backend/settings/mail',
            $this->resolveRouteUrl(['new-backend.audit_logs', 'new-backend.audit-logs'], '/new-backend/audit-logs'),
        ];

        foreach ($restricted as $uri) {
            $this->getJson($uri)->assertStatus(403);
        }
    }

    public function test_customer_role_1_cannot_login_to_new_backend(): void
    {
        $customer = FoundationFixtures::createCustomer([
            'email' => 'customer.blocked@duckriders.test',
            'plain_password' => 'Customer123!',
        ]);

        $webResponse = $this->loginViaHttp($customer->email, 'Customer123!');
        $webResponse->assertStatus(302)->assertRedirect('/new-backend-login');
        $this->assertNull(session('backend_logined'));

        $this->clearLoginThrottle($customer->email);

        $jsonResponse = $this->loginViaHttp(
            $customer->email,
            'Customer123!',
            ['Accept' => 'application/json']
        );
        $jsonResponse->assertStatus(401);
        $this->assertNull(session('backend_logined'));
    }

    public function test_customer_role_1_with_forged_session_is_rejected_from_new_backend(): void
    {
        $this->actingAsCustomer(['session_user_type' => 4], true);

        $response = $this->get('/new-backend/dashboard');
        $response->assertStatus(302)->assertRedirect('/new-backend-login');
        $this->assertNull(session('backend_logined'));
    }

    /* =========================================================================
     *  FEATURE #6: Staff Profile & Password (5 tests)
     * ========================================================================= */

    public function test_authenticated_staff_can_view_staff_profile_page(): void
    {
        $master = $this->actingAsMaster([
            'username' => 'MasterProfileView',
            'email' => 'master.profile@duckriders.test',
        ]);

        $url = $this->resolveRouteUrl(['new-backend.staff_profile', 'new-backend.staff-profile', 'staff_profile'], '/new-backend/staff-profile');
        $response = $this->get($url);

        $response->assertStatus(200);
        $response->assertSee('MasterProfileView');
        $response->assertSee($master->email);
    }

    public function test_master_and_programmer_can_update_own_profile_fields(): void
    {
        $profileUrl = $this->resolveRouteUrl(['new-backend.staff_profile', 'new-backend.staff-profile', 'staff_profile'], '/new-backend/staff-profile');

        foreach ([4, 8] as $role) {
            $staff = $this->actingAsRole($role, [
                'username' => 'BeforeName_' . $role,
                'phone' => '080000000' . $role,
            ]);

            $response = $this->sendWriteRequest($profileUrl, [
                '_token' => $this->csrfToken(),
                'username' => 'AfterName_' . $role,
                'prefix' => 'Ms.',
                'firstname' => 'UpdatedFirst',
                'surname' => 'UpdatedLast',
                'phone' => '089999888' . $role,
            ]);

            $this->assertTrue(in_array($response->getStatusCode(), [200, 302], true));

            $updated = DB::table('users')->where('id', $staff->id)->first();
            $this->assertSame('AfterName_' . $role, $updated->username);
            $this->assertSame('UpdatedFirst', $updated->firstname);
            $this->assertSame('UpdatedLast', $updated->surname);
            $this->assertSame('089999888' . $role, $updated->phone);
            $this->assertSame('AfterName_' . $role, session('backend_username'));
        }
    }

    public function test_staff_can_update_password_with_valid_current_password_and_confirmation(): void
    {
        $staff = $this->actingAsProgrammer([
            'email' => 'pw.update@duckriders.test',
            'plain_password' => 'OldPass1234!',
        ]);

        $pwUrl = $this->resolveRouteUrl(
            ['new-backend.staff_update_password', 'new-backend.staff-profile.password', 'staff_update_password'],
            '/new-backend/staff-profile/password'
        );

        $response = $this->sendWriteRequest($pwUrl, [
            '_token' => $this->csrfToken(),
            'current_password' => 'OldPass1234!',
            'password' => 'NewStrong5678!',
            'password_confirmation' => 'NewStrong5678!',
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [200, 302], true));

        $updated = DB::table('users')->where('id', $staff->id)->first();
        $this->assertTrue(Hash::check('NewStrong5678!', $updated->password));
        $this->assertFalse(Hash::check('OldPass1234!', $updated->password));
    }

    public function test_staff_password_update_invalidates_old_password_and_allows_relogin(): void
    {
        $master = $this->actingAsMaster([
            'email' => 'relogin.master@duckriders.test',
            'plain_password' => 'InitialPass123!',
        ]);

        $pwUrl = $this->resolveRouteUrl(
            ['new-backend.staff_update_password', 'new-backend.staff-profile.password', 'staff_update_password'],
            '/new-backend/staff-profile/password'
        );

        $this->sendWriteRequest($pwUrl, [
            '_token' => $this->csrfToken(),
            'current_password' => 'InitialPass123!',
            'password' => 'RotatedPass999!',
            'password_confirmation' => 'RotatedPass999!',
        ]);

        $this->post('/new-backend-logout', ['_token' => $this->csrfToken()]);

        $this->loginViaHttp($master->email, 'InitialPass123!')
            ->assertStatus(302)
            ->assertRedirect('/new-backend-login');

        $this->clearLoginThrottle($master->email);

        $this->loginViaHttp($master->email, 'RotatedPass999!')
            ->assertStatus(302)
            ->assertRedirect('/new-backend/dashboard');
    }

    public function test_staff_profile_page_contains_csrf_fields_on_forms(): void
    {
        $this->actingAsMaster();
        $url = $this->resolveRouteUrl(['new-backend.staff_profile', 'new-backend.staff-profile', 'staff_profile'], '/new-backend/staff-profile');

        $response = $this->get($url);
        $response->assertStatus(200);
        $response->assertSee('<form', false);
        $response->assertSee('name="_token"', false);
        $response->assertSee('name="current_password"', false);
        $response->assertSee('name="password_confirmation"', false);
    }

    /* =========================================================================
     *  FEATURE #7: Audit Logging (5 tests)
     * ========================================================================= */

    public function test_successful_login_and_logout_write_audit_logs(): void
    {
        $programmer = FoundationFixtures::createProgrammer([
            'email' => 'audit.auth@duckriders.test',
            'plain_password' => 'AuditPass123!',
        ]);

        $this->loginViaHttp($programmer->email, 'AuditPass123!')
            ->assertStatus(302)
            ->assertRedirect('/new-backend/dashboard');

        $this->post('/new-backend-logout', ['_token' => $this->csrfToken()])
            ->assertStatus(302)
            ->assertRedirect('/new-backend-login');

        $logs = DB::table('audit_logs')->where('user_id', $programmer->id)->get();
        $this->assertGreaterThanOrEqual(2, $logs->count());

        $actions = $logs->pluck('action')->implode(',');
        $this->assertTrue(strpos($actions, 'login') !== false, 'Expected login action in audit_logs.');
        $this->assertTrue(strpos($actions, 'logout') !== false, 'Expected logout action in audit_logs.');
    }

    public function test_failed_login_writes_audit_log_without_exposing_password(): void
    {
        $admin = FoundationFixtures::createMaster([
            'email' => 'audit.fail@duckriders.test',
            'plain_password' => 'CorrectPass123!',
        ]);

        $secretAttempt = 'WrongSecretAttempt987!';
        $this->loginViaHttp($admin->email, $secretAttempt)
            ->assertStatus(302)
            ->assertRedirect('/new-backend-login');

        $rows = DB::table('audit_logs')->get();
        $this->assertGreaterThanOrEqual(1, $rows->count());

        $hasFailAction = $rows->contains(function ($row) {
            return strpos((string) $row->action, 'fail') !== false;
        });
        $this->assertTrue($hasFailAction, 'Expected a failed login audit log entry.');

        foreach ($rows as $row) {
            $this->assertStringNotContainsString($secretAttempt, (string) $row->details);
        }
    }

    public function test_staff_profile_and_password_updates_write_redacted_audit_logs(): void
    {
        $staff = $this->actingAsMaster([
            'plain_password' => 'CurrentSecret123!',
        ]);

        $profileUrl = $this->resolveRouteUrl(['new-backend.staff_profile', 'new-backend.staff-profile', 'staff_profile'], '/new-backend/staff-profile');
        $pwUrl = $this->resolveRouteUrl(
            ['new-backend.staff_update_password', 'new-backend.staff-profile.password', 'staff_update_password'],
            '/new-backend/staff-profile/password'
        );

        $this->sendWriteRequest($profileUrl, [
            '_token' => $this->csrfToken(),
            'username' => 'AuditUpdatedUser',
            'phone' => '0811119999',
        ]);

        $newPassword = 'BrandNewSecret999!';
        $this->sendWriteRequest($pwUrl, [
            '_token' => $this->csrfToken(),
            'current_password' => 'CurrentSecret123!',
            'password' => $newPassword,
            'password_confirmation' => $newPassword,
        ]);

        $rows = DB::table('audit_logs')->where('user_id', $staff->id)->get();
        $this->assertGreaterThanOrEqual(2, $rows->count());

        foreach ($rows as $row) {
            $details = (string) $row->details;
            $this->assertStringNotContainsString('CurrentSecret123!', $details);
            $this->assertStringNotContainsString($newPassword, $details);
        }
    }

    public function test_production_queue_stock_and_machine_mutations_write_audit_logs(): void
    {
        $master = $this->actingAsMaster();

        $qRes = $this->postJson('/new-backend/queue/save', [
            'title' => 'Audit Queue Job',
            'qty' => 5,
            'status' => 'queued',
            'priority' => 'high',
        ])->assertStatus(200);
        $queueId = $qRes->json('queue.id');

        $sRes = $this->postJson('/new-backend/stock/save', [
            'sku' => 'SKU-AUD-1',
            'item_name' => 'Audit Stock Item',
            'current_qty' => 10,
            'min_qty' => 2,
            'unit' => 'pcs',
            'location' => 'A1',
        ])->assertStatus(200);
        $stockId = $sRes->json('stock.id');

        $this->postJson('/new-backend/stock/' . $stockId . '/adjust', ['delta' => 5])->assertStatus(200);

        $mRes = $this->postJson('/new-backend/machine/save', [
            'machine_code' => 'MC-AUD-1',
            'machine_name' => 'Audit CNC',
            'task_title' => 'Audit Milling',
            'task_type' => 'production',
            'status' => 'scheduled',
            'utilization_pct' => 75,
        ])->assertStatus(200);
        $machineId = $mRes->json('schedule.id');

        $logs = DB::table('audit_logs')->where('user_id', $master->id)->get();
        $this->assertGreaterThanOrEqual(4, $logs->count());
        $targetIds = $logs->pluck('target_id')->map(function ($v) {
            return (string) $v;
        })->all();

        $this->assertContains((string) $queueId, $targetIds);
        $this->assertContains((string) $stockId, $targetIds);
        $this->assertContains((string) $machineId, $targetIds);
    }

    public function test_unauthorized_role_4_access_to_programmer_route_writes_audit_log(): void
    {
        $master = $this->actingAsMaster();
        $auditUrl = $this->resolveRouteUrl(['new-backend.audit_logs', 'new-backend.audit-logs'], '/new-backend/audit-logs');

        $this->get($auditUrl)->assertStatus(403);

        $this->assertAuditLogExists('unauthorized_role_access', [
            'user_id' => $master->id,
            'user_type' => 4,
        ]);
    }

    /* =========================================================================
     *  FEATURE #8: Existing Production & Dashboard (6 tests)
     * ========================================================================= */

    public function test_dashboard_displays_accurate_sales_orders_queues_stocks_and_machine_metrics(): void
    {
        $this->actingAsProgrammer();
        FoundationFixtures::seedOperationalData();

        $response = $this->get('/new-backend/dashboard');
        $response->assertStatus(200);
        $response->assertViewHas('totalIncome', 10700.0);
        $response->assertViewHas('totalOrder', 1);
        $response->assertViewHas('allOrdersCount', 2);
        $response->assertViewHas('queues');
        $response->assertViewHas('queueCounts');
        $response->assertSee('ORD-');
        $response->assertSee('SKU-FIX-');
        $response->assertSee('MC-FIX-');
    }

    public function test_production_page_renders_queues_stocks_and_machines_tabs(): void
    {
        $this->actingAsMaster();
        FoundationFixtures::seedOperationalData();

        $response = $this->get('/new-backend/production');
        $response->assertStatus(200);
        $response->assertSee('Urgent Blower Assembly');
        $response->assertSee('Low Stock Seal Kit');
        $response->assertSee('Run Shaft Batch');
    }

    public function test_create_update_status_and_delete_production_queue(): void
    {
        $this->actingAsMaster();

        $createRes = $this->postJson('/new-backend/queue/save', [
            'title' => 'Build Air Pump Batch',
            'customer_name' => 'Test Aqua Co',
            'qty' => 15,
            'completed_qty' => 2,
            'status' => 'queued',
            'priority' => 'urgent',
        ]);
        $createRes->assertStatus(200)->assertJson(['ok' => true]);
        $queueId = $createRes->json('queue.id');
        $this->assertStringStartsWith('PQ-' . date('Y') . '-', $createRes->json('queue.queue_code'));

        $statusRes = $this->postJson('/new-backend/queue/' . $queueId . '/status', [
            'status' => 'completed',
        ]);
        $statusRes->assertStatus(200)->assertJson(['ok' => true]);
        $this->assertSame(15, (int) $statusRes->json('queue.completed_qty'));
        $this->assertSame('completed', $statusRes->json('queue.status'));

        $this->deleteJson('/new-backend/queue/' . $queueId)->assertStatus(200)->assertJson(['ok' => true]);
        $this->assertNull(DB::table('production_queues')->where('id', $queueId)->first());
    }

    public function test_create_and_adjust_inventory_stock_syncs_linked_product_units(): void
    {
        $this->actingAsMaster();
        $seeded = FoundationFixtures::seedOperationalData();
        $linkedStockId = $seeded['stock_ids'][0];
        $productId = $seeded['product_id'];

        $createRes = $this->postJson('/new-backend/stock/save', [
            'sku' => 'SKU-NEW-88',
            'item_name' => 'Rubber Diaphragm',
            'category_name' => 'Parts',
            'current_qty' => 25,
            'min_qty' => 5,
            'unit' => 'pcs',
            'location' => 'Shelf C3',
        ]);
        $createRes->assertStatus(200)->assertJson(['ok' => true]);
        $this->assertDatabaseHas('inventory_stocks', ['sku' => 'SKU-NEW-88', 'current_qty' => 25]);

        $adjustRes = $this->postJson('/new-backend/stock/' . $linkedStockId . '/adjust', [
            'delta' => 10,
        ]);
        $adjustRes->assertStatus(200)->assertJson(['ok' => true]);
        $this->assertSame(13, (int) $adjustRes->json('stock.current_qty'));

        $product = DB::table('product')->where('id', $productId)->first();
        $this->assertSame(13, (int) $product->amount_units);
    }

    public function test_create_update_status_and_delete_machine_schedule(): void
    {
        $this->actingAsMaster();

        $createRes = $this->postJson('/new-backend/machine/save', [
            'machine_code' => 'MC-E2E-1',
            'machine_name' => 'Hydraulic Press 01',
            'task_title' => 'Press Flange Plates',
            'task_type' => 'production',
            'status' => 'scheduled',
            'utilization_pct' => 60,
        ]);
        $createRes->assertStatus(200)->assertJson(['ok' => true]);
        $machineId = $createRes->json('schedule.id');

        $maintRes = $this->postJson('/new-backend/machine/' . $machineId . '/status', [
            'status' => 'maintenance',
        ]);
        $maintRes->assertStatus(200)->assertJson(['ok' => true]);
        $this->assertSame(0, (int) $maintRes->json('schedule.utilization_pct'));

        $runRes = $this->postJson('/new-backend/machine/' . $machineId . '/status', [
            'status' => 'running',
        ]);
        $runRes->assertStatus(200)->assertJson(['ok' => true]);
        $this->assertSame(85, (int) $runRes->json('schedule.utilization_pct'));

        $this->deleteJson('/new-backend/machine/' . $machineId)->assertStatus(200)->assertJson(['ok' => true]);
        $this->assertNull(DB::table('machine_schedules')->where('id', $machineId)->first());
    }

    public function test_dashboard_and_production_preserve_order_and_quotation_quick_status_updates(): void
    {
        $this->actingAsMaster();
        $seeded = FoundationFixtures::seedOperationalData();
        $orderId = $seeded['order_ids'][1];
        $quotationId = $seeded['quotation_id'];

        $this->postJson('/new-backend/order/' . $orderId . '/status', ['status' => 2])
            ->assertStatus(200)
            ->assertJson(['ok' => true, 'status' => 2]);

        $this->assertSame(2, (int) DB::table('purchase_order')->where('id', $orderId)->value('status'));

        $this->postJson('/new-backend/quotation/' . $quotationId . '/status', ['status' => 1])
            ->assertStatus(200)
            ->assertJson(['ok' => true, 'status' => 1]);

        $this->assertSame(1, (int) DB::table('quatation')->where('id', $quotationId)->value('status'));
    }
}
