<?php

namespace Tests\E2E\Members;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\E2E\E2ETestCase;
use Tests\E2E\Fixtures\CommerceMemberFixtures;
use Tests\E2E\Fixtures\FoundationFixtures;

class Tier1MembersTest extends E2ETestCase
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
     *  FEATURE #12: Members CRUD & PDPA/PII (6 tests)
     * ========================================================================= */

    public function test_master_and_programmer_can_view_paginated_members_list_with_masked_pii(): void
    {
        $rawEmail = 'pdpa.customer.secret@duckriders.test';
        $rawPhone = '0891234567';

        $member = CommerceMemberFixtures::createMember([
            'firstname' => 'Somsak',
            'surname' => 'PdpaMasked',
            'email' => $rawEmail,
            'phone' => $rawPhone,
        ]);

        $staff = FoundationFixtures::createMaster([
            'firstname' => 'HiddenStaffMemberTest',
            'email' => 'hidden.staff.only@duckriders.test',
        ]);

        foreach ([4, 8] as $role) {
            $this->actingAsRole($role);

            $response = $this->get('/new-backend/members');
            $response->assertStatus(200);
            $response->assertSee('Somsak');
            $response->assertSee('PdpaMasked');

            // PDPA: raw email and raw phone must NOT be exposed verbatim on list view
            $response->assertDontSee($rawEmail, false);
            $response->assertDontSee($rawPhone, false);

            // Staff accounts must never appear in the customer members directory
            $response->assertDontSee($staff->firstname);
            $response->assertDontSee($staff->email);
        }

        $this->assertSame(1, (int) $member->user_type);
    }

    public function test_members_list_supports_server_side_filters_and_pagination(): void
    {
        $this->actingAsMaster();

        // 29 PagedMember + 1 VipSuspendedTarget = 30 total (>= 30 so pagination triggers even at 20/25 per page)
        for ($i = 1; $i <= 29; $i++) {
            CommerceMemberFixtures::createMember([
                'firstname' => 'PagedMember' . str_pad((string) $i, 2, '0', STR_PAD_LEFT),
                'surname' => 'ListBatch',
                'level' => ($i % 3) + 1,
                'status' => ($i <= 24) ? 1 : 0,
            ]);
        }

        $vipTarget = CommerceMemberFixtures::createMember([
            'firstname' => 'VipSuspendedTarget',
            'surname' => 'FilterMatch',
            'level' => 3,
            'status' => 0,
        ]);

        $page1 = $this->get('/new-backend/members');
        $page1->assertStatus(200);
        $page1Html = $page1->getContent();
        $this->assertStringContainsString('VipSuspendedTarget', $page1Html);
        $this->assertStringNotContainsString('PagedMember01', $page1Html);

        $matched = preg_match('/href=["\']([^"\']*(?:members_page|page)=2[^"\']*)["\']/i', $page1Html, $matches);
        $this->assertSame(1, $matched, 'Expected pagination link for page 2 in members list HTML.');

        $rawHref = html_entity_decode($matches[1], ENT_QUOTES, 'UTF-8');
        $parsed = parse_url($rawHref);
        $page2Url = ($parsed['path'] ?? '/new-backend/members')
            . (isset($parsed['query']) ? ('?' . $parsed['query']) : '');

        $page2 = $this->get($page2Url);
        $page2->assertStatus(200);
        $page2Html = $page2->getContent();
        $this->assertStringNotContainsString('VipSuspendedTarget', $page2Html);
        $this->assertStringContainsString('PagedMember01', $page2Html);

        $filtered = $this->get('/new-backend/members?status=0&level=3');
        $filtered->assertStatus(200);
        $filtered->assertSee($vipTarget->firstname);
        $filtered->assertDontSee('PagedMember01');
    }

    public function test_admin_can_view_create_form_and_create_new_member_forced_user_type_1(): void
    {
        $admin = $this->actingAsMaster();

        $createUrl = CommerceMemberFixtures::resolveParameterizedUrl(
            ['new-backend.members.create'],
            [],
            '/new-backend/members/create'
        );
        $createPage = $this->get($createUrl);
        $createPage->assertStatus(200);
        $createPage->assertSee('<form', false);
        $createPage->assertSee('name="_token"', false);

        $storeUrl = CommerceMemberFixtures::resolveParameterizedUrl(
            ['new-backend.members.store'],
            [],
            '/new-backend/members'
        );

        $email = 'new.thai.member@duckriders.test';
        $phone = '0856789012';

        $response = $this->post($storeUrl, [
            '_token' => $this->csrfToken(),
            'prefix' => 'นาย',
            'firstname' => 'ธนพล',
            'surname' => 'ใจมั่น',
            'email' => $email,
            'phone' => $phone,
            'level' => 2,
            'status' => 1,
            'password' => 'MemberCreate99!',
            'password_confirmation' => 'MemberCreate99!',
            'password_confirm' => 'MemberCreate99!',
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [200, 201, 302], true));

        $created = DB::table('users')->where('email', $email)->first();
        $this->assertNotNull($created, 'Expected new member record in users table.');
        $this->assertSame(1, (int) $created->user_type);
        $this->assertSame('ธนพล', $created->firstname);
        $this->assertSame('ใจมั่น', $created->surname);
        $this->assertSame($phone, $created->phone);
        $this->assertSame(2, (int) $created->level);
        $this->assertSame(1, (int) $created->status);
        $this->assertTrue(Hash::check('MemberCreate99!', $created->password));

        $auditRows = DB::table('audit_logs')->where('user_id', $admin->id)->get();
        $this->assertGreaterThanOrEqual(1, $auditRows->count());
        foreach ($auditRows as $row) {
            $details = (string) $row->details;
            $this->assertStringNotContainsString('MemberCreate99!', $details);
            $this->assertStringNotContainsString($email, $details);
            $this->assertStringNotContainsString($phone, $details);
        }
    }

    public function test_admin_can_view_member_detail_page_and_attached_addresses(): void
    {
        $this->actingAsProgrammer();

        $bundle = CommerceMemberFixtures::createMemberWithAddresses(2, [
            'prefix' => 'นางสาว',
            'firstname' => 'กมลวรรณ',
            'surname' => 'สุขสันต์',
            'level' => 3,
        ]);
        $member = $bundle['member'];
        $addresses = $bundle['addresses'];

        $showUrl = CommerceMemberFixtures::resolveParameterizedUrl(
            ['new-backend.members.show'],
            [$member->id],
            '/new-backend/members/' . $member->id
        );

        $response = $this->get($showUrl);
        $response->assertStatus(200);
        $response->assertSee('กมลวรรณ');
        $response->assertSee('สุขสันต์');
        $response->assertSee($addresses[0]->address1);
        $response->assertSee($addresses[1]->address1);
    }

    public function test_admin_can_edit_and_update_member_profile_status_and_level(): void
    {
        $admin = $this->actingAsMaster();

        $member = CommerceMemberFixtures::createMember([
            'prefix' => 'นาย',
            'firstname' => 'BeforeMemberFirst',
            'surname' => 'BeforeMemberLast',
            'phone' => '0811112222',
            'level' => 1,
            'status' => 1,
        ]);

        $editUrl = CommerceMemberFixtures::resolveParameterizedUrl(
            ['new-backend.members.edit'],
            [$member->id],
            '/new-backend/members/' . $member->id . '/edit'
        );
        $editPage = $this->get($editUrl);
        $editPage->assertStatus(200);
        $editPage->assertSee('name="_token"', false);

        $updateUrl = CommerceMemberFixtures::resolveParameterizedUrl(
            ['new-backend.members.update'],
            [$member->id],
            '/new-backend/members/' . $member->id
        );
        $response = $this->sendParameterizedWrite($updateUrl, [
            '_token' => $this->csrfToken(),
            'prefix' => 'คุณ',
            'firstname' => 'AfterMemberFirst',
            'surname' => 'AfterMemberLast',
            'email' => $member->email,
            'phone' => '0899990000',
            'level' => 3,
            'status' => 0,
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [200, 302], true));
        $this->assertDatabaseHas('users', [
            'id' => $member->id,
            'user_type' => 1,
            'firstname' => 'AfterMemberFirst',
            'surname' => 'AfterMemberLast',
            'phone' => '0899990000',
            'level' => 3,
            'status' => 0,
        ]);

        $auditRows = DB::table('audit_logs')
            ->where('user_id', $admin->id)
            ->where('target_id', (string) $member->id)
            ->get();
        $this->assertGreaterThanOrEqual(1, $auditRows->count());
        foreach ($auditRows as $row) {
            $this->assertStringNotContainsString('0899990000', (string) $row->details);
            $this->assertStringNotContainsString($member->email, (string) $row->details);
        }
    }

    public function test_admin_can_delete_member_via_delete_method_with_csrf_and_audit_log(): void
    {
        $admin = $this->actingAsProgrammer();

        $bundle = CommerceMemberFixtures::createMemberWithAddresses(1, [
            'firstname' => 'DeleteTargetMember',
        ]);
        $member = $bundle['member'];

        $deleteUrl = CommerceMemberFixtures::resolveParameterizedUrl(
            ['new-backend.members.destroy'],
            [$member->id],
            '/new-backend/members/' . $member->id
        );

        $response = $this->delete($deleteUrl, [
            '_token' => $this->csrfToken(),
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [200, 302], true));
        $this->assertDatabaseMissing('users', ['id' => $member->id]);
        $this->assertDatabaseMissing('address', ['user_id' => $member->id]);

        $audit = DB::table('audit_logs')
            ->where('user_id', $admin->id)
            ->where('target_id', (string) $member->id)
            ->first();
        $this->assertNotNull($audit, 'Expected audit log entry for member deletion.');
        $this->assertStringNotContainsString($member->email, (string) $audit->details);
    }

    /* =========================================================================
     *  FEATURE #13: Member Shipping Addresses (5 tests)
     * ========================================================================= */

    public function test_admin_can_add_first_shipping_address_to_member(): void
    {
        $this->actingAsMaster();
        $member = CommerceMemberFixtures::createMember();

        $addrUrl = CommerceMemberFixtures::resolveParameterizedUrl(
            ['new-backend.members.addresses.store'],
            [$member->id],
            '/new-backend/members/' . $member->id . '/addresses'
        );

        $response = $this->post($addrUrl, [
            '_token' => $this->csrfToken(),
            'first_name' => 'Somchai',
            'last_name' => 'Shipping',
            'address1' => '123/45 Silom Road',
            'address2' => 'Bang Rak',
            'address3' => 'Bangkok',
            'postcode' => '10500',
            'phone' => '0812345678',
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [200, 201, 302], true));
        $this->assertDatabaseHas('address', [
            'user_id' => $member->id,
            'address1' => '123/45 Silom Road',
            'address2' => 'Bang Rak',
            'address3' => 'Bangkok',
            'postcode' => '10500',
        ]);
    }

    public function test_admin_can_add_multiple_shipping_addresses_to_same_member(): void
    {
        $this->actingAsProgrammer();
        $member = CommerceMemberFixtures::createMember();
        CommerceMemberFixtures::createAddress($member->id, [
            'address1' => 'Primary Address 1',
            'postcode' => '10110',
        ]);

        $addrUrl = CommerceMemberFixtures::resolveParameterizedUrl(
            ['new-backend.members.addresses.store'],
            [$member->id],
            '/new-backend/members/' . $member->id . '/addresses'
        );

        // Must NOT fail with legacy "มี address อยู่แล้ว" error
        $res2 = $this->post($addrUrl, [
            '_token' => $this->csrfToken(),
            'first_name' => 'Branch',
            'last_name' => 'Two',
            'address1' => 'Warehouse Address 2',
            'address2' => 'Lat Phrao',
            'address3' => 'Bangkok',
            'postcode' => '10230',
            'phone' => '0822223333',
        ]);
        $this->assertTrue(in_array($res2->getStatusCode(), [200, 201, 302], true));

        $res3 = $this->post($addrUrl, [
            '_token' => $this->csrfToken(),
            'first_name' => 'Branch',
            'last_name' => 'Three',
            'address1' => 'Factory Address 3',
            'address2' => 'Bang Na',
            'address3' => 'Bangkok',
            'postcode' => '10260',
            'phone' => '0833334444',
        ]);
        $this->assertTrue(in_array($res3->getStatusCode(), [200, 201, 302], true));

        $this->assertSame(3, DB::table('address')->where('user_id', $member->id)->count());

        $showUrl = CommerceMemberFixtures::resolveParameterizedUrl(
            ['new-backend.members.show'],
            [$member->id],
            '/new-backend/members/' . $member->id
        );
        $showRes = $this->get($showUrl)->assertStatus(200);
        $showRes->assertSee('Primary Address 1');
        $showRes->assertSee('Warehouse Address 2');
        $showRes->assertSee('Factory Address 3');
    }

    public function test_admin_can_update_existing_member_shipping_address(): void
    {
        $admin = $this->actingAsMaster();
        $bundle = CommerceMemberFixtures::createMemberWithAddresses(1);
        $member = $bundle['member'];
        $address = $bundle['addresses'][0];

        $updateAddrUrl = CommerceMemberFixtures::resolveParameterizedUrl(
            ['new-backend.members.addresses.update'],
            [$member->id, $address->id],
            '/new-backend/members/' . $member->id . '/addresses/' . $address->id
        );

        $response = $this->sendParameterizedWrite($updateAddrUrl, [
            '_token' => $this->csrfToken(),
            'first_name' => 'UpdatedRecip',
            'last_name' => 'UpdatedLast',
            'address1' => '888 Updated Logistics Blvd',
            'address2' => 'Mueang',
            'address3' => 'Nonthaburi',
            'postcode' => '11000',
            'phone' => '0876543210',
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [200, 302], true));
        $this->assertDatabaseHas('address', [
            'id' => $address->id,
            'user_id' => $member->id,
            'address1' => '888 Updated Logistics Blvd',
            'address3' => 'Nonthaburi',
            'postcode' => '11000',
        ]);

        $this->assertTrue(
            DB::table('audit_logs')->where('user_id', $admin->id)->exists(),
            'Expected audit log entry for shipping address update.'
        );
    }

    public function test_admin_can_delete_one_shipping_address_while_preserving_other_addresses(): void
    {
        $this->actingAsProgrammer();
        $bundle = CommerceMemberFixtures::createMemberWithAddresses(2);
        $member = $bundle['member'];
        $addr1 = $bundle['addresses'][0];
        $addr2 = $bundle['addresses'][1];

        $deleteAddrUrl = CommerceMemberFixtures::resolveParameterizedUrl(
            ['new-backend.members.addresses.destroy'],
            [$member->id, $addr1->id],
            '/new-backend/members/' . $member->id . '/addresses/' . $addr1->id
        );

        $response = $this->delete($deleteAddrUrl, [
            '_token' => $this->csrfToken(),
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [200, 302], true));
        $this->assertDatabaseMissing('address', ['id' => $addr1->id]);
        $this->assertDatabaseHas('address', ['id' => $addr2->id, 'user_id' => $member->id]);
    }

    public function test_member_address_mutations_preserve_thai_utf8_characters_and_write_redacted_audit_logs(): void
    {
        $admin = $this->actingAsMaster();
        $member = CommerceMemberFixtures::createMember();

        $thaiAddr1 = '57/2 ซอยสุขุมวิท 24';
        $thaiAddr2 = 'แขวงคลองตัน เขตคลองเตย';
        $thaiAddr3 = 'กรุงเทพมหานคร';
        $secretPhone = '0895551234';

        $addrUrl = CommerceMemberFixtures::resolveParameterizedUrl(
            ['new-backend.members.addresses.store'],
            [$member->id],
            '/new-backend/members/' . $member->id . '/addresses'
        );

        $this->post($addrUrl, [
            '_token' => $this->csrfToken(),
            'first_name' => 'วิชัย',
            'last_name' => 'รักษ์ไทย',
            'address1' => $thaiAddr1,
            'address2' => $thaiAddr2,
            'address3' => $thaiAddr3,
            'postcode' => '10110',
            'phone' => $secretPhone,
        ]);

        $this->assertDatabaseHas('address', [
            'user_id' => $member->id,
            'address1' => $thaiAddr1,
            'address2' => $thaiAddr2,
            'address3' => $thaiAddr3,
            'postcode' => '10110',
        ]);

        $logs = DB::table('audit_logs')->where('user_id', $admin->id)->get();
        $this->assertGreaterThanOrEqual(1, $logs->count());
        foreach ($logs as $log) {
            $details = (string) $log->details;
            $this->assertStringNotContainsString($thaiAddr1, $details);
            $this->assertStringNotContainsString($secretPhone, $details);
        }
    }

    /* =========================================================================
     *  FEATURE #14: Member Password Reset (5 tests)
     * ========================================================================= */

    public function test_admin_can_view_member_password_reset_form_with_csrf_and_confirmation(): void
    {
        $this->actingAsMaster();
        $member = CommerceMemberFixtures::createMember();

        $formUrl = CommerceMemberFixtures::resolveFirstExistingUrl([
            '/new-backend/members/' . $member->id . '/edit',
        ], 'GET');

        $response = $this->get($formUrl);
        $response->assertStatus(200);
        $response->assertSee('<form', false);
        $response->assertSee('name="_token"', false);
        $response->assertSee('type="password"', false);
        $response->assertSee('password_confirmation', false);
    }

    public function test_master_role_4_can_reset_member_password_with_confirmation(): void
    {
        $this->actingAsMaster();
        $member = CommerceMemberFixtures::createMember([
            'plain_password' => 'OldMemberPass123!',
        ]);
        $oldHash = $member->password;

        $resetUrl = $this->resolveMemberPasswordResetEndpoint($member->id);
        $response = $this->sendParameterizedWrite($resetUrl, [
            '_token' => $this->csrfToken(),
            'password' => 'ResetByMaster999!',
            'password_confirmation' => 'ResetByMaster999!',
            'password_confirm' => 'ResetByMaster999!',
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [200, 302], true));

        $updatedHash = DB::table('users')->where('id', $member->id)->value('password');
        $this->assertNotSame($oldHash, $updatedHash);
        $this->assertTrue(Hash::check('ResetByMaster999!', $updatedHash));
        $this->assertFalse(Hash::check('OldMemberPass123!', $updatedHash));
    }

    public function test_programmer_role_8_can_reset_member_password(): void
    {
        $this->actingAsProgrammer();
        $member = CommerceMemberFixtures::createMember([
            'plain_password' => 'InitialPass888!',
        ]);

        $resetUrl = $this->resolveMemberPasswordResetEndpoint($member->id);
        $response = $this->sendParameterizedWrite($resetUrl, [
            '_token' => $this->csrfToken(),
            'password' => 'ResetByProg777!',
            'password_confirmation' => 'ResetByProg777!',
            'password_confirm' => 'ResetByProg777!',
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [200, 302], true));

        $updatedHash = DB::table('users')->where('id', $member->id)->value('password');
        $this->assertTrue(Hash::check('ResetByProg777!', $updatedHash));
    }

    public function test_member_password_reset_writes_audit_log_with_plaintext_password_redacted(): void
    {
        $admin = $this->actingAsMaster();
        $member = CommerceMemberFixtures::createMember();
        $newSecret = 'SuperSecretReset555!';

        $resetUrl = $this->resolveMemberPasswordResetEndpoint($member->id);
        $this->sendParameterizedWrite($resetUrl, [
            '_token' => $this->csrfToken(),
            'password' => $newSecret,
            'password_confirmation' => $newSecret,
            'password_confirm' => $newSecret,
        ]);

        $logs = DB::table('audit_logs')
            ->where('user_id', $admin->id)
            ->where('target_id', (string) $member->id)
            ->get();

        $this->assertGreaterThanOrEqual(1, $logs->count(), 'Expected audit log for member password reset.');
        foreach ($logs as $log) {
            $details = (string) $log->details;
            $this->assertStringNotContainsString($newSecret, $details);
            $this->assertStringNotContainsString($member->email, $details);
        }
    }

    public function test_member_with_reset_password_preserves_role_and_status_and_invalidates_old_password(): void
    {
        $this->actingAsMaster();
        $member = CommerceMemberFixtures::createMember([
            'plain_password' => 'LegacyCustomer123!',
            'user_type' => 1,
            'status' => 1,
            'level' => 2,
        ]);

        $resetUrl = $this->resolveMemberPasswordResetEndpoint($member->id);
        $this->sendParameterizedWrite($resetUrl, [
            '_token' => $this->csrfToken(),
            'password' => 'FreshCustomer456!',
            'password_confirmation' => 'FreshCustomer456!',
            'password_confirm' => 'FreshCustomer456!',
        ]);

        $reloaded = DB::table('users')->where('id', $member->id)->first();
        $this->assertNotNull($reloaded);
        $this->assertSame(1, (int) $reloaded->user_type);
        $this->assertSame(1, (int) $reloaded->status);
        $this->assertSame(2, (int) $reloaded->level);
        $this->assertTrue(Hash::check('FreshCustomer456!', $reloaded->password));
        $this->assertFalse(Hash::check('LegacyCustomer123!', $reloaded->password));
    }
}
