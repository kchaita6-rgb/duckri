<?php

namespace Tests\Feature;

use App\Models\blog;
use App\Models\users;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * ทดสอบระบบสร้าง/แก้ไขบทความแบบ Canvas Studio ฝั่งหลังบ้าน
 * ครอบคลุมการอัปโหลดสื่อ (รูปภาพ/วิดีโอ/กันไฟล์อันตราย), รองรับสองภาษา (ไทย/อังกฤษ),
 * การแปลงบทความเก่า (Legacy Summernote) และการคง HTML เดิมในโหมด HTML
 */
class BackendArticleCanvasTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @var array<int, string>
     */
    protected $createdFiles = [];

    /**
     * @var array<int, int>
     */
    protected $createdBlogIds = [];

    /** ล้างไฟล์สื่อและโฟลเดอร์บทความที่สร้างขึ้นระหว่างรันเทสต์ */
    protected function tearDown(): void
    {
        foreach ($this->createdFiles as $path) {
            if (is_file($path)) {
                @unlink($path);
            }
        }
        foreach ($this->createdBlogIds as $id) {
            $dir = public_path('backend/img/blogs/blog_' . $id);
            if (File::isDirectory($dir)) {
                File::deleteDirectory($dir);
            }
        }
        parent::tearDown();
    }

    /** สร้างบัญชีแอดมินจำลองสำหรับทดสอบฝั่งหลังบ้าน */
    protected function createAdmin(int $userType = 4): users
    {
        return users::create([
            'name' => '',
            'username' => 'canvas_admin_' . uniqid(),
            'email' => 'canvas_admin_' . uniqid() . '@duckriders.test',
            'password' => Hash::make('SecretPass123!'),
            'prefix' => 'คุณ',
            'firstname' => 'Canvas',
            'surname' => 'Editor',
            'phone' => '0812345678',
            'level' => 1,
            'user_type' => $userType,
            'status' => 1,
            'email_verify' => 1,
        ]);
    }

    /** สร้างข้อมูล session ล็อกอินหลังบ้านของแอดมิน */
    protected function backendSession(users $admin): array
    {
        return [
            'backend_user_id' => $admin->id,
            'backend_username' => $admin->username,
            'backend_user_type' => (int) $admin->user_type,
            'backend_email' => $admin->email,
            'backend_logined' => true,
        ];
    }

    /** ทดสอบว่าหน้าเพิ่มบทความแสดง Canvas Studio เครื่องมือแทรกสื่อ และ checkbox รองรับภาษาอังกฤษครบถ้วน */
    public function test_add_article_page_renders_canvas_studio_and_english_checkbox(): void
    {
        $admin = $this->createAdmin(4);

        $res = $this->withSession($this->backendSession($admin))
            ->get('/backend/add_article');

        $res->assertStatus(200)
            ->assertSee('Canvas Studio (Canva / Word)')
            ->assertSee('รองรับภาษาอังกฤษ (Support English)')
            ->assertSee('id="enableEnCheckbox"', false)
            ->assertSee('data-insert-type="text"', false)
            ->assertSee('data-insert-type="image"', false)
            ->assertSee('data-insert-type="video"', false)
            ->assertSee('data-insert-type="table"', false)
            ->assertSee('คัดลอกโครงสร้าง Canvas จากภาษาไทย');
    }

    /** ทดสอบ endpoint อัปโหลดสื่อ: รับรูป PNG/วิดีโอ MP4 ได้ และปฏิเสธไฟล์ปลอมแปลงที่เป็นสคริปต์ PHP (422) */
    public function test_media_upload_endpoint_accepts_images_and_videos_and_rejects_dangerous_files(): void
    {
        $admin = $this->createAdmin(4);
        $session = $this->backendSession($admin);

        // 1. Valid PNG image upload
        $png = UploadedFile::fake()->image('diagram.png', 120, 80);
        $imgRes = $this->withSession($session)->postJson('/backend/article_upload_media', [
            'file' => $png,
            'media_type' => 'image',
        ]);
        $imgRes->assertStatus(200)->assertJson(['ok' => true, 'mediaType' => 'image']);
        $imgUrl = $imgRes->json('url');
        $this->assertStringStartsWith('/backend/media/blogs/images/', $imgUrl);
        $imgPath = public_path(ltrim($imgUrl, '/'));
        $this->createdFiles[] = $imgPath;
        $this->assertFileExists($imgPath);

        // 2. Valid MP4 video upload (minimal ftyp header)
        $mp4Bytes = "\x00\x00\x00\x18ftypmp42\x00\x00\x00\x00mp42isom";
        $mp4 = UploadedFile::fake()->createWithContent('machine_demo.mp4', $mp4Bytes);
        $vidRes = $this->withSession($session)->postJson('/backend/article_upload_media', [
            'file' => $mp4,
            'media_type' => 'video',
        ]);
        $vidRes->assertStatus(200)->assertJson(['ok' => true, 'mediaType' => 'video']);
        $vidUrl = $vidRes->json('url');
        $this->assertStringStartsWith('/backend/media/blogs/videos/', $vidUrl);
        $vidPath = public_path(ltrim($vidUrl, '/'));
        $this->createdFiles[] = $vidPath;
        $this->assertFileExists($vidPath);

        // 3. Reject PHP / spoofed payload
        $badFile = UploadedFile::fake()->createWithContent('evil.php.png', '<?php echo "pwn"; ?>');
        $badRes = $this->withSession($session)->postJson('/backend/article_upload_media', [
            'file' => $badFile,
            'media_type' => 'image',
        ]);
        $badRes->assertStatus(422)->assertJson(['ok' => false]);
    }

    /** ทดสอบบันทึกบทความที่ปิดโหมดภาษาอังกฤษ: ต้องล้างฟิลด์ *_en เป็น null และเก็บ canvas_json ไทยพร้อมภาพปก */
    public function test_store_article_without_english_clears_english_fields_and_saves_canvas_json(): void
    {
        $admin = $this->createAdmin(4);
        $cover = UploadedFile::fake()->image('cover.png', 80, 60);

        $canvasTh = json_encode([
            'version' => 1,
            'width' => 960,
            'height' => 880,
            'objects' => [
                ['id' => 'o1', 'type' => 'text', 'x' => 40, 'y' => 24, 'w' => 700, 'h' => 80, 'z' => 1, 'data' => ['html' => '<h2>หัวข้อทดสอบ</h2>']],
            ],
        ]);
        $htmlTh = '<div class="drd-canvas-render" data-canvas-width="960"><div class="drd-canvas-obj drd-canvas-obj--text"><h2>หัวข้อทดสอบ</h2></div></div>';

        $res = $this->withSession($this->backendSession($admin))
            ->post('/backend/store_article', [
                'title' => 'บทความทดสอบ Canvas ไทย',
                'description' => 'คำอธิบาย SEO ภาษาไทย',
                'content' => $htmlTh,
                'canvas_json' => $canvasTh,
                'enable_en' => '0',
                'title_en' => 'Should Be Cleared',
                'description_en' => 'Should Be Cleared',
                'content_en' => '<p>Should Be Cleared</p>',
                'status' => '1',
                'cover_image' => $cover,
            ]);

        $res->assertRedirect('/backend/list_article');
        $article = blog::where('title', 'บทความทดสอบ Canvas ไทย')->firstOrFail();
        $this->createdBlogIds[] = $article->id;

        $this->assertSame(0, (int) $article->enable_en);
        $this->assertSame($canvasTh, $article->canvas_json);
        $this->assertNull($article->title_en);
        $this->assertNull($article->description_en);
        $this->assertNull($article->content_en);
        $this->assertNull($article->canvas_json_en);
        $this->assertNotEmpty($article->img);
        $this->assertFileExists(public_path('backend/img/blogs/blog_' . $article->id . '/' . $article->img));
    }

    /** ทดสอบบันทึกบทความสองภาษา: validate ฟิลด์อังกฤษเมื่อเปิดใช้งาน และแสดงผลถูกภาษาบนหน้าบ้านตาม locale */
    public function test_store_article_with_english_enabled_validates_and_persists_both_canvases_for_frontend(): void
    {
        $admin = $this->createAdmin(8);
        $session = $this->backendSession($admin);

        // Missing English fields should fail validation
        $failRes = $this->withSession($session)->post('/backend/store_article', [
            'title' => 'บทความสองภาษา',
            'description' => 'คำอธิบายภาษาไทย',
            'content' => '<div class="drd-canvas-render"><p>เนื้อหาไทย</p></div>',
            'enable_en' => '1',
            'status' => '1',
        ]);
        $failRes->assertSessionHasErrors(['title_en', 'description_en', 'content_en']);

        // Valid bilingual submission
        $canvasTh = json_encode(['version' => 1, 'width' => 960, 'height' => 880, 'objects' => [['id' => 't1', 'type' => 'text']]]);
        $canvasEn = json_encode(['version' => 1, 'width' => 960, 'height' => 880, 'objects' => [['id' => 'e1', 'type' => 'text']]]);
        $htmlTh = '<div class="drd-canvas-render" data-canvas-width="960"><div class="drd-canvas-obj"><h2>โซลูชันไทย</h2></div></div>';
        $htmlEn = '<div class="drd-canvas-render" data-canvas-width="960"><div class="drd-canvas-obj"><h2>English Canvas Solution</h2></div></div>';

        $okRes = $this->withSession($session)->post('/backend/store_article', [
            'title' => 'บทความสองภาษา',
            'description' => 'คำอธิบายภาษาไทย',
            'content' => $htmlTh,
            'canvas_json' => $canvasTh,
            'enable_en' => '1',
            'title_en' => 'Bilingual Canvas Article',
            'description_en' => 'English SEO summary',
            'content_en' => $htmlEn,
            'canvas_json_en' => $canvasEn,
            'status' => '1',
        ]);
        $okRes->assertRedirect('/backend/list_article');

        $article = blog::where('title', 'บทความสองภาษา')->firstOrFail();
        $this->createdBlogIds[] = $article->id;
        $this->assertSame(1, (int) $article->enable_en);
        $this->assertSame('Bilingual Canvas Article', $article->title_en);
        $this->assertSame($canvasEn, $article->canvas_json_en);

        // Frontend renders Thai on default locale and English on en locale
        $this->withSession(['locale' => 'th'])
            ->get('/blog/' . $article->id)
            ->assertStatus(200)
            ->assertSee('โซลูชันไทย')
            ->assertSee('drd-canvas-render');

        $this->withSession(['locale' => 'en'])
            ->get('/blog/' . $article->id)
            ->assertStatus(200)
            ->assertSee('Bilingual Canvas Article')
            ->assertSee('English Canvas Solution');
    }

    /** ทดสอบเปิดแก้บทความเก่าแบบ Summernote แล้วอัปเกรดเป็น Canvas สองภาษาพร้อมเปลี่ยนสถานะการเผยแพร่ */
    public function test_edit_article_hydrates_legacy_and_canvas_articles_and_updates_status(): void
    {
        $admin = $this->createAdmin(4);
        $session = $this->backendSession($admin);

        // Legacy article without canvas_json
        $legacy = blog::create([
            'title' => 'Legacy Summernote Article',
            'description' => 'Legacy SEO description',
            'content' => '<p>Old Summernote HTML body</p>',
            'status' => 0,
            'img' => '',
        ]);
        $this->createdBlogIds[] = $legacy->id;

        $editRes = $this->withSession($session)->get('/backend/edit_article/' . $legacy->id);
        $editRes->assertStatus(200)
            ->assertSee('Legacy Summernote Article')
            ->assertSee('Old Summernote HTML body')
            ->assertSee('id="statusRadio0" name="status" value="0" checked', false);

        // Update legacy article with Canvas data + English enabled
        $newCanvasTh = json_encode(['version' => 1, 'width' => 960, 'height' => 900, 'objects' => [['id' => 'x1', 'type' => 'table']]]);
        $newCanvasEn = json_encode(['version' => 1, 'width' => 960, 'height' => 900, 'objects' => [['id' => 'x2', 'type' => 'table']]]);

        $updRes = $this->withSession($session)->post('/backend/update_article', [
            'id' => $legacy->id,
            'title' => 'Upgraded Canvas Article',
            'description' => 'Updated SEO description',
            'content' => '<div class="drd-canvas-render"><p>Upgraded body</p></div>',
            'canvas_json' => $newCanvasTh,
            'enable_en' => '1',
            'title_en' => 'Upgraded Canvas EN',
            'description_en' => 'Updated SEO EN',
            'content_en' => '<div class="drd-canvas-render"><p>Upgraded EN body</p></div>',
            'canvas_json_en' => $newCanvasEn,
            'status' => '1',
        ]);
        $updRes->assertRedirect('/backend/list_article');

        $legacy->refresh();
        $this->assertSame('Upgraded Canvas Article', $legacy->title);
        $this->assertSame(1, (int) $legacy->status);
        $this->assertSame(1, (int) $legacy->enable_en);
        $this->assertSame($newCanvasTh, $legacy->canvas_json);
        $this->assertSame($newCanvasEn, $legacy->canvas_json_en);
    }

    /** ทดสอบแก้บทความ SQL/HTML ในโหมด HTML: ต้องคงโครงสร้าง HTML เดิมไว้และให้ canvas_json เป็น null ไม่ถูกห่อด้วย drd-canvas-* */
    public function test_edit_sql_or_html_article_in_html_mode_preserves_raw_html_and_null_canvas_json(): void
    {
        $admin = $this->createAdmin(4);
        $session = $this->backendSession($admin);

        $rawHtml = '<div class="blog-knowledge-article"><h3>1. Concept Design 3D</h3><p>SQL seeded content</p></div>';
        $sqlArticle = blog::create([
            'title' => 'SQL Seeded Article',
            'description' => 'SQL SEO description',
            'content' => $rawHtml,
            'canvas_json' => null,
            'status' => 1,
            'img' => '',
        ]);
        $this->createdBlogIds[] = $sqlArticle->id;

        $editRes = $this->withSession($session)->get('/backend/edit_article/' . $sqlArticle->id);
        $editRes->assertStatus(200)
            ->assertSee('name="editor_mode" id="editorModeInput" value="html"', false)
            ->assertSee('SQL seeded content');

        $updRes = $this->withSession($session)->post('/backend/update_article', [
            'id' => $sqlArticle->id,
            'editor_mode' => 'html',
            'title' => 'SQL Seeded Article Updated',
            'description' => 'SQL SEO description updated',
            'content' => $rawHtml,
            'canvas_json' => '',
            'status' => '0',
        ]);
        $updRes->assertRedirect('/backend/list_article');

        $sqlArticle->refresh();
        $this->assertSame('SQL Seeded Article Updated', $sqlArticle->title);
        $this->assertSame(0, (int) $sqlArticle->status);
        $this->assertSame($rawHtml, $sqlArticle->content);
        $this->assertNull($sqlArticle->canvas_json);
        $this->assertStringNotContainsString('drd-canvas-text', $sqlArticle->content);
        $this->assertStringNotContainsString('drd-canvas-render', $sqlArticle->content);
    }
}
