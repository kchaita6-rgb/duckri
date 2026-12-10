<?php

namespace Tests\E2E\Foundation;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Tests\E2E\E2ETestCase;
use Tests\E2E\Fixtures\FoundationFixtures;

class Tier2FoundationBoundaryTest extends E2ETestCase
{
    /* =========================================================================
     *  FEATURE #1: Controller Decomposition & Route Integrity Boundaries (5 tests)
     * ========================================================================= */

    public function test_get_requests_to_post_and_delete_mutation_routes_return_405(): void
    {
        $this->actingAsProgrammer();

        $mutationOnlyRoutes = [
            '/new-backend/queue/save',
            '/new-backend/stock/save',
            '/new-backend/machine/save',
            '/new-backend/queue/1/status',
            '/new-backend/stock/1/adjust',
            '/new-backend/machine/1/status',
            '/new-backend/order/1/status',
            '/new-backend/quotation/1/status',
            '/new-backend/queue/1',
            '/new-backend/machine/1',
        ];

        foreach ($mutationOnlyRoutes as $uri) {
            $res = $this->get($uri);
            $this->assertTrue(
                in_array($res->getStatusCode(), [404, 405], true),
                "GET to mutation-only route '{$uri}' must return 404 (fallback) or 405, got {$res->getStatusCode()}."
            );
        }

        $this->put('/new-backend/queue/save', ['title' => 'Wrong Verb'])->assertStatus(405);
        $this->put('/new-backend/stock/save', ['sku' => 'X'])->assertStatus(405);
    }

    public function test_put_or_delete_on_login_route_returns_405(): void
    {
        $this->put('/new-backend-login', ['email' => 'a@b.com', 'password' => '12345678'])->assertStatus(405);
        $this->delete('/new-backend-login')->assertStatus(405);
    }

    public function test_empty_database_does_not_crash_nav_badge_composer_on_any_new_backend_page(): void
    {
        $this->actingAsProgrammer();

        $pages = [
            '/new-backend/dashboard',
            '/new-backend/production',
            '/new-backend/products',
            '/new-backend/orders',
            '/new-backend/members',
            '/new-backend/settings',
            $this->resolveRouteUrl(['new-backend.staff_profile', 'new-backend.staff-profile', 'staff_profile'], '/new-backend/staff-profile'),
        ];

        foreach ($pages as $uri) {
            $res = $this->get($uri);
            $res->assertStatus(200);
            $navBadges = $res->viewData('navBadges');
            $this->assertIsArray($navBadges);
            $this->assertSame(0, (int) $navBadges['total_alerts']);
        }
    }

    public function test_unauthenticated_access_to_new_backend_post_and_delete_routes_redirects_without_mutation(): void
    {
        $this->post('/new-backend/queue/save', [
            'title' => 'Unauth Queue',
            'qty' => 5,
            'status' => 'queued',
            'priority' => 'normal',
        ])->assertStatus(302)->assertRedirect('/new-backend-login');

        $this->post('/new-backend/stock/save', [
            'sku' => 'UNAUTH-1',
            'item_name' => 'Unauth Item',
            'current_qty' => 5,
            'min_qty' => 1,
            'unit' => 'pcs',
            'location' => 'A1',
        ])->assertStatus(302)->assertRedirect('/new-backend-login');

        $this->post('/new-backend/machine/save', [
            'machine_code' => 'UNAUTH-MC',
            'machine_name' => 'Unauth Machine',
            'task_title' => 'Task',
            'task_type' => 'production',
            'status' => 'scheduled',
        ])->assertStatus(302)->assertRedirect('/new-backend-login');

        $this->delete('/new-backend/queue/1')->assertStatus(302)->assertRedirect('/new-backend-login');

        $this->assertSame(0, DB::table('production_queues')->count());
        $this->assertSame(0, DB::table('inventory_stocks')->count());
        $this->assertSame(0, DB::table('machine_schedules')->count());
    }

    public function test_fallback_404_returns_404_for_nonexistent_new_backend_path_authenticated_and_unauthenticated(): void
    {
        $this->get('/new-backend/nonexistent-unauth-page')->assertStatus(404);

        $this->actingAsMaster();
        $this->get('/new-backend/nonexistent-auth-page')->assertStatus(404);
    }

    /* =========================================================================
     *  FEATURE #2: Seeder Extraction Boundaries (5 tests)
     * ========================================================================= */

    public function test_dashboard_renders_cleanly_when_zero_products_and_zero_solutions_exist(): void
    {
        $this->actingAsMaster();

        $this->assertSame(0, DB::table('product')->count());
        $this->assertSame(0, DB::table('solution')->count());

        $response = $this->get('/new-backend/dashboard');
        $response->assertStatus(200);
        $this->assertCount(0, $response->viewData('categoryBars'));
    }

    public function test_operational_seeder_handles_missing_products_and_solutions_gracefully(): void
    {
        $this->assertSame(0, DB::table('product')->count());
        $this->assertSame(0, DB::table('solution')->count());

        $exitCode = Artisan::call('db:seed', ['--class' => 'OperationalSeeder']);
        $this->assertSame(0, $exitCode);

        $this->assertGreaterThanOrEqual(1, DB::table('inventory_stocks')->count());
        $this->assertGreaterThanOrEqual(4, DB::table('machine_schedules')->count());
    }

    public function test_operational_seeder_links_existing_products_and_solutions_when_present(): void
    {
        $now = date('Y-m-d H:i:s');
        $typeId = DB::table('product_type')->insertGetId(['name' => 'SeedLinkType']);
        $catId = DB::table('product_category')->insertGetId(['product_type_id' => $typeId, 'name' => 'SeedLinkCat']);
        $brandId = DB::table('product_brand')->insertGetId(['name' => 'SeedLinkBrand']);

        $productId = DB::table('product')->insertGetId([
            'product_type_id' => $typeId,
            'product_category_id' => $catId,
            'product_brand_id' => $brandId,
            'name' => 'Seed Linked Blower',
            'amount_units' => 20,
            'model_name' => 'SLB-100',
            'original_price' => 1000,
            'sale_price' => 900,
            'about' => 'Seed link',
            'description' => 'Seed link desc',
            'status' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $solutionId = DB::table('solution')->insertGetId([
            'name' => 'Seed Linked Machine',
            'price' => 50000,
            'about' => 'Seed machine',
            'description' => 'Seed machine desc',
            'status' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $exitCode = Artisan::call('db:seed', ['--class' => 'OperationalSeeder']);
        $this->assertSame(0, $exitCode);

        $this->assertTrue(DB::table('inventory_stocks')->where('product_id', $productId)->exists());
        $this->assertTrue(DB::table('machine_schedules')->where('solution_id', $solutionId)->exists());
    }

    public function test_repeated_get_requests_never_reseed_after_manual_delete(): void
    {
        $this->actingAsProgrammer();

        Artisan::call('db:seed', ['--class' => 'OperationalSeeder']);
        $this->assertGreaterThan(0, DB::table('production_queues')->count());

        DB::table('production_queues')->delete();
        $this->assertSame(0, DB::table('production_queues')->count());

        $this->get('/new-backend/dashboard')->assertStatus(200);
        $this->get('/new-backend/production')->assertStatus(200);

        $this->assertSame(0, DB::table('production_queues')->count());
    }

    public function test_nav_badges_report_zero_orders_and_zero_alerts_on_empty_db(): void
    {
        $this->actingAsMaster();

        $res = $this->get('/new-backend/dashboard')->assertStatus(200);
        $badges = $res->viewData('navBadges');

        $this->assertSame(0, (int) $badges['orders']);
        $this->assertSame(0, (int) $badges['new_orders']);
        $this->assertSame(0, (int) $badges['quotations']);
        $this->assertSame(0, (int) $badges['queues']);
        $this->assertSame(0, (int) $badges['low_stock']);
        $this->assertSame(0, (int) $badges['running_machines']);
        $this->assertSame(0, (int) $badges['total_alerts']);
    }

    /* =========================================================================
     *  FEATURE #3: SQLite / Migration Schema Compatibility Boundaries (5 tests)
     * ========================================================================= */

    public function test_migrations_rollback_and_fresh_cycle_completes_without_sqlite_errors(): void
    {
        $this->assertSame(0, Artisan::call('migrate:rollback', ['--step' => 1]));
        $this->assertFalse(Schema::hasTable('audit_logs'));
        $this->assertSame(0, Artisan::call('migrate'));
        $this->assertTableExists('audit_logs');
        $this->assertSame(0, Artisan::call('migrate:fresh'));
        $this->assertTableExists('users');
        $this->assertTableExists('quatation');
        $this->assertTableExists('audit_logs');
    }

    public function test_nullable_legacy_user_fields_allow_creating_minimal_staff_record(): void
    {
        $data = FoundationFixtures::filterColumns('users', [
            'name' => 'Minimal Staff',
            'email' => 'minimal.staff@duckriders.test',
            'password' => Hash::make('Secret1234!'),
            'phone' => '0810000000',
            'level' => 1,
            'user_type' => 4,
            'status' => 1,
        ]);

        $id = DB::table('users')->insertGetId($data);
        $this->assertGreaterThan(0, $id);
        $this->assertDatabaseHas('users', ['id' => $id, 'email' => 'minimal.staff@duckriders.test']);
    }

    public function test_dashboard_handles_unknown_priority_values_in_case_order_by(): void
    {
        $this->actingAsProgrammer();

        DB::table('production_queues')->insert([
            [
                'queue_code' => 'PQ-UNK-1',
                'title' => 'Unknown Priority Job',
                'qty' => 2,
                'completed_qty' => 0,
                'status' => 'queued',
                'priority' => 'low_unexpected',
                'due_date' => '2026-12-20',
            ],
            [
                'queue_code' => 'PQ-URG-1',
                'title' => 'Urgent Priority Job',
                'qty' => 2,
                'completed_qty' => 0,
                'status' => 'queued',
                'priority' => 'urgent',
                'due_date' => '2026-12-21',
            ],
        ]);

        $response = $this->get('/new-backend/dashboard');
        $response->assertStatus(200);
        $codes = $response->viewData('queues')->pluck('queue_code')->values()->all();
        $this->assertSame('PQ-URG-1', $codes[0]);
    }

    public function test_dashboard_handles_zero_queues_and_zero_machines_without_division_by_zero(): void
    {
        $this->actingAsMaster();

        $this->assertSame(0, DB::table('production_queues')->count());
        $this->assertSame(0, DB::table('machine_schedules')->count());

        $response = $this->get('/new-backend/dashboard');
        $response->assertStatus(200);
        $this->assertIsInt($response->viewData('avgUtilization'));
    }

    public function test_ensure_legacy_tables_migration_is_idempotent_when_tables_already_exist(): void
    {
        $migrationFiles = glob(database_path('migrations/*ensure_legacy_tables_exist.php'));
        $this->assertNotEmpty($migrationFiles, 'Expected legacy compatibility migration file to exist.');

        $beforeClasses = get_declared_classes();
        require_once $migrationFiles[0];
        $afterClasses = get_declared_classes();
        $newClasses = array_values(array_diff($afterClasses, $beforeClasses));

        $migrationClass = null;
        if (class_exists('EnsureLegacyTablesExist')) {
            $migrationClass = 'EnsureLegacyTablesExist';
        } elseif (!empty($newClasses)) {
            $migrationClass = $newClasses[0];
        }

        $this->assertNotNull($migrationClass, 'Could not locate legacy migration class.');

        $migration = new $migrationClass();
        $migration->up();
        $migration->up();

        $this->assertTableExists('quatation');
        $this->assertTableExists('purchase_order');
    }

    /* =========================================================================
     *  FEATURE #4: Auth & Session Hardening Boundaries (8 tests)
     * ========================================================================= */

    public function test_login_rejects_inactive_programmer_and_inactive_master(): void
    {
        $inactiveProg = FoundationFixtures::createInactiveStaff(8, ['plain_password' => 'Secret1234!']);
        $inactiveMaster = FoundationFixtures::createInactiveStaff(4, ['plain_password' => 'Secret1234!']);

        $this->loginViaHttp($inactiveProg->email, 'Secret1234!')
            ->assertStatus(302)
            ->assertRedirect('/new-backend-login');
        $this->assertNull(session('backend_logined'));

        $this->clearLoginThrottle($inactiveProg->email);

        $this->loginViaHttp($inactiveMaster->email, 'Secret1234!', ['Accept' => 'application/json'])
            ->assertStatus(401);
        $this->assertNull(session('backend_logined'));
    }

    public function test_login_rejects_wrong_password_and_unknown_email_retaining_old_email(): void
    {
        $admin = FoundationFixtures::createMaster(['plain_password' => 'RealSecret123!']);

        $wrongPwRes = $this->loginViaHttp($admin->email, 'WrongPassword!');
        $wrongPwRes->assertStatus(302)->assertRedirect('/new-backend-login');
        $wrongPwRes->assertSessionHasInput('email', $admin->email);
        $this->assertNull(session('backend_logined'));

        $this->clearLoginThrottle($admin->email);

        $unknownRes = $this->loginViaHttp('nobody@duckriders.test', 'Anything123!');
        $unknownRes->assertStatus(302)->assertRedirect('/new-backend-login');
        $this->assertNull(session('backend_logined'));
    }

    public function test_login_validation_rejects_malformed_email_and_empty_password(): void
    {
        $resWeb = $this->loginViaHttp('not-an-email', '');
        $resWeb->assertStatus(302);
        $resWeb->assertSessionHasErrors(['email', 'password']);

        $this->clearLoginThrottle('not-an-email');

        $resJson = $this->loginViaHttp('not-an-email', '', ['Accept' => 'application/json']);
        $resJson->assertStatus(422);
    }

    public function test_login_throttle_blocks_with_429_on_sixth_failed_attempt(): void
    {
        $admin = FoundationFixtures::createMaster(['plain_password' => 'ValidPass123!']);
        $this->clearLoginThrottle($admin->email);

        for ($i = 1; $i <= 5; $i++) {
            $res = $this->loginViaHttp($admin->email, 'WrongAttempt_' . $i);
            $this->assertNotSame(429, $res->getStatusCode(), "Attempt {$i} should not be throttled yet.");
        }

        $sixth = $this->loginViaHttp($admin->email, 'WrongAttempt_6');
        $sixth->assertStatus(429);
    }

    public function test_session_deactivated_mid_session_is_evicted_by_check_new_master(): void
    {
        $master = $this->actingAsMaster();
        $this->get('/new-backend/dashboard')->assertStatus(200);

        DB::table('users')->where('id', $master->id)->update(['status' => 0]);

        $evicted = $this->get('/new-backend/dashboard');
        $evicted->assertStatus(302)->assertRedirect('/new-backend-login');
        $this->assertNull(session('backend_logined'));

        $demoted = $this->actingAsMaster();
        DB::table('users')->where('id', $demoted->id)->update(['user_type' => 1]);
        $this->get('/new-backend/dashboard')->assertStatus(302)->assertRedirect('/new-backend-login');
        $this->assertNull(session('backend_logined'));
    }

    public function test_already_authenticated_admin_visiting_login_page_redirects_to_dashboard(): void
    {
        $this->actingAsMaster();

        $this->get('/new-backend-login')->assertStatus(302)->assertRedirect('/new-backend/dashboard');
    }

    public function test_login_with_unrecognized_user_type_0_is_rejected(): void
    {
        $typeZero = FoundationFixtures::createUser([
            'user_type' => 0,
            'status' => 1,
            'plain_password' => 'ZeroType123!',
        ]);

        $this->loginViaHttp($typeZero->email, 'ZeroType123!')
            ->assertStatus(302)
            ->assertRedirect('/new-backend-login');
        $this->assertNull(session('backend_logined'));
    }

    public function test_login_rejects_missing_or_invalid_csrf_token_with_419(): void
    {
        $admin = FoundationFixtures::createProgrammer(['plain_password' => 'CsrfTest123!']);

        $this->withCsrfProtection();

        $missingToken = $this->post('/new-backend-login', [
            'email' => $admin->email,
            'password' => 'CsrfTest123!',
        ]);
        $missingToken->assertStatus(419);

        $invalidToken = $this->post('/new-backend-login', [
            '_token' => 'invalid-csrf-token-value',
            'email' => $admin->email,
            'password' => 'CsrfTest123!',
        ]);
        $invalidToken->assertStatus(419);
    }

    /* =========================================================================
     *  FEATURE #5: Role Separation (4 vs 8 vs 1) Boundaries (6 tests)
     * ========================================================================= */

    public function test_master_role_4_is_forbidden_on_link_program_endpoints(): void
    {
        $this->actingAsMaster();

        $this->get('/new-backend/settings/links')->assertStatus(403);
        $this->getJson('/new-backend/settings/links')->assertStatus(403);

        $postRes = $this->post('/new-backend/settings/links', [
            '_token' => $this->csrfToken(),
            'program_name' => 'Forbidden Link',
            'link' => 'https://example.com',
            'level' => 1,
            'status' => 1,
        ]);
        $hasPostRoute = $this->routeSupportsUriAndMethod('new-backend/settings/links', 'POST');
        if ($hasPostRoute) {
            $postRes->assertStatus(403);
        } else {
            $this->assertTrue(in_array($postRes->getStatusCode(), [403, 405], true));
        }

        $this->assertSame(0, DB::table('link_program')->count());
    }

    public function test_master_role_4_is_forbidden_on_mail_dispatch_and_view_endpoints(): void
    {
        Mail::fake();
        $this->actingAsMaster();

        $this->get('/new-backend/settings/mail')->assertStatus(403);
        $this->getJson('/new-backend/settings/mail')->assertStatus(403);

        $mailSendUrl = $this->resolveRouteUrl(
            ['new-backend.settings.mail.send', 'new-backend.mail.send'],
            '/new-backend/settings/mail/send'
        );

        $response = $this->post($mailSendUrl, [
            '_token' => $this->csrfToken(),
            'email' => 'target@duckriders.test',
            'subject' => 'Unauthorized Mail',
            'title' => 'Test',
            'body' => 'Should not send',
        ]);

        if ($response->getStatusCode() === 404) {
            $response = $this->post('/new-backend/settings/mail', [
                '_token' => $this->csrfToken(),
                'email' => 'target@duckriders.test',
                'subject' => 'Unauthorized Mail',
                'title' => 'Test',
                'body' => 'Should not send',
            ]);
        }

        $hasMailPost = $this->routeSupportsUriAndMethod('new-backend/settings/mail', 'POST')
            || $this->routeSupportsUriAndMethod('new-backend/settings/mail/send', 'POST');
        if ($hasMailPost) {
            $response->assertStatus(403);
        } else {
            $this->assertTrue(in_array($response->getStatusCode(), [403, 405], true));
        }

        Mail::assertNothingSent();
    }

    private function routeSupportsUriAndMethod(string $uri, string $method): bool
    {
        $clean = ltrim($uri, '/');
        foreach (\Illuminate\Support\Facades\Route::getRoutes() as $route) {
            if ($route->uri() === $clean && in_array(strtoupper($method), $route->methods(), true)) {
                return true;
            }
        }

        return false;
    }

    public function test_master_role_4_is_forbidden_on_audit_logs_query_variants(): void
    {
        $this->actingAsMaster();
        $auditUrl = $this->resolveRouteUrl(['new-backend.audit_logs', 'new-backend.audit-logs'], '/new-backend/audit-logs');

        $this->get($auditUrl . '?page=2&action=login')->assertStatus(403);
        $this->getJson($auditUrl . '?page=1')->assertStatus(403);
    }

    public function test_customer_role_1_cannot_mutate_production_queues_stocks_or_machines(): void
    {
        $this->actingAsCustomer();

        $resQueue = $this->post('/new-backend/queue/save', [
            'title' => 'Customer Hack Queue',
            'qty' => 1,
            'status' => 'queued',
            'priority' => 'normal',
        ]);
        $this->assertTrue(in_array($resQueue->getStatusCode(), [302, 401, 403], true));

        $resStock = $this->post('/new-backend/stock/1/adjust', ['delta' => 100]);
        $this->assertTrue(in_array($resStock->getStatusCode(), [302, 401, 403], true));

        $resMachine = $this->post('/new-backend/machine/save', [
            'machine_code' => 'HACK-01',
            'machine_name' => 'Hack Machine',
            'task_title' => 'Hack',
            'task_type' => 'production',
            'status' => 'running',
        ]);
        $this->assertTrue(in_array($resMachine->getStatusCode(), [302, 401, 403], true));

        $this->assertSame(0, DB::table('production_queues')->count());
        $this->assertSame(0, DB::table('machine_schedules')->count());
    }

    public function test_session_tampering_to_escalate_user_type_from_4_to_8_is_blocked(): void
    {
        $master = FoundationFixtures::createMaster();

        // Forge session role=8 while DB user_type remains 4
        $this->withSession([
            'backend_user_id' => $master->id,
            'backend_username' => $master->username,
            'backend_user_type' => 8,
            'backend_email' => $master->email,
            'backend_logined' => true,
        ]);

        $auditUrl = $this->resolveRouteUrl(['new-backend.audit_logs', 'new-backend.audit-logs'], '/new-backend/audit-logs');
        $resLinks = $this->get('/new-backend/settings/links');
        $resAudit = $this->get($auditUrl);

        $this->assertTrue(
            in_array($resLinks->getStatusCode(), [403, 302], true),
            'Tampered session role=8 for DB role=4 user must be blocked on links.'
        );
        $this->assertTrue(
            in_array($resAudit->getStatusCode(), [403, 302], true),
            'Tampered session role=8 for DB role=4 user must be blocked on audit-logs.'
        );
    }

    public function test_session_without_backend_logined_true_is_rejected_and_logout_without_csrf_returns_419(): void
    {
        $programmer = FoundationFixtures::createProgrammer();

        $this->withSession([
            'backend_user_id' => $programmer->id,
            'backend_username' => $programmer->username,
            'backend_user_type' => 8,
            'backend_email' => $programmer->email,
            'backend_logined' => false,
        ]);

        $this->get('/new-backend/dashboard')->assertStatus(302)->assertRedirect('/new-backend-login');

        $this->actingAsProgrammer();
        $this->withCsrfProtection();
        $this->post('/new-backend-logout', [])->assertStatus(419);
    }

    /* =========================================================================
     *  FEATURE #6: Staff Profile & Password Boundaries (7 tests)
     * ========================================================================= */

    public function test_staff_password_update_rejects_wrong_current_password(): void
    {
        $staff = $this->actingAsMaster(['plain_password' => 'CorrectCurrent123!']);
        $originalHash = $staff->password;

        $pwUrl = $this->resolveRouteUrl(
            ['new-backend.staff_update_password', 'new-backend.staff-profile.password', 'staff_update_password'],
            '/new-backend/staff-profile/password'
        );

        $res = $this->sendWriteRequest($pwUrl, [
            '_token' => $this->csrfToken(),
            'current_password' => 'WrongCurrent999!',
            'password' => 'NewPassword123!',
            'password_confirmation' => 'NewPassword123!',
        ]);

        $this->assertTrue(in_array($res->getStatusCode(), [302, 422], true));
        $this->assertSame($originalHash, DB::table('users')->where('id', $staff->id)->value('password'));
    }

    public function test_staff_password_update_rejects_short_password_under_8_chars(): void
    {
        $staff = $this->actingAsMaster(['plain_password' => 'CurrentPass123!']);
        $originalHash = $staff->password;

        $pwUrl = $this->resolveRouteUrl(
            ['new-backend.staff_update_password', 'new-backend.staff-profile.password', 'staff_update_password'],
            '/new-backend/staff-profile/password'
        );

        $res = $this->sendWriteRequest($pwUrl, [
            '_token' => $this->csrfToken(),
            'current_password' => 'CurrentPass123!',
            'password' => 'short1',
            'password_confirmation' => 'short1',
        ]);

        $this->assertTrue(in_array($res->getStatusCode(), [302, 422], true));
        if ($res->getStatusCode() === 302) {
            $res->assertSessionHasErrors('password');
        }
        $this->assertSame($originalHash, DB::table('users')->where('id', $staff->id)->value('password'));
    }

    public function test_staff_password_update_rejects_mismatched_password_confirmation(): void
    {
        $staff = $this->actingAsProgrammer(['plain_password' => 'CurrentPass123!']);
        $originalHash = $staff->password;

        $pwUrl = $this->resolveRouteUrl(
            ['new-backend.staff_update_password', 'new-backend.staff-profile.password', 'staff_update_password'],
            '/new-backend/staff-profile/password'
        );

        $res = $this->sendWriteRequest($pwUrl, [
            '_token' => $this->csrfToken(),
            'current_password' => 'CurrentPass123!',
            'password' => 'ValidNewPass123!',
            'password_confirmation' => 'MismatchPass999!',
        ]);

        $this->assertTrue(in_array($res->getStatusCode(), [302, 422], true));
        if ($res->getStatusCode() === 302) {
            $res->assertSessionHasErrors('password');
        }
        $this->assertSame($originalHash, DB::table('users')->where('id', $staff->id)->value('password'));
    }

    public function test_staff_profile_update_blocks_mass_assignment_escalation_of_user_type_or_status(): void
    {
        $master = $this->actingAsMaster(['user_type' => 4, 'status' => 1, 'level' => 3]);
        $profileUrl = $this->resolveRouteUrl(['new-backend.staff_profile', 'new-backend.staff-profile', 'staff_profile'], '/new-backend/staff-profile');

        $this->sendWriteRequest($profileUrl, [
            '_token' => $this->csrfToken(),
            'username' => 'TamperAttemptUser',
            'user_type' => 8,
            'status' => 0,
            'level' => 99,
        ]);

        $reloaded = DB::table('users')->where('id', $master->id)->first();
        $this->assertSame(4, (int) $reloaded->user_type);
        $this->assertSame(1, (int) $reloaded->status);
        $this->assertSame(3, (int) $reloaded->level);
    }

    public function test_staff_profile_and_password_prevent_idor_targeting_another_staff_id(): void
    {
        $otherAdmin = FoundationFixtures::createProgrammer([
            'username' => 'UntouchedProgrammer',
            'plain_password' => 'UntouchedPass123!',
        ]);
        $otherOriginalHash = $otherAdmin->password;

        $this->actingAsMaster(['plain_password' => 'MasterPass123!']);

        $profileUrl = $this->resolveRouteUrl(['new-backend.staff_profile', 'new-backend.staff-profile', 'staff_profile'], '/new-backend/staff-profile');
        $pwUrl = $this->resolveRouteUrl(
            ['new-backend.staff_update_password', 'new-backend.staff-profile.password', 'staff_update_password'],
            '/new-backend/staff-profile/password'
        );

        $this->sendWriteRequest($profileUrl, [
            '_token' => $this->csrfToken(),
            'id' => $otherAdmin->id,
            'username' => 'HijackedName',
        ]);

        $this->sendWriteRequest($pwUrl, [
            '_token' => $this->csrfToken(),
            'id' => $otherAdmin->id,
            'current_password' => 'MasterPass123!',
            'password' => 'HijackedPass999!',
            'password_confirmation' => 'HijackedPass999!',
        ]);

        $reloadedOther = DB::table('users')->where('id', $otherAdmin->id)->first();
        $this->assertSame('UntouchedProgrammer', $reloadedOther->username);
        $this->assertSame($otherOriginalHash, $reloadedOther->password);
    }

    public function test_staff_profile_update_validates_username_and_phone_boundaries(): void
    {
        $master = $this->actingAsMaster([
            'username' => 'ValidOriginalName',
            'phone' => '0812345678',
        ]);
        $profileUrl = $this->resolveRouteUrl(['new-backend.staff_profile', 'new-backend.staff-profile', 'staff_profile'], '/new-backend/staff-profile');

        $res = $this->sendWriteRequest($profileUrl, [
            '_token' => $this->csrfToken(),
            'username' => '',
            'phone' => str_repeat('9', 260),
        ]);

        $this->assertTrue(in_array($res->getStatusCode(), [302, 422], true));
        $reloaded = DB::table('users')->where('id', $master->id)->first();
        $this->assertSame('ValidOriginalName', $reloaded->username);
        $this->assertSame('0812345678', $reloaded->phone);
    }

    public function test_staff_profile_and_password_reject_missing_or_invalid_csrf_with_419(): void
    {
        $this->actingAsMaster(['plain_password' => 'StaffPass123!']);
        $profileUrl = $this->resolveRouteUrl(['new-backend.staff_profile', 'new-backend.staff-profile', 'staff_profile'], '/new-backend/staff-profile');
        $pwUrl = $this->resolveRouteUrl(
            ['new-backend.staff_update_password', 'new-backend.staff-profile.password', 'staff_update_password'],
            '/new-backend/staff-profile/password'
        );

        $this->withCsrfProtection();

        $this->sendWriteRequest($profileUrl, [
            'username' => 'NoCsrfUpdate',
        ])->assertStatus(419);

        $this->sendWriteRequest($pwUrl, [
            '_token' => 'wrong-token-abc',
            'current_password' => 'StaffPass123!',
            'password' => 'NewStaffPass123!',
            'password_confirmation' => 'NewStaffPass123!',
        ])->assertStatus(419);
    }

    /* =========================================================================
     *  FEATURE #7: Audit Logging Boundaries (5 tests)
     * ========================================================================= */

    public function test_audit_log_redacts_pii_and_secret_fields_email_phone_address_body_tokens(): void
    {
        $this->actingAsProgrammer();

        $this->assertTrue(
            class_exists(\App\Services\NewBackend\AuditLogger::class),
            'Expected App\\Services\\NewBackend\\AuditLogger class to exist.'
        );

        $sensitiveInputs = [
            'password' => 'SensitivePass123!',
            'current_password' => 'OldSensitivePass123!',
            'password_confirmation' => 'SensitivePass123!',
            'token' => 'secret-csrf-token-9876',
            'email' => 'private.person@example.com',
            'phone' => '0897654321',
            'address1' => '999 Confidential Road',
            'body' => 'Confidential email body payload',
        ];

        \App\Services\NewBackend\AuditLogger::log('pii_redaction_probe', 'users', 1, $sensitiveInputs);

        $entry = DB::table('audit_logs')->where('action', 'pii_redaction_probe')->latest('id')->first();
        $this->assertNotNull($entry);

        $details = (string) $entry->details;
        foreach ($sensitiveInputs as $value) {
            $this->assertStringNotContainsString($value, $details);
        }
    }

    public function test_audit_logs_viewer_is_read_only_for_programmer(): void
    {
        $this->actingAsProgrammer();
        $auditUrl = $this->resolveRouteUrl(['new-backend.audit_logs', 'new-backend.audit-logs'], '/new-backend/audit-logs');

        $postRes = $this->post($auditUrl, ['action' => 'tamper']);
        $this->assertTrue(in_array($postRes->getStatusCode(), [404, 405], true));

        $delRes = $this->delete($auditUrl . '/1');
        $this->assertTrue(in_array($delRes->getStatusCode(), [404, 405], true));
    }

    public function test_audit_log_captures_ip_address_and_user_agent_on_http_requests(): void
    {
        $admin = FoundationFixtures::createProgrammer(['plain_password' => 'AgentCheck123!']);

        $this->post('/new-backend-login', [
            'email' => $admin->email,
            'password' => 'AgentCheck123!',
        ], [
            'REMOTE_ADDR' => '10.20.30.40',
            'HTTP_USER_AGENT' => 'DuckE2EAgent/7.4',
        ])->assertStatus(302);

        $entry = DB::table('audit_logs')->where('user_id', $admin->id)->latest('id')->first();
        $this->assertNotNull($entry);
        $this->assertSame('10.20.30.40', $entry->ip_address);
        $this->assertStringContainsString('DuckE2EAgent/7.4', (string) $entry->user_agent);
    }

    public function test_audit_logs_preserve_history_ordered_desc_with_pagination(): void
    {
        $programmer = $this->actingAsProgrammer();
        $auditUrl = $this->resolveRouteUrl(['new-backend.audit_logs', 'new-backend.audit-logs'], '/new-backend/audit-logs');

        for ($i = 1; $i <= 35; $i++) {
            DB::table('audit_logs')->insert([
                'user_id' => $programmer->id,
                'user_type' => 8,
                'action' => 'seq_action_' . str_pad((string) $i, 2, '0', STR_PAD_LEFT),
                'target_type' => 'system',
                'target_id' => (string) $i,
                'details' => json_encode(['seq' => $i]),
                'ip_address' => '127.0.0.1',
                'user_agent' => 'PHPUnit',
                'created_at' => date('Y-m-d H:i:s', time() + $i),
                'updated_at' => date('Y-m-d H:i:s', time() + $i),
            ]);
        }

        $page1 = $this->get($auditUrl);
        $page1->assertStatus(200);
        $page1->assertSee('seq_action_35');

        $page2 = $this->get($auditUrl . '?page=2');
        $page2->assertStatus(200);
        $page2->assertSee('seq_action_01');
    }

    public function test_failed_password_change_validation_never_logs_plaintext_secrets(): void
    {
        $staff = $this->actingAsMaster(['plain_password' => 'RealMasterPass123!']);
        $originalHash = $staff->password;
        $pwUrl = $this->resolveRouteUrl(
            ['new-backend.staff_update_password', 'new-backend.staff-profile.password', 'staff_update_password'],
            '/new-backend/staff-profile/password'
        );

        $badCurrent = 'BadCurrentSecretXYZ!';
        $badNew = 'AttemptNewSecretABC!';

        $res = $this->sendWriteRequest($pwUrl, [
            '_token' => $this->csrfToken(),
            'current_password' => $badCurrent,
            'password' => $badNew,
            'password_confirmation' => $badNew,
        ]);

        $this->assertTrue(in_array($res->getStatusCode(), [302, 422], true));
        $this->assertSame($originalHash, DB::table('users')->where('id', $staff->id)->value('password'));

        $logs = DB::table('audit_logs')->get();
        foreach ($logs as $row) {
            $details = (string) $row->details;
            $this->assertStringNotContainsString($badCurrent, $details);
            $this->assertStringNotContainsString($badNew, $details);
        }
    }

    /* =========================================================================
     *  FEATURE #8: Existing Production & Dashboard Boundaries (6 tests)
     * ========================================================================= */

    public function test_save_queue_rejects_zero_negative_qty_and_invalid_status_or_priority(): void
    {
        $this->actingAsMaster();

        $this->postJson('/new-backend/queue/save', [
            'title' => 'Zero Qty Queue',
            'qty' => 0,
            'status' => 'queued',
            'priority' => 'normal',
        ])->assertStatus(422);

        $this->postJson('/new-backend/queue/save', [
            'title' => 'Negative Qty Queue',
            'qty' => -5,
            'status' => 'queued',
            'priority' => 'normal',
        ])->assertStatus(422);

        $this->postJson('/new-backend/queue/save', [
            'title' => 'Bad Enum Queue',
            'qty' => 5,
            'status' => 'bogus_status',
            'priority' => 'critical_invalid',
        ])->assertStatus(422);

        $this->assertSame(0, DB::table('production_queues')->count());
    }

    public function test_adjust_stock_clamps_current_qty_at_zero_on_large_negative_delta_and_syncs_product(): void
    {
        $this->actingAsMaster();
        $seeded = FoundationFixtures::seedOperationalData();
        $stockId = $seeded['stock_ids'][0]; // current_qty = 3
        $productId = $seeded['product_id'];

        $res = $this->postJson('/new-backend/stock/' . $stockId . '/adjust', [
            'delta' => -50,
        ]);

        $res->assertStatus(200)->assertJson(['ok' => true]);
        $this->assertSame(0, (int) $res->json('stock.current_qty'));
        $this->assertSame(0, (int) DB::table('inventory_stocks')->where('id', $stockId)->value('current_qty'));
        $this->assertSame(0, (int) DB::table('product')->where('id', $productId)->value('amount_units'));
    }

    public function test_save_machine_schedule_rejects_utilization_outside_0_to_100_and_invalid_task_type(): void
    {
        $this->actingAsMaster();

        $this->postJson('/new-backend/machine/save', [
            'machine_code' => 'MC-BVA-1',
            'machine_name' => 'Test Machine',
            'task_title' => 'Over Util',
            'task_type' => 'production',
            'status' => 'running',
            'utilization_pct' => 150,
        ])->assertStatus(422);

        $this->postJson('/new-backend/machine/save', [
            'machine_code' => 'MC-BVA-2',
            'machine_name' => 'Test Machine',
            'task_title' => 'Under Util',
            'task_type' => 'production',
            'status' => 'running',
            'utilization_pct' => -1,
        ])->assertStatus(422);

        $this->postJson('/new-backend/machine/save', [
            'machine_code' => 'MC-BVA-3',
            'machine_name' => 'Test Machine',
            'task_title' => 'Bad Type',
            'task_type' => 'invalid_type',
            'status' => 'running',
            'utilization_pct' => 50,
        ])->assertStatus(422);

        $this->assertSame(0, DB::table('machine_schedules')->count());
    }

    public function test_update_status_on_nonexistent_queue_stock_machine_order_or_quotation_returns_404(): void
    {
        $this->actingAsMaster();

        $this->postJson('/new-backend/queue/999999/status', ['status' => 'completed'])->assertStatus(404);
        $this->postJson('/new-backend/stock/999999/adjust', ['delta' => 1])->assertStatus(404);
        $this->postJson('/new-backend/machine/999999/status', ['status' => 'running'])->assertStatus(404);
        $this->postJson('/new-backend/order/999999/status', ['status' => 2])->assertStatus(404);
        $this->postJson('/new-backend/quotation/999999/status', ['status' => 1])->assertStatus(404);
    }

    public function test_order_status_ignores_out_of_range_values_and_machine_paused_resets_utilization(): void
    {
        $this->actingAsMaster();
        $seeded = FoundationFixtures::seedOperationalData();
        $orderId = $seeded['order_ids'][1]; // initial status = 0
        $machineId = $seeded['machine_ids'][0]; // initial utilization_pct = 90

        $orderRes = $this->postJson('/new-backend/order/' . $orderId . '/status', ['status' => 99]);
        $this->assertTrue(in_array($orderRes->getStatusCode(), [200, 422], true));
        $this->assertSame(0, (int) DB::table('purchase_order')->where('id', $orderId)->value('status'));

        $this->postJson('/new-backend/machine/' . $machineId . '/status', ['status' => 'paused'])
            ->assertStatus(200)
            ->assertJson(['ok' => true]);
        $this->assertSame(0, (int) DB::table('machine_schedules')->where('id', $machineId)->value('utilization_pct'));
    }

    public function test_production_queue_save_rejects_missing_or_invalid_csrf_token_with_419(): void
    {
        $this->actingAsMaster();
        $this->withCsrfProtection();

        $this->postJson('/new-backend/queue/save', [
            'title' => 'No CSRF Queue',
            'qty' => 2,
            'status' => 'queued',
            'priority' => 'normal',
        ])->assertStatus(419);

        $this->postJson('/new-backend/queue/save', [
            'title' => 'Bad CSRF Queue',
            'qty' => 2,
            'status' => 'queued',
            'priority' => 'normal',
        ], [
            'X-CSRF-TOKEN' => 'tampered-csrf-header',
        ])->assertStatus(419);

        $this->assertSame(0, DB::table('production_queues')->count());
    }
}
