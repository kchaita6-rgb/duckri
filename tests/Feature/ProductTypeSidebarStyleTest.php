<?php

namespace Tests\Feature;

use App\Models\product_type;
use App\Models\users;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * ทดสอบการกำหนดสี/gradient ของแถบหมวดหมู่สินค้า (sidebar_style) ในหน้าจัดการประเภทสินค้า
 * รวมถึงการแสดงผลจริงบนหน้า /products และการกรอง CSS อันตราย (XSS sanitization)
 */
class ProductTypeSidebarStyleTest extends TestCase
{
    use RefreshDatabase;

    /** สร้างบัญชีแอดมินพร้อมคืนค่า session ล็อกอินหลังบ้าน */
    protected function createAdminSession(): array
    {
        $admin = users::create([
            'name' => '',
            'username' => 'admin_style_' . uniqid(),
            'email' => 'admin_style_' . uniqid() . '@duckriders.test',
            'password' => Hash::make('SecretPass123!'),
            'prefix' => 'คุณ',
            'firstname' => 'Kitti',
            'surname' => 'Admin',
            'phone' => '0812345678',
            'level' => 1,
            'user_type' => 4,
            'status' => 1,
            'email_verify' => 1,
        ]);

        return [
            'backend_user_id' => $admin->id,
            'backend_username' => $admin->username,
            'backend_user_type' => 4,
            'backend_email' => $admin->email,
            'backend_logined' => true,
        ];
    }

    /** ทดสอบหน้าจัดการประเภทสินค้าว่าแสดงตัวแก้ไขสไตล์ CSS, ตัวปรับ gradient และหน้าต่างพรีวิวแถบด้านข้าง */
    public function test_manage_type_product_renders_style_editor_and_sidebar_preview(): void
    {
        $session = $this->createAdminSession();

        product_type::create([
            'name' => 'Sensor & Vision',
            'sidebar_style' => 'background: #e0f2fe !important; color: #1a1a1a;',
        ]);

        $res = $this->withSession($session)->get('/backend/manage_type_product');

        $res->assertStatus(200)
            ->assertSee('id="drSidebarStyleCode"', false)
            ->assertSee('id="drProductsSidebarPreview"', false)
            ->assertSee('id="drGradBar"', false)
            ->assertSee('id="drSbCanvas"', false)
            ->assertSee('Sensor &amp; Vision', false)
            ->assertSee('background: #e0f2fe !important; color: #1a1a1a;', false);
    }

    /** ทดสอบสร้างและแก้ไขประเภทสินค้าด้วย linear-gradient และสีพื้นทึบ แล้วตรวจว่าสะท้อนผลบนหน้า /products จริง */
    public function test_create_and_edit_product_type_with_gradient_and_solid_styles_reflect_on_products_page(): void
    {
        $session = $this->createAdminSession();

        // 1. Create with wrapped linear-gradient CSS (matches user's example)
        $wrappedGradientCss = "background: linear-gradient\n(90deg, #d8ccff 0%, #d0e4ff 50%, #c4f0fb 100%) !important; color: #1a1a1a;";

        $createRes = $this->withSession($session)->post('/backend/type_update', [
            'name' => 'Pneumatic Valves',
            'sidebar_style' => $wrappedGradientCss,
        ]);

        $createRes->assertRedirect('/backend/manage_type_product');

        $created = product_type::where('name', 'Pneumatic Valves')->first();
        $this->assertNotNull($created);
        $this->assertSame(
            'background: linear-gradient(90deg, #d8ccff 0%, #d0e4ff 50%, #c4f0fb 100%) !important; color: #1a1a1a;',
            $created->sidebar_style
        );

        // Verify /products renders the custom sidebar style
        $frontendRes = $this->get('/products');
        $frontendRes->assertStatus(200)
            ->assertSee('Pneumatic Valves')
            ->assertSee('style="background: linear-gradient(90deg, #d8ccff 0%, #d0e4ff 50%, #c4f0fb 100%) !important; color: #1a1a1a;"', false);

        // 2. Open edit page and verify pre-filled editor + sidebar preview
        $editPage = $this->withSession($session)->get('/backend/edit_type_product/' . $created->id);
        $editPage->assertStatus(200)
            ->assertSee('Pneumatic Valves')
            ->assertSee('id="drProductsSidebarPreview"', false)
            ->assertSee('background: linear-gradient(90deg, #d8ccff 0%, #d0e4ff 50%, #c4f0fb 100%) !important; color: #1a1a1a;', false);

        // 3. Update to solid color and new name
        $updateRes = $this->withSession($session)->post('/backend/type_update_name', [
            'id' => $created->id,
            'name' => 'Pneumatic Pro',
            'sidebar_style' => 'background: #e8611a !important; color: #ffffff;',
        ]);

        $updateRes->assertRedirect('/backend/manage_type_product');

        $created->refresh();
        $this->assertSame('Pneumatic Pro', $created->name);
        $this->assertSame('background: #e8611a !important; color: #ffffff;', $created->sidebar_style);

        $this->get('/products')
            ->assertStatus(200)
            ->assertSee('Pneumatic Pro')
            ->assertSee('style="background: #e8611a !important; color: #ffffff;"', false);
    }

    /** ทดสอบ sanitizeSidebarStyle ตัดโค้ดอันตราย (javascript:/script/event attribute) และยืนยันสไตล์ที่ตั้งให้ FujiMAC ทับค่าเริ่มต้นได้ */
    public function test_custom_style_for_fujimac_overrides_default_and_sanitizer_strips_unsafe_css(): void
    {
        $session = $this->createAdminSession();

        $unsafe = 'background: #d1fae5 !important; background-image: url(javascript:alert(1)); color: #111c15; " onclick="alert(1)<script>';
        $sanitized = product_type::sanitizeSidebarStyle($unsafe);

        $this->assertSame('background: #d1fae5 !important; color: #111c15;', $sanitized);
        $this->assertStringNotContainsString('javascript:', $sanitized);
        $this->assertStringNotContainsString('<script>', $sanitized);

        // Customizing FujiMAC in DB reflects on /products
        product_type::create([
            'name' => 'FujiMAC',
            'sidebar_style' => 'background: linear-gradient(90deg, #005f2e 0%, #0d7a3e 100%) !important; color: #ffffff;',
        ]);

        $this->withSession($session)->get('/products')
            ->assertStatus(200)
            ->assertSee('style="background: linear-gradient(90deg, #005f2e 0%, #0d7a3e 100%) !important; color: #ffffff;"', false);
    }
}
