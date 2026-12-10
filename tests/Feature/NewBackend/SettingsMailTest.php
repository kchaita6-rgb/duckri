<?php

namespace Tests\Feature\NewBackend;

use App\Http\Middleware\VerifyCsrfToken;
use App\Mail\DuckMail;
use App\Models\AuditLog;
use App\Models\blog;
use App\Models\contact;
use App\Models\link_program;
use App\Models\users;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SettingsMailTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @var array
     */
    protected $createdBlogIds = [];

    protected function tearDown(): void
    {
        foreach ($this->createdBlogIds as $blogId) {
            $dir = public_path('backend/img/blogs/blog_' . $blogId);
            if (File::isDirectory($dir)) {
                File::deleteDirectory($dir);
            }
        }

        // Also clean up any blog_* directories created for test IDs during this test run
        foreach (blog::pluck('id') as $id) {
            $dir = public_path('backend/img/blogs/blog_' . $id);
            if (File::isDirectory($dir)) {
                File::deleteDirectory($dir);
            }
        }

        parent::tearDown();
    }

    protected function createUser(array $overrides = []): users
    {
        $defaults = [
            'name' => '',
            'username' => 'staff_' . uniqid(),
            'email' => 'staff_' . uniqid() . '@duckriders.test',
            'password' => Hash::make('SecretPass123!'),
            'prefix' => 'คุณ',
            'firstname' => 'ทดสอบ',
            'surname' => 'ระบบ',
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

    protected function validPngBytes(): string
    {
        $img = UploadedFile::fake()->image('seed.png', 20, 20);
        return (string) file_get_contents($img->getRealPath());
    }

    public function test_settings_overview_enforces_auth_hides_role8_from_role4_and_has_no_legacy_or_broken_links()
    {
        $role4 = $this->createUser(['user_type' => 4]);
        $role8 = $this->createUser(['user_type' => 8]);
        $customer = $this->createUser(['user_type' => 1]);

        link_program::create([
            'program_name' => 'Secret Prog Tool',
            'link' => 'https://cdn.duckriders.test/tool.zip',
            'level' => 1,
            'status' => 1,
        ]);
        blog::create([
            'title' => 'Overview Blog',
            'description' => 'Desc',
            'content' => 'Content',
            'status' => 1,
            'img' => '',
        ]);
        contact::create([
            'name' => 'Overview Contact',
            'email' => 'contact@duckriders.test',
            'phone' => '0890000001',
        ]);

        // Unauthenticated and role 1 denied
        $this->get('/new-backend/settings')->assertRedirect('/new-backend-login');
        $this->actingAsStaff($customer)->get('/new-backend/settings')->assertRedirect('/new-backend-login');
        $this->actingAsStaff($customer)->getJson('/new-backend/settings')->assertStatus(403);

        // Role 4 gets overview without role-8 sections and without legacy/broken links
        $res4 = $this->actingAsStaff($role4)->get('/new-backend/settings');
        $res4->assertStatus(200);
        $res4->assertSee('Overview Blog');
        $res4->assertSee('Overview Contact');
        $res4->assertDontSee('Secret Prog Tool');
        $res4->assertDontSee('/new-backend/settings/links');
        $res4->assertDontSee('/new-backend/settings/mail');
        $res4->assertDontSee('/new-backend/audit-logs');
        $res4->assertDontSee('/backend/edit_link_program');
        $res4->assertDontSee('/backend/contacts');
        $res4->assertDontSee('/backend/add_article');
        $res4->assertDontSee('/backend/edit_article');
        $res4->assertDontSee('"/contacts/create"', false);

        // Role 8 sees all sections and zero legacy/broken links
        $res8 = $this->actingAsStaff($role8)->get('/new-backend/settings');
        $res8->assertStatus(200);
        $res8->assertSee('Secret Prog Tool');
        $res8->assertSee('/new-backend/settings/links');
        $res8->assertSee('/new-backend/settings/mail');
        $res8->assertSee('/new-backend/audit-logs');
        $res8->assertSee('/new-backend/settings/articles');
        $res8->assertSee('/new-backend/settings/contacts');
        $res8->assertDontSee('/backend/edit_link_program');
        $res8->assertDontSee('/backend/contacts');
        $res8->assertDontSee('/backend/add_article');
        $res8->assertDontSee('/backend/edit_article');
        $res8->assertDontSee('"/contacts/create"', false);

        // Verify settings view files themselves contain zero /backend/ or /contacts/create links
        $settingsViewSource = (string) file_get_contents(resource_path('views/new-backend/settings.blade.php'));
        $this->assertNotContains('/backend/', $settingsViewSource);
        $this->assertNotContains('"/contacts/create"', $settingsViewSource);
    }

    public function test_link_program_crud_filters_validation_and_role_8_only_enforcement()
    {
        $role4 = $this->createUser(['user_type' => 4]);
        $role8 = $this->createUser(['user_type' => 8]);

        $existing = link_program::create([
            'program_name' => 'Existing Utility',
            'link' => 'https://cdn.duckriders.test/existing.zip',
            'level' => 2,
            'status' => 1,
        ]);

        // Role 4 gets 403 on every link_program endpoint
        $this->actingAsStaff($role4)->get('/new-backend/settings/links')->assertStatus(403);
        $this->actingAsStaff($role4)->get('/new-backend/settings/links/create')->assertStatus(403);
        $this->actingAsStaff($role4)->post('/new-backend/settings/links', [
            'program_name' => 'Blocked',
            'link' => 'https://cdn.duckriders.test/blocked.zip',
            'level' => 1,
            'status' => 1,
        ])->assertStatus(403);
        $this->actingAsStaff($role4)->get('/new-backend/settings/links/' . $existing->id . '/edit')->assertStatus(403);
        $this->actingAsStaff($role4)->put('/new-backend/settings/links/' . $existing->id, [
            'program_name' => 'Blocked Edit',
            'link' => 'https://cdn.duckriders.test/blocked.zip',
            'level' => 1,
            'status' => 1,
        ])->assertStatus(403);
        $this->actingAsStaff($role4)->delete('/new-backend/settings/links/' . $existing->id)->assertStatus(403);

        // Role 8 create form
        $this->actingAsStaff($role8)->get('/new-backend/settings/links/create')->assertStatus(200);

        // Validation rejects unsafe URL schemes & invalid level/status
        foreach ([
            'javascript:alert(1)',
            "java\tscript:alert(1)",
            'data:text/html,<script>alert(1)</script>',
            'vbscript:msgbox(1)',
            '//evil.example/payload.exe',
        ] as $unsafeLink) {
            $this->actingAsStaff($role8)
                ->from('/new-backend/settings/links/create')
                ->post('/new-backend/settings/links', [
                    'program_name' => 'Bad Link',
                    'link' => $unsafeLink,
                    'level' => 1,
                    'status' => 1,
                ])
                ->assertSessionHasErrors('link');
        }

        $this->actingAsStaff($role8)
            ->from('/new-backend/settings/links/create')
            ->post('/new-backend/settings/links', [
                'program_name' => 'Bad Level',
                'link' => 'https://cdn.duckriders.test/ok.zip',
                'level' => 9,
                'status' => 5,
            ])
            ->assertSessionHasErrors(['level', 'status']);

        // Role 8 stores HTTPS link and relative /downloads/... link
        $this->actingAsStaff($role8)
            ->post('/new-backend/settings/links', [
                'program_name' => 'Duck Firmware v2',
                'link' => 'https://cdn.duckriders.test/fw-v2.bin',
                'level' => 3,
                'status' => 0,
            ])
            ->assertRedirect('/new-backend/settings/links');

        $this->actingAsStaff($role8)
            ->post('/new-backend/settings/links', [
                'program_name' => 'Local Manual',
                'link' => '/downloads/manual.pdf',
                'level' => 1,
                'status' => 1,
            ])
            ->assertRedirect('/new-backend/settings/links');

        $created = link_program::where('program_name', 'Duck Firmware v2')->firstOrFail();
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'link_program_created',
            'target_type' => 'link_program',
            'target_id' => (string) $created->id,
        ]);

        // Filters (status '2' => 0, level 3, search)
        $filtered = $this->actingAsStaff($role8)->get('/new-backend/settings/links?status=2&level=3&search=Firmware');
        $filtered->assertStatus(200);
        $filtered->assertSee('Duck Firmware v2');
        $filtered->assertDontSee('Existing Utility');
        $filtered->assertDontSee('Local Manual');

        // Edit & Update
        $this->actingAsStaff($role8)->get('/new-backend/settings/links/' . $created->id . '/edit')->assertStatus(200);
        $this->actingAsStaff($role8)
            ->put('/new-backend/settings/links/' . $created->id, [
                'program_name' => 'Duck Firmware v2.1',
                'link' => 'https://cdn.duckriders.test/fw-v21.bin',
                'level' => 2,
                'status' => 1,
            ])
            ->assertRedirect('/new-backend/settings/links');

        $created->refresh();
        $this->assertSame('Duck Firmware v2.1', $created->program_name);
        $this->assertSame(2, (int) $created->level);
        $this->assertSame(1, (int) $created->status);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'link_program_updated',
            'target_id' => (string) $created->id,
        ]);

        // Pagination (> 15 rows)
        for ($i = 1; $i <= 15; $i++) {
            link_program::create([
                'program_name' => 'Paged Program ' . $i,
                'link' => 'https://cdn.duckriders.test/p' . $i . '.zip',
                'level' => 1,
                'status' => 1,
            ]);
        }
        $page2 = $this->actingAsStaff($role8)->get('/new-backend/settings/links?page=2');
        $page2->assertStatus(200);
        $this->assertSame(2, $page2->viewData('links')->currentPage());

        // Delete
        $this->actingAsStaff($role8)
            ->delete('/new-backend/settings/links/' . $created->id)
            ->assertRedirect('/new-backend/settings/links');
        $this->assertDatabaseMissing('link_program', ['id' => $created->id]);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'link_program_deleted',
            'target_id' => (string) $created->id,
        ]);
    }

    public function test_articles_crud_filters_and_upload_hardening_for_role_4_and_8()
    {
        $role4 = $this->createUser(['user_type' => 4]);
        $role8 = $this->createUser(['user_type' => 8]);

        $this->actingAsStaff($role4)->get('/new-backend/settings/articles')->assertStatus(200);
        $this->actingAsStaff($role4)->get('/new-backend/settings/articles/create')->assertStatus(200);

        // Create article without cover image (role 4): img must be '' (not null)
        $this->actingAsStaff($role4)
            ->post('/new-backend/settings/articles', [
                'title' => 'No Image Article',
                'description' => 'Short summary',
                'content' => '<p>Body text</p>',
                'status' => 0,
            ])
            ->assertRedirect('/new-backend/settings/articles');

        $noImgArticle = blog::where('title', 'No Image Article')->firstOrFail();
        $this->createdBlogIds[] = $noImgArticle->id;
        $this->assertSame('', $noImgArticle->img);

        // Malicious upload on create must fail validation AND roll back DB row (no orphan blog row)
        $phpPolyglot = UploadedFile::fake()->createWithContent('shell.jpg', '<?php echo "hacked"; ?>');
        $this->actingAsStaff($role4)
            ->from('/new-backend/settings/articles/create')
            ->post('/new-backend/settings/articles', [
                'title' => 'Should Rollback PHP',
                'description' => 'Desc',
                'content' => 'Content',
                'status' => 1,
                'image' => $phpPolyglot,
            ])
            ->assertSessionHasErrors('file');
        $this->assertDatabaseMissing('blog', ['title' => 'Should Rollback PHP']);

        // SVG upload rejected and rolled back
        $svgFile = UploadedFile::fake()->createWithContent('evil.svg', '<svg onload="alert(1)"></svg>');
        $this->actingAsStaff($role4)
            ->from('/new-backend/settings/articles/create')
            ->post('/new-backend/settings/articles', [
                'title' => 'Should Rollback SVG',
                'description' => 'Desc',
                'content' => 'Content',
                'status' => 1,
                'image' => $svgFile,
            ])
            ->assertSessionHasErrors('file');
        $this->assertDatabaseMissing('blog', ['title' => 'Should Rollback SVG']);

        // Double extension .php.jpg with real PNG bytes rejected and rolled back
        $doubleExt = UploadedFile::fake()->createWithContent('cover.php.jpg', $this->validPngBytes());
        $this->actingAsStaff($role4)
            ->from('/new-backend/settings/articles/create')
            ->post('/new-backend/settings/articles', [
                'title' => 'Should Rollback DoubleExt',
                'description' => 'Desc',
                'content' => 'Content',
                'status' => 1,
                'image' => $doubleExt,
            ])
            ->assertSessionHasErrors('file');
        $this->assertDatabaseMissing('blog', ['title' => 'Should Rollback DoubleExt']);

        // Oversized (> 5120 KB) rejected and rolled back
        $oversized = UploadedFile::fake()->create('huge.png', 5200, 'image/png');
        $this->actingAsStaff($role4)
            ->from('/new-backend/settings/articles/create')
            ->post('/new-backend/settings/articles', [
                'title' => 'Should Rollback Oversize',
                'description' => 'Desc',
                'content' => 'Content',
                'status' => 1,
                'image' => $oversized,
            ])
            ->assertSessionHasErrors('file');
        $this->assertDatabaseMissing('blog', ['title' => 'Should Rollback Oversize']);

        // Valid cover upload on create using createWithContent with real PNG header bytes
        $validPng = UploadedFile::fake()->createWithContent('banner.png', $this->validPngBytes());
        $this->actingAsStaff($role4)
            ->post('/new-backend/settings/articles', [
                'title' => 'Duckriders Launch Guide',
                'description' => 'Launch guide summary',
                'content' => '<p>Detailed guide</p>',
                'status' => 1,
                'image' => $validPng,
            ])
            ->assertRedirect('/new-backend/settings/articles');

        $article = blog::where('title', 'Duckriders Launch Guide')->firstOrFail();
        $this->createdBlogIds[] = $article->id;
        $this->assertRegExp('/^[0-9a-f\-]{36}\.png$/', $article->img);
        $firstImagePath = public_path('backend/img/blogs/blog_' . $article->id . '/' . $article->img);
        $this->assertFileExists($firstImagePath);
        $firstImageName = $article->img;

        // Filter articles (status=2 maps to 0, status=1, search)
        $this->actingAsStaff($role8)
            ->get('/new-backend/settings/articles?status=2')
            ->assertStatus(200)
            ->assertSee('No Image Article')
            ->assertDontSee('Duckriders Launch Guide');

        $this->actingAsStaff($role8)
            ->get('/new-backend/settings/articles?status=1&search=Launch')
            ->assertStatus(200)
            ->assertSee('Duckriders Launch Guide')
            ->assertDontSee('No Image Article');

        // Edit page displays preview URL
        $this->actingAsStaff($role8)
            ->get('/new-backend/settings/articles/' . $article->id . '/edit')
            ->assertStatus(200)
            ->assertSee('/backend/img/blogs/blog_' . $article->id . '/' . $firstImageName);

        // Replace cover image via updateArticle (PUT) with valid JPEG -> old PNG unlinked
        $replacementJpg = UploadedFile::fake()->image('updated_cover.jpg', 60, 60);
        $this->actingAsStaff($role8)
            ->put('/new-backend/settings/articles/' . $article->id, [
                'title' => 'Duckriders Launch Guide v2',
                'description' => 'Updated summary',
                'content' => '<p>Updated body</p>',
                'status' => 1,
                'image' => $replacementJpg,
            ])
            ->assertRedirect('/new-backend/settings/articles/' . $article->id . '/edit');

        $article->refresh();
        $this->assertRegExp('/^[0-9a-f\-]{36}\.jpg$/', $article->img);
        $secondImageName = $article->img;
        $secondImagePath = public_path('backend/img/blogs/blog_' . $article->id . '/' . $secondImageName);
        $this->assertFileExists($secondImagePath);
        $this->assertFileNotExists($firstImagePath);

        // Upload endpoint POST /settings/articles/{id}/image replaces again & unlinks second
        $thirdPng = UploadedFile::fake()->image('third_cover.png', 50, 50);
        $this->actingAsStaff($role4)
            ->post('/new-backend/settings/articles/' . $article->id . '/image', [
                'image' => $thirdPng,
            ])
            ->assertRedirect('/new-backend/settings/articles/' . $article->id . '/edit');

        $article->refresh();
        $thirdImagePath = public_path('backend/img/blogs/blog_' . $article->id . '/' . $article->img);
        $this->assertFileExists($thirdImagePath);
        $this->assertFileNotExists($secondImagePath);

        // Explicit cover deletion unlinks file and sets img = ''
        $this->actingAsStaff($role4)
            ->delete('/new-backend/settings/articles/' . $article->id . '/image')
            ->assertRedirect('/new-backend/settings/articles/' . $article->id . '/edit');
        $article->refresh();
        $this->assertSame('', $article->img);
        $this->assertFileNotExists($thirdImagePath);

        // Re-upload cover then delete whole article -> unlinks cover and cleans directory
        $fourthPng = UploadedFile::fake()->image('fourth.png', 40, 40);
        $this->actingAsStaff($role8)
            ->post('/new-backend/settings/articles/' . $article->id . '/image', [
                'image' => $fourthPng,
            ]);
        $article->refresh();
        $fourthImagePath = public_path('backend/img/blogs/blog_' . $article->id . '/' . $article->img);
        $this->assertFileExists($fourthImagePath);

        $this->actingAsStaff($role8)
            ->delete('/new-backend/settings/articles/' . $article->id)
            ->assertRedirect('/new-backend/settings/articles');

        $this->assertDatabaseMissing('blog', ['id' => $article->id]);
        $this->assertFileNotExists($fourthImagePath);
        $blogDir = public_path('backend/img/blogs/blog_' . $article->id);
        $this->assertSame([], File::isDirectory($blogDir) ? array_values(array_filter(array_map('strval', File::files($blogDir)), 'is_file')) : []);
        // On Windows a just-unlinked file with a lingering handle keeps the directory entry (delete-pending), so only real files are asserted.
        $this->assertTrue(!File::isDirectory($blogDir) || count(array_filter(File::files($blogDir), function ($f) { return is_file($f->getPathname()); })) === 0);

        $this->assertDatabaseHas('audit_logs', ['action' => 'article_created']);
        $this->assertDatabaseHas('audit_logs', ['action' => 'article_updated']);
        $this->assertDatabaseHas('audit_logs', ['action' => 'article_image_uploaded']);
        $this->assertDatabaseHas('audit_logs', ['action' => 'article_image_deleted']);
        $this->assertDatabaseHas('audit_logs', ['action' => 'article_deleted', 'target_id' => (string) $article->id]);
    }

    public function test_contacts_crud_validation_search_and_audit_pii_redaction()
    {
        $role4 = $this->createUser(['user_type' => 4]);
        $role8 = $this->createUser(['user_type' => 8]);

        $this->actingAsStaff($role4)->get('/new-backend/settings/contacts')->assertStatus(200);
        $this->actingAsStaff($role4)->get('/new-backend/settings/contacts/create')->assertStatus(200);

        // Validation errors
        $this->actingAsStaff($role4)
            ->from('/new-backend/settings/contacts/create')
            ->post('/new-backend/settings/contacts', [
                'name' => '',
                'email' => 'not-an-email',
                'phone' => '',
            ])
            ->assertSessionHasErrors(['name', 'email', 'phone']);

        // Role 4 creates contact
        $this->actingAsStaff($role4)
            ->post('/new-backend/settings/contacts', [
                'name' => 'Somchai Partner',
                'email' => 'somchai@partner.test',
                'phone' => '0811112222',
            ])
            ->assertRedirect('/new-backend/settings/contacts');

        $contact = contact::where('name', 'Somchai Partner')->firstOrFail();
        $createdLog = AuditLog::where('action', 'contact_created')
            ->where('target_id', (string) $contact->id)
            ->firstOrFail();
        $this->assertSame('[REDACTED]', $createdLog->details['email']);
        $this->assertSame('[REDACTED]', $createdLog->details['phone']);

        // Role 8 searches, edits, updates, deletes
        $this->actingAsStaff($role8)
            ->get('/new-backend/settings/contacts?search=Somchai')
            ->assertStatus(200)
            ->assertSee('Somchai Partner');

        $this->actingAsStaff($role8)
            ->get('/new-backend/settings/contacts/' . $contact->id . '/edit')
            ->assertStatus(200);

        $this->actingAsStaff($role8)
            ->put('/new-backend/settings/contacts/' . $contact->id, [
                'name' => 'Somchai Updated',
                'email' => 'updated@partner.test',
                'phone' => '0899998888',
            ])
            ->assertRedirect('/new-backend/settings/contacts');

        $contact->refresh();
        $this->assertSame('Somchai Updated', $contact->name);
        $this->assertSame('updated@partner.test', $contact->email);

        $updatedLog = AuditLog::where('action', 'contact_updated')
            ->where('target_id', (string) $contact->id)
            ->firstOrFail();
        $this->assertSame('[REDACTED]', $updatedLog->details['email']);
        $this->assertSame('[REDACTED]', $updatedLog->details['phone']);

        $this->actingAsStaff($role4)
            ->delete('/new-backend/settings/contacts/' . $contact->id)
            ->assertRedirect('/new-backend/settings/contacts');
        $this->assertDatabaseMissing('contacts', ['id' => $contact->id]);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'contact_deleted',
            'target_id' => (string) $contact->id,
        ]);
    }

    public function test_mail_dispatch_role_separation_validation_and_audit_redaction()
    {
        $role4 = $this->createUser(['user_type' => 4]);
        $role8 = $this->createUser(['user_type' => 8]);

        Mail::fake();

        // Role 4 denied on GET and POST
        $this->actingAsStaff($role4)->get('/new-backend/settings/mail')->assertStatus(403);
        $this->actingAsStaff($role4)->post('/new-backend/settings/mail/send', [
            'tomail' => 'customer@example.com',
            'subject' => 'Blocked',
            'title' => 'Blocked',
            'body' => 'Should not send',
        ])->assertStatus(403);
        Mail::assertNothingSent();

        // GET /settings/mail/send rejected (404 via GET fallback) & wrong methods on mail routes rejected (405)
        $this->actingAsStaff($role8)->get('/new-backend/settings/mail/send')->assertStatus(404);
        $this->actingAsStaff($role8)->post('/new-backend/settings/mail', [])->assertStatus(405);
        $this->actingAsStaff($role8)->put('/new-backend/settings/mail/send', [])->assertStatus(405);
        Mail::assertNothingSent();

        // Role 8 sees mail view with POST form
        $this->actingAsStaff($role8)
            ->get('/new-backend/settings/mail')
            ->assertStatus(200)
            ->assertSee('/new-backend/settings/mail/send');

        // Validation errors on invalid/missing fields
        $this->actingAsStaff($role8)
            ->from('/new-backend/settings/mail')
            ->post('/new-backend/settings/mail/send', [
                'tomail' => 'invalid-email',
                'subject' => '',
                'body' => '',
            ])
            ->assertSessionHasErrors(['tomail', 'subject', 'body']);
        Mail::assertNothingSent();

        // Valid send using legacy field name 'tomail'
        $this->actingAsStaff($role8)
            ->post('/new-backend/settings/mail/send', [
                'tomail' => 'vip@duckriders.test',
                'subject' => 'Duckriders Service Update',
                'title' => 'Important Update',
                'body' => 'Private customer message content',
            ])
            ->assertRedirect('/new-backend/settings/mail')
            ->assertSessionHas('red_status');

        Mail::assertSent(DuckMail::class, function (DuckMail $mail) {
            return $mail->hasTo('vip@duckriders.test')
                && $mail->subject2 === 'Duckriders Service Update'
                && $mail->details['title'] === 'Important Update'
                && $mail->details['body'] === 'Private customer message content';
        });

        // Also supports 'email' field and defaults 'title' to 'subject'
        $this->actingAsStaff($role8)
            ->post('/new-backend/settings/mail/send', [
                'email' => 'alt@duckriders.test',
                'subject' => 'Fallback Title Subject',
                'body' => 'Hello from alt payload',
            ])
            ->assertRedirect('/new-backend/settings/mail')
            ->assertSessionHas('red_status');

        Mail::assertSent(DuckMail::class, function (DuckMail $mail) {
            return $mail->hasTo('alt@duckriders.test')
                && $mail->subject2 === 'Fallback Title Subject'
                && $mail->details['title'] === 'Fallback Title Subject';
        });

        $mailLog = AuditLog::where('action', 'mail_sent')->latest('id')->firstOrFail();
        $this->assertSame('Fallback Title Subject', $mailLog->details['subject']);
        $this->assertSame('[REDACTED]', $mailLog->details['email']);
        $this->assertSame('[REDACTED]', $mailLog->details['body']);
        $this->assertArrayNotHasKey('tomail', $mailLog->details);
    }

    public function test_mail_dispatch_works_with_internal_array_driver_without_smtp()
    {
        $role8 = $this->createUser(['user_type' => 8]);

        config(['mail.default' => 'array']);

        $this->actingAsStaff($role8)
            ->post('/new-backend/settings/mail/send', [
                'tomail' => 'internal-driver@duckriders.test',
                'subject' => 'Array Driver Check',
                'title' => 'Array Title',
                'body' => 'Delivered to in-memory array transport',
            ])
            ->assertRedirect('/new-backend/settings/mail')
            ->assertSessionHas('red_status');

        $swiftMailer = Mail::getSwiftMailer();
        $transport = $swiftMailer->getTransport();
        $this->assertTrue(method_exists($transport, 'messages'));
        $messages = $transport->messages();
        $this->assertCount(1, $messages);
        $this->assertSame('Array Driver Check', $messages[0]->getSubject());
        $this->assertArrayHasKey('internal-driver@duckriders.test', $messages[0]->getTo());
    }

    public function test_audit_logs_viewer_role_8_only_filters_pagination_and_safe_escaped_rendering()
    {
        $role4 = $this->createUser(['user_type' => 4]);
        $role8 = $this->createUser(['user_type' => 8]);

        $this->actingAsStaff($role4)->get('/new-backend/audit-logs')->assertStatus(403);

        // Seed 28 logs including an XSS-like target_type and sensitive PII fields
        AuditLog::create([
            'user_id' => $role8->id,
            'user_type' => 8,
            'action' => 'mail_sent',
            'target_type' => '<script>alert(1)</script>',
            'target_id' => '99',
            'details' => [
                'subject' => 'Test Subject',
                'email' => '[REDACTED]',
                'body' => '[REDACTED]',
            ],
            'ip_address' => '127.0.0.1',
            'user_agent' => 'PHPUnit',
        ]);

        for ($i = 1; $i <= 27; $i++) {
            AuditLog::create([
                'user_id' => $role4->id,
                'user_type' => 4,
                'action' => 'article_created',
                'target_type' => 'blog',
                'target_id' => (string) $i,
                'details' => ['title' => 'Article ' . $i],
                'ip_address' => '127.0.0.2',
                'user_agent' => 'PHPUnit',
            ]);
        }

        // Page 1 shows 25 items; XSS payload is escaped
        $res = $this->actingAsStaff($role8)->get('/new-backend/audit-logs');
        $res->assertStatus(200);
        $this->assertSame(25, $res->viewData('logs')->count());

        // Filter by action=mail_sent & user_type=8
        $filtered = $this->actingAsStaff($role8)->get('/new-backend/audit-logs?action=mail_sent&user_type=8');
        $filtered->assertStatus(200);
        $filtered->assertSee('Test Subject');
        $filtered->assertSee('[REDACTED]');
        $filtered->assertDontSee('<script>alert(1)</script>', false);
        $filtered->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);

        // Page 2 preserves pagination
        $page2 = $this->actingAsStaff($role8)->get('/new-backend/audit-logs?page=2');
        $page2->assertStatus(200);
        $this->assertSame(2, $page2->viewData('logs')->currentPage());
    }

    public function test_csrf_protection_rejects_state_changing_m5_requests_without_token()
    {
        $role8 = $this->createUser(['user_type' => 8]);

        $link = link_program::create([
            'program_name' => 'CSRF Link',
            'link' => 'https://cdn.duckriders.test/csrf.zip',
            'level' => 1,
            'status' => 1,
        ]);
        $article = blog::create([
            'title' => 'CSRF Article',
            'description' => 'Desc',
            'content' => 'Content',
            'status' => 1,
            'img' => '',
        ]);
        $this->createdBlogIds[] = $article->id;
        $contact = contact::create([
            'name' => 'CSRF Contact',
            'email' => 'csrf@duckriders.test',
            'phone' => '0810000000',
        ]);

        // Bind a strict VerifyCsrfToken instance that enforces CSRF even under phpunit
        $strictCsrf = new class($this->app, $this->app->make('encrypter')) extends VerifyCsrfToken {
            protected function runningUnitTests()
            {
                return false;
            }
        };
        $this->app->instance(VerifyCsrfToken::class, $strictCsrf);

        // All M5 mutations without CSRF token must return 419
        $this->actingAsStaff($role8)->post('/new-backend/settings/links', [
            'program_name' => 'X',
            'link' => 'https://cdn.duckriders.test/x.zip',
            'level' => 1,
            'status' => 1,
        ])->assertStatus(419);

        $this->actingAsStaff($role8)->put('/new-backend/settings/links/' . $link->id, [
            'program_name' => 'X2',
            'link' => 'https://cdn.duckriders.test/x.zip',
            'level' => 1,
            'status' => 1,
        ])->assertStatus(419);

        $this->actingAsStaff($role8)->delete('/new-backend/settings/links/' . $link->id)->assertStatus(419);

        $this->actingAsStaff($role8)->post('/new-backend/settings/articles', [
            'title' => 'X',
            'description' => 'D',
            'content' => 'C',
            'status' => 1,
        ])->assertStatus(419);

        $this->actingAsStaff($role8)->delete('/new-backend/settings/articles/' . $article->id)->assertStatus(419);

        $this->actingAsStaff($role8)->post('/new-backend/settings/contacts', [
            'name' => 'X',
            'email' => 'x@example.com',
            'phone' => '080',
        ])->assertStatus(419);

        $this->actingAsStaff($role8)->delete('/new-backend/settings/contacts/' . $contact->id)->assertStatus(419);

        $this->actingAsStaff($role8)->post('/new-backend/settings/mail/send', [
            'tomail' => 'x@example.com',
            'subject' => 'X',
            'body' => 'X',
        ])->assertStatus(419);

        // Submitting with valid CSRF token succeeds
        $this->actingAsStaff($role8)->get('/new-backend/settings/links')->assertStatus(200);
        $token = session()->token();
        $this->actingAsStaff($role8)->post('/new-backend/settings/links', [
            '_token' => $token,
            'program_name' => 'With Token',
            'link' => 'https://cdn.duckriders.test/token.zip',
            'level' => 1,
            'status' => 1,
        ])->assertRedirect('/new-backend/settings/links');
    }
}
