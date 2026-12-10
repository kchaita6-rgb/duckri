<?php

namespace Tests\Feature;

use App\Http\Middleware\VerifyCsrfToken;
use App\Models\blog;
use App\Models\link_program;
use App\Models\product;
use App\Models\product_brand;
use App\Models\product_category;
use App\Models\product_type;
use App\Models\quatation;
use App\Models\solution;
use App\Models\users;
use App\Services\OrderTrackingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class FrontendLocalizationTest extends TestCase
{
    use RefreshDatabase;

    protected function seedCatalogFixture(): array
    {
        $type = product_type::create([
            'name' => 'เครื่องเติมอากาศ',
            'name_en' => 'Air Pumps & Blowers',
            'status' => 1,
        ]);

        $category = product_category::create([
            'product_type_id' => $type->id,
            'name' => 'ปั๊มลมไดอะแฟรม',
            'name_en' => 'Diaphragm Air Pumps',
            'status' => 1,
        ]);

        $brand = product_brand::create([
            'name' => 'FujiMAC',
            'name_en' => 'FujiMAC Japan',
            'status' => 1,
        ]);

        $prodWithEn = product::create([
            'name' => 'ปั๊มลม FujiMAC 40RII',
            'name_en' => 'FujiMAC 40RII Air Pump',
            'about' => 'ปั๊มลมไดอะแฟรมประหยัดไฟจากญี่ปุ่น',
            'about_en' => 'Energy-saving Japanese linear diaphragm blower',
            'description' => '<p>รายละเอียดภาษาไทย</p>',
            'description_en' => '<p>English engineering specification body</p>',
            'product_type_id' => $type->id,
            'product_category_id' => $category->id,
            'product_brand_id' => $brand->id,
            'sale_price' => 4500,
            'cost_price' => 3000,
            'unit_amount' => 10,
            'status' => 1,
        ]);

        $prodThaiFallback = product::create([
            'name' => 'อุปกรณ์เฉพาะภาษาไทย',
            'about' => 'คำอธิบายสำรองภาษาไทย',
            'description' => '<p>รายละเอียดสำรองภาษาไทย</p>',
            'product_type_id' => $type->id,
            'product_category_id' => $category->id,
            'product_brand_id' => $brand->id,
            'sale_price' => 1200,
            'cost_price' => 800,
            'unit_amount' => 5,
            'status' => 1,
        ]);

        $solution = solution::create([
            'name' => 'เครื่องประกอบชิ้นส่วนอัตโนมัติ',
            'name_en' => 'Automated Assembly Machine',
            'about' => 'ออกแบบและผลิตตามแบบโรงงาน',
            'about_en' => 'Custom-built rotary index assembly machine',
            'description' => '<p>สเปกภาษาไทย</p>',
            'description_en' => '<p>English machine specification details</p>',
            'price' => 0,
            'status' => 1,
        ]);

        $blog = blog::create([
            'title' => 'บทความระบบอัตโนมัติภาษาไทย',
            'title_en' => 'Industrial Automation Case Study in English',
            'description' => 'สรุปบทความภาษาไทย',
            'description_en' => 'English summary of the factory automation project',
            'content' => '<p>เนื้อหาบทความภาษาไทย</p>',
            'content_en' => '<p>Full English technical article body</p>',
            'status' => 1,
        ]);

        $link = link_program::create([
            'program_name' => 'คู่มือ PLC ภาษาไทย',
            'program_name_en' => 'PLC Engineering Manual (EN)',
            'link' => 'https://example.com/manual.pdf',
            'level' => 1,
            'status' => 1,
        ]);

        return compact('type', 'category', 'brand', 'prodWithEn', 'prodThaiFallback', 'solution', 'blog', 'link');
    }

    protected function seedGuideBlogs(): void
    {
        foreach ([9, 10, 11, 12, 13, 14] as $guideId) {
            $b = new blog([
                'title' => "บทความคู่มือ #{$guideId}",
                'title_en' => "Engineering Guide #{$guideId}",
                'description' => "รายละเอียดบทความ #{$guideId}",
                'description_en' => "English guide description #{$guideId}",
                'content' => '<p>TH</p>',
                'content_en' => '<p>EN</p>',
                'status' => 1,
            ]);
            $b->id = $guideId;
            $b->save();
        }
    }

    public function test_default_locale_is_thai_with_seo_hreflang_tags(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('<html lang="th">', false);
        $response->assertSee('<title>Duck-Riders - Design and Solution for machine</title>', false);
        $response->assertDontSee('frontend.seo.title');
        $response->assertSee('rel="alternate" hreflang="th"', false);
        $response->assertSee('rel="alternate" hreflang="en"', false);
        $response->assertSee('rel="alternate" hreflang="x-default"', false);
        $response->assertSee('/lang/en', false);
        $response->assertSee('หน้าแรก');
    }

    public function test_lang_switch_route_persists_session_cookie_and_rejects_invalid_locales(): void
    {
        $invalid = $this->get('/lang/fr');
        $invalid->assertStatus(404);

        $switchEn = $this->from('/about')->get('/lang/en');
        $switchEn->assertRedirect('/about');
        $switchEn->assertSessionHas('locale', 'en');
        $switchEn->assertCookie('dr_locale', 'en');

        $homeEn = $this->withSession(['locale' => 'en'])->get('/');
        $homeEn->assertStatus(200);
        $homeEn->assertSee('<html lang="en">', false);
        $homeEn->assertSee('Products');
        $homeEn->assertSee('Solutions');
        $homeEn->assertSee('Sign In');

        $switchTh = $this->from('/about')->get('/lang/th');
        $switchTh->assertRedirect('/about');
        $switchTh->assertSessionHas('locale', 'th');
        $switchTh->assertCookie('dr_locale', 'th');
    }

    public function test_query_string_locale_override_updates_locale_and_renders_english(): void
    {
        $response = $this->get('/about?lang=en');
        $response->assertStatus(200);
        $response->assertSee('<html lang="en">', false);
        $response->assertCookie('dr_locale', 'en');
        $response->assertSee('About Us');
    }

    public function test_catalog_and_blog_resolve_english_columns_and_fallback_to_thai(): void
    {
        $fx = $this->seedCatalogFixture();

        // Thai locale
        $resTh = $this->withSession(['locale' => 'th'])->get('/product/' . $fx['prodWithEn']->id);
        $resTh->assertStatus(200);
        $resTh->assertSee('ปั๊มลม FujiMAC 40RII');
        $resTh->assertSee('รายละเอียดภาษาไทย');

        // English locale with translated EN fields
        $resEn = $this->withSession(['locale' => 'en'])->get('/product/' . $fx['prodWithEn']->id);
        $resEn->assertStatus(200);
        $resEn->assertSee('FujiMAC 40RII Air Pump');
        $resEn->assertSee('English engineering specification body');

        // English locale fallback when *_en is null
        $resFallback = $this->withSession(['locale' => 'en'])->get('/product/' . $fx['prodThaiFallback']->id);
        $resFallback->assertStatus(200);
        $resFallback->assertSee('อุปกรณ์เฉพาะภาษาไทย');
        $resFallback->assertSee('รายละเอียดสำรองภาษาไทย');

        // Blogs list & detail
        $blogsEn = $this->withSession(['locale' => 'en'])->get('/blogs');
        $blogsEn->assertStatus(200);
        $blogsEn->assertSee('Industrial Automation Case Study in English');

        $blogEn = $this->withSession(['locale' => 'en'])->get('/blog/' . $fx['blog']->id);
        $blogEn->assertStatus(200);
        $blogEn->assertSee('Full English technical article body');
    }

    public function test_order_tracking_service_localizes_statuses_for_english_and_thai(): void
    {
        $fx = $this->seedCatalogFixture();

        $quote = quatation::create([
            'name' => 'Somchai',
            'email' => 'client@example.com',
            'phone' => '0812345678',
            'company' => 'ACME Automation',
            'solution_id' => $fx['solution']->id,
            'quote_type' => 'solution',
            'status' => 0,
        ]);

        $quote->quote_number = 'QT-' . str_pad((string) $quote->id, 5, '0', STR_PAD_LEFT);
        $quote->save();

        $service = new OrderTrackingService();

        app()->setLocale('th');
        $thResults = $service->searchByCode($quote->quote_number);
        $this->assertNotEmpty($thResults);
        $this->assertStringContainsString('รอดำเนินการ', $thResults[0]['status_label']);
        $this->assertSame('เครื่องประกอบชิ้นส่วนอัตโนมัติ', $thResults[0]['items'][0]['name']);

        app()->setLocale('en');
        $enResults = $service->searchByCode($quote->quote_number);
        $this->assertNotEmpty($enResults);
        $this->assertSame('Pending / Under Engineering Review', $enResults[0]['status_label']);
        $this->assertSame('Automated Assembly Machine', $enResults[0]['items'][0]['name']);
        $this->assertSame('1. Received', $enResults[0]['steps'][0]['label']);
    }

    public function test_all_primary_frontend_routes_render_200_in_thai_and_english(): void
    {
        $fx = $this->seedCatalogFixture();
        $this->seedGuideBlogs();

        $routes = [
            '/',
            '/home',
            '/about',
            '/service',
            '/contact',
            '/products',
            '/product/' . $fx['prodWithEn']->id,
            '/solutions',
            '/solution/' . $fx['solution']->id,
            '/blogs',
            '/blog/' . $fx['blog']->id,
            '/blog/9',
            '/blog/10',
            '/blog/11',
            '/blog/12',
            '/blog/13',
            '/blog/14',
            '/blog/15',
            '/request-quote',
            '/cart',
            '/terms',
            '/privacy',
            '/purchase_history',
        ];

        foreach (['th', 'en'] as $loc) {
            foreach ($routes as $url) {
                $res = $this->withSession(['locale' => $loc])->get($url);
                $errMsg = $res->exception ? $res->exception->getMessage() . ' @ ' . $res->exception->getFile() . ':' . $res->exception->getLine() : '';
                $this->assertSame(200, $res->getStatusCode(), "Failed route {$url} in locale {$loc}: {$errMsg}");
                $res->assertSee('<html lang="' . $loc . '">', false);
            }
        }
    }

    public function test_new_backend_can_persist_optional_english_fields_on_catalog_items(): void
    {
        $this->withoutMiddleware(VerifyCsrfToken::class);
        $fx = $this->seedCatalogFixture();

        $staff = users::create([
            'name' => '',
            'username' => 'staff_i18n_' . uniqid(),
            'email' => 'staff_i18n_' . uniqid() . '@duckriders.test',
            'password' => Hash::make('SecretPass123!'),
            'prefix' => 'คุณ',
            'firstname' => 'ทดสอบ',
            'surname' => 'ระบบ',
            'phone' => '0812345678',
            'level' => 1,
            'user_type' => 4,
            'status' => 1,
            'email_verify' => 1,
        ]);

        $session = [
            'backend_user_id' => $staff->id,
            'backend_username' => $staff->username,
            'backend_user_type' => (int) $staff->user_type,
            'backend_email' => $staff->email,
            'backend_logined' => true,
        ];

        $resProduct = $this->withSession($session)->put('/new-backend/products/' . $fx['prodWithEn']->id, [
            'name' => 'ปั๊มลม FujiMAC 40RII อัปเดต',
            'name_en' => 'FujiMAC 40RII Updated EN',
            'model_name' => 'MAC-40RII',
            'about' => 'คำอธิบายย่อไทย',
            'about_en' => 'Updated English short summary',
            'description' => '<p>รายละเอียดไทย</p>',
            'description_en' => '<p>Updated English HTML description</p>',
            'product_type_id' => $fx['type']->id,
            'product_category_id' => $fx['category']->id,
            'product_brand_id' => $fx['brand']->id,
            'original_price' => 5200,
            'sale_price' => 4800,
            'amount_units' => 12,
            'status' => 1,
        ]);

        $resProduct->assertRedirect();
        $this->assertDatabaseHas('product', [
            'id' => $fx['prodWithEn']->id,
            'name_en' => 'FujiMAC 40RII Updated EN',
            'about_en' => 'Updated English short summary',
        ]);

        $resTax = $this->withSession($session)->put('/new-backend/types/' . $fx['type']->id, [
            'name' => 'เครื่องเติมอากาศ',
            'name_en' => 'Industrial Air Blowers',
            'status' => 1,
        ]);
        $resTax->assertRedirect();
        $this->assertDatabaseHas('product_type', [
            'id' => $fx['type']->id,
            'name_en' => 'Industrial Air Blowers',
        ]);

        $resBlog = $this->withSession($session)->put('/new-backend/settings/articles/' . $fx['blog']->id, [
            'title' => 'บทความไทยอัปเดต',
            'title_en' => 'Updated English Blog Title',
            'description' => 'สรุปไทยอัปเดต',
            'description_en' => 'Updated English blog summary',
            'content' => '<p>เนื้อหาไทย</p>',
            'content_en' => '<p>Updated English article content</p>',
            'status' => 1,
        ]);
        $resBlog->assertRedirect();
        $this->assertDatabaseHas('blog', [
            'id' => $fx['blog']->id,
            'title_en' => 'Updated English Blog Title',
        ]);
    }
}
