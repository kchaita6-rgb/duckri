<?php

namespace Tests\E2E\Members;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\E2E\E2ETestCase;
use Tests\E2E\Fixtures\CommerceMemberFixtures;

class Tier2MembersBoundaryTest extends E2ETestCase
{
    /**
     * Send an HTTP write request to a parameterized route using its registered verb.
     *
     * @param  array<string, mixed>  $data
     * @param  array<int, string>    $preferredMethods
     * @param  array<string, string> $headers
     * @return \Illuminate\Testing\TestResponse
     */
    protected function sendParameterizedWrite(
        string $uri,
        array $data = [],
        array $preferredMethods = ['PUT', 'PATCH', 'POST'],
        array $headers = []
    ) {
        $method = CommerceMemberFixtures::resolveHttpMethodForUri($uri, $preferredMethods);

        return $this->call(
            $method,
            $uri,
            $data,
            [],
            [],
            $this->transformHeadersToServerVars($headers)
        );
    }

    /**
     * Assert that both missing and invalid CSRF tokens are rejected with HTTP 419.
     *
     * @param  array<string, mixed> $payload
     */
    protected function verifyCsrfRejected(string $method, string $uri, array $payload = []): void
    {
        $cleanPayload = $payload;
        unset($cleanPayload['_token']);

        $this->withCsrfProtection();

        try {
            $missingRes = $this->call($method, $uri, $cleanPayload);
            $missingRes->assertStatus(419);

            $invalidPayload = array_merge($cleanPayload, ['_token' => 'invalid-csrf-token-xyz']);
            $invalidRes = $this->call($method, $uri, $invalidPayload);
            $invalidRes->assertStatus(419);
        } finally {
            $this->withoutCsrfProtection();
        }
    }

    protected function resolveMemberPasswordResetEndpoint(int $memberId): string
    {
        $named = CommerceMemberFixtures::resolveParameterizedUrl(
            ['new-backend.members.password', 'new-backend.members.reset-password'],
            [$memberId],
            ''
        );
        if ($named !== '') {
            return $named;
        }

        $candidates = [
            '/new-backend/members/' . $memberId . '/password',
            '/new-backend/members/' . $memberId . '/reset-password',
        ];
        foreach (['PUT', 'PATCH', 'POST'] as $verb) {
            foreach ($candidates as $candidate) {
                if (CommerceMemberFixtures::routeExistsForUriAndMethod($candidate, $verb)) {
                    return $candidate;
                }
            }
        }

        return $candidates[0];
    }

    /* =========================================================================
     *  FEATURE #12: Members CRUD & PDPA/PII Boundaries (6 tests)
     * ========================================================================= */

    public function test_member_endpoints_block_staff_idor_targeting_role_4_and_8_users(): void
    {
        $this->actingAsProgrammer();

        $masterTarget = CommerceMemberFixtures::createStaffTarget(4, [
            'firstname' => 'UntouchedMaster',
            'email' => 'idor.master@duckriders.test',
        ]);
        $progTarget = CommerceMemberFixtures::createStaffTarget(8, [
            'firstname' => 'UntouchedProg',
            'email' => 'idor.prog@duckriders.test',
        ]);

        foreach ([$masterTarget, $progTarget] as $staff) {
            $showRes = $this->get('/new-backend/members/' . $staff->id);
            $this->assertTrue(in_array($showRes->getStatusCode(), [403, 404], true));

            $editRes = $this->get('/new-backend/members/' . $staff->id . '/edit');
            $this->assertTrue(in_array($editRes->getStatusCode(), [403, 404], true));

            $updateRes = $this->sendParameterizedWrite('/new-backend/members/' . $staff->id, [
                '_token' => $this->csrfToken(),
                'firstname' => 'HijackedStaff',
                'email' => $staff->email,
                'phone' => '0800000000',
                'level' => 1,
                'status' => 0,
            ]);
            $this->assertTrue(in_array($updateRes->getStatusCode(), [403, 404], true));

            $deleteRes = $this->delete('/new-backend/members/' . $staff->id, [
                '_token' => $this->csrfToken(),
            ]);
            $this->assertTrue(in_array($deleteRes->getStatusCode(), [403, 404], true));

            $this->assertDatabaseHas('users', [
                'id' => $staff->id,
                'firstname' => $staff->firstname,
                'user_type' => $staff->user_type,
                'status' => 1,
            ]);
        }
    }

    public function test_member_create_and_update_block_privilege_escalation_and_duplicate_email(): void
    {
        $this->actingAsMaster();

        $existing = CommerceMemberFixtures::createMember([
            'email' => 'unique.member@duckriders.test',
        ]);

        // Attempt privilege escalation via user_type=8 on create
        $this->post('/new-backend/members', [
            '_token' => $this->csrfToken(),
            'prefix' => 'นาย',
            'firstname' => 'Escalation',
            'surname' => 'Attempt',
            'email' => 'escalated.member@duckriders.test',
            'phone' => '0812345678',
            'level' => 1,
            'status' => 1,
            'user_type' => 8,
            'password' => 'ValidPass123!',
            'password_confirmation' => 'ValidPass123!',
            'password_confirm' => 'ValidPass123!',
        ]);

        $created = DB::table('users')->where('email', 'escalated.member@duckriders.test')->first();
        $this->assertNotNull($created);
        $this->assertSame(1, (int) $created->user_type, 'Creating member must force user_type=1.');

        // Attempt duplicate email on create
        $dupRes = $this->post('/new-backend/members', [
            '_token' => $this->csrfToken(),
            'firstname' => 'Duplicate',
            'surname' => 'Email',
            'email' => $existing->email,
            'phone' => '0898765432',
            'level' => 1,
            'status' => 1,
            'password' => 'ValidPass123!',
            'password_confirmation' => 'ValidPass123!',
            'password_confirm' => 'ValidPass123!',
        ]);
        $this->assertTrue(in_array($dupRes->getStatusCode(), [302, 422], true));
        $this->assertSame(1, DB::table('users')->where('email', $existing->email)->count());

        // Attempt privilege escalation on update
        $this->sendParameterizedWrite('/new-backend/members/' . $created->id, [
            '_token' => $this->csrfToken(),
            'firstname' => 'Escalation',
            'surname' => 'Updated',
            'email' => $created->email,
            'phone' => '0812345678',
            'level' => 2,
            'status' => 1,
            'user_type' => 4,
        ]);

        $this->assertSame(1, (int) DB::table('users')->where('id', $created->id)->value('user_type'));
    }

    public function test_member_create_and_update_reject_invalid_email_phone_level_status_and_short_password(): void
    {
        $this->actingAsProgrammer();

        $invalidCreatePayloads = [
            // Invalid email
            [
                'email' => 'invalid-email',
                'phone' => '0812345678',
                'level' => 1,
                'status' => 1,
                'password' => 'ValidPass123!',
                'password_confirmation' => 'ValidPass123!',
                'password_confirm' => 'ValidPass123!',
            ],
            // Too short phone (8 digits) & non-numeric phone
            [
                'email' => 'badphone1@duckriders.test',
                'phone' => '08123456',
                'level' => 1,
                'status' => 1,
                'password' => 'ValidPass123!',
                'password_confirmation' => 'ValidPass123!',
                'password_confirm' => 'ValidPass123!',
            ],
            [
                'email' => 'badphone2@duckriders.test',
                'phone' => '081-abc-9999',
                'level' => 1,
                'status' => 1,
                'password' => 'ValidPass123!',
                'password_confirmation' => 'ValidPass123!',
                'password_confirm' => 'ValidPass123!',
            ],
            // Invalid level (0, 9)
            [
                'email' => 'badlevel0@duckriders.test',
                'phone' => '0812345678',
                'level' => 0,
                'status' => 1,
                'password' => 'ValidPass123!',
                'password_confirmation' => 'ValidPass123!',
                'password_confirm' => 'ValidPass123!',
            ],
            [
                'email' => 'badlevel9@duckriders.test',
                'phone' => '0812345678',
                'level' => 9,
                'status' => 1,
                'password' => 'ValidPass123!',
                'password_confirmation' => 'ValidPass123!',
                'password_confirm' => 'ValidPass123!',
            ],
            // Invalid status (2, -1)
            [
                'email' => 'badstatus2@duckriders.test',
                'phone' => '0812345678',
                'level' => 1,
                'status' => 2,
                'password' => 'ValidPass123!',
                'password_confirmation' => 'ValidPass123!',
                'password_confirm' => 'ValidPass123!',
            ],
            [
                'email' => 'badstatusneg@duckriders.test',
                'phone' => '0812345678',
                'level' => 1,
                'status' => -1,
                'password' => 'ValidPass123!',
                'password_confirmation' => 'ValidPass123!',
                'password_confirm' => 'ValidPass123!',
            ],
            // Short 7-char password
            [
                'email' => 'shortpw@duckriders.test',
                'phone' => '0812345678',
                'level' => 1,
                'status' => 1,
                'password' => 'Short12',
                'password_confirmation' => 'Short12',
                'password_confirm' => 'Short12',
            ],
            // Mismatched confirmation
            [
                'email' => 'mismatch@duckriders.test',
                'phone' => '0812345678',
                'level' => 1,
                'status' => 1,
                'password' => 'ValidPass123!',
                'password_confirmation' => 'MismatchPass999!',
                'password_confirm' => 'MismatchPass999!',
            ],
        ];

        foreach ($invalidCreatePayloads as $payload) {
            $res = $this->post('/new-backend/members', array_merge([
                '_token' => $this->csrfToken(),
                'firstname' => 'Invalid',
                'surname' => 'Member',
            ], $payload));

            $this->assertTrue(in_array($res->getStatusCode(), [302, 422], true));
        }

        $this->assertSame(0, DB::table('users')->where('user_type', 1)->count());

        // Update validation must also reject invalid email/phone/level/status and preserve original DB values
        $member = CommerceMemberFixtures::createMember([
            'firstname' => 'OriginalValid',
            'surname' => 'MemberIntact',
            'email' => 'valid.original@duckriders.test',
            'phone' => '0812345678',
            'level' => 2,
            'status' => 1,
        ]);

        $invalidUpdatePayloads = [
            // Invalid email
            [
                'email' => 'not-an-email',
                'phone' => '0812345678',
                'level' => 2,
                'status' => 1,
            ],
            // Invalid phone (too short / non-numeric)
            [
                'email' => $member->email,
                'phone' => '0812345',
                'level' => 2,
                'status' => 1,
            ],
            [
                'email' => $member->email,
                'phone' => '081-xyz-0000',
                'level' => 2,
                'status' => 1,
            ],
            // Invalid level (0, 9)
            [
                'email' => $member->email,
                'phone' => '0812345678',
                'level' => 0,
                'status' => 1,
            ],
            [
                'email' => $member->email,
                'phone' => '0812345678',
                'level' => 9,
                'status' => 1,
            ],
            // Invalid status (2, -1)
            [
                'email' => $member->email,
                'phone' => '0812345678',
                'level' => 2,
                'status' => 2,
            ],
            [
                'email' => $member->email,
                'phone' => '0812345678',
                'level' => 2,
                'status' => -1,
            ],
        ];

        $updateUrl = '/new-backend/members/' . $member->id;
        foreach ($invalidUpdatePayloads as $payload) {
            $res = $this->sendParameterizedWrite($updateUrl, array_merge([
                '_token' => $this->csrfToken(),
                'firstname' => 'MutatedAttempt',
                'surname' => 'MemberMutated',
            ], $payload));

            $this->assertTrue(in_array($res->getStatusCode(), [302, 422], true));
            $this->assertDatabaseHas('users', [
                'id' => $member->id,
                'firstname' => 'OriginalValid',
                'surname' => 'MemberIntact',
                'email' => 'valid.original@duckriders.test',
                'phone' => '0812345678',
                'level' => 2,
                'status' => 1,
                'user_type' => 1,
            ]);
        }
    }

    public function test_member_list_and_html_contain_no_unmasked_pii_or_inline_js_pii_handlers(): void
    {
        $this->actingAsMaster();

        $rawEmail = 'inline.leak.check@duckriders.test';
        $rawPhone = '0898765432';
        CommerceMemberFixtures::createMember([
            'firstname' => 'InlineCheck',
            'surname' => 'Customer',
            'email' => $rawEmail,
            'phone' => $rawPhone,
        ]);

        $response = $this->get('/new-backend/members');
        $response->assertStatus(200);
        $html = $response->getContent();

        $this->assertStringNotContainsString($rawEmail, $html);
        $this->assertStringNotContainsString($rawPhone, $html);
        $this->assertStringNotContainsString('modal_toggle(', $html);
        $this->assertFalse(
            strpos($html, 'onclick="') !== false && strpos($html, '@duckriders.test') !== false,
            'Member list must not embed PII inside inline onclick handlers.'
        );
    }

    public function test_member_write_routes_reject_get_method_and_missing_or_invalid_csrf_419(): void
    {
        $this->actingAsProgrammer();

        $member = CommerceMemberFixtures::createMember(['firstname' => 'CsrfProtectedMember']);

        // Legacy GET delete path must NOT exist/succeed under /new-backend/members
        $getDelete = $this->get('/new-backend/members/' . $member->id . '/delete');
        $this->assertTrue(in_array($getDelete->getStatusCode(), [404, 405], true));
        $this->assertDatabaseHas('users', ['id' => $member->id]);

        $this->verifyCsrfRejected('POST', '/new-backend/members', [
            'firstname' => 'NoCsrf',
            'surname' => 'Member',
            'email' => 'nocsrf.member@duckriders.test',
            'phone' => '0812345678',
            'level' => 1,
            'status' => 1,
            'password' => 'ValidPass123!',
            'password_confirmation' => 'ValidPass123!',
            'password_confirm' => 'ValidPass123!',
        ]);

        $updateUrl = '/new-backend/members/' . $member->id;
        $updateMethod = CommerceMemberFixtures::resolveHttpMethodForUri($updateUrl, ['PUT', 'PATCH', 'POST']);
        $this->verifyCsrfRejected($updateMethod, $updateUrl, [
            'firstname' => 'NoCsrfUpdate',
            'email' => $member->email,
            'phone' => $member->phone,
            'level' => 1,
            'status' => 1,
        ]);

        $this->verifyCsrfRejected('DELETE', '/new-backend/members/' . $member->id);
        $this->assertDatabaseHas('users', ['id' => $member->id, 'firstname' => 'CsrfProtectedMember']);
    }

    public function test_unauthenticated_and_customer_role_1_are_denied_all_member_routes(): void
    {
        $member = CommerceMemberFixtures::createMember(['firstname' => 'ProtectedCustomer']);

        // Guest
        $this->get('/new-backend/members')->assertStatus(302)->assertRedirect('/new-backend-login');
        $this->get('/new-backend/members/' . $member->id)->assertStatus(302)->assertRedirect('/new-backend-login');
        $this->post('/new-backend/members', ['email' => 'guest@duckriders.test'])->assertStatus(302)->assertRedirect('/new-backend-login');
        $this->delete('/new-backend/members/' . $member->id)->assertStatus(302)->assertRedirect('/new-backend-login');
        $this->getJson('/new-backend/members')->assertStatus(401);

        // Customer role 1
        $this->actingAsCustomer();
        $this->get('/new-backend/members')->assertStatus(302)->assertRedirect('/new-backend-login');
        $this->get('/new-backend/members/' . $member->id)->assertStatus(302)->assertRedirect('/new-backend-login');
        $this->post('/new-backend/members', ['email' => 'custhack@duckriders.test'])->assertStatus(302)->assertRedirect('/new-backend-login');
        $this->delete('/new-backend/members/' . $member->id)->assertStatus(302)->assertRedirect('/new-backend-login');
        $this->getJson('/new-backend/members')->assertStatus(403);

        $this->assertDatabaseHas('users', ['id' => $member->id]);
    }

    /* =========================================================================
     *  FEATURE #13: Member Shipping Addresses Boundaries (6 tests)
     * ========================================================================= */

    public function test_address_endpoints_block_idor_when_address_belongs_to_another_member(): void
    {
        $this->actingAsMaster();

        $bundleA = CommerceMemberFixtures::createMemberWithAddresses(1);
        $bundleB = CommerceMemberFixtures::createMemberWithAddresses(1);

        $memberA = $bundleA['member'];
        $addrB = $bundleB['addresses'][0];

        $updateCrossUrl = '/new-backend/members/' . $memberA->id . '/addresses/' . $addrB->id;
        $updateRes = $this->sendParameterizedWrite($updateCrossUrl, [
            '_token' => $this->csrfToken(),
            'first_name' => 'IDOR',
            'last_name' => 'Hijack',
            'address1' => 'Hijacked Address',
            'address2' => 'Sub',
            'address3' => 'City',
            'postcode' => '10110',
            'phone' => '0811111111',
        ]);
        $this->assertTrue(in_array($updateRes->getStatusCode(), [403, 404], true));

        $deleteRes = $this->delete($updateCrossUrl, [
            '_token' => $this->csrfToken(),
        ]);
        $this->assertTrue(in_array($deleteRes->getStatusCode(), [403, 404], true));

        $this->assertDatabaseHas('address', [
            'id' => $addrB->id,
            'user_id' => $bundleB['member']->id,
            'address1' => $addrB->address1,
        ]);
    }

    public function test_address_endpoints_block_staff_idor_when_target_user_is_role_4_or_8(): void
    {
        $this->actingAsProgrammer();

        $staff4 = CommerceMemberFixtures::createStaffTarget(4);
        $staff8 = CommerceMemberFixtures::createStaffTarget(8);

        foreach ([$staff4, $staff8] as $staff) {
            $res = $this->post('/new-backend/members/' . $staff->id . '/addresses', [
                '_token' => $this->csrfToken(),
                'first_name' => 'Staff',
                'last_name' => 'Addr',
                'address1' => 'Staff IDOR Addr',
                'address2' => 'Sub',
                'address3' => 'City',
                'postcode' => '10110',
                'phone' => '0811111111',
            ]);
            $this->assertTrue(in_array($res->getStatusCode(), [403, 404], true));
        }

        $this->assertSame(0, DB::table('address')->count());
    }

    public function test_address_validation_rejects_missing_required_fields_and_invalid_postcode(): void
    {
        $this->actingAsMaster();
        $member = CommerceMemberFixtures::createMember();

        $addrUrl = '/new-backend/members/' . $member->id . '/addresses';

        $invalidPayloads = [
            // Missing address1
            [
                'address1' => '',
                'address2' => 'Sub',
                'address3' => 'City',
                'postcode' => '10110',
                'phone' => '0812345678',
            ],
            // Non-numeric postcode
            [
                'address1' => '100 Main Rd',
                'address2' => 'Sub',
                'address3' => 'City',
                'postcode' => 'ABCDE',
                'phone' => '0812345678',
            ],
            // Oversized address1 (> 256 chars)
            [
                'address1' => str_repeat('A', 300),
                'address2' => 'Sub',
                'address3' => 'City',
                'postcode' => '10110',
                'phone' => '0812345678',
            ],
        ];

        foreach ($invalidPayloads as $payload) {
            $res = $this->post($addrUrl, array_merge(['_token' => $this->csrfToken()], $payload));
            $this->assertTrue(in_array($res->getStatusCode(), [302, 422], true));
        }

        $this->assertSame(0, DB::table('address')->where('user_id', $member->id)->count());
    }

    public function test_address_mutations_reject_get_method_and_missing_or_invalid_csrf_419(): void
    {
        $this->actingAsProgrammer();

        $bundle = CommerceMemberFixtures::createMemberWithAddresses(1);
        $member = $bundle['member'];
        $addr = $bundle['addresses'][0];

        $getMutation = $this->get('/new-backend/members/' . $member->id . '/addresses');
        $this->assertTrue(in_array($getMutation->getStatusCode(), [404, 405], true));

        $this->verifyCsrfRejected('POST', '/new-backend/members/' . $member->id . '/addresses', [
            'first_name' => 'NoCsrf',
            'last_name' => 'Addr',
            'address1' => '100 Csrf Rd',
            'address2' => 'Sub',
            'address3' => 'City',
            'postcode' => '10110',
            'phone' => '0812345678',
        ]);

        $itemUrl = '/new-backend/members/' . $member->id . '/addresses/' . $addr->id;
        $updateMethod = CommerceMemberFixtures::resolveHttpMethodForUri($itemUrl, ['PUT', 'PATCH', 'POST']);
        $this->verifyCsrfRejected($updateMethod, $itemUrl, [
            'address1' => 'Csrf Hijack',
            'address2' => 'Sub',
            'address3' => 'City',
            'postcode' => '10110',
        ]);

        $this->verifyCsrfRejected('DELETE', $itemUrl);
        $this->assertDatabaseHas('address', ['id' => $addr->id, 'address1' => $addr->address1]);
    }

    public function test_address_operations_on_nonexistent_member_or_address_return_404(): void
    {
        $this->actingAsMaster();
        $member = CommerceMemberFixtures::createMember();

        $this->post('/new-backend/members/999999/addresses', [
            '_token' => $this->csrfToken(),
            'address1' => '100 Ghost Rd',
            'address2' => 'Sub',
            'address3' => 'City',
            'postcode' => '10110',
        ])->assertStatus(404);

        $this->sendParameterizedWrite('/new-backend/members/' . $member->id . '/addresses/999999', [
            '_token' => $this->csrfToken(),
            'address1' => '100 Ghost Rd',
            'address2' => 'Sub',
            'address3' => 'City',
            'postcode' => '10110',
        ])->assertStatus(404);

        $this->delete('/new-backend/members/' . $member->id . '/addresses/999999', [
            '_token' => $this->csrfToken(),
        ])->assertStatus(404);
    }

    public function test_unauthenticated_and_customer_role_1_cannot_mutate_member_addresses(): void
    {
        $bundle = CommerceMemberFixtures::createMemberWithAddresses(1);
        $member = $bundle['member'];
        $addr = $bundle['addresses'][0];

        // Guest
        $this->post('/new-backend/members/' . $member->id . '/addresses', ['address1' => 'Guest'])
            ->assertStatus(302)
            ->assertRedirect('/new-backend-login');
        $this->delete('/new-backend/members/' . $member->id . '/addresses/' . $addr->id)
            ->assertStatus(302)
            ->assertRedirect('/new-backend-login');

        // Customer role 1
        $this->actingAsCustomer();
        $this->post('/new-backend/members/' . $member->id . '/addresses', ['address1' => 'CustHack'])
            ->assertStatus(302)
            ->assertRedirect('/new-backend-login');
        $this->delete('/new-backend/members/' . $member->id . '/addresses/' . $addr->id)
            ->assertStatus(302)
            ->assertRedirect('/new-backend-login');

        $this->assertSame(1, DB::table('address')->where('user_id', $member->id)->count());
    }

    /* =========================================================================
     *  FEATURE #14: Member Password Reset Boundaries (6 tests)
     * ========================================================================= */

    public function test_member_password_reset_blocks_staff_idor_on_role_4_and_8_accounts(): void
    {
        $this->actingAsProgrammer();

        $master = CommerceMemberFixtures::createStaffTarget(4, ['plain_password' => 'MasterSecret123!']);
        $prog = CommerceMemberFixtures::createStaffTarget(8, ['plain_password' => 'ProgSecret123!']);

        foreach ([$master, $prog] as $staff) {
            $oldHash = $staff->password;
            $resetUrl = $this->resolveMemberPasswordResetEndpoint($staff->id);

            $res = $this->sendParameterizedWrite($resetUrl, [
                '_token' => $this->csrfToken(),
                'password' => 'HijackedStaffPass999!',
                'password_confirmation' => 'HijackedStaffPass999!',
                'password_confirm' => 'HijackedStaffPass999!',
            ]);

            $this->assertTrue(in_array($res->getStatusCode(), [403, 404], true));
            $this->assertSame($oldHash, DB::table('users')->where('id', $staff->id)->value('password'));
        }
    }

    public function test_member_password_reset_rejects_short_password_under_8_chars_and_empty_password(): void
    {
        $this->actingAsMaster();
        $member = CommerceMemberFixtures::createMember(['plain_password' => 'KeepOriginal123!']);
        $oldHash = $member->password;

        $resetUrl = $this->resolveMemberPasswordResetEndpoint($member->id);

        foreach (['Short12', ''] as $badPassword) {
            $res = $this->sendParameterizedWrite($resetUrl, [
                '_token' => $this->csrfToken(),
                'password' => $badPassword,
                'password_confirmation' => $badPassword,
                'password_confirm' => $badPassword,
            ]);

            $this->assertTrue(in_array($res->getStatusCode(), [302, 422], true));
            $this->assertSame($oldHash, DB::table('users')->where('id', $member->id)->value('password'));
        }
    }

    public function test_member_password_reset_rejects_missing_or_mismatched_password_confirmation(): void
    {
        $this->actingAsProgrammer();
        $member = CommerceMemberFixtures::createMember(['plain_password' => 'KeepOriginal456!']);
        $oldHash = $member->password;

        $resetUrl = $this->resolveMemberPasswordResetEndpoint($member->id);

        // Missing confirmation
        $missingConfirm = $this->sendParameterizedWrite($resetUrl, [
            '_token' => $this->csrfToken(),
            'password' => 'NewPassword789!',
        ]);
        $this->assertTrue(in_array($missingConfirm->getStatusCode(), [302, 422], true));

        // Mismatched confirmation
        $mismatchConfirm = $this->sendParameterizedWrite($resetUrl, [
            '_token' => $this->csrfToken(),
            'password' => 'NewPassword789!',
            'password_confirmation' => 'DifferentPassword999!',
            'password_confirm' => 'DifferentPassword999!',
        ]);
        $this->assertTrue(in_array($mismatchConfirm->getStatusCode(), [302, 422], true));

        $this->assertSame($oldHash, DB::table('users')->where('id', $member->id)->value('password'));
    }

    public function test_member_password_reset_rejects_get_method_and_missing_or_invalid_csrf_419(): void
    {
        $this->actingAsMaster();
        $member = CommerceMemberFixtures::createMember(['plain_password' => 'CsrfKeep789!']);
        $oldHash = $member->password;

        $resetUrl = $this->resolveMemberPasswordResetEndpoint($member->id);

        // GET must never mutate password (either 405/404 or form-only 200)
        $getRes = $this->get($resetUrl . '?password=GetResetAttempt99!&password_confirmation=GetResetAttempt99!');
        $this->assertTrue(in_array($getRes->getStatusCode(), [200, 404, 405], true));
        $this->assertSame($oldHash, DB::table('users')->where('id', $member->id)->value('password'));

        $method = CommerceMemberFixtures::resolveHttpMethodForUri($resetUrl, ['PUT', 'PATCH', 'POST']);
        $this->verifyCsrfRejected($method, $resetUrl, [
            'password' => 'NoCsrfReset999!',
            'password_confirmation' => 'NoCsrfReset999!',
            'password_confirm' => 'NoCsrfReset999!',
        ]);

        $this->assertSame($oldHash, DB::table('users')->where('id', $member->id)->value('password'));
        $this->assertTrue(Hash::check('CsrfKeep789!', $oldHash));
    }

    public function test_member_password_reset_on_nonexistent_member_returns_404_and_never_logs_secret(): void
    {
        $this->actingAsProgrammer();
        $secretAttempt = 'NonExistentSecret999!';
        $resetUrl = $this->resolveMemberPasswordResetEndpoint(999999);

        $res = $this->sendParameterizedWrite($resetUrl, [
            '_token' => $this->csrfToken(),
            'password' => $secretAttempt,
            'password_confirmation' => $secretAttempt,
            'password_confirm' => $secretAttempt,
        ]);

        $res->assertStatus(404);

        foreach (DB::table('audit_logs')->get() as $log) {
            $this->assertStringNotContainsString($secretAttempt, (string) $log->details);
        }
    }

    public function test_unauthenticated_and_customer_role_1_cannot_reset_member_password(): void
    {
        $member = CommerceMemberFixtures::createMember(['plain_password' => 'ProtectedPass123!']);
        $oldHash = $member->password;
        $resetUrl = $this->resolveMemberPasswordResetEndpoint($member->id);

        // Guest
        $this->sendParameterizedWrite($resetUrl, [
            'password' => 'GuestReset999!',
            'password_confirmation' => 'GuestReset999!',
        ])->assertStatus(302)->assertRedirect('/new-backend-login');

        // Customer role 1
        $this->actingAsCustomer();
        $this->sendParameterizedWrite($resetUrl, [
            'password' => 'CustomerReset999!',
            'password_confirmation' => 'CustomerReset999!',
        ])->assertStatus(302)->assertRedirect('/new-backend-login');

        $this->assertSame($oldHash, DB::table('users')->where('id', $member->id)->value('password'));
    }
}
