<?php

namespace Tests\Feature;

use App\Models\product;
use App\Models\product_brand;
use App\Models\product_category;
use App\Models\product_type;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * ตรวจสอบความถูกต้องของ SEO หน้า Rod Type Actuator (Electric Piston Actuator) /product/51
 * ทั้งภาษาไทยและอังกฤษ: Meta, JSON-LD (Product + additionalProperty + Breadcrumb + FAQPage),
 * ตารางเปรียบเทียบรุ่น Y43–Y65, ภาพ WebP + alt, internal links, blog_15, sitemap.xml และ llms.txt
 */
class RodTypeActuatorSeoTest extends TestCase
{
    use RefreshDatabase;

    protected function seedFixture(): void
    {
        DB::table('product_type')->insert(['id' => 18, 'name' => 'TOYO Robotics']);
        DB::table('product_category')->insert(['id' => 101, 'product_type_id' => 18, 'name' => 'Rod Type Actuator']);
        DB::table('product_brand')->insert(['id' => 61, 'name' => 'TOYO Robotics']);
        DB::table('product')->insert([
            'id' => 51,
            'product_type_id' => 18,
            'product_category_id' => 101,
            'product_brand_id' => 61,
            'name' => 'Rod Type Actuator (Electric Piston Actuator)',
            'name_en' => 'Rod Type Actuator (Electric Piston Actuator)',
            'model_name' => 'Rod Type Actuator',
            'original_price' => 0,
            'sale_price' => 0,
            'amount_units' => 10,
            'about' => 'กระบอกสูบไฟฟ้า TOYO Rod Type Actuator (Electric Piston) รุ่น Y43–Y65 ระยะชัก 50–700 มม. รับโหลดแนวราบสูงสุด 110 กก. แม่นยำ ±0.01 มม.',
            'about_en' => 'TOYO Rod Type Actuator (Electric Piston Cylinder) Y43–Y65 series with 50–700 mm stroke, up to 110 kg horizontal load, and ±0.01 mm repeatability.',
            'description' => '<p>Rod Type Actuator</p>',
            'description_en' => '<p>Rod Type Actuator</p>',
            'status' => 1,
        ]);

        DB::table('blog')->insert([
            'id' => 15,
            'title' => 'TOYO Electric Actuator Guide',
            'description' => 'Guide',
            'content' => '<p>TOYO</p>',
            'status' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_rod_type_product_page_has_complete_seo_in_thai_and_english(): void
    {
        $this->seedFixture();

        // Thai
        $th = $this->get('/product/51');
        $th->assertStatus(200);
        $thHtml = $th->getContent();

        $this->assertStringContainsString('<title>Rod Type Actuator (กระบอกสูบไฟฟ้า) TOYO Y43–Y65 | Duck Riders</title>', $thHtml);
        $this->assertStringContainsString('50–700 มม.', $thHtml);
        $this->assertStringContainsString('110 กก.', $thHtml);
        $this->assertStringContainsString('±0.01', $thHtml);
        $this->assertStringContainsString('link rel="canonical" href="https://www.duckriders.co.th/product/51"', $thHtml);
        $this->assertStringContainsString('hreflang="th"', $thHtml);
        $this->assertStringContainsString('hreflang="en"', $thHtml);
        $this->assertStringContainsString('"@type": "PropertyValue"', $thHtml);
        $this->assertStringContainsString('"alternateName": ["Rod Type Actuator", "Electric Piston Actuator", "Electric Cylinder", "กระบอกสูบไฟฟ้า"', $thHtml);
        $this->assertStringContainsString('"@type": "FAQPage"', $thHtml);
        $this->assertStringContainsString('Y43, Y50, Y62, Y65 ต่างกันอย่างไร', $thHtml);
        $this->assertStringContainsString('Y43 / Y43D / Y43L', $thHtml);
        $this->assertStringContainsString('1,388', $thHtml);
        $this->assertStringContainsString('product_image_51/Y43.webp', $thHtml);
        $this->assertStringContainsString('product_spec_51/Y65L.webp', $thHtml);
        $this->assertStringContainsString('loading="lazy"', $thHtml);
        $this->assertStringContainsString('href="/request-quote?product_id=51"', $thHtml);
        $this->assertStringContainsString('href="/blog/ElectricActuator"', $thHtml);
        $this->assertStringContainsString('data-drd-track="internal_cta"', $thHtml);
        $this->assertStringNotContainsString('Rated Thurst', $thHtml);
        $this->assertStringNotContainsString('Maximum Rotating Speed(mm/s)', $thHtml);
        $this->assertStringNotContainsString('duckriders_web', $thHtml);
        $this->assertStringNotContainsString('product_id=51&utm_source=', $thHtml);

        // Validate every JSON-LD block parses cleanly
        preg_match_all('/<script type="application\/ld\+json">\s*(.*?)\s*<\/script>/s', $thHtml, $matches);
        $this->assertGreaterThanOrEqual(3, count($matches[1]));
        foreach ($matches[1] as $jsonBlock) {
            $decoded = json_decode($jsonBlock, true);
            $this->assertIsArray($decoded, 'Invalid JSON-LD block: ' . $jsonBlock);
        }

        // English
        $en = $this->get('/product/51?lang=en');
        $en->assertStatus(200);
        $enHtml = $en->getContent();
        $this->assertStringContainsString('<title>TOYO Rod Type Actuator (Electric Piston Y43–Y65) | Duck Riders</title>', $enHtml);
        $this->assertStringContainsString('Y43 / Y50 / Y62 / Y65 Sub-Series Comparison', $enHtml);
        $this->assertStringContainsString('What is the difference between Y43, Y50, Y62, Y65 and suffixes D / L?', $enHtml);
    }

    public function test_blog_15_matches_verified_rod_type_specs(): void
    {
        $this->seedFixture();

        $res = $this->get('/blog/ElectricActuator');
        $res->assertStatus(200);
        $html = $res->getContent();

        $this->assertStringContainsString('href="/product/51"', $html);
        $this->assertStringContainsString('Rod Type Actuator (Electric Piston)', $html);
        $this->assertStringContainsString('±0.01 mm', $html);
        $this->assertStringNotContainsString('±0.02 mm', $html);
        $this->assertStringNotContainsString('50–600 มม.', $html);
    }

    public function test_sitemap_and_llms_txt_highlight_rod_type_actuator(): void
    {
        $sitemap = file_get_contents(base_path('public/sitemap.xml'));
        $this->assertStringContainsString('<loc>https://www.duckriders.co.th/product/51</loc><lastmod>2026-12-23</lastmod>', $sitemap);

        $llms = file_get_contents(base_path('public/llms.txt'));
        $this->assertStringContainsString('https://www.duckriders.co.th/product/51', $llms);
        $this->assertStringContainsString('Electric Piston', $llms);
    }
}
