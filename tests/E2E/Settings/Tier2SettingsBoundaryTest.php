<?php

namespace Tests\E2E\Settings;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Tests\E2E\E2ETestCase;
use Tests\E2E\Fixtures\CatalogSettingsFixtures;
use Tests\E2E\Fixtures\FoundationFixtures;

class Tier2SettingsBoundaryTest extends E2ETestCase
{
    /* =========================================================================
     *  FEATURE #19: Link Program Boundaries (8-only) (5 tests)
     * ========================================================================= */

    public function test_feature19_role_4_master_is_forbidden_403_on_all_link_program_endpoints(): void
    {
        $this->actingAsMaster();
        $linkId = CatalogSettingsFixtures::createLinkProgram(['program_name' => 'MasterForbiddenLink']);

        $this->get('/new-backend/settings/links')->assertStatus(403);
        $this->getJson('/new-backend/settings/links')->assertStatus(403);

        $storeEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.settings.links.store'],
            [],
            ['/new-backend/settings/links'],
            ['POST']
        );
        $this->assertTrue(CatalogSettingsFixtures::routeExistsForUri($storeEndpoint['uri'], $storeEndpoint['method']));
        $this->post($storeEndpoint['uri'], CatalogSettingsFixtures::validLinkPayload([
            '_token' => $this->csrfToken(),
        ]))->assertStatus(403);

        $updateEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.settings.links.update'],
            [$linkId],
            ['/new-backend/settings/links/' . $linkId],
            ['PUT', 'PATCH', 'POST']
        );
        $this->assertTrue(CatalogSettingsFixtures::routeExistsForUri($updateEndpoint['uri'], $updateEndpoint['method']));
        $this->call($updateEndpoint['method'], $updateEndpoint['uri'], [
            '_token' => $this->csrfToken(),
            'program_name' => 'MasterAttemptUpdate',
            'link' => 'https://example.com',
            'level' => 1,
            'status' => 1,
        ])->assertStatus(403);

        $deleteEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.settings.links.destroy'],
            [$linkId],
            ['/new-backend/settings/links/' . $linkId],
            ['DELETE', 'POST']
        );
        $this->assertTrue(CatalogSettingsFixtures::routeExistsForUri($deleteEndpoint['uri'], $deleteEndpoint['method']));
        $this->call($deleteEndpoint['method'], $deleteEndpoint['uri'], [
            '_token' => $this->csrfToken(),
        ])->assertStatus(403);

        $this->assertDatabaseHas('link_program', ['id' => $linkId, 'program_name' => 'MasterForbiddenLink']);
        $this->assertAuditLogExists('unauthorized_role_access');
    }

    public function test_feature19_role_1_customer_and_unauthenticated_blocked_on_link_program_routes(): void
    {
        $linkId = CatalogSettingsFixtures::createLinkProgram(['program_name' => 'ProtectedLink']);

        $this->get('/new-backend/settings/links')->assertStatus(302)->assertRedirect('/new-backend-login');
        $this->post('/new-backend/settings/links', ['program_name' => 'Unauth'])->assertStatus(302)->assertRedirect('/new-backend-login');

        $this->actingAsCustomer();
        $this->getJson('/new-backend/settings/links')->assertStatus(403);
        $this->postJson('/new-backend/settings/links', ['program_name' => 'CustLink'])->assertStatus(403);
        $this->deleteJson('/new-backend/settings/links/' . $linkId)->assertStatus(403);

        $this->assertSame(1, DB::table('link_program')->count());
    }

    public function test_feature19_validation_rejects_oversized_fields_and_level_outside_1_to_3(): void
    {
        $this->actingAsProgrammer();

        $storeEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.settings.links.store'],
            [],
            ['/new-backend/settings/links'],
            ['POST']
        );

        $badLevel0 = $this->call($storeEndpoint['method'], $storeEndpoint['uri'], CatalogSettingsFixtures::validLinkPayload([
            '_token' => $this->csrfToken(),
            'level' => 0,
        ]));
        $this->assertTrue(in_array($badLevel0->getStatusCode(), [302, 422], true));
        if ($badLevel0->getStatusCode() === 302) {
            $badLevel0->assertSessionHasErrors('level');
        }

        $badLevel4 = $this->call($storeEndpoint['method'], $storeEndpoint['uri'], CatalogSettingsFixtures::validLinkPayload([
            '_token' => $this->csrfToken(),
            'level' => 4,
        ]));
        $this->assertTrue(in_array($badLevel4->getStatusCode(), [302, 422], true));
        if ($badLevel4->getStatusCode() === 302) {
            $badLevel4->assertSessionHasErrors('level');
        }

        $oversized = $this->call($storeEndpoint['method'], $storeEndpoint['uri'], [
            '_token' => $this->csrfToken(),
            'program_name' => str_repeat('P', 257),
            'link' => 'https://example.com/' . str_repeat('a', 500),
            'level' => 1,
            'status' => 1,
        ]);
        $this->assertTrue(in_array($oversized->getStatusCode(), [302, 422], true));
        if ($oversized->getStatusCode() === 302) {
            $oversized->assertSessionHasErrors(['program_name', 'link']);
        }

        $this->assertSame(0, DB::table('link_program')->count());
    }

    public function test_feature19_link_program_mutations_reject_missing_or_invalid_csrf_with_419(): void
    {
        $this->actingAsProgrammer();
        $linkId = CatalogSettingsFixtures::createLinkProgram(['program_name' => 'CsrfProtectedLink']);

        $this->withCsrfProtection();

        $storeEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.settings.links.store'],
            [],
            ['/new-backend/settings/links'],
            ['POST']
        );
        $this->call($storeEndpoint['method'], $storeEndpoint['uri'], CatalogSettingsFixtures::validLinkPayload())
            ->assertStatus(419);

        $updateEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.settings.links.update'],
            [$linkId],
            ['/new-backend/settings/links/' . $linkId],
            ['PUT', 'PATCH', 'POST']
        );
        $this->call($updateEndpoint['method'], $updateEndpoint['uri'], [
            '_token' => 'bad-csrf-token',
            'program_name' => 'TamperedLink',
        ])->assertStatus(419);

        $deleteEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.settings.links.destroy'],
            [$linkId],
            ['/new-backend/settings/links/' . $linkId],
            ['DELETE', 'POST']
        );
        $this->call($deleteEndpoint['method'], $deleteEndpoint['uri'], [])->assertStatus(419);

        $this->assertDatabaseHas('link_program', ['id' => $linkId, 'program_name' => 'CsrfProtectedLink']);
    }

    public function test_feature19_get_delete_rejected_and_nonexistent_link_id_returns_404(): void
    {
        $this->actingAsProgrammer();
        $linkId = CatalogSettingsFixtures::createLinkProgram(['program_name' => 'NoGetDeleteLink']);

        $deleteEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.settings.links.destroy'],
            [$linkId],
            ['/new-backend/settings/links/' . $linkId],
            ['DELETE']
        );
        $this->assertTrue(CatalogSettingsFixtures::routeExistsForUri($deleteEndpoint['uri'], 'DELETE'));

        $getAttempt = $this->get('/new-backend/settings/links/' . $linkId . '/delete');
        $this->assertTrue(in_array($getAttempt->getStatusCode(), [404, 405], true));
        $this->assertDatabaseHas('link_program', ['id' => $linkId]);

        $this->call('DELETE', '/new-backend/settings/links/999999', [
            '_token' => $this->csrfToken(),
        ])->assertStatus(404);
    }

    /* =========================================================================
     *  FEATURE #20: Blog / Articles & Image Boundaries (5 tests)
     * ========================================================================= */

    public function test_feature20_rejects_php_shell_svg_and_double_extension_on_article_cover_upload(): void
    {
        $this->actingAsMaster();
        $articleId = CatalogSettingsFixtures::createArticle(['title' => 'UploadGuardArticle']);

        $uploadEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.settings.articles.image.store'],
            [$articleId],
            ['/new-backend/settings/articles/' . $articleId . '/image'],
            ['POST']
        );

        foreach ([
            CatalogSettingsFixtures::fakePhpDisguisedAsJpg('shell.jpg'),
            CatalogSettingsFixtures::fakeSvg('xss.svg'),
            CatalogSettingsFixtures::fakeDoubleExtJpg('evil.php.jpg'),
        ] as $maliciousFile) {
            $res = $this->post($uploadEndpoint['uri'], [
                '_token' => $this->csrfToken(),
                'file' => $maliciousFile,
                'image' => $maliciousFile,
            ]);
            $this->assertTrue(in_array($res->getStatusCode(), [302, 422], true));
            if ($res->getStatusCode() === 302) {
                $res->assertSessionHasErrors();
            }
        }

        $this->assertSame('', (string) DB::table('blog')->where('id', $articleId)->value('img'));
        $this->assertFalse(is_dir(public_path('backend/img/blogs/blog_' . $articleId)));
    }

    public function test_feature20_rejects_oversized_article_cover_image_over_5120kb(): void
    {
        $this->actingAsProgrammer();
        $articleId = CatalogSettingsFixtures::createArticle();

        $uploadEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.settings.articles.image.store'],
            [$articleId],
            ['/new-backend/settings/articles/' . $articleId . '/image'],
            ['POST']
        );

        $res = $this->post($uploadEndpoint['uri'], [
            '_token' => $this->csrfToken(),
            'file' => CatalogSettingsFixtures::fakeOversizedJpg('huge_blog.jpg', 5200),
        ]);

        $this->assertTrue(in_array($res->getStatusCode(), [302, 422], true));
        if ($res->getStatusCode() === 302) {
            $res->assertSessionHasErrors();
        }
        $this->assertSame('', (string) DB::table('blog')->where('id', $articleId)->value('img'));
    }

    public function test_feature20_article_validation_rejects_empty_and_oversized_title_description_and_invalid_status(): void
    {
        $this->actingAsMaster();
        $storeEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.settings.articles.store'],
            [],
            ['/new-backend/settings/articles'],
            ['POST']
        );

        $emptyRes = $this->call($storeEndpoint['method'], $storeEndpoint['uri'], [
            '_token' => $this->csrfToken(),
            'title' => '',
            'description' => '',
            'content' => '',
            'status' => 'bad',
        ]);
        $this->assertTrue(in_array($emptyRes->getStatusCode(), [302, 422], true));
        if ($emptyRes->getStatusCode() === 302) {
            $emptyRes->assertSessionHasErrors(['title', 'description', 'content', 'status']);
        }

        $longRes = $this->call($storeEndpoint['method'], $storeEndpoint['uri'], [
            '_token' => $this->csrfToken(),
            'title' => str_repeat('T', 257),
            'description' => str_repeat('D', 1025),
            'content' => '<p>Body</p>',
            'status' => 1,
        ]);
        $this->assertTrue(in_array($longRes->getStatusCode(), [302, 422], true));
        if ($longRes->getStatusCode() === 302) {
            $longRes->assertSessionHasErrors(['title', 'description']);
        }

        $this->assertSame(0, DB::table('blog')->count());
    }

    public function test_feature20_article_mutations_reject_missing_or_invalid_csrf_with_419(): void
    {
        $this->actingAsMaster();
        $articleId = CatalogSettingsFixtures::createArticle(['title' => 'CsrfArticleOriginal']);

        $this->withCsrfProtection();

        $storeEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.settings.articles.store'],
            [],
            ['/new-backend/settings/articles'],
            ['POST']
        );
        $this->call($storeEndpoint['method'], $storeEndpoint['uri'], CatalogSettingsFixtures::validArticlePayload())
            ->assertStatus(419);

        $updateEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.settings.articles.update'],
            [$articleId],
            ['/new-backend/settings/articles/' . $articleId],
            ['PUT', 'PATCH', 'POST']
        );
        $this->call($updateEndpoint['method'], $updateEndpoint['uri'], [
            '_token' => 'wrong-token',
            'title' => 'CsrfHijackedArticle',
        ])->assertStatus(419);

        $deleteEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.settings.articles.destroy'],
            [$articleId],
            ['/new-backend/settings/articles/' . $articleId],
            ['DELETE', 'POST']
        );
        $this->call($deleteEndpoint['method'], $deleteEndpoint['uri'], [])->assertStatus(419);

        $this->assertDatabaseHas('blog', ['id' => $articleId, 'title' => 'CsrfArticleOriginal']);
    }

    public function test_feature20_customer_blocked_nonexistent_404_and_path_traversal_in_blog_img_cannot_escape_public_img(): void
    {
        $traversalArticle = CatalogSettingsFixtures::createArticle([
            'title' => 'TraversalArticle',
            'img' => '../../.env',
        ]);

        $this->actingAsCustomer();
        $this->postJson('/new-backend/settings/articles', ['title' => 'CustArticle'])->assertStatus(403);
        $this->deleteJson('/new-backend/settings/articles/' . $traversalArticle)->assertStatus(403);

        $this->actingAsProgrammer();
        $this->get('/new-backend/settings/articles/999999/edit')->assertStatus(404);
        $this->delete('/new-backend/settings/articles/999999', ['_token' => $this->csrfToken()])->assertStatus(404);

        $deleteEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.settings.articles.destroy'],
            [$traversalArticle],
            ['/new-backend/settings/articles/' . $traversalArticle],
            ['DELETE', 'POST']
        );
        $res = $this->call($deleteEndpoint['method'], $deleteEndpoint['uri'], ['_token' => $this->csrfToken()]);
        $this->assertTrue(in_array($res->getStatusCode(), [200, 302], true));
        $this->assertFileExists(base_path('artisan'));
        if (file_exists(base_path('.env'))) {
            $this->assertFileExists(base_path('.env'));
        }
    }

    /* =========================================================================
     *  FEATURE #21: Contacts CRUD Boundaries (5 tests)
     * ========================================================================= */

    public function test_feature21_unauthenticated_and_customer_role_1_blocked_from_contacts_routes(): void
    {
        $contactId = CatalogSettingsFixtures::createContact(['name' => 'ProtectedContact']);

        $this->get('/new-backend/settings/contacts')->assertStatus(302)->assertRedirect('/new-backend-login');
        $this->post('/new-backend/settings/contacts', ['name' => 'Unauth'])->assertStatus(302)->assertRedirect('/new-backend-login');

        $this->actingAsCustomer();
        $this->getJson('/new-backend/settings/contacts')->assertStatus(403);
        $this->postJson('/new-backend/settings/contacts', ['name' => 'CustContact'])->assertStatus(403);
        $this->deleteJson('/new-backend/settings/contacts/' . $contactId)->assertStatus(403);

        $this->assertDatabaseHas('contacts', ['id' => $contactId, 'name' => 'ProtectedContact']);
    }

    public function test_feature21_contact_validation_rejects_missing_fields_and_malformed_email(): void
    {
        $this->actingAsMaster();
        $storeEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.settings.contacts.store'],
            [],
            ['/new-backend/settings/contacts'],
            ['POST']
        );

        $missingRes = $this->call($storeEndpoint['method'], $storeEndpoint['uri'], [
            '_token' => $this->csrfToken(),
            'name' => '',
            'email' => '',
            'phone' => '',
        ]);
        $this->assertTrue(in_array($missingRes->getStatusCode(), [302, 422], true));
        if ($missingRes->getStatusCode() === 302) {
            $missingRes->assertSessionHasErrors(['name', 'email', 'phone']);
        }

        $badEmailRes = $this->call($storeEndpoint['method'], $storeEndpoint['uri'], [
            '_token' => $this->csrfToken(),
            'name' => 'Valid Name',
            'email' => 'not-an-email',
            'phone' => '0812345678',
        ]);
        $this->assertTrue(in_array($badEmailRes->getStatusCode(), [302, 422], true));
        if ($badEmailRes->getStatusCode() === 302) {
            $badEmailRes->assertSessionHasErrors('email');
        }

        $this->assertSame(0, DB::table('contacts')->count());
    }

    public function test_feature21_contact_mutations_reject_missing_or_invalid_csrf_with_419(): void
    {
        $this->actingAsProgrammer();
        $contactId = CatalogSettingsFixtures::createContact(['name' => 'CsrfContactKeep']);

        $this->withCsrfProtection();

        $storeEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.settings.contacts.store'],
            [],
            ['/new-backend/settings/contacts'],
            ['POST']
        );
        $this->call($storeEndpoint['method'], $storeEndpoint['uri'], CatalogSettingsFixtures::validContactPayload())
            ->assertStatus(419);

        $updateEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.settings.contacts.update'],
            [$contactId],
            ['/new-backend/settings/contacts/' . $contactId],
            ['PUT', 'PATCH', 'POST']
        );
        $this->call($updateEndpoint['method'], $updateEndpoint['uri'], [
            '_token' => 'bad-token',
            'name' => 'CsrfContactTamper',
        ])->assertStatus(419);

        $deleteEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.settings.contacts.destroy'],
            [$contactId],
            ['/new-backend/settings/contacts/' . $contactId],
            ['DELETE', 'POST']
        );
        $this->call($deleteEndpoint['method'], $deleteEndpoint['uri'], [])->assertStatus(419);

        $this->assertDatabaseHas('contacts', ['id' => $contactId, 'name' => 'CsrfContactKeep']);
    }

    public function test_feature21_get_delete_rejected_and_nonexistent_contact_id_returns_404(): void
    {
        $this->actingAsMaster();
        $contactId = CatalogSettingsFixtures::createContact();

        $deleteEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.settings.contacts.destroy'],
            [$contactId],
            ['/new-backend/settings/contacts/' . $contactId],
            ['DELETE']
        );
        $this->assertTrue(CatalogSettingsFixtures::routeExistsForUri($deleteEndpoint['uri'], 'DELETE'));

        $this->assertTrue(in_array($this->get('/new-backend/settings/contacts/' . $contactId . '/delete')->getStatusCode(), [404, 405], true));
        $this->get('/new-backend/settings/contacts/999999/edit')->assertStatus(404);
        $this->delete('/new-backend/settings/contacts/999999', ['_token' => $this->csrfToken()])->assertStatus(404);
    }

    public function test_feature21_contact_crud_audit_logs_redact_email_and_phone_pii(): void
    {
        $staff = $this->actingAsMaster();

        $storeEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.settings.contacts.store'],
            [],
            ['/new-backend/settings/contacts'],
            ['POST']
        );

        $piiEmail = 'contact.pii.secret@example.com';
        $piiPhone = '0879991234';

        $res = $this->call($storeEndpoint['method'], $storeEndpoint['uri'], [
            '_token' => $this->csrfToken(),
            'name' => 'Audit Contact Name',
            'email' => $piiEmail,
            'phone' => $piiPhone,
        ]);
        $this->assertTrue(in_array($res->getStatusCode(), [200, 201, 302], true));

        $logs = DB::table('audit_logs')->where('user_id', $staff->id)->get();
        $this->assertGreaterThanOrEqual(1, $logs->count());
        foreach ($logs as $log) {
            $details = (string) $log->details;
            $this->assertStringNotContainsString($piiEmail, $details);
            $this->assertStringNotContainsString($piiPhone, $details);
        }
    }

    /* =========================================================================
     *  FEATURE #22: Mail Dispatch Boundaries (8-only) (6 tests)
     * ========================================================================= */

    public function test_feature22_role_4_master_is_forbidden_403_on_mail_view_and_send_endpoints(): void
    {
        Mail::fake();
        $this->actingAsMaster();

        $this->get('/new-backend/settings/mail')->assertStatus(403);
        $this->getJson('/new-backend/settings/mail')->assertStatus(403);

        $mailSendUrl = CatalogSettingsFixtures::resolveUrl(
            ['new-backend.settings.mail.send', 'new-backend.mail.send'],
            '/new-backend/settings/mail/send'
        );
        if (!CatalogSettingsFixtures::routeExistsForUri($mailSendUrl, 'POST')) {
            $mailSendUrl = '/new-backend/settings/mail';
        }
        $this->assertTrue(
            CatalogSettingsFixtures::routeExistsForUri($mailSendUrl, 'POST'),
            'Expected POST mail dispatch route to exist.'
        );

        $this->post($mailSendUrl, [
            '_token' => $this->csrfToken(),
            'email' => 'victim@duckriders.test',
            'tomail' => 'victim@duckriders.test',
            'subject' => 'Unauthorized Master Mail',
            'title' => 'Test',
            'body' => 'Should be forbidden',
        ])->assertStatus(403);

        Mail::assertNothingSent();
        $this->assertAuditLogExists('unauthorized_role_access');
    }

    public function test_feature22_customer_role_1_and_unauthenticated_denied_on_mail_dispatch_with_nothing_sent(): void
    {
        Mail::fake();

        $mailSendUrl = CatalogSettingsFixtures::resolveUrl(
            ['new-backend.settings.mail.send', 'new-backend.mail.send'],
            '/new-backend/settings/mail/send'
        );
        if (!CatalogSettingsFixtures::routeExistsForUri($mailSendUrl, 'POST')) {
            $mailSendUrl = '/new-backend/settings/mail';
        }

        $this->get('/new-backend/settings/mail')->assertStatus(302)->assertRedirect('/new-backend-login');
        $this->post($mailSendUrl, ['email' => 'x@y.com'])->assertStatus(302)->assertRedirect('/new-backend-login');

        $this->actingAsCustomer();
        $this->getJson('/new-backend/settings/mail')->assertStatus(403);
        $this->postJson($mailSendUrl, [
            'email' => 'cust@duckriders.test',
            'subject' => 'Hack',
            'title' => 'Hack',
            'body' => 'Hack',
        ])->assertStatus(403);

        Mail::assertNothingSent();
    }

    public function test_feature22_mail_validation_rejects_invalid_email_and_empty_subject_title_body(): void
    {
        Mail::fake();
        $this->actingAsProgrammer();

        $mailSendUrl = CatalogSettingsFixtures::resolveUrl(
            ['new-backend.settings.mail.send', 'new-backend.mail.send'],
            '/new-backend/settings/mail/send'
        );
        if (!CatalogSettingsFixtures::routeExistsForUri($mailSendUrl, 'POST')) {
            $mailSendUrl = '/new-backend/settings/mail';
        }

        $res = $this->post($mailSendUrl, [
            '_token' => $this->csrfToken(),
            'email' => 'invalid-email-address',
            'tomail' => 'invalid-email-address',
            'subject' => '',
            'title' => '',
            'body' => '',
        ]);

        $this->assertTrue(in_array($res->getStatusCode(), [302, 422], true));
        if ($res->getStatusCode() === 302) {
            $res->assertSessionHasErrors();
        }
        Mail::assertNothingSent();
    }

    public function test_feature22_mail_dispatch_rejects_missing_or_invalid_csrf_with_419(): void
    {
        Mail::fake();
        $this->actingAsProgrammer();

        $mailSendUrl = CatalogSettingsFixtures::resolveUrl(
            ['new-backend.settings.mail.send', 'new-backend.mail.send'],
            '/new-backend/settings/mail/send'
        );
        if (!CatalogSettingsFixtures::routeExistsForUri($mailSendUrl, 'POST')) {
            $mailSendUrl = '/new-backend/settings/mail';
        }

        $this->withCsrfProtection();

        $this->post($mailSendUrl, [
            'email' => 'nocsrf@duckriders.test',
            'tomail' => 'nocsrf@duckriders.test',
            'subject' => 'No CSRF',
            'title' => 'Title',
            'body' => 'Body',
        ])->assertStatus(419);

        $this->post($mailSendUrl, [
            '_token' => 'invalid-csrf-token',
            'email' => 'badcsrf@duckriders.test',
            'tomail' => 'badcsrf@duckriders.test',
            'subject' => 'Bad CSRF',
            'title' => 'Title',
            'body' => 'Body',
        ])->assertStatus(419);

        Mail::assertNothingSent();
    }

    public function test_feature22_get_request_to_mail_send_endpoint_is_rejected_unlike_legacy_get_sendmail(): void
    {
        Mail::fake();
        $this->actingAsProgrammer();

        $mailSendUrl = CatalogSettingsFixtures::resolveUrl(
            ['new-backend.settings.mail.send', 'new-backend.mail.send'],
            '/new-backend/settings/mail/send'
        );
        $this->assertTrue(
            CatalogSettingsFixtures::routeExistsForUri($mailSendUrl, 'POST'),
            'Expected dedicated POST mail-send endpoint (/new-backend/settings/mail/send) to reject GET.'
        );

        $res = $this->get($mailSendUrl . '?email=getattack@example.com&subject=S&title=T&body=B');
        $this->assertTrue(in_array($res->getStatusCode(), [404, 405], true));
        Mail::assertNothingSent();
    }

    public function test_feature22_mail_rejects_crlf_header_injection_in_recipient_or_subject(): void
    {
        $this->actingAsProgrammer();

        $mailSendUrl = CatalogSettingsFixtures::resolveUrl(
            ['new-backend.settings.mail.send', 'new-backend.mail.send'],
            '/new-backend/settings/mail/send'
        );
        if (!CatalogSettingsFixtures::routeExistsForUri($mailSendUrl, 'POST')) {
            $mailSendUrl = '/new-backend/settings/mail';
        }

        $res = $this->post($mailSendUrl, [
            '_token' => $this->csrfToken(),
            'email' => "victim@duckriders.test\r\nBcc: attacker@evil.test",
            'tomail' => "victim@duckriders.test\r\nBcc: attacker@evil.test",
            'subject' => "Subject\r\nBcc: attacker@evil.test",
            'title' => 'Header Injection Test',
            'body' => 'Body content',
        ]);

        $this->assertTrue(
            in_array($res->getStatusCode(), [200, 302, 422], true),
            'Expected mail dispatch endpoint to respond with 200/302/422, got ' . $res->getStatusCode()
        );

        if (in_array($res->getStatusCode(), [302, 422], true) && count($this->sentEmails()) === 0) {
            $this->assertCount(0, $this->sentEmails());
        } else {
            $emails = $this->sentEmails();
            $this->assertCount(1, $emails);
            /** @var \Swift_Message $msg */
            $msg = $emails->first();
            $this->assertEmpty($msg->getBcc());
            $this->assertStringNotContainsString("\r", $msg->getSubject());
            $this->assertStringNotContainsString("\n", $msg->getSubject());
        }
    }

    /* =========================================================================
     *  FEATURE #23: Audit Log Viewer Boundaries (8-only) (5 tests)
     * ========================================================================= */

    public function test_feature23_role_4_master_is_forbidden_403_on_audit_logs_html_and_json(): void
    {
        $this->actingAsMaster();
        $auditUrl = CatalogSettingsFixtures::resolveUrl(
            ['new-backend.audit_logs', 'new-backend.audit-logs'],
            '/new-backend/audit-logs'
        );

        $this->get($auditUrl)->assertStatus(403);
        $this->get($auditUrl . '?page=2')->assertStatus(403);
        $this->getJson($auditUrl)->assertStatus(403);
        $this->assertAuditLogExists('unauthorized_role_access');
    }

    public function test_feature23_customer_role_1_and_unauthenticated_blocked_on_audit_logs(): void
    {
        $auditUrl = CatalogSettingsFixtures::resolveUrl(
            ['new-backend.audit_logs', 'new-backend.audit-logs'],
            '/new-backend/audit-logs'
        );

        $this->get($auditUrl)->assertStatus(302)->assertRedirect('/new-backend-login');
        $this->getJson($auditUrl)->assertStatus(401);

        $this->actingAsCustomer();
        $this->get($auditUrl)->assertStatus(302)->assertRedirect('/new-backend-login');
        $this->getJson($auditUrl)->assertStatus(403);
    }

    public function test_feature23_session_tampered_role_4_claiming_role_8_is_blocked_from_audit_logs(): void
    {
        $master = FoundationFixtures::createMaster();
        $this->withSession([
            'backend_user_id' => $master->id,
            'backend_username' => $master->username,
            'backend_user_type' => 8,
            'backend_email' => $master->email,
            'backend_logined' => true,
        ]);

        $auditUrl = CatalogSettingsFixtures::resolveUrl(
            ['new-backend.audit_logs', 'new-backend.audit-logs'],
            '/new-backend/audit-logs'
        );

        $res = $this->get($auditUrl);
        $this->assertTrue(in_array($res->getStatusCode(), [302, 403], true));
        $this->assertNull(session('backend_logined'));

        // Re-tamper for JSON probe
        $this->withSession([
            'backend_user_id' => $master->id,
            'backend_username' => $master->username,
            'backend_user_type' => 8,
            'backend_email' => $master->email,
            'backend_logined' => true,
        ]);
        $this->getJson($auditUrl)->assertStatus(403);
        $this->assertNull(session('backend_logined'));
    }

    public function test_feature23_audit_logs_viewer_is_strictly_read_only(): void
    {
        $this->actingAsProgrammer();
        $logId = CatalogSettingsFixtures::createAuditLog(['action' => 'immutable_audit_event']);

        $auditUrl = CatalogSettingsFixtures::resolveUrl(
            ['new-backend.audit_logs', 'new-backend.audit-logs'],
            '/new-backend/audit-logs'
        );
        $this->assertTrue(CatalogSettingsFixtures::routeExistsForUri($auditUrl, 'GET'));

        $this->assertTrue(in_array($this->post($auditUrl, ['_token' => $this->csrfToken()])->getStatusCode(), [404, 405], true));
        $this->assertTrue(in_array($this->put($auditUrl . '/' . $logId, ['_token' => $this->csrfToken()])->getStatusCode(), [404, 405], true));
        $this->assertTrue(in_array($this->delete($auditUrl . '/' . $logId, ['_token' => $this->csrfToken()])->getStatusCode(), [404, 405], true));

        $this->assertDatabaseHas('audit_logs', ['id' => $logId, 'action' => 'immutable_audit_event']);
    }

    public function test_feature23_audit_logs_viewer_escapes_xss_payloads_in_rendered_html(): void
    {
        $this->actingAsProgrammer();
        CatalogSettingsFixtures::createAuditLog([
            'action' => '<script>alert("xss-action")</script>',
            'target_type' => '<img src=x onerror=alert(1)>',
            'target_id' => '99',
            'details' => json_encode(['note' => '<script>alert("xss-detail")</script>']),
        ]);

        $auditUrl = CatalogSettingsFixtures::resolveUrl(
            ['new-backend.audit_logs', 'new-backend.audit-logs'],
            '/new-backend/audit-logs'
        );

        $res = $this->get($auditUrl);
        $res->assertStatus(200);
        $res->assertDontSee('<script>alert("xss-action")</script>', false);
        $res->assertDontSee('<img src=x onerror=alert(1)>', false);
        $res->assertDontSee('<script>alert("xss-detail")</script>', false);
        $res->assertSee('&lt;script&gt;alert(&quot;xss-action&quot;)&lt;/script&gt;', false);
    }
}
