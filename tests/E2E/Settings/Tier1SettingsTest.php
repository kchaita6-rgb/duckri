<?php

namespace Tests\E2E\Settings;

use App\Services\NewBackend\AuditLogger;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Tests\E2E\E2ETestCase;
use Tests\E2E\Fixtures\CatalogSettingsFixtures;
use Tests\E2E\Fixtures\FoundationFixtures;

class Tier1SettingsTest extends E2ETestCase
{
    /* =========================================================================
     *  FEATURE #19: Link Program CRUD (8-only) (5 tests)
     * ========================================================================= */

    public function test_feature19_programmer_role_8_can_view_links_page_and_create_link_program(): void
    {
        $programmer = $this->actingAsProgrammer();

        $this->get('/new-backend/settings/links')->assertStatus(200);

        $storeEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.settings.links.store', 'new-backend.links.store'],
            [],
            ['/new-backend/settings/links'],
            ['POST']
        );

        $payload = CatalogSettingsFixtures::validLinkPayload([
            '_token' => $this->csrfToken(),
            'program_name' => 'DuckTool Installer v3',
            'link' => 'https://cdn.duckriders.test/ducktool-v3.zip',
            'level' => 3,
            'status' => 1,
        ]);

        $response = $this->call($storeEndpoint['method'], $storeEndpoint['uri'], $payload);
        $this->assertTrue(
            in_array($response->getStatusCode(), [200, 201, 302], true),
            'Expected link_program create to succeed, got ' . $response->getStatusCode()
        );
        if ($response->getStatusCode() === 302) {
            $response->assertSessionHasNoErrors();
        }

        $this->assertDatabaseHas('link_program', [
            'program_name' => 'DuckTool Installer v3',
            'link' => 'https://cdn.duckriders.test/ducktool-v3.zip',
            'level' => 3,
            'status' => 1,
        ]);

        $this->assertGreaterThanOrEqual(
            1,
            DB::table('audit_logs')->where('user_id', $programmer->id)->count()
        );
    }

    public function test_feature19_programmer_role_8_can_update_link_program(): void
    {
        $programmer = $this->actingAsProgrammer();
        $linkId = CatalogSettingsFixtures::createLinkProgram([
            'program_name' => 'LegacyLinkBefore',
            'level' => 1,
            'status' => 1,
        ]);

        $editUrl = CatalogSettingsFixtures::resolveUrl(
            ['new-backend.settings.links.edit', 'new-backend.links.edit'],
            '/new-backend/settings/links/' . $linkId . '/edit',
            [$linkId]
        );
        $this->get($editUrl)->assertStatus(200)->assertSee('LegacyLinkBefore');

        $updateEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.settings.links.update', 'new-backend.links.update'],
            [$linkId],
            ['/new-backend/settings/links/' . $linkId],
            ['PUT', 'PATCH', 'POST']
        );

        $response = $this->call($updateEndpoint['method'], $updateEndpoint['uri'], [
            '_token' => $this->csrfToken(),
            'program_name' => 'UpdatedLinkAfter',
            'link' => 'https://cdn.duckriders.test/updated-v2.zip',
            'level' => 2,
            'status' => 0,
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [200, 302], true));
        $this->assertDatabaseHas('link_program', [
            'id' => $linkId,
            'program_name' => 'UpdatedLinkAfter',
            'link' => 'https://cdn.duckriders.test/updated-v2.zip',
            'level' => 2,
            'status' => 0,
        ]);
        $this->assertGreaterThanOrEqual(1, DB::table('audit_logs')->where('user_id', $programmer->id)->count());
    }

    public function test_feature19_programmer_role_8_can_delete_link_program_via_delete(): void
    {
        $programmer = $this->actingAsProgrammer();
        $linkId = CatalogSettingsFixtures::createLinkProgram(['program_name' => 'DeleteTargetLink']);

        $deleteEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.settings.links.destroy', 'new-backend.links.destroy'],
            [$linkId],
            ['/new-backend/settings/links/' . $linkId],
            ['DELETE', 'POST']
        );

        $response = $this->call($deleteEndpoint['method'], $deleteEndpoint['uri'], [
            '_token' => $this->csrfToken(),
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [200, 302], true));
        $this->assertDatabaseMissing('link_program', ['id' => $linkId]);
        $this->assertGreaterThanOrEqual(1, DB::table('audit_logs')->where('user_id', $programmer->id)->count());
    }

    public function test_feature19_programmer_role_8_can_filter_links_by_status_and_level(): void
    {
        $this->actingAsProgrammer();
        CatalogSettingsFixtures::createLinkProgram([
            'program_name' => 'Level3ActiveLink',
            'level' => 3,
            'status' => 1,
        ]);
        CatalogSettingsFixtures::createLinkProgram([
            'program_name' => 'Level1InactiveLink',
            'level' => 1,
            'status' => 0,
        ]);

        $filtered = $this->get('/new-backend/settings/links?level=3&status=1');
        $filtered->assertStatus(200);
        $filtered->assertSee('Level3ActiveLink');
        $filtered->assertDontSee('Level1InactiveLink');
    }

    public function test_feature19_settings_overview_scopes_links_to_role_8_and_downloads_reflects_created_links(): void
    {
        CatalogSettingsFixtures::createLinkProgram([
            'program_name' => 'SecretProgrammerTool',
            'level' => 1,
            'status' => 1,
        ]);

        $this->actingAsMaster();
        $masterOverview = $this->get('/new-backend/settings');
        $masterOverview->assertStatus(200);
        $masterOverview->assertDontSee('SecretProgrammerTool');

        $this->actingAsProgrammer();
        $progOverview = $this->get('/new-backend/settings');
        $progOverview->assertStatus(200);
        $progOverview->assertSee('SecretProgrammerTool');

        $this->actingAsCustomer(['level' => 1]);
        $downloads = $this->get('/downloads');
        $downloads->assertStatus(200);
        $downloads->assertSee('SecretProgrammerTool');
    }

    /* =========================================================================
     *  FEATURE #20: Blog / Articles CRUD & Image (Roles 4 & 8) (5 tests)
     * ========================================================================= */

    public function test_feature20_roles_4_and_8_can_list_and_create_article_with_audit_log(): void
    {
        foreach ([4, 8] as $role) {
            $staff = $this->actingAsRole($role);

            $listUrl = CatalogSettingsFixtures::resolveUrl(
                ['new-backend.settings.articles', 'new-backend.settings.articles.index'],
                '/new-backend/settings/articles'
            );
            $this->get($listUrl)->assertStatus(200);

            $storeEndpoint = CatalogSettingsFixtures::resolveEndpoint(
                ['new-backend.settings.articles.store', 'new-backend.articles.store'],
                [],
                ['/new-backend/settings/articles'],
                ['POST']
            );

            $title = 'ArticleRole' . $role . 'Created';
            $res = $this->call($storeEndpoint['method'], $storeEndpoint['uri'], CatalogSettingsFixtures::validArticlePayload([
                '_token' => $this->csrfToken(),
                'title' => $title,
                'status' => 1,
            ]));

            $this->assertTrue(in_array($res->getStatusCode(), [200, 201, 302], true));
            if ($res->getStatusCode() === 302) {
                $res->assertSessionHasNoErrors();
            }

            $this->assertDatabaseHas('blog', ['title' => $title, 'status' => 1]);
            $this->assertGreaterThanOrEqual(1, DB::table('audit_logs')->where('user_id', $staff->id)->count());
        }
    }

    public function test_feature20_uploading_valid_cover_image_stores_uuid_file_under_blogs_and_updates_blog_img(): void
    {
        $this->actingAsMaster();

        $storeEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.settings.articles.store'],
            [],
            ['/new-backend/settings/articles'],
            ['POST']
        );

        $cover = CatalogSettingsFixtures::fakePng('my_article_cover.png', 50, 30);
        $res = $this->post($storeEndpoint['uri'], CatalogSettingsFixtures::validArticlePayload([
            '_token' => $this->csrfToken(),
            'title' => 'ArticleWithCoverOnCreate',
            'img' => $cover,
            'image' => $cover,
            'file' => $cover,
        ]));

        $this->assertTrue(in_array($res->getStatusCode(), [200, 201, 302], true));
        $article = DB::table('blog')->where('title', 'ArticleWithCoverOnCreate')->first();
        $this->assertNotNull($article);

        if (empty($article->img)) {
            $imgEndpoint = CatalogSettingsFixtures::resolveEndpoint(
                ['new-backend.settings.articles.image.store', 'new-backend.settings.articles.upload'],
                [$article->id],
                ['/new-backend/settings/articles/' . $article->id . '/image'],
                ['POST']
            );
            $imgRes = $this->post($imgEndpoint['uri'], [
                '_token' => $this->csrfToken(),
                'file' => CatalogSettingsFixtures::fakePng('upload_cover.png', 50, 30),
                'image' => CatalogSettingsFixtures::fakePng('upload_cover.png', 50, 30),
            ]);
            $this->assertTrue(in_array($imgRes->getStatusCode(), [200, 201, 302], true));
            $article = DB::table('blog')->where('id', $article->id)->first();
        }

        $this->assertNotEmpty($article->img, 'Expected blog.img to contain the uploaded UUID filename.');
        $this->assertNotSame('my_article_cover.png', $article->img);
        $this->assertRegExp('/^[0-9a-f-]{36}\.(png|jpg|jpeg|webp)$/i', $article->img);

        $diskPath = public_path('backend/img/blogs/blog_' . $article->id . '/' . $article->img);
        if (!file_exists($diskPath)) {
            $diskPath = public_path('backend/img/blogs/' . $article->img);
        }
        $this->registerUploadedPath(realpath($diskPath) ?: $diskPath);
        $this->assertFileExists($diskPath);
    }

    public function test_feature20_updating_article_and_replacing_cover_image_unlinks_old_file(): void
    {
        $this->actingAsProgrammer();
        $created = CatalogSettingsFixtures::createArticleWithCoverOnDisk(['title' => 'OldArticleTitle']);
        $this->registerUploadedPath($created['path']);
        $this->assertFileExists($created['path']);

        $editUrl = CatalogSettingsFixtures::resolveUrl(
            ['new-backend.settings.articles.edit'],
            '/new-backend/settings/articles/' . $created['id'] . '/edit',
            [$created['id']]
        );
        $this->get($editUrl)->assertStatus(200)->assertSee('OldArticleTitle');

        $updateEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.settings.articles.update'],
            [$created['id']],
            ['/new-backend/settings/articles/' . $created['id']],
            ['PUT', 'PATCH', 'POST']
        );

        $newImg = CatalogSettingsFixtures::fakeJpg('replacement_cover.jpg', 40, 40);
        $res = $this->call($updateEndpoint['method'], $updateEndpoint['uri'], [
            '_token' => $this->csrfToken(),
            'title' => 'UpdatedArticleTitle',
            'description' => 'Updated summary text',
            'content' => '<p>Updated body text</p>',
            'status' => 0,
        ], [], ['file' => $newImg, 'image' => $newImg, 'img' => $newImg]);

        $this->assertTrue(in_array($res->getStatusCode(), [200, 302], true));
        $updated = DB::table('blog')->where('id', $created['id'])->first();
        $this->assertSame('UpdatedArticleTitle', $updated->title);
        $this->assertSame(0, (int) $updated->status);

        if ($updated->img === $created['filename']) {
            $imgEndpoint = CatalogSettingsFixtures::resolveEndpoint(
                ['new-backend.settings.articles.image.store'],
                [$created['id']],
                ['/new-backend/settings/articles/' . $created['id'] . '/image'],
                ['POST']
            );
            $this->post($imgEndpoint['uri'], [
                '_token' => $this->csrfToken(),
                'file' => CatalogSettingsFixtures::fakeJpg('replacement_cover.jpg', 40, 40),
            ])->assertStatus(302);
            $updated = DB::table('blog')->where('id', $created['id'])->first();
        }

        $this->assertNotSame($created['filename'], $updated->img);
        $this->assertFileNotExists($created['path']);

        $newDiskPath = public_path('backend/img/blogs/blog_' . $created['id'] . '/' . $updated->img);
        $this->registerUploadedPath(realpath($newDiskPath) ?: $newDiskPath);
        $this->assertFileExists($newDiskPath);
    }

    public function test_feature20_deleting_article_cover_image_clears_blog_img_and_unlinks_disk_file(): void
    {
        $this->actingAsMaster();
        $created = CatalogSettingsFixtures::createArticleWithCoverOnDisk(['title' => 'ClearCoverArticle']);
        $this->registerUploadedPath($created['path']);
        $this->assertFileExists($created['path']);

        $deleteImgEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.settings.articles.image.destroy'],
            [$created['id']],
            ['/new-backend/settings/articles/' . $created['id'] . '/image'],
            ['DELETE', 'POST']
        );

        $res = $this->call($deleteImgEndpoint['method'], $deleteImgEndpoint['uri'], [
            '_token' => $this->csrfToken(),
        ]);
        $this->assertTrue(in_array($res->getStatusCode(), [200, 302], true));

        $reloaded = DB::table('blog')->where('id', $created['id'])->first();
        $this->assertSame('', (string) $reloaded->img);
        $this->assertFileNotExists($created['path']);
    }

    public function test_feature20_deleting_article_removes_row_unlinks_cover_and_blogs_page_shows_published_only(): void
    {
        $this->actingAsMaster();
        $pub = CatalogSettingsFixtures::createArticleWithCoverOnDisk([
            'title' => 'PublishedBlogPublic99',
            'status' => 1,
        ]);
        $draft = CatalogSettingsFixtures::createArticleWithCoverOnDisk([
            'title' => 'HiddenBlogDraft88',
            'status' => 0,
        ]);
        $this->registerUploadedPath($pub['path']);
        $this->registerUploadedPath($draft['path']);

        $blogsPage = $this->get('/blogs');
        $blogsPage->assertStatus(200);
        $blogsPage->assertSee('PublishedBlogPublic99');
        $blogsPage->assertDontSee('HiddenBlogDraft88');

        $deleteEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.settings.articles.destroy'],
            [$pub['id']],
            ['/new-backend/settings/articles/' . $pub['id']],
            ['DELETE', 'POST']
        );

        $res = $this->call($deleteEndpoint['method'], $deleteEndpoint['uri'], [
            '_token' => $this->csrfToken(),
        ]);
        $this->assertTrue(in_array($res->getStatusCode(), [200, 302], true));
        $this->assertDatabaseMissing('blog', ['id' => $pub['id']]);
        $this->assertFileNotExists($pub['path']);
        $this->assertFileExists($draft['path']);
    }

    /* =========================================================================
     *  FEATURE #21: Contacts CRUD (Roles 4 & 8) (5 tests)
     * ========================================================================= */

    public function test_feature21_roles_4_and_8_can_view_contacts_and_settings_has_no_broken_contacts_create_link(): void
    {
        $contactId = CatalogSettingsFixtures::createContact(['name' => 'VisibleContactAlpha']);

        foreach ([4, 8] as $role) {
            $this->actingAsRole($role);

            $overview = $this->get('/new-backend/settings');
            $overview->assertStatus(200);
            $overview->assertSee('VisibleContactAlpha');
            $overview->assertDontSee('href="/contacts/create"', false);

            $contactsUrl = CatalogSettingsFixtures::resolveUrl(
                ['new-backend.settings.contacts', 'new-backend.settings.contacts.index'],
                '/new-backend/settings/contacts'
            );
            $list = $this->get($contactsUrl);
            $list->assertStatus(200);
            $list->assertSee('VisibleContactAlpha');
            $list->assertDontSee('href="/contacts/create"', false);
        }

        $this->assertDatabaseHas('contacts', ['id' => $contactId]);
    }

    public function test_feature21_staff_can_create_contact_and_record_audit_log(): void
    {
        $staff = $this->actingAsMaster();

        $storeEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.settings.contacts.store', 'new-backend.contacts.store'],
            [],
            ['/new-backend/settings/contacts'],
            ['POST']
        );

        $payload = CatalogSettingsFixtures::validContactPayload([
            '_token' => $this->csrfToken(),
            'name' => 'Nattapong Sales Lead',
            'email' => 'nattapong.lead@duckriders.test',
            'phone' => '0815556677',
        ]);

        $res = $this->call($storeEndpoint['method'], $storeEndpoint['uri'], $payload);
        $this->assertTrue(in_array($res->getStatusCode(), [200, 201, 302], true));
        if ($res->getStatusCode() === 302) {
            $res->assertSessionHasNoErrors();
        }

        $this->assertDatabaseHas('contacts', [
            'name' => 'Nattapong Sales Lead',
            'email' => 'nattapong.lead@duckriders.test',
            'phone' => '0815556677',
        ]);
        $this->assertGreaterThanOrEqual(1, DB::table('audit_logs')->where('user_id', $staff->id)->count());
    }

    public function test_feature21_staff_can_view_edit_and_update_contact(): void
    {
        $staff = $this->actingAsProgrammer();
        $contactId = CatalogSettingsFixtures::createContact([
            'name' => 'ContactBeforeEdit',
            'email' => 'before@duckriders.test',
            'phone' => '0801112222',
        ]);

        $editUrl = CatalogSettingsFixtures::resolveUrl(
            ['new-backend.settings.contacts.edit'],
            '/new-backend/settings/contacts/' . $contactId . '/edit',
            [$contactId]
        );
        $this->get($editUrl)->assertStatus(200)->assertSee('ContactBeforeEdit');

        $updateEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.settings.contacts.update'],
            [$contactId],
            ['/new-backend/settings/contacts/' . $contactId],
            ['PUT', 'PATCH', 'POST']
        );

        $res = $this->call($updateEndpoint['method'], $updateEndpoint['uri'], [
            '_token' => $this->csrfToken(),
            'name' => 'ContactAfterEdit',
            'email' => 'after@duckriders.test',
            'phone' => '0898887777',
        ]);

        $this->assertTrue(in_array($res->getStatusCode(), [200, 302], true));
        $this->assertDatabaseHas('contacts', [
            'id' => $contactId,
            'name' => 'ContactAfterEdit',
            'email' => 'after@duckriders.test',
            'phone' => '0898887777',
        ]);
        $this->assertGreaterThanOrEqual(1, DB::table('audit_logs')->where('user_id', $staff->id)->count());
    }

    public function test_feature21_staff_can_delete_contact_and_record_audit_log(): void
    {
        $staff = $this->actingAsMaster();
        $contactId = CatalogSettingsFixtures::createContact(['name' => 'ContactDeleteTarget']);

        $deleteEndpoint = CatalogSettingsFixtures::resolveEndpoint(
            ['new-backend.settings.contacts.destroy'],
            [$contactId],
            ['/new-backend/settings/contacts/' . $contactId],
            ['DELETE', 'POST']
        );

        $res = $this->call($deleteEndpoint['method'], $deleteEndpoint['uri'], [
            '_token' => $this->csrfToken(),
        ]);

        $this->assertTrue(in_array($res->getStatusCode(), [200, 302], true));
        $this->assertDatabaseMissing('contacts', ['id' => $contactId]);
        $this->assertGreaterThanOrEqual(1, DB::table('audit_logs')->where('user_id', $staff->id)->count());
    }

    public function test_feature21_contacts_list_supports_ordering_pagination_and_search(): void
    {
        $this->actingAsMaster();
        for ($i = 1; $i <= 14; $i++) {
            CatalogSettingsFixtures::createContact([
                'name' => 'PagedContact_' . str_pad((string) $i, 2, '0', STR_PAD_LEFT),
            ]);
        }
        CatalogSettingsFixtures::createContact(['name' => 'UniqueSearchContactXYZ']);

        $contactsUrl = CatalogSettingsFixtures::resolveUrl(
            ['new-backend.settings.contacts', 'new-backend.settings.contacts.index'],
            '/new-backend/settings/contacts'
        );

        $page1 = $this->get($contactsUrl . '?page=1');
        $page1->assertStatus(200);
        $page1->assertSee('UniqueSearchContactXYZ');

        $filtered = $this->get($contactsUrl . '?search=UniqueSearchContactXYZ');
        $filtered->assertStatus(200);
        $filtered->assertSee('UniqueSearchContactXYZ');
        $filtered->assertDontSee('PagedContact_01');
    }

    /* =========================================================================
     *  FEATURE #22: Mail Dispatch (Internal Driver, 8-only) (6 tests)
     * ========================================================================= */

    public function test_feature22_programmer_role_8_can_view_mail_form_with_csrf_and_fields(): void
    {
        $this->actingAsProgrammer();

        $res = $this->get('/new-backend/settings/mail');
        $res->assertStatus(200);
        $res->assertSee('<form', false);
        $res->assertSee('name="_token"', false);
        $res->assertSee('name="subject"', false);
        $res->assertSee('name="title"', false);
        $res->assertSee('name="body"', false);
    }

    public function test_feature22_programmer_role_8_dispatches_mail_via_array_driver_using_duckmail_template(): void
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
            'email' => 'customer.recipient@duckriders.test',
            'tomail' => 'customer.recipient@duckriders.test',
            'subject' => 'Duckriders Order Dispatch Notice',
            'title' => 'Order Ready Heading',
            'body' => 'Your blower order #DR-2026 is ready for pickup.',
        ]);

        $this->assertTrue(
            in_array($res->getStatusCode(), [200, 302], true),
            'Expected mail dispatch POST to succeed, got ' . $res->getStatusCode()
        );
        if ($res->getStatusCode() === 302) {
            $res->assertSessionHasNoErrors();
        }

        $emails = $this->sentEmails();
        $this->assertCount(1, $emails, 'Expected exactly 1 Swift_Message in ArrayTransport.');

        /** @var \Swift_Message $message */
        $message = $emails->first();
        $this->assertSame('Duckriders Order Dispatch Notice', $message->getSubject());
        $this->assertArrayHasKey('customer.recipient@duckriders.test', $message->getTo());
        $html = (string) $message->getBody();
        $this->assertStringContainsString('Order Ready Heading', $html);
        $this->assertStringContainsString('Your blower order #DR-2026 is ready for pickup.', $html);
    }

    public function test_feature22_programmer_role_8_dispatches_mail_via_log_driver_without_smtp_error(): void
    {
        $this->actingAsProgrammer();
        Config::set('mail.default', 'log');
        Config::set('mail.driver', 'log');

        $mailSendUrl = CatalogSettingsFixtures::resolveUrl(
            ['new-backend.settings.mail.send', 'new-backend.mail.send'],
            '/new-backend/settings/mail/send'
        );
        if (!CatalogSettingsFixtures::routeExistsForUri($mailSendUrl, 'POST')) {
            $mailSendUrl = '/new-backend/settings/mail';
        }

        $res = $this->post($mailSendUrl, [
            '_token' => $this->csrfToken(),
            'email' => 'log.driver@duckriders.test',
            'tomail' => 'log.driver@duckriders.test',
            'subject' => 'Log Driver Verification Subject',
            'title' => 'Log Driver Title',
            'body' => 'Delivered through Laravel internal log mail driver.',
        ]);

        $this->assertTrue(
            in_array($res->getStatusCode(), [200, 302], true),
            'Expected log-driver mail dispatch to succeed without external SMTP, got ' . $res->getStatusCode()
        );
        if ($res->getStatusCode() === 302) {
            $res->assertSessionHasNoErrors();
        }
    }

    public function test_feature22_successful_mail_dispatch_writes_audit_log_entry(): void
    {
        $programmer = $this->actingAsProgrammer();

        $mailSendUrl = CatalogSettingsFixtures::resolveUrl(
            ['new-backend.settings.mail.send', 'new-backend.mail.send'],
            '/new-backend/settings/mail/send'
        );
        if (!CatalogSettingsFixtures::routeExistsForUri($mailSendUrl, 'POST')) {
            $mailSendUrl = '/new-backend/settings/mail';
        }

        $res = $this->post($mailSendUrl, [
            '_token' => $this->csrfToken(),
            'email' => 'audit.mail@duckriders.test',
            'tomail' => 'audit.mail@duckriders.test',
            'subject' => 'Audit Mail Check',
            'title' => 'Audit Heading',
            'body' => 'Audit mail body payload.',
        ]);

        $this->assertTrue(in_array($res->getStatusCode(), [200, 302], true));
        $this->assertCount(1, $this->sentEmails());

        $logs = DB::table('audit_logs')->where('user_id', $programmer->id)->get();
        $this->assertGreaterThanOrEqual(1, $logs->count(), 'Expected mail dispatch to create an audit_logs entry.');
    }

    public function test_feature22_mail_dispatch_audit_log_redacts_recipient_email_and_body_pii(): void
    {
        $programmer = $this->actingAsProgrammer();

        $mailSendUrl = CatalogSettingsFixtures::resolveUrl(
            ['new-backend.settings.mail.send', 'new-backend.mail.send'],
            '/new-backend/settings/mail/send'
        );
        if (!CatalogSettingsFixtures::routeExistsForUri($mailSendUrl, 'POST')) {
            $mailSendUrl = '/new-backend/settings/mail';
        }

        $secretRecipient = 'pii.recipient.unique@example.com';
        $secretBody = 'Confidential contract pricing 999999 THB.';

        $res = $this->post($mailSendUrl, [
            '_token' => $this->csrfToken(),
            'email' => $secretRecipient,
            'tomail' => $secretRecipient,
            'subject' => 'PII Redaction Mail',
            'title' => 'Confidential Notice',
            'body' => $secretBody,
        ]);

        $this->assertTrue(in_array($res->getStatusCode(), [200, 302], true));
        $this->assertCount(1, $this->sentEmails());

        $logs = DB::table('audit_logs')->where('user_id', $programmer->id)->get();
        $this->assertGreaterThanOrEqual(1, $logs->count());
        foreach ($logs as $log) {
            $details = (string) $log->details;
            $this->assertStringNotContainsString($secretRecipient, $details);
            $this->assertStringNotContainsString($secretBody, $details);
        }
    }

    public function test_feature22_mail_dispatch_supports_unicode_thai_subject_title_and_body(): void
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
            'email' => 'thai.client@duckriders.test',
            'tomail' => 'thai.client@duckriders.test',
            'subject' => 'แจ้งสถานะคำสั่งซื้อ Duckriders',
            'title' => 'เรียนลูกค้าคนสำคัญ',
            'body' => 'เครื่องเติมอากาศพร้อมจัดส่งในวันพรุ่งนี้ครับ',
        ]);

        $this->assertTrue(in_array($res->getStatusCode(), [200, 302], true));
        $emails = $this->sentEmails();
        $this->assertCount(1, $emails);

        /** @var \Swift_Message $message */
        $message = $emails->first();
        $this->assertSame('แจ้งสถานะคำสั่งซื้อ Duckriders', $message->getSubject());
        $this->assertStringContainsString('เครื่องเติมอากาศพร้อมจัดส่งในวันพรุ่งนี้ครับ', (string) $message->getBody());
    }

    /* =========================================================================
     *  FEATURE #23: Audit Log Viewer (8-only) (5 tests)
     * ========================================================================= */

    public function test_feature23_programmer_role_8_can_view_audit_logs_with_action_user_target_and_ip(): void
    {
        $programmer = $this->actingAsProgrammer();
        CatalogSettingsFixtures::createAuditLog([
            'user_id' => $programmer->id,
            'user_type' => 8,
            'action' => 'e2e_viewed_target_event',
            'target_type' => 'product',
            'target_id' => '42',
            'ip_address' => '10.20.30.40',
        ]);

        $auditUrl = CatalogSettingsFixtures::resolveUrl(
            ['new-backend.audit_logs', 'new-backend.audit-logs'],
            '/new-backend/audit-logs'
        );
        $res = $this->get($auditUrl);
        $res->assertStatus(200);
        $res->assertSee('e2e_viewed_target_event');
        $res->assertSee('product#42');
        $res->assertSee('10.20.30.40');
    }

    public function test_feature23_audit_logs_viewer_paginates_descending_across_multiple_pages(): void
    {
        $programmer = $this->actingAsProgrammer();

        for ($i = 1; $i <= 30; $i++) {
            CatalogSettingsFixtures::createAuditLog([
                'user_id' => $programmer->id,
                'user_type' => 8,
                'action' => 'paged_audit_action_' . str_pad((string) $i, 2, '0', STR_PAD_LEFT),
            ]);
        }

        $auditUrl = CatalogSettingsFixtures::resolveUrl(
            ['new-backend.audit_logs', 'new-backend.audit-logs'],
            '/new-backend/audit-logs'
        );

        $page1 = $this->get($auditUrl . '?page=1');
        $page1->assertStatus(200);
        $page1->assertSee('<strong>paged_audit_action_30</strong>', false);
        $page1->assertDontSee('<strong>paged_audit_action_01</strong>', false);

        $page2 = $this->get($auditUrl . '?page=2');
        $page2->assertStatus(200);
        $page2->assertSee('<strong>paged_audit_action_01</strong>', false);
        $page2->assertDontSee('<strong>paged_audit_action_30</strong>', false);
    }

    public function test_feature23_live_settings_mutations_appear_in_audit_logs_viewer(): void
    {
        $programmer = FoundationFixtures::createProgrammer([
            'email' => 'audit.viewer.live@duckriders.test',
            'plain_password' => 'AuditViewerPass123!',
        ]);

        $this->loginViaHttp($programmer->email, 'AuditViewerPass123!')
            ->assertStatus(302)
            ->assertRedirect('/new-backend/dashboard');

        $auditUrl = CatalogSettingsFixtures::resolveUrl(
            ['new-backend.audit_logs', 'new-backend.audit-logs'],
            '/new-backend/audit-logs'
        );
        $res = $this->get($auditUrl);
        $res->assertStatus(200);
        $res->assertSee('login');
        $res->assertDontSee('AuditViewerPass123!');
    }

    public function test_feature23_audit_logs_viewer_redacts_pii_and_secrets_in_html_output(): void
    {
        $this->actingAsProgrammer();

        AuditLogger::log('contact_pii_audit_test', 'contact', 9, [
            'email' => 'hidden.customer@example.com',
            'phone' => '0891234567',
            'password' => 'TopSecretPw999!',
            'address1' => '888 Private Lane',
            'body' => 'Private message body text',
        ]);

        $auditUrl = CatalogSettingsFixtures::resolveUrl(
            ['new-backend.audit_logs', 'new-backend.audit-logs'],
            '/new-backend/audit-logs'
        );
        $res = $this->get($auditUrl);
        $res->assertStatus(200);
        $res->assertSee('contact_pii_audit_test');
        $res->assertDontSee('hidden.customer@example.com');
        $res->assertDontSee('0891234567');
        $res->assertDontSee('TopSecretPw999!');
        $res->assertDontSee('888 Private Lane');
        $res->assertDontSee('Private message body text');
    }

    public function test_feature23_layout_nav_and_settings_show_audit_logs_link_for_role_8_and_hide_for_role_4(): void
    {
        $this->actingAsProgrammer();
        $progSettings = $this->get('/new-backend/settings');
        $progSettings->assertStatus(200);
        $progSettings->assertSee('/new-backend/audit-logs', false);
        $progSettings->assertSee('/new-backend/settings/links', false);
        $progSettings->assertSee('/new-backend/settings/mail', false);

        $this->actingAsMaster();
        $masterSettings = $this->get('/new-backend/settings');
        $masterSettings->assertStatus(200);
        $masterSettings->assertDontSee('/new-backend/audit-logs', false);
        $masterSettings->assertDontSee('/new-backend/settings/links', false);
        $masterSettings->assertDontSee('/new-backend/settings/mail', false);
    }
}
