<?php

namespace Tests\Feature\NewBackend;

use App\Http\Controllers\NewBackend\MemberController;
use App\Http\Middleware\VerifyCsrfToken;
use App\Models\AuditLog;
use App\Models\address;
use App\Models\purchase_order;
use App\Models\quatation;
use App\Models\users;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class MembersTest extends TestCase
{
    use RefreshDatabase;

    protected function createStaff(array $overrides = []): users
    {
        $defaults = [
            'name' => '',
            'username' => 'staff_' . uniqid(),
            'email' => 'staff_' . uniqid() . '@duckriders.test',
            'password' => Hash::make('StaffPass123!'),
            'prefix' => 'คุณ',
            'firstname' => 'แอดมิน',
            'surname' => 'ระบบ',
            'phone' => '0891112222',
            'level' => 1,
            'user_type' => 4,
            'status' => 1,
            'email_verify' => 1,
        ];

        return users::create(array_merge($defaults, $overrides));
    }

    protected function createMember(array $overrides = []): users
    {
        $defaults = [
            'name' => '',
            'username' => 'member_' . uniqid(),
            'email' => 'member_' . uniqid() . '@example.com',
            'password' => Hash::make('MemberPass123!'),
            'prefix' => 'คุณ',
            'firstname' => 'สมชาย',
            'surname' => 'ใจดี',
            'phone' => '0812341234',
            'level' => 1,
            'user_type' => 1,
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

    public function test_guest_and_customer_are_denied_while_role_4_and_role_8_are_allowed()
    {
        $member = $this->createMember();
        $role4 = $this->createStaff(['user_type' => 4]);
        $role8 = $this->createStaff(['user_type' => 8]);

        // Unauthenticated requests
        $this->get('/new-backend/members')->assertRedirect('/new-backend-login');
        $this->get('/new-backend/members/create')->assertRedirect('/new-backend-login');
        $this->get('/new-backend/members/' . $member->id)->assertRedirect('/new-backend-login');
        $this->get('/new-backend/members/' . $member->id . '/edit')->assertRedirect('/new-backend-login');
        $this->getJson('/new-backend/members')->assertStatus(401);
        $this->postJson('/new-backend/members', [])->assertStatus(401);

        // Customer session (user_type = 1) denied
        $this->actingAsStaff($member)->get('/new-backend/members')->assertRedirect('/new-backend-login');
        $this->actingAsStaff($member)->getJson('/new-backend/members')->assertStatus(403);
        $this->actingAsStaff($member)->postJson('/new-backend/members', [])->assertStatus(403);

        // Both Role 4 and Role 8 allowed
        foreach ([$role4, $role8] as $staff) {
            $this->actingAsStaff($staff)->get('/new-backend/members')->assertStatus(200);
            $this->actingAsStaff($staff)->get('/new-backend/members/create')->assertStatus(200);
            $this->actingAsStaff($staff)->get('/new-backend/members/' . $member->id)->assertStatus(200);
            $this->actingAsStaff($staff)->get('/new-backend/members/' . $member->id . '/edit')->assertStatus(200);
        }
    }

    public function test_pdpa_pii_masking_and_no_inline_js_or_url_pii_leaks_on_member_list()
    {
        $this->assertSame('m***@domain.com', MemberController::maskEmail('member@domain.com'));
        $this->assertSame('-', MemberController::maskEmail(''));
        $this->assertSame('08x-xxx-1234', MemberController::maskPhone('0812341234'));
        $this->assertSame('02x-xxx-4404', MemberController::maskPhone('021034404'));
        $this->assertSame('1xx4', MemberController::maskPhone('1234'));
        $this->assertSame('xx', MemberController::maskPhone('12'));
        $this->assertSame('x', MemberController::maskPhone('9'));
        $this->assertSame('-', MemberController::maskPhone(''));

        $staff = $this->createStaff(['user_type' => 4]);
        $member = $this->createMember([
            'email' => 'member@example.com',
            'phone' => '0812341234',
            'username' => 'pdpa_user',
        ]);

        $response = $this->actingAsStaff($staff)->get('/new-backend/members');
        $response->assertStatus(200);
        $response->assertSee('m***@example.com');
        $response->assertSee('08x-xxx-1234');
        $response->assertDontSee('member@example.com');
        $response->assertDontSee('0812341234');
        $response->assertDontSee('modal_toggle');
        $response->assertDontSee('/backend/member_');
        $response->assertSee('/new-backend/members/create');
        $response->assertSee('/new-backend/members/' . $member->id);
    }

    public function test_server_side_pagination_and_session_backed_filters_preserve_no_pii_in_urls()
    {
        $staff = $this->createStaff(['user_type' => 4]);

        for ($i = 1; $i <= 18; $i++) {
            $this->createMember([
                'username' => 'user_' . sprintf('%02d', $i),
                'email' => 'batch_' . $i . '@example.com',
                'phone' => '0810000' . sprintf('%03d', $i),
                'level' => ($i % 3) + 1,
                'status' => ($i % 2),
            ]);
        }

        // Page 1 shows 15 items, page 2 shows 3 items; staff never listed
        $page1 = $this->actingAsStaff($staff)->get('/new-backend/members');
        $page1->assertStatus(200);
        $this->assertSame(15, $page1->viewData('members')->count());
        $this->assertSame(18, $page1->viewData('members')->total());

        $page2 = $this->actingAsStaff($staff)->get('/new-backend/members?page=2');
        $page2->assertStatus(200);
        $this->assertSame(3, $page2->viewData('members')->count());

        // Non-PII GET filters for level and status
        $filtered = $this->actingAsStaff($staff)->get('/new-backend/members?level=2&status=0');
        $filtered->assertStatus(200);
        foreach ($filtered->viewData('members') as $item) {
            $this->assertSame(2, (int) $item->level);
            $this->assertSame(0, (int) $item->status);
            $this->assertSame(1, (int) $item->user_type);
        }

        // POST keyword search stores query in session and redirects WITHOUT PII in URL
        $filterRes = $this->actingAsStaff($staff)->post('/new-backend/members/filter', [
            'q' => 'batch_17@example.com',
        ]);
        $filterRes->assertRedirect('/new-backend/members');
        $this->assertSame('batch_17@example.com', session('members_filter_q'));

        $searchView = $this->actingAsStaff($staff)->get('/new-backend/members');
        $searchView->assertStatus(200);
        $this->assertSame(1, $searchView->viewData('members')->total());
        $searchView->assertSee('b***@example.com');
        $searchView->assertDontSee('batch_17@example.com');

        // Reset filter clears session search
        $resetRes = $this->actingAsStaff($staff)->post('/new-backend/members/filter', [
            'reset' => '1',
        ]);
        $resetRes->assertRedirect('/new-backend/members');
        $this->assertNull(session('members_filter_q'));

        $afterReset = $this->actingAsStaff($staff)->get('/new-backend/members');
        $this->assertSame(18, $afterReset->viewData('members')->total());
    }

    public function test_strict_user_type_1_scoping_blocks_staff_idor_with_404()
    {
        $operator = $this->createStaff(['user_type' => 4]);
        $targetRole4 = $this->createStaff([
            'user_type' => 4,
            'email' => 'target4@duckriders.test',
            'username' => 'target_role4',
        ]);
        $targetRole8 = $this->createStaff([
            'user_type' => 8,
            'email' => 'target8@duckriders.test',
            'username' => 'target_role8',
        ]);

        foreach ([$targetRole4, $targetRole8] as $staffTarget) {
            $this->actingAsStaff($operator)->get('/new-backend/members/' . $staffTarget->id)->assertStatus(404);
            $this->actingAsStaff($operator)->get('/new-backend/members/' . $staffTarget->id . '/edit')->assertStatus(404);
            $this->actingAsStaff($operator)->put('/new-backend/members/' . $staffTarget->id, [
                'email' => 'hacked@example.com',
                'phone' => '0899999999',
                'level' => 1,
                'status' => 0,
            ])->assertStatus(404);
            $this->actingAsStaff($operator)->put('/new-backend/members/' . $staffTarget->id . '/status', [
                'status' => 0,
            ])->assertStatus(404);
            $this->actingAsStaff($operator)->put('/new-backend/members/' . $staffTarget->id . '/password', [
                'password' => 'HackedPass99!',
                'password_confirmation' => 'HackedPass99!',
            ])->assertStatus(404);
            $this->actingAsStaff($operator)->delete('/new-backend/members/' . $staffTarget->id)->assertStatus(404);
            $this->actingAsStaff($operator)->post('/new-backend/members/' . $staffTarget->id . '/addresses', [
                'address1' => '123 Street',
                'address2' => 'District',
                'address3' => 'Bangkok',
                'postcode' => '10110',
            ])->assertStatus(404);

            $fresh = $staffTarget->fresh();
            $this->assertNotNull($fresh);
            $this->assertSame(1, (int) $fresh->status);
            $this->assertTrue(Hash::check('StaffPass123!', $fresh->password));
        }
    }

    public function test_members_crud_validation_mass_assignment_protection_and_delete_guard()
    {
        $staff = $this->createStaff(['user_type' => 4]);

        // Validation errors on store
        $this->actingAsStaff($staff)
            ->from('/new-backend/members/create')
            ->post('/new-backend/members', [
                'email' => 'not-an-email',
                'phone' => '123',
                'level' => 9,
                'status' => 5,
                'password' => 'short',
                'password_confirmation' => 'mismatch',
            ])
            ->assertSessionHasErrors(['email', 'phone', 'level', 'status', 'password']);

        // Create member (attempting user_type=8 tampering must stay 1)
        $createRes = $this->actingAsStaff($staff)->post('/new-backend/members', [
            'username' => 'somchai_new',
            'prefix' => 'นาย',
            'firstname' => 'สมชาย',
            'surname' => 'ทดสอบ',
            'email' => 'somchai.new@example.com',
            'phone' => '0819876543',
            'level' => 2,
            'status' => 1,
            'user_type' => 8,
            'password' => 'StrongPass123!',
            'password_confirmation' => 'StrongPass123!',
        ]);

        $member = users::where('email', 'somchai.new@example.com')->first();
        $this->assertNotNull($member);
        $createRes->assertRedirect('/new-backend/members/' . $member->id);
        $this->assertSame(1, (int) $member->user_type);
        $this->assertSame(1, (int) $member->email_verify);
        $this->assertSame(2, (int) $member->level);
        $this->assertTrue(Hash::check('StrongPass123!', $member->password));

        // Duplicate email rejected
        $this->actingAsStaff($staff)
            ->from('/new-backend/members/create')
            ->post('/new-backend/members', [
                'email' => 'somchai.new@example.com',
                'phone' => '0819876543',
                'level' => 1,
                'status' => 1,
                'password' => 'StrongPass123!',
                'password_confirmation' => 'StrongPass123!',
            ])
            ->assertSessionHasErrors(['email']);

        // AuditLog for create must contain zero PII or password
        $createLog = AuditLog::where('action', 'member_created')->where('target_id', (string) $member->id)->first();
        $this->assertNotNull($createLog);
        $encodedCreateDetails = json_encode($createLog->details);
        $this->assertNotFalse($encodedCreateDetails);
        $this->assertStringNotContainsString('somchai.new@example.com', $encodedCreateDetails);
        $this->assertStringNotContainsString('0819876543', $encodedCreateDetails);
        $this->assertStringNotContainsString('StrongPass123!', $encodedCreateDetails);
        $this->assertStringNotContainsString('สมชาย', $encodedCreateDetails);

        // Update member (attempting user_type=8 tampering must stay 1)
        $this->actingAsStaff($staff)
            ->put('/new-backend/members/' . $member->id, [
                'username' => 'somchai_updated',
                'prefix' => 'คุณ',
                'firstname' => 'สมปอง',
                'surname' => 'พัฒนา',
                'email' => 'somchai.new@example.com',
                'phone' => '0891112233',
                'level' => 3,
                'status' => 1,
                'user_type' => 8,
            ])
            ->assertRedirect('/new-backend/members/' . $member->id);

        $member->refresh();
        $this->assertSame('somchai_updated', $member->username);
        $this->assertSame(3, (int) $member->level);
        $this->assertSame(1, (int) $member->user_type);

        $updateLog = AuditLog::where('action', 'member_updated')->where('target_id', (string) $member->id)->first();
        $this->assertNotNull($updateLog);
        $encodedUpdateDetails = json_encode($updateLog->details);
        $this->assertStringNotContainsString('somchai.new@example.com', $encodedUpdateDetails);
        $this->assertStringNotContainsString('0891112233', $encodedUpdateDetails);
        $this->assertStringNotContainsString('สมปอง', $encodedUpdateDetails);

        // Toggle status
        $this->actingAsStaff($staff)
            ->put('/new-backend/members/' . $member->id . '/status', ['status' => 0])
            ->assertRedirect('/new-backend/members/' . $member->id);
        $this->assertSame(0, (int) $member->fresh()->status);

        // Delete guard: block when purchase_order exists
        $order = purchase_order::create([
            'user_id' => $member->id,
            'order_number' => 'ORD-M3-001',
            'total_cost' => 1500,
            'status' => 3,
        ]);

        $this->actingAsStaff($staff)
            ->delete('/new-backend/members/' . $member->id)
            ->assertRedirect('/new-backend/members/' . $member->id)
            ->assertSessionHas('fail_status');
        $this->assertNotNull($member->fresh());

        // Check show page displays order summary
        $this->actingAsStaff($staff)
            ->get('/new-backend/members/' . $member->id)
            ->assertStatus(200)
            ->assertSee('ORD-M3-001')
            ->assertSee('1,500.00');

        $order->delete();

        // Delete guard: block when quatation exists
        $quote = quatation::create([
            'user_id' => $member->id,
            'name' => 'Quote Test',
            'email' => 'q@example.com',
            'status' => 0,
        ]);

        $this->actingAsStaff($staff)
            ->delete('/new-backend/members/' . $member->id)
            ->assertRedirect('/new-backend/members/' . $member->id)
            ->assertSessionHas('fail_status');
        $this->assertNotNull($member->fresh());

        $quote->delete();

        // Add two addresses, then delete member without order/quote history -> deletes member & addresses
        address::create([
            'user_id' => $member->id,
            'first_name' => 'A',
            'last_name' => 'B',
            'phone' => '0811111111',
            'address1' => '111 Rd',
            'address2' => 'Sub',
            'address3' => 'Bangkok',
            'postcode' => '10110',
        ]);
        address::create([
            'user_id' => $member->id,
            'first_name' => 'A',
            'last_name' => 'B',
            'phone' => '0811111111',
            'address1' => '222 Rd',
            'address2' => 'Sub',
            'address3' => 'Bangkok',
            'postcode' => '10110',
        ]);

        $this->actingAsStaff($staff)
            ->delete('/new-backend/members/' . $member->id)
            ->assertRedirect('/new-backend/members')
            ->assertSessionHas('red_status');

        $this->assertDatabaseMissing('users', ['id' => $member->id]);
        $this->assertSame(0, address::where('user_id', $member->id)->count());
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'member_deleted',
            'target_id' => (string) $member->id,
        ]);
    }

    public function test_multi_address_crud_validation_and_cross_member_idor_protection()
    {
        $staff = $this->createStaff(['user_type' => 4]);
        $memberA = $this->createMember([
            'firstname' => 'กานต์',
            'surname' => 'เอ',
            'phone' => '0812223333',
        ]);
        $memberB = $this->createMember([
            'firstname' => 'บี',
            'surname' => 'ทดสอบ',
            'phone' => '0894445555',
        ]);

        // Validation failure on address
        $this->actingAsStaff($staff)
            ->from('/new-backend/members/' . $memberA->id)
            ->post('/new-backend/members/' . $memberA->id . '/addresses', [
                'address1' => '',
                'address2' => '',
                'address3' => '',
                'postcode' => '123',
            ])
            ->assertSessionHasErrors(['address1', 'address2', 'address3', 'postcode']);

        // Create 2 addresses for Member A (first falls back to member's name/phone; second uses explicit values)
        $this->actingAsStaff($staff)
            ->post('/new-backend/members/' . $memberA->id . '/addresses', [
                'address1' => '99/1 ถนนสุขุมวิท',
                'address2' => 'คลองเตย',
                'address3' => 'กรุงเทพมหานคร',
                'postcode' => '10110',
            ])
            ->assertRedirect('/new-backend/members/' . $memberA->id);

        $this->actingAsStaff($staff)
            ->post('/new-backend/members/' . $memberA->id . '/addresses', [
                'first_name' => 'ผู้รับ',
                'last_name' => 'คนที่สอง',
                'phone' => '0823334444',
                'address1' => '88/2 ถนนพระราม 4',
                'address2' => 'ปทุมวัน',
                'address3' => 'กรุงเทพมหานคร',
                'postcode' => '10330',
            ])
            ->assertRedirect('/new-backend/members/' . $memberA->id);

        $addressesA = address::where('user_id', $memberA->id)->orderBy('id')->get();
        $this->assertCount(2, $addressesA);
        $this->assertSame('กานต์', $addressesA[0]->first_name);
        $this->assertSame('0812223333', $addressesA[0]->phone);
        $this->assertSame('ผู้รับ', $addressesA[1]->first_name);
        $this->assertSame('10330', (string) $addressesA[1]->postcode);

        // Update first address
        $this->actingAsStaff($staff)
            ->put('/new-backend/members/' . $memberA->id . '/addresses/' . $addressesA[0]->id, [
                'first_name' => 'กานต์ใหม่',
                'last_name' => 'เอใหม่',
                'phone' => '0856667777',
                'address1' => '100/5 ถนนลาดพร้าว',
                'address2' => 'จตุจักร',
                'address3' => 'กรุงเทพมหานคร',
                'postcode' => '10900',
            ])
            ->assertRedirect('/new-backend/members/' . $memberA->id);

        $addressesA[0]->refresh();
        $this->assertSame('100/5 ถนนลาดพร้าว', $addressesA[0]->address1);
        $this->assertSame('10900', (string) $addressesA[0]->postcode);

        // Cross-member address IDOR blocked (404)
        $addressB = address::create([
            'user_id' => $memberB->id,
            'first_name' => 'บี',
            'last_name' => 'ทดสอบ',
            'phone' => '0894445555',
            'address1' => '555 หมู่ 5',
            'address2' => 'เมือง',
            'address3' => 'เชียงใหม่',
            'postcode' => '50000',
        ]);

        $this->actingAsStaff($staff)
            ->put('/new-backend/members/' . $memberA->id . '/addresses/' . $addressB->id, [
                'address1' => 'Hijacked',
                'address2' => 'Hijacked',
                'address3' => 'Hijacked',
                'postcode' => '99999',
            ])
            ->assertStatus(404);

        $this->actingAsStaff($staff)
            ->delete('/new-backend/members/' . $memberA->id . '/addresses/' . $addressB->id)
            ->assertStatus(404);

        $addressB->refresh();
        $this->assertSame('555 หมู่ 5', $addressB->address1);

        // Delete one address on Member A
        $this->actingAsStaff($staff)
            ->delete('/new-backend/members/' . $memberA->id . '/addresses/' . $addressesA[0]->id)
            ->assertRedirect('/new-backend/members/' . $memberA->id);

        $this->assertDatabaseMissing('address', ['id' => $addressesA[0]->id]);
        $this->assertDatabaseHas('address', ['id' => $addressesA[1]->id]);

        // Audit logs for address operations contain zero PII
        $addrLogs = AuditLog::whereIn('action', [
            'member_address_created',
            'member_address_updated',
            'member_address_deleted',
        ])->get();
        $this->assertCount(4, $addrLogs);
        foreach ($addrLogs as $log) {
            $json = json_encode($log->details);
            $this->assertStringNotContainsString('ลาดพร้าว', $json);
            $this->assertStringNotContainsString('10900', $json);
            $this->assertStringNotContainsString('0856667777', $json);
        }
    }

    public function test_admin_password_reset_enforces_http_method_validation_login_and_zero_pii_audit()
    {
        $staff = $this->createStaff(['user_type' => 4]);
        $member = $this->createMember([
            'email' => 'reset.customer@example.com',
            'password' => Hash::make('OldCustomerPass1!'),
            'status' => 1,
        ]);

        // Strict HTTP methods: GET falls through to Route::fallback (404), POST/DELETE rejected with 405
        $this->actingAsStaff($staff)->get('/new-backend/members/' . $member->id . '/password')->assertStatus(404);
        $this->actingAsStaff($staff)->post('/new-backend/members/' . $member->id . '/password', [])->assertStatus(405);
        $this->actingAsStaff($staff)->delete('/new-backend/members/' . $member->id . '/password')->assertStatus(405);

        // Short password and confirmation mismatch rejected
        $this->actingAsStaff($staff)
            ->from('/new-backend/members/' . $member->id)
            ->put('/new-backend/members/' . $member->id . '/password', [
                'password' => '1234567',
                'password_confirmation' => '1234567',
            ])
            ->assertSessionHasErrors('password');

        $this->actingAsStaff($staff)
            ->from('/new-backend/members/' . $member->id)
            ->put('/new-backend/members/' . $member->id . '/password', [
                'password' => 'NewCustomerPass9!',
                'password_confirmation' => 'DifferentPass9!',
            ])
            ->assertSessionHasErrors('password');

        // Valid password reset
        $this->actingAsStaff($staff)
            ->put('/new-backend/members/' . $member->id . '/password', [
                'password' => 'NewCustomerPass9!',
                'password_confirmation' => 'NewCustomerPass9!',
            ])
            ->assertRedirect('/new-backend/members/' . $member->id);

        $member->refresh();
        $this->assertTrue(Hash::check('NewCustomerPass9!', $member->password));
        $this->assertFalse(Hash::check('OldCustomerPass1!', $member->password));

        $resetLog = AuditLog::where('action', 'member_password_reset')->where('target_id', (string) $member->id)->first();
        $this->assertNotNull($resetLog);
        $this->assertNull($resetLog->details);

        // Verify actual frontend customer login with the newly reset password
        $this->flushSession();
        $this->postJson('/login', [
            'email' => $member->email,
            'password' => 'OldCustomerPass1!',
        ])->assertStatus(401);

        $this->postJson('/login', [
            'email' => $member->email,
            'password' => 'NewCustomerPass9!',
        ])->assertStatus(200)->assertJson(['ok' => true]);
    }

    public function test_member_mutation_routes_enforce_csrf_and_reject_missing_token_with_419()
    {
        $staff = $this->createStaff(['user_type' => 4]);
        $member = $this->createMember();

        // Bind VerifyCsrfToken with runningUnitTests() disabled so full CSRF check runs
        $this->app->bind(VerifyCsrfToken::class, function ($app) {
            return new class($app, $app->make('encrypter')) extends VerifyCsrfToken {
                protected function runningUnitTests()
                {
                    return false;
                }
            };
        });

        // Missing CSRF token must fail with 419
        $this->actingAsStaff($staff)->post('/new-backend/members', [
            'email' => 'csrf@example.com',
            'phone' => '0812345678',
            'level' => 1,
            'status' => 1,
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])->assertStatus(419);

        $this->actingAsStaff($staff)->put('/new-backend/members/' . $member->id . '/password', [
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])->assertStatus(419);

        $this->actingAsStaff($staff)->delete('/new-backend/members/' . $member->id)->assertStatus(419);

        // Confirm all member mutation routes exist with strict POST/PUT/DELETE methods
        $routes = Route::getRoutes();
        $this->assertContains('POST', $routes->getByName('new-backend.members.store')->methods());
        $this->assertContains('POST', $routes->getByName('new-backend.members.filter')->methods());
        $this->assertContains('PUT', $routes->getByName('new-backend.members.update')->methods());
        $this->assertContains('PUT', $routes->getByName('new-backend.members.status')->methods());
        $this->assertContains('DELETE', $routes->getByName('new-backend.members.destroy')->methods());
        $this->assertContains('PUT', $routes->getByName('new-backend.members.password')->methods());
        $this->assertContains('POST', $routes->getByName('new-backend.members.addresses.store')->methods());
        $this->assertContains('PUT', $routes->getByName('new-backend.members.addresses.update')->methods());
        $this->assertContains('DELETE', $routes->getByName('new-backend.members.addresses.destroy')->methods());
    }
}
