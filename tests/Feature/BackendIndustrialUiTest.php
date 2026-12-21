<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\contact;
use App\Models\product;
use App\Models\purchase_order;
use App\Models\quatation;
use App\Models\users;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Tests\TestCase;

/**
 * ทดสอบหน้าตาและเส้นทางหลักของระบบหลังบ้าน Industrial Console (/backend)
 * ครอบคลุมหน้า Login, การกันสิทธิ์, หน้าคู่มือ/Sandbox, Tracking Sync, Global Search,
 * ความทนทานของ Audit Logs (กรณีตารางหาย/schema เก่า) และ badge/การเรียงลำดับใบเสนอราคา
 */
class BackendIndustrialUiTest extends TestCase
{
    use RefreshDatabase;

    /** สร้างบัญชีแอดมินจำลองสำหรับทดสอบ UI หลังบ้าน */
    protected function createAdmin(int $userType = 4): users
    {
        return users::create([
            'name' => '',
            'username' => 'admin_ui_' . uniqid(),
            'email' => 'admin_ui_' . uniqid() . '@duckriders.test',
            'password' => Hash::make('SecretPass123!'),
            'prefix' => 'คุณ',
            'firstname' => 'Thanakorn',
            'surname' => 'Admin',
            'phone' => '0812345678',
            'level' => 1,
            'user_type' => $userType,
            'status' => 1,
            'email_verify' => 1,
        ]);
    }

    /** คืนค่า array สำหรับจำลอง session ล็อกอินหลังบ้าน */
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

    /** ทดสอบว่าหน้า /backend-login แสดง UI แบบ split console และข้อมูลเวอร์ชันถูกต้อง */
    public function test_backend_login_renders_split_industrial_console(): void
    {
        $res = $this->get('/backend-login');
        $res->assertStatus(200)
            ->assertSee('DRD Control &amp; E-Commerce Hub', false)
            ->assertSee('เข้าสู่ระบบผู้ดูแล (/backend)')
            ->assertSee('2026 Duck Riders Development Co., Ltd.')
            ->assertSee('v4.2');
    }

    /** ทดสอบว่า route หลังบ้านใหม่ทั้งหมดต้องผ่านการล็อกอินก่อน (redirect ไป /backend-login) */
    public function test_new_backend_routes_require_master_authentication(): void
    {
        $this->get('/backend/tracking-sync')->assertRedirect('/backend-login');
        $this->get('/backend/audit-logs')->assertRedirect('/backend-login');
        $this->get('/backend/manual')->assertRedirect('/backend-login');
        $this->get('/backend/sandbox-guide')->assertRedirect('/backend-login');
        $this->get('/backend/global-search?q=PO')->assertRedirect('/backend-login');
    }

    /** ทดสอบการเรนเดอร์ครบทุกหน้าในระบบหลังบ้าน (Dashboard, Orders, Products, Members, Manual, Sandbox, Tracking Sync, Global Search) */
    public function test_authenticated_admin_can_render_all_unified_backend_pages(): void
    {
        $admin = $this->createAdmin(4);
        $session = $this->backendSession($admin);

        $product = product::create([
            'product_type_id' => 0,
            'product_brand_id' => 0,
            'name' => 'FujiMAC 40RII',
            'model_name' => 'DRD-FM-40RII',
            'amount_units' => 12,
            'original_price' => 5200,
            'sale_price' => 4850,
            'status' => 1,
        ]);

        $order = purchase_order::create([
            'user_id' => 0,
            'order_number' => 'PO-00001',
            'first_name' => 'Wichai',
            'last_name' => 'Factory',
            'address1' => '88 Rayong',
            'phone' => '0891112222',
            'email' => 'wichai@factory.co.th',
            'sub_total' => 4850,
            'vat' => 339.5,
            'total_cost' => 5189.5,
            'tracking_number' => 'TH-KEX-884120',
            'admin_note' => 'จัดส่งรอบเช้า',
            'status' => 2,
        ]);

        $quote = quatation::create([
            'user_id' => 0,
            'quote_number' => 'QT-00005',
            'name' => 'Suda',
            'email' => 'suda@siamfood.co.th',
            'phone' => '0823334444',
            'company' => 'Siam Food Tech',
            'quote_type' => 'product',
            'detail' => 'ขอใบเสนอราคาปั๊มลม',
            'status' => 0,
        ]);

        contact::create([
            'name' => 'Siam Food Contact',
            'email' => 'contact@siamfood.co.th',
            'phone' => '0819998888',
        ]);

        AuditLog::create([
            'user_id' => $admin->id,
            'user_type' => 4,
            'action' => 'order_status_updated',
            'target_type' => 'purchase_order',
            'target_id' => $order->id,
            'details' => ['status' => 2, 'tracking' => 'TH-KEX-884120'],
            'ip_address' => '127.0.0.1',
            'user_agent' => 'PHPUnit',
        ]);

        // Dashboard DRD SPA shell
        $this->withSession($session)->get('/backend/dashboard')
            ->assertStatus(200)
            ->assertSee('Industrial Console')
            ->assertSee('ERP Sync Online')
            ->assertSee('v4.2')
            ->assertSee('__DRD_SPA_SEARCH__');

        // Orders & Quotations + Tracking Sync
        $this->withSession($session)->get('/backend/list_purchaseorder')
            ->assertStatus(200)
            ->assertSee('PO-00001')
            ->assertSee('ซิงก์สถานะ /purchase_history');

        $this->withSession($session)->get('/backend/list_quotation')
            ->assertStatus(200)
            ->assertSee('QT-00005');

        $this->withSession($session)->get('/backend/tracking-sync?code=PO-00001')
            ->assertStatus(200)
            ->assertSee('PO-00001')
            ->assertSee('TH-KEX-884120')
            ->assertSee('tracking_status_card.blade.php');

        // Products, Machines, Taxonomies, Members
        $this->withSession($session)->get('/backend/listproduct')
            ->assertStatus(200)
            ->assertSee('จัดการสินค้า เครื่องจักร และหมวดหมู่')
            ->assertSee('FujiMAC 40RII');

        $this->withSession($session)->get('/backend/listmachine')
            ->assertStatus(200)
            ->assertSee('เครื่องจักร &amp; โซลูชัน', false);

        $this->withSession($session)->get('/backend/manage_type_product')->assertStatus(200);
        $this->withSession($session)->get('/backend/manage_category_product')->assertStatus(200);
        $this->withSession($session)->get('/backend/manage_brand_product')->assertStatus(200);

        $this->withSession($session)->get('/backend/member')
            ->assertStatus(200)
            ->assertSee('จัดการสมาชิกและลูกค้าองค์กร');

        // System, Contacts, Audit Logs, Staff Profile
        $this->withSession($session)->get('/backend/list_article')
            ->assertStatus(200)
            ->assertSee('ตั้งค่าระบบ เนื้อหา และการสื่อสาร');

        $this->withSession($session)->get('/backend/link_program')->assertStatus(200);
        $this->withSession($session)->get('/backend/mail')->assertStatus(200);

        $this->withSession($session)->get('/backend/contacts')
            ->assertStatus(200)
            ->assertSee('Siam Food Contact');

        $this->withSession($session)->get('/backend/audit-logs')
            ->assertStatus(200)
            ->assertSee('order_status_updated')
            ->assertSee('TH-KEX-884120');

        $this->withSession($session)->get('/backend/staff_profile')
            ->assertStatus(200)
            ->assertSee('โปรไฟล์พนักงาน');

        $this->withSession($session)->get('/backend/game-gifts')
            ->assertStatus(200)
            ->assertSee('แคมเปญเกม FujiMAC')
            ->assertSee('href="/backend/game-gifts"', false);

        $this->get('/new-backend-login')->assertStatus(404);
        $this->withSession($session)->get('/new-backend/dashboard')->assertStatus(404);

        $manualRes = $this->withSession($session)->get('/backend/manual')
            ->assertStatus(200)
            ->assertSee('คู่มือการใช้งานระบบหลังบ้าน')
            ->assertSee('คู่มือการใช้งานระบบ')
            ->assertSee('แสดงครบ 11 หมวด')
            ->assertSee('10 สถานะงาน (Task Status)')
            ->assertSee('สูตรคำนวณ KPI ประสิทธิภาพทีมวิศวกรรม')
            ->assertSee('ตารางสรุปสิทธิ์ผู้ใช้งาน (Role Matrix)')
            ->assertSee('จำลองการใช้งานทีละขั้นตอน (Sandbox Interactive Guide)')
            ->assertSee('ผู้ช่วย Typhoon AI &amp; ระบบ Automation หลังบ้าน', false)
            ->assertSee('manualLightbox');

        $manualImages = [
            '01-backend-login.png',
            '02-dashboard.png',
            '03-projects-kanban.png',
            '04-tasks-gantt.png',
            '05-stock-bom.png',
            '06-tracking-sync.png',
            '07-products-catalog.png',
            '08-members-list.png',
            '09-audit-logs.png',
            '11-sandbox-guide.png',
            '12-typhoon-ai.png',
        ];
        foreach ($manualImages as $img) {
            $manualRes->assertSee('/backend/img/manual/' . $img);
            $this->assertFileExists(base_path('public/backend/img/manual/' . $img));
        }

        // Programmer (user_type = 8) can also access /backend/manual
        $programmer = $this->createAdmin(8);
        $this->withSession($this->backendSession($programmer))->get('/backend/manual')
            ->assertStatus(200)
            ->assertSee('8 (Programmer)');

        // Step-by-step Sandbox guide (both Master Role 4 & Programmer Role 8)
        $this->withSession($session)->get('/backend/sandbox-guide')
            ->assertStatus(200)
            ->assertSee('จำลองการใช้งาน (Sandbox)')
            ->assertSee('ไม่ส่งผลกระทบกับฐานข้อมูลจริง 100%')
            ->assertSee('ทำให้ดูอัตโนมัติ (Auto-Demo)')
            ->assertSee('sbSpotlight')
            ->assertSee('sbSpotlightTip')
            ->assertSee('sbSpotlightToggle')
            ->assertSee('โฟกัสจุดคลิก: เปิด')
            ->assertSee('TRACK 01')
            ->assertSee('TRACK 05');

        $this->withSession($this->backendSession($programmer))->get('/backend/sandbox-guide')
            ->assertStatus(200)
            ->assertSee('รีเซ็ตข้อมูลจำลอง');

        // Tracking Sync Quotation & Guest PII Masking preview + Live Update redirect
        $this->withSession($session)->get('/backend/tracking-sync?code=QT-00005')
            ->assertStatus(200)
            ->assertSee('QT-00005');

        $this->withSession($session)->get('/backend/tracking-sync?code=PO-00001&preview=guest')
            ->assertStatus(200)
            ->assertDontSee('wichai@factory.co.th');

        $this->withSession($session)->post('/backend/purchaseorder_update', [
            'id' => $order->id,
            'order_number' => 'PO-00001',
            'status' => 3,
            'tracking_number' => 'TH-KEX-999000',
            'admin_note' => 'จัดส่งแล้วจาก Tracking Sync',
            'redirect_to' => 'tracking-sync',
        ])->assertRedirect('/backend/tracking-sync?code=PO-00001');

        // Global search endpoint
        $searchRes = $this->withSession($session)->getJson('/backend/global-search?q=FujiMAC');
        $searchRes->assertStatus(200)
            ->assertJsonFragment(['type' => 'สินค้า', 'title' => 'FujiMAC 40RII']);

        $poSearch = $this->withSession($session)->getJson('/backend/global-search?q=PO-00001');
        $poSearch->assertStatus(200)
            ->assertJsonFragment(['type' => 'คำสั่งซื้อ']);
    }

    /** ทดสอบ Audit Logs กับ edge cases: ตัวกรอง, แบ่งหน้า, แถวข้อมูล JSON/วันที่พัง, ตารางหาย และ schema เก่าที่ขาดคอลัมน์ */
    public function test_backend_audit_logs_handles_filters_pagination_missing_table_and_malformed_rows(): void
    {
        $admin = $this->createAdmin(8);
        $session = [
            'backend_user_id' => $admin->id,
            'backend_username' => $admin->username,
            'backend_user_type' => $admin->user_type,
            'backend_email' => $admin->email,
            'backend_logined' => true,
        ];

        for ($i = 1; $i <= 30; $i++) {
            AuditLog::create([
                'user_id' => $admin->id,
                'user_type' => 8,
                'action' => 'bulk_event_' . str_pad((string) $i, 2, '0', STR_PAD_LEFT),
                'target_type' => 'product',
                'target_id' => (string) $i,
                'details' => ['seq' => $i],
                'ip_address' => '127.0.0.1',
            ]);
        }

        // Insert raw row with non-JSON details and invalid created_at
        DB::table('audit_logs')->insert([
            'user_id' => $admin->id,
            'user_type' => 8,
            'action' => 'legacy_raw_event',
            'target_type' => 'product',
            'target_id' => '999',
            'details' => 'not-valid-json',
            'ip_address' => '10.0.0.5',
            'created_at' => 'invalid-date-string',
            'updated_at' => '0000-00-00 00:00:00',
        ]);

        $this->withSession($session)
            ->get('/backend/audit-logs?page=1')
            ->assertStatus(200)
            ->assertSee('legacy_raw_event')
            ->assertSee('not-valid-json');

        $this->withSession($session)
            ->get('/backend/audit-logs?action=bulk_event_15&user_type=8&date_from=bad-date&date_to=bad-date&search=15')
            ->assertStatus(200)
            ->assertSee('bulk_event_15');

        // Missing audit_logs table should recover without 500
        Schema::dropIfExists('audit_logs');
        $this->withSession($session)
            ->get('/backend/audit-logs')
            ->assertStatus(200);
        $this->assertTrue(Schema::hasTable('audit_logs'));

        // Legacy partial schema missing optional columns should not 500
        Schema::dropIfExists('audit_logs');
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->string('action', 100)->nullable();
            $table->timestamp('created_at')->nullable();
        });
        DB::table('audit_logs')->insert([
            'action' => 'minimal_schema_event',
            'created_at' => '2026-12-09 09:00:00',
        ]);

        $this->withSession($session)
            ->get('/backend/audit-logs?search=minimal&user_type=8')
            ->assertStatus(200)
            ->assertSee('minimal_schema_event');
    }

    /** ทดสอบว่าหน้ารายการใบเสนอราคาเรียงรหัส QT จากมากไปน้อยเป็นค่าเริ่มต้น และแสดง badge แจ้งเตือนสีแดงบน subtab ถูกต้อง */
    public function test_list_quotation_sorts_reference_id_descending_by_default_and_subtabs_show_red_badges(): void
    {
        $admin = $this->createAdmin(4);
        $session = $this->backendSession($admin);

        // Initially no orders or quotations -> no subtab badges rendered
        $emptyRes = $this->withSession($session)->get('/backend/list_quotation');
        $emptyRes->assertStatus(200)
            ->assertDontSee('id="drSubtabPoBadge"', false)
            ->assertDontSee('id="drSubtabQtBadge"', false)
            ->assertDontSee('id="drSubtabSyncBadge"', false);

        // Create quotations out of order / increasing IDs
        quatation::create([
            'user_id' => 0,
            'quote_number' => 'QT-00009',
            'name' => 'Alpha Co',
            'email' => 'alpha@test.local',
            'status' => 1,
        ]);
        quatation::create([
            'user_id' => 0,
            'quote_number' => 'QT-00024',
            'name' => 'Beta Co',
            'email' => 'beta@test.local',
            'status' => 0,
        ]);
        quatation::create([
            'user_id' => 0,
            'quote_number' => 'QT-00100',
            'name' => 'Gamma Co',
            'email' => 'gamma@test.local',
            'status' => 0,
        ]);

        // Create 1 new PO (status = 0) and 1 paid PO missing tracking number (status = 1)
        purchase_order::create([
            'user_id' => 0,
            'order_number' => 'PO-00001',
            'first_name' => 'New',
            'last_name' => 'Order',
            'email' => 'new@po.local',
            'total_cost' => 1000,
            'status' => 0,
        ]);
        purchase_order::create([
            'user_id' => 0,
            'order_number' => 'PO-00002',
            'first_name' => 'Paid',
            'last_name' => 'NoTrack',
            'email' => 'paid@po.local',
            'total_cost' => 2000,
            'tracking_number' => '',
            'status' => 1,
        ]);
        // Completed order or order with tracking_number should not count toward sync badge
        purchase_order::create([
            'user_id' => 0,
            'order_number' => 'PO-00003',
            'first_name' => 'Done',
            'last_name' => 'Synced',
            'email' => 'done@po.local',
            'total_cost' => 3000,
            'tracking_number' => 'TH-12345',
            'status' => 2,
        ]);

        $res = $this->withSession($session)->get('/backend/list_quotation');
        $res->assertStatus(200)
            ->assertSeeInOrder(['QT-00100', 'QT-00024', 'QT-00009'])
            ->assertSee('data-order="100"', false)
            ->assertSee('data-order="24"', false)
            ->assertSee('data-order="9"', false)
            ->assertSee('"order": [[0, "desc"]]', false)
            ->assertSee('"type": "num"', false)
            ->assertSee('<span class="dr-subtab-badge" id="drSubtabPoBadge" aria-label="รายการใหม่ 1">1</span>', false)
            ->assertSee('<span class="dr-subtab-badge" id="drSubtabQtBadge" aria-label="รายการใหม่ 2">2</span>', false)
            ->assertSee('<span class="dr-subtab-badge" id="drSubtabSyncBadge" aria-label="รายการรอซิงก์ 1">1</span>', false);

        // Same subtab badges appear on /backend/list_purchaseorder and /backend/tracking-sync
        $this->withSession($session)->get('/backend/list_purchaseorder')
            ->assertStatus(200)
            ->assertSee('id="drSubtabPoBadge"', false)
            ->assertSee('id="drSubtabQtBadge"', false)
            ->assertSee('id="drSubtabSyncBadge"', false);

        $this->withSession($session)->get('/backend/tracking-sync')
            ->assertStatus(200)
            ->assertSee('id="drSubtabPoBadge"', false)
            ->assertSee('id="drSubtabQtBadge"', false)
            ->assertSee('id="drSubtabSyncBadge"', false);
    }
}
