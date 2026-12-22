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

/**
 * ทดสอบระบบสองภาษา (ไทย/อังกฤษ) ฝั่งหน้าบ้าน
 * ครอบคลุมค่าภาษาเริ่มต้น, SEO hreflang, การสลับภาษาผ่าน /lang/{locale} และ ?lang=en,
 * การดึงคอลัมน์ *_en พร้อม fallback กลับไทย และตรวจทุก route หลักให้ตอบกลับ 200 ทั้งสองภาษา
 */
class FrontendLocalizationTest extends TestCase
{
    use RefreshDatabase;

    /** สร้างข้อมูลตัวอย่างสินค้า โซลูชัน บทความ และลิงก์โปรแกรมที่มีทั้งฟิลด์ไทยและอังกฤษ (รวมถึงตัวที่ไม่มี _en เพื่อทดสอบ fallback) */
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

    /** สร้างบทความคู่มือรหัส ID 9–14 สำหรับทดสอบหน้า /blog/{id} ทั้งภาษาไทยและอังกฤษ */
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

    /** ทดสอบว่าภาษาเริ่มต้นของหน้าแรกเป็นภาษาไทย พร้อมแท็ก SEO title และ hreflang ครบ (th, en, x-default) */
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

    /** ทดสอบ route สลับภาษา /lang/{locale}: ปฏิเสธภาษาที่ไม่รองรับ (404) และบันทึก session/cookie dr_locale ถูกต้อง */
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

    /** ทดสอบการบังคับเปลี่ยนภาษาผ่าน query string เช่น /about?lang=en พร้อมตั้งคุกกี้ dr_locale */
    public function test_query_string_locale_override_updates_locale_and_renders_english(): void
    {
        $response = $this->get('/about?lang=en');
        $response->assertStatus(200);
        $response->assertSee('<html lang="en">', false);
        $response->assertCookie('dr_locale', 'en');
        $response->assertSee('About Us');
    }

    /** ทดสอบหน้าสินค้าและบทความ: แสดงคอลัมน์ *_en เมื่อเป็นอังกฤษ และ fallback เป็นภาษาไทยหากไม่มีคำแปล */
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

    /** ทดสอบ OrderTrackingService ให้แปลสถานะ ชื่อรายการ และขั้นตอนการติดตามงานเป็นไทย/อังกฤษได้ถูกต้อง */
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

    /** ทดสอบ smoke test ว่าทุก route หลักฝั่งหน้าบ้านโหลดขึ้น HTTP 200 และแท็ก <html lang="..."> ตรงทั้ง TH และ EN */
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
            '/blog/ElectricActuator',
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

    /** ทดสอบการเปลี่ยนเส้นทาง /blog/15 -> /blog/ElectricActuator (301) และข้อมูล SEO / JSON-LD Schema */
    public function test_blog_15_redirects_to_electric_actuator_slug_with_seo_metadata(): void
    {
        $this->seedGuideBlogs();

        $resOld = $this->get('/blog/15');
        $resOld->assertStatus(301);
        $this->assertStringEndsWith('/blog/ElectricActuator', (string) $resOld->headers->get('Location'));

        $resLower = $this->get('/blog/electricactuator');
        $resLower->assertStatus(301);
        $this->assertStringEndsWith('/blog/ElectricActuator', (string) $resLower->headers->get('Location'));

        // ทดสอบทั้งกรณีมีข้อมูล blog 15 ใน DB (และกรณีไม่มีข้อมูลใช้ fallback)
        $b15 = new blog([
            'title' => 'คู่มือเลือก Electric Actuator แบรนด์ TOYO Robotics',
            'title_en' => 'TOYO Robotics Electric Actuator Selection Guide',
            'description' => 'เปรียบเทียบรุ่น GTH vs ETH vs Rod Type vs ETB',
            'description_en' => 'Compare GTH vs ETH vs Rod Type vs ETB',
            'content' => '',
            'img' => '01_toyo_gth8-rbg.png',
            'status' => 1,
        ]);
        $b15->id = 15;
        $b15->created_at = now()->addMinute();
        $b15->updated_at = now()->addMinute();
        $b15->save();

        foreach (['th', 'en'] as $loc) {
            $res = $this->withSession(['locale' => $loc])->get('/blog/ElectricActuator');
            $res->assertStatus(200);
            $res->assertSee('<link rel="canonical" href="https://www.duckriders.co.th/blog/ElectricActuator" />', false);
            $res->assertSee('<meta property="og:url" content="https://www.duckriders.co.th/blog/ElectricActuator" />', false);
            $res->assertSee('<meta name="twitter:card" content="summary_large_image" />', false);
            $res->assertSee('"@type": "BlogPosting"', false);
            $res->assertSee('"@type": "BreadcrumbList"', false);
            $res->assertSee('"@type": "FAQPage"', false);
            $res->assertSee('01_toyo_gth8-rbg.webp', false);

            $listing = $this->withSession(['locale' => $loc])->get('/blogs');
            $listing->assertStatus(200);
            $listing->assertSee('/blog/ElectricActuator', false);
            $listing->assertDontSee('href="/blog/15"', false);

            $products = $this->withSession(['locale' => $loc])->get('/products?type=toyo_robotics');
            $products->assertStatus(200);
            $products->assertSee('/blog/ElectricActuator', false);
        }
    }
}
