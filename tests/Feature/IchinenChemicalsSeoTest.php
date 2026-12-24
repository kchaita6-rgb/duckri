<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * ตรวจสอบ SEO และ AI Search Optimization สำหรับสินค้า ICHINEN Chemicals (ID 60-68)
 * ทั้งภาษาไทยและอังกฤษ: Meta, JSON-LD (ItemPage + Thing/PropertyValue + Breadcrumb + FAQPage + ItemList),
 * quote-only (ไม่มี Product/Offer ที่ขาดราคา และไม่มีราคาปลอม price=0 / 0.00 ฿), cross-links, sitemap.xml และ llms.txt
 */
class IchinenChemicalsSeoTest extends TestCase
{
    use RefreshDatabase;

    protected function seedFixture(): void
    {
        DB::table('product_type')->insert(['id' => 20, 'name' => 'ICHINEN', 'name_en' => 'ICHINEN']);
        DB::table('product_brand')->insert(['id' => 63, 'name' => 'ICHINEN', 'name_en' => 'ICHINEN']);
        DB::table('product_category')->insert([
            ['id' => 107, 'product_type_id' => 20, 'name' => 'สเปรย์ป้องกันสนิม', 'name_en' => 'Rust Preventive'],
            ['id' => 108, 'product_type_id' => 20, 'name' => 'น้ำมันตัดกลึงและหล่อลื่น', 'name_en' => 'Cutting & Lubricant'],
            ['id' => 109, 'product_type_id' => 20, 'name' => 'สเปรย์ล้างทำความสะอาด', 'name_en' => 'Cleaners'],
            ['id' => 110, 'product_type_id' => 20, 'name' => 'น้ำยาตรวจหารอยร้าว NDT', 'name_en' => 'NDT'],
        ]);

        $items = [
            [60, 107, '000107', 'ICHINEN 000107 (JIP107) RUST JET สเปรย์ป้องกันสนิมและไล่ความชื้น 420 ml', 'ICHINEN 000107 (JIP107) RUST JET 420 ml', 'JIP107_Rust_Jet_420ml.png'],
            [61, 108, '000115', 'ICHINEN 000115 (JIP115) STAINLESS CUT F น้ำมันตัดกลึงสูตรไร้คลอรีน 420 ml', 'ICHINEN 000115 (JIP115) STAINLESS CUT F 420 ml', 'JIP115_Stainless_Cut_F_420ml.png'],
            [62, 109, '000117', 'ICHINEN 000117 (JIP117) ELECTRIC PARTS CLEANER 420 ml', 'ICHINEN 000117 (JIP117) Electric Parts Cleaner 420 ml', 'JIP117_Electronic_Parts_Cleaner_420ml.png'],
            [63, 110, '000141', 'ICHINEN 000141 (JIP141) MICRO CHECK CLEANER 420 ml', 'ICHINEN 000141 (JIP141) Micro Check Cleaner 420 ml', 'JIP141_Micro_Check_Cleaner_420ml.png'],
            [64, 110, '000143', 'ICHINEN 000143 (JIP143) MICRO CHECK PENETRATING SOLUTION 420 ml', 'ICHINEN 000143 (JIP143) Micro Check Penetrating 420 ml', 'JIP143_Micro_Check_Penetration_420ml.png'],
            [65, 110, '000145', 'ICHINEN 000145 (JIP145) MICRO CHECK DEVELOPMENT SOLUTION 420 ml', 'ICHINEN 000145 (JIP145) Micro Check Development 420 ml', 'JIP145_Micro_Check_Development_420ml.png'],
            [66, 108, '000186', 'ICHINEN 000186 (JIP186) DRY LUBRICANT PTFE 65 ml', 'ICHINEN 000186 (JIP186) Dry Lubricant PTFE 65 ml', 'JIP186_Dry_Lubricant_65ml.png'],
            [67, 109, '000598', 'ICHINEN 000598 PARTS & BRAKE CLEANER 840 ml', 'ICHINEN 000598 Parts & Brake Cleaner 840 ml', 'JIP598_Parts_Brake_Cleaner_840ml.png'],
            [68, 109, '000600', 'ICHINEN 000600 NX600 SUPER-MAX 840 ml', 'ICHINEN 000600 NX600 SUPER-MAX 840 ml', 'NX600_Super_Max_Cleaner_840ml.png'],
        ];

        foreach ($items as $i => $row) {
            DB::table('product')->insert([
                'id' => $row[0],
                'product_type_id' => 20,
                'product_category_id' => $row[1],
                'product_brand_id' => 63,
                'name' => $row[3],
                'name_en' => $row[4],
                'model_name' => $row[2],
                'original_price' => 0,
                'sale_price' => 0,
                'amount_units' => 10,
                'about' => $row[3],
                'about_en' => $row[4],
                'description' => '<p>' . $row[3] . '</p>',
                'description_en' => '<p>' . $row[4] . '</p>',
                'status' => 1,
            ]);
            DB::table('product_picture')->insert([
                'id' => 283 + $i,
                'product_id' => $row[0],
                'type' => 1,
                'name' => $row[5],
            ]);
        }
    }

    public function test_ichinen_product_pages_60_to_68_have_valid_seo_and_quote_only_schema(): void
    {
        $this->seedFixture();

        $expectedSkus = [
            60 => '000107', 61 => '000115', 62 => '000117',
            63 => '000141', 64 => '000143', 65 => '000145',
            66 => '000186', 67 => '000598', 68 => '000600',
        ];

        foreach ($expectedSkus as $id => $sku) {
            foreach (['th', 'en'] as $lang) {
                $url = '/product/' . $id . ($lang === 'en' ? '?lang=en' : '');
                $res = $this->get($url);
                $res->assertStatus(200);
                $html = $res->getContent();

                $this->assertStringContainsString('link rel="canonical" href="https://www.duckriders.co.th/product/' . $id . '"', $html);
                $this->assertStringContainsString('"@type": "ItemPage"', $html);
                $this->assertStringContainsString('"ICHINEN Chemicals"', $html);
                $this->assertStringContainsString('ICHINEN-' . $sku, $html);
                $this->assertTrue(strpos($html, '"@type":"PropertyValue"') !== false || strpos($html, '"@type": "PropertyValue"') !== false);
                $this->assertStringContainsString('"@type": "FAQPage"', $html);
                $this->assertStringNotContainsString('"@type": "Product"', $html);
                $this->assertStringNotContainsString('"@type": "Offer"', $html);
                $this->assertStringNotContainsString('"price": "0"', $html);
                $this->assertStringNotContainsString('0.00 ฿', $html);
                $this->assertStringNotContainsString('0.00 บาท', $html);
                $this->assertStringContainsString('href="/products?app=chemicals"', $html);

                preg_match_all('/<script type="application\/ld\+json">\s*(.*?)\s*<\/script>/s', $html, $matches);
                $this->assertGreaterThanOrEqual(3, count($matches[1]), "Expected 3+ JSON-LD blocks on {$url}");
                foreach ($matches[1] as $jsonBlock) {
                    $decoded = json_decode($jsonBlock, true);
                    $this->assertIsArray($decoded, "Invalid JSON-LD on {$url}: " . $jsonBlock);
                    $this->assertNotSame('Product', $decoded['@type'] ?? null, "Quote-only ICHINEN page must not emit Product schema on {$url}");
                    $this->assertArrayNotHasKey('offers', $decoded, "Quote-only ICHINEN page must not emit Offer schema on {$url}");
                }
            }
        }

        // Cross-links on Micro Check trio and Brake Cleaner duo
        $p63 = $this->get('/product/63')->getContent();
        $this->assertStringContainsString('href="/product/64"', $p63);
        $this->assertStringContainsString('href="/product/65"', $p63);

        $p67 = $this->get('/product/67')->getContent();
        $this->assertStringContainsString('href="/product/68"', $p67);
    }

    public function test_chemicals_catalog_page_has_itemlist_faq_and_canonical(): void
    {
        $this->seedFixture();

        $res = $this->get('/products?app=chemicals');
        $res->assertStatus(200);
        $html = $res->getContent();

        $this->assertStringContainsString('link rel="canonical" href="https://www.duckriders.co.th/products?app=chemicals"', $html);
        $this->assertStringContainsString('"@type": "ItemList"', $html);
        $this->assertStringContainsString('"@type": "FAQPage"', $html);
        $this->assertStringNotContainsString('"@type": "Product"', $html);
        $this->assertStringNotContainsString('"@type": "Offer"', $html);
        $this->assertStringNotContainsString('ตารางสรุปรุ่นเคมีภัณฑ์ ICHINEN Chemicals', $html);
        $this->assertStringNotContainsString('000258', $html);
        $this->assertStringNotContainsString('000360', $html);
        $this->assertStringNotContainsString('000361', $html);

        preg_match_all('/<script type="application\/ld\+json">\s*(.*?)\s*<\/script>/s', $html, $matches);
        $this->assertGreaterThanOrEqual(1, count($matches[1]));
        foreach ($matches[1] as $jsonBlock) {
            $decoded = json_decode($jsonBlock, true);
            $this->assertIsArray($decoded, 'Invalid JSON-LD on /products?app=chemicals');
        }

        // ?type=ichinen canonicalizes to ?app=chemicals to prevent duplicate indexing
        $alt = $this->get('/products?type=ichinen');
        $alt->assertStatus(200);
        $this->assertStringContainsString('link rel="canonical" href="https://www.duckriders.co.th/products?app=chemicals"', $alt->getContent());
    }

    public function test_sitemap_and_llms_txt_include_all_ichinen_products(): void
    {
        $sitemap = file_get_contents(base_path('public/sitemap.xml'));
        $this->assertStringContainsString('<loc>https://www.duckriders.co.th/products?app=chemicals</loc>', $sitemap);
        foreach (range(60, 68) as $id) {
            $this->assertStringContainsString('<loc>https://www.duckriders.co.th/product/' . $id . '</loc>', $sitemap);
        }

        $llms = file_get_contents(base_path('public/llms.txt'));
        $this->assertStringContainsString('https://www.duckriders.co.th/products?app=chemicals', $llms);
        foreach (range(60, 68) as $id) {
            $this->assertStringContainsString('https://www.duckriders.co.th/product/' . $id, $llms);
        }
    }
}
