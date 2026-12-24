<?php

namespace Tests\Feature;

use App\Models\product;
use App\Models\product_brand;
use App\Models\product_category;
use App\Models\product_type;
use App\Models\solution;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * ตรวจสอบความสะอาดของการติดตาม GA4 / GTM ฝั่งหน้าบ้าน:
 * - ไม่มีการสร้างหรือเติม Internal UTM (duckriders_web / duckriders_blog / internal_cta) ลงลิงก์ภายใน
 * - ไม่มีการแนบ utm_* ลง Event payload ของ drdTrackEvent
 * - แยก Event คลิก CTA ภายใน (internal_cta_click), ติดต่อ (contact_click), มินิเกม (game_cta_click)
 * - ยิง generate_lead เฉพาะเมื่อส่งฟอร์มขอใบเสนอราคาหรือโซลูชันสำเร็จจริง โดยไม่มี PII
 */
class FrontendTrackingHygieneTest extends TestCase
{
    use RefreshDatabase;

    protected function seedFixture(): array
    {
        $type = product_type::create(['name' => 'เครื่องเติมอากาศ', 'status' => 1]);
        $category = product_category::create([
            'product_type_id' => $type->id,
            'name' => 'ปั๊มลมไดอะแฟรม',
            'status' => 1,
        ]);
        $brand = product_brand::create(['name' => 'FujiMAC', 'status' => 1]);

        product::create([
            'name' => 'FujiMAC 40RII',
            'about' => 'ปั๊มลมไดอะแฟรม',
            'description' => '<p>รายละเอียด</p>',
            'product_type_id' => $type->id,
            'product_category_id' => $category->id,
            'product_brand_id' => $brand->id,
            'sale_price' => 0,
            'cost_price' => 0,
            'unit_amount' => 5,
            'status' => 1,
        ]);

        $sol = solution::create([
            'name' => 'Automated Inspection Machine',
            'about' => 'ระบบตรวจสอบอัตโนมัติ',
            'description' => '<p>สเปก</p>',
            'price' => 0,
            'status' => 1,
        ]);

        DB::table('blog')->insert([
            [
                'id' => 9,
                'title' => 'FUJIMAC Air Pump Guide',
                'description' => 'Guide',
                'content' => '<p>FujiMAC</p>',
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 15,
                'title' => 'TOYO Electric Actuator Guide',
                'description' => 'Guide',
                'content' => '<p>TOYO</p>',
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        return ['solution' => $sol];
    }

    public function test_frontend_pages_do_not_inject_internal_utms_or_legacy_utm_attributes(): void
    {
        $this->seedFixture();

        $paths = ['/', '/products', '/blog/fujimac_drd', '/blog/ElectricActuator', '/request-quote', '/contact'];

        foreach ($paths as $path) {
            $res = $this->get($path);
            $res->assertStatus(200);

            $html = $res->getContent();
            $this->assertStringNotContainsString('duckriders_web', $html, "Unexpected duckriders_web on {$path}");
            $this->assertStringNotContainsString('duckriders_blog', $html, "Unexpected duckriders_blog on {$path}");
            $this->assertStringNotContainsString("utm_medium: 'internal_cta'", $html, "Unexpected internal_cta UTM on {$path}");
            $this->assertStringNotContainsString('decorateLinks', $html, "Unexpected decorateLinks on {$path}");
            $this->assertStringNotContainsString('applyUtmToLink', $html, "Unexpected applyUtmToLink on {$path}");
            $this->assertStringNotContainsString('data-drd-utm', $html, "Unexpected data-drd-utm on {$path}");
            $this->assertStringNotContainsString('box.innerHTML = html', $html, "Unexpected innerHTML debug panel on {$path}");

            // Confirm clean event handlers & mobile sticky bar tags exist
            $this->assertStringContainsString("window.drdTrackEvent('internal_cta_click'", $html, "Missing internal_cta_click handler on {$path}");
            $this->assertStringContainsString("window.drdTrackEvent('contact_click'", $html, "Missing contact_click handler on {$path}");
            $this->assertStringContainsString("window.drdTrackEvent('game_cta_click'", $html, "Missing game_cta_click handler on {$path}");
            $this->assertStringContainsString('data-drd-track-location="mobile_sticky_bar"', $html, "Missing mobile sticky bar tracking on {$path}");

            // Confirm drdTrackEvent no longer merges utm_* parameters onto event payloads
            $this->assertStringNotContainsString('var utm = window.drdGetUtmParams', $html, "drdTrackEvent must not attach utm_* params on {$path}");
        }
    }

    public function test_blog_ctas_use_clean_internal_cta_and_contact_click_attributes(): void
    {
        $this->seedFixture();

        $res = $this->get('/blog/fujimac_drd');
        $res->assertStatus(200);
        $res->assertSee('data-drd-track="internal_cta"', false);
        $res->assertSee('data-drd-track="contact_click"', false);
        $res->assertSee('data-drd-track-location="blog9_mid_cta"', false);
        $res->assertSee('data-drd-track-location="blog_bottom_cta"', false);
        $res->assertSee('data-drd-track-location="blog9_hero_game"', false);
    }

    public function test_request_quote_success_fires_generate_lead_without_pii(): void
    {
        $this->seedFixture();

        $res = $this->withSession([
            'quote_success' => [
                'ref' => 'QT-00123',
                'name' => 'Secret Customer',
                'email' => 'secret@example.com',
                'count' => 3,
            ],
        ])->get('/request-quote');

        $res->assertStatus(200);
        $html = $res->getContent();

        $this->assertStringContainsString("window.drdTrackEvent('generate_lead'", $html);
        $this->assertStringContainsString("lead_type: 'quote_request'", $html);
        $this->assertStringContainsString('quote_ref: "QT-00123"', $html);
        $this->assertStringContainsString('item_count: 3', $html);

        // Verify the generate_lead script block itself contains zero PII
        $pos = strpos($html, "window.drdTrackEvent('generate_lead'");
        $this->assertNotFalse($pos);
        $snippet = substr($html, $pos, 260);
        $this->assertStringNotContainsString('secret@example.com', $snippet);
        $this->assertStringNotContainsString('Secret Customer', $snippet);
    }

    public function test_solution_request_success_fires_generate_lead_without_pii(): void
    {
        $fixture = $this->seedFixture();
        $solId = $fixture['solution']->id;

        $res = $this->withSession([
            'success' => 'ส่งคำขอใบเสนอราคาเรียบร้อยแล้ว (QT-00456)',
            'solution_quote_success' => [
                'ref' => 'QT-00456',
                'solution_id' => $solId,
            ],
        ])->get('/solution/' . $solId);

        $res->assertStatus(200);
        $html = $res->getContent();

        $this->assertStringContainsString("window.drdTrackEvent('generate_lead'", $html);
        $this->assertStringContainsString("lead_type: 'solution_request'", $html);
        $this->assertStringContainsString('quote_ref: "QT-00456"', $html);
        $this->assertStringContainsString('solution_id: ' . $solId, $html);
    }
}
