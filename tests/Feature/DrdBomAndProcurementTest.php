<?php

namespace Tests\Feature;

use App\Models\product;
use App\Models\purchase_order;
use App\Models\quatation;
use App\Models\relate_order_product;
use App\Models\solution;
use App\Models\users;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * ทดสอบระบบสูตรอะไหล่ (BOM) และการสั่งซื้อเติมสต๊อกอัตโนมัติใน DRD API
 * ครอบคลุมการจองอะไหล่ตอนสร้างโครงการ, ตัดสต๊อกเมื่อเริ่มทำงาน, คืนยอดจองเมื่อยกเลิก,
 * แปลง PO เป็นโครงการ และสร้าง/รับเข้าใบขอซื้ออะไหล่อัตโนมัติเมื่อสต๊อกต่ำกว่าจุดสั่งซื้อ
 */
class DrdBomAndProcurementTest extends TestCase
{
    use RefreshDatabase;

    /** สร้างตาราง drd_* ที่จำเป็นใน SQLite สำหรับทดสอบวงจร BOM และสต๊อก */
    protected function ensureDrdSchemaForTest(): void
    {
        if (!Schema::hasTable('drd_users')) {
            Schema::create('drd_users', function ($table) {
                $table->string('id', 36)->primary();
                $table->string('email', 191)->default('');
                $table->string('fullName', 191);
                $table->string('departmentId', 36)->default('');
                $table->string('departmentName', 191)->default('');
                $table->string('role', 50)->default('STAFF');
                $table->tinyInteger('isActive')->default(1);
                $table->string('position', 150)->default('');
                $table->dateTime('createdAt')->nullable();
                $table->dateTime('updatedAt')->nullable();
            });
        }
        if (!Schema::hasTable('drd_departments')) {
            Schema::create('drd_departments', function ($table) {
                $table->string('id', 36)->primary();
                $table->string('name', 191);
                $table->string('managerEmail', 191)->default('');
                $table->tinyInteger('isActive')->default(1);
            });
        }
        if (!Schema::hasTable('drd_projects')) {
            Schema::create('drd_projects', function ($table) {
                $table->string('id', 36)->primary();
                $table->string('name', 255);
                $table->string('drawingNo', 120)->default('');
                $table->string('customerId', 36)->default('');
                $table->string('customerName', 191);
                $table->string('projectType', 120)->default('');
                $table->string('source', 120)->default('');
                $table->string('sourceType', 32)->nullable();
                $table->unsignedInteger('sourceRefId')->nullable();
                $table->string('bomTargetType', 32)->nullable();
                $table->unsignedInteger('bomTargetId')->nullable();
                $table->tinyInteger('bomAutoDeduct')->default(1);
                $table->string('bomStatus', 32)->default('NONE');
                $table->string('status', 40)->default('PLANNING');
                $table->string('priority', 20)->default('MEDIUM');
                $table->string('health', 20)->default('GREEN');
                $table->string('projectManagerEmail', 191)->default('');
                $table->date('startDate')->nullable();
                $table->date('dueDate');
                $table->date('deliveryDate')->nullable();
                $table->decimal('quantity', 12, 2)->default(0);
                $table->string('unit', 50)->default('ชิ้น');
                $table->decimal('budget', 14, 2)->nullable();
                $table->string('currency', 10)->default('THB');
                $table->decimal('estimatedHours', 10, 2)->default(0);
                $table->integer('progress')->default(0);
                $table->text('description')->nullable();
                $table->string('driveFolderUrl', 500)->default('');
                $table->dateTime('closedAt')->nullable();
                $table->dateTime('createdAt')->nullable();
                $table->dateTime('updatedAt')->nullable();
                $table->tinyInteger('isArchived')->default(0);
                $table->string('projectManagerId', 36)->default('');
                $table->string('projectManagerName', 191)->default('');
            });
        }
        if (!Schema::hasTable('drd_tasks')) {
            Schema::create('drd_tasks', function ($table) {
                $table->string('id', 36)->primary();
                $table->string('projectId', 36);
                $table->string('title', 255);
                $table->string('phase', 120)->default('');
                $table->text('description')->nullable();
                $table->string('status', 40)->default('NOT_STARTED');
                $table->string('priority', 20)->default('MEDIUM');
                $table->string('assigneeEmail', 191)->default('');
                $table->string('reviewerEmail', 191)->default('');
                $table->date('startDate')->nullable();
                $table->date('dueDate');
                $table->dateTime('completedAt')->nullable();
                $table->decimal('estimatedHours', 10, 2)->default(0);
                $table->decimal('actualHours', 10, 2)->default(0);
                $table->integer('progress')->default(0);
                $table->tinyInteger('isBlocked')->default(0);
                $table->text('blockerSummary')->nullable();
                $table->string('dependencyTaskId', 36)->default('');
                $table->decimal('targetQuantity', 12, 2)->default(0);
                $table->decimal('completedQuantity', 12, 2)->default(0);
                $table->string('unit', 50)->default('ชิ้น');
                $table->string('assigneeId', 36)->default('');
                $table->string('assigneeName', 191)->default('');
            });
        }
        if (!Schema::hasTable('drd_stock_items')) {
            Schema::create('drd_stock_items', function ($table) {
                $table->string('id', 36)->primary();
                $table->string('itemCode', 100)->unique();
                $table->string('itemGroup', 32)->default('SPARE_PART');
                $table->unsignedInteger('webProductId')->nullable();
                $table->unsignedInteger('webSolutionId')->nullable();
                $table->string('name', 255);
                $table->string('category', 120)->default('');
                $table->string('brand', 120)->default('');
                $table->string('model', 120)->default('');
                $table->text('specification')->nullable();
                $table->string('unit', 50);
                $table->string('location', 120)->default('');
                $table->string('defaultSupplier', 191)->default('');
                $table->decimal('unitCost', 12, 2)->default(0);
                $table->decimal('quantityOnHand', 12, 2)->default(0);
                $table->decimal('reservedQuantity', 12, 2)->default(0);
                $table->decimal('minimumStock', 12, 2)->default(0);
                $table->decimal('reorderQty', 12, 2)->default(0);
                $table->tinyInteger('isActive')->default(1);
                $table->text('note')->nullable();
                $table->dateTime('createdAt')->nullable();
                $table->dateTime('updatedAt')->nullable();
            });
        }
        if (!Schema::hasTable('drd_stock_transactions')) {
            Schema::create('drd_stock_transactions', function ($table) {
                $table->string('id', 36)->primary();
                $table->string('stockItemId', 36);
                $table->string('transactionType', 40);
                $table->decimal('quantity', 12, 2);
                $table->string('projectId', 36)->default('');
                $table->string('projectName', 255)->default('');
                $table->string('purpose', 255)->default('');
                $table->string('requestedByEmail', 191)->default('');
                $table->string('issuedByEmail', 191)->default('');
                $table->text('note')->nullable();
                $table->dateTime('createdAt')->nullable();
                $table->string('requestedByUserId', 36)->default('');
                $table->string('requestedByName', 191)->default('');
                $table->string('issuedByName', 191)->default('');
            });
        }
        if (!Schema::hasTable('drd_notifications')) {
            Schema::create('drd_notifications', function ($table) {
                $table->string('id', 36)->primary();
                $table->string('recipientEmail', 191);
                $table->string('type', 50);
                $table->string('title', 255);
                $table->text('message')->nullable();
                $table->string('entityType', 50)->default('');
                $table->string('entityId', 36)->default('');
                $table->tinyInteger('isRead')->default(0);
                $table->dateTime('createdAt')->nullable();
                $table->dateTime('readAt')->nullable();
            });
        }
        if (!Schema::hasTable('drd_activity_log')) {
            Schema::create('drd_activity_log', function ($table) {
                $table->string('id', 36)->primary();
                $table->string('actorEmail', 191)->default('');
                $table->string('entityType', 50);
                $table->string('entityId', 36);
                $table->string('action', 50);
                $table->string('summary', 500)->default('');
                $table->longText('beforeJson')->nullable();
                $table->longText('afterJson')->nullable();
                $table->dateTime('createdAt')->nullable();
            });
        }
        if (!Schema::hasTable('drd_issues')) {
            Schema::create('drd_issues', function ($table) {
                $table->string('id', 36)->primary();
                $table->string('projectId', 36);
                $table->string('taskId', 36)->default('');
                $table->string('title', 255);
                $table->string('status', 30)->default('OPEN');
                $table->string('ownerEmail', 191)->default('');
            });
        }
    }

    /** เตรียม schema พร้อมสร้างผู้ใช้แอดมินทั้งฝั่ง Laravel และ drd_users */
    protected function actingAsBackendAdmin(): array
    {
        $this->ensureDrdSchemaForTest();

        $email = 'admin_bom@duckriders.test';
        $admin = users::create([
            'name' => 'BOM Admin',
            'username' => 'bom_admin',
            'email' => $email,
            'password' => Hash::make('SecretPass123!'),
            'prefix' => 'คุณ',
            'firstname' => 'BOM',
            'surname' => 'Admin',
            'phone' => '0812345678',
            'level' => 1,
            'user_type' => 4,
            'status' => 1,
            'email_verify' => 1,
        ]);

        DB::table('drd_users')->insert([
            'id' => '00000000-0000-4000-8000-000000000099',
            'email' => $email,
            'fullName' => 'BOM Admin',
            'departmentName' => 'Engineering',
            'role' => 'ADMIN',
            'isActive' => 1,
            'position' => 'วิศวกรเครื่องกล',
        ]);

        return [
            'backend_user_id' => $admin->id,
            'backend_username' => $admin->username,
            'backend_user_type' => 4,
            'backend_email' => $email,
            'backend_logined' => true,
        ];
    }

    /** Helper ยิง POST JSON เข้า /backend/api ตาม action ที่ระบุ */
    protected function drdApi(array $session, string $action, array $payload = [])
    {
        return $this->withSession($session)->postJson('/backend/api?action=' . urlencode($action), $payload);
    }

    /** ทดสอบวงจร BOM อัตโนมัติ: สร้างโครงการ PLANNING -> จอง, ยกเลิก -> คืนจอง, เปิดเป็น ACTIVE -> ตัดสต๊อกจริง */
    public function test_bom_auto_reserve_on_create_and_auto_deduct_on_active_and_release_on_cancel(): void
    {
        $session = $this->actingAsBackendAdmin();

        $solution = solution::create([
            'name' => 'Auto Assembly Cell X1',
            'price' => 180000,
            'about' => 'Turnkey Machine',
            'status' => 1,
        ]);

        // Create two spare parts in stock
        $motor = $this->drdApi($session, 'createStockItem', [
            'itemCode' => 'SP-MOTOR-400',
            'itemGroup' => 'SPARE_PART',
            'name' => 'Servo Motor 400W',
            'unit' => 'ชิ้น',
            'openingQuantity' => 10,
            'minimumStock' => 3,
            'reorderQty' => 8,
            'defaultSupplier' => 'Mitsubishi Thai',
            'unitCost' => 4500,
        ])->assertStatus(200)->json();

        $sensor = $this->drdApi($session, 'createStockItem', [
            'itemCode' => 'SP-SENS-M12',
            'itemGroup' => 'SPARE_PART',
            'name' => 'Proximity Sensor M12',
            'unit' => 'ชิ้น',
            'openingQuantity' => 20,
            'minimumStock' => 5,
            'reorderQty' => 15,
            'defaultSupplier' => 'Omron Partner',
            'unitCost' => 600,
        ])->assertStatus(200)->json();

        // Define BOM for Auto Assembly Cell X1: 2 motors + 4 sensors per machine
        $this->drdApi($session, 'saveBomItem', [
            'targetType' => 'SOLUTION',
            'targetId' => $solution->id,
            'stockItemId' => $motor['id'],
            'qtyPerUnit' => 2,
            'note' => 'แกน X และ Y',
        ])->assertStatus(200);

        $this->drdApi($session, 'saveBomItem', [
            'targetType' => 'SOLUTION',
            'targetId' => $solution->id,
            'stockItemId' => $sensor['id'],
            'qtyPerUnit' => 4,
        ])->assertStatus(200);

        // 1) Create project in PLANNING status for 2 machines -> auto-reserves 4 motors & 8 sensors
        $proj = $this->drdApi($session, 'createProject', [
            'name' => 'Build 2x Cell X1',
            'customerName' => 'Siam Tech',
            'dueDate' => date('Y-m-d', strtotime('+10 days')),
            'status' => 'PLANNING',
            'quantity' => 2,
            'unit' => 'เครื่อง',
            'bomTarget' => 'SOLUTION:' . $solution->id,
        ])->assertStatus(200)->json();

        $this->assertEquals('RESERVED', $proj['bomStatus']);
        $this->assertEquals(10.0, (float) DB::table('drd_stock_items')->where('id', $motor['id'])->value('quantityOnHand'));
        $this->assertEquals(4.0, (float) DB::table('drd_stock_items')->where('id', $motor['id'])->value('reservedQuantity'));
        $this->assertEquals(8.0, (float) DB::table('drd_stock_items')->where('id', $sensor['id'])->value('reservedQuantity'));

        // 2) Create another project in PLANNING for 1 machine and then CANCEL it -> releases reservation
        $cancelProj = $this->drdApi($session, 'createProject', [
            'name' => 'Cancelled Cell X1',
            'customerName' => 'Test Cancel',
            'dueDate' => date('Y-m-d', strtotime('+10 days')),
            'status' => 'PLANNING',
            'quantity' => 1,
            'bomTarget' => 'SOLUTION:' . $solution->id,
        ])->assertStatus(200)->json();

        $this->assertEquals(6.0, (float) DB::table('drd_stock_items')->where('id', $motor['id'])->value('reservedQuantity'));

        $this->drdApi($session, 'updateProject', [
            'id' => $cancelProj['id'],
            'name' => $cancelProj['name'],
            'customerName' => $cancelProj['customerName'],
            'dueDate' => $cancelProj['dueDate'],
            'status' => 'CANCELLED',
            'quantity' => 1,
        ])->assertStatus(200);

        $this->assertEquals(4.0, (float) DB::table('drd_stock_items')->where('id', $motor['id'])->value('reservedQuantity'));

        // 3) Activate first project (PLANNING -> ACTIVE) -> auto-deducts 4 motors & 8 sensors, releases reservation
        $activated = $this->drdApi($session, 'updateProject', [
            'id' => $proj['id'],
            'name' => $proj['name'],
            'customerName' => $proj['customerName'],
            'dueDate' => $proj['dueDate'],
            'status' => 'ACTIVE',
            'quantity' => 2,
        ])->assertStatus(200)->json();

        $this->assertEquals('ISSUED', $activated['bomStatus']);
        $this->assertEquals(6.0, (float) DB::table('drd_stock_items')->where('id', $motor['id'])->value('quantityOnHand'));
        $this->assertEquals(0.0, (float) DB::table('drd_stock_items')->where('id', $motor['id'])->value('reservedQuantity'));
        $this->assertEquals(12.0, (float) DB::table('drd_stock_items')->where('id', $sensor['id'])->value('quantityOnHand'));
        $this->assertEquals(0.0, (float) DB::table('drd_stock_items')->where('id', $sensor['id'])->value('reservedQuantity'));

        $txCount = DB::table('drd_stock_transactions')
            ->where('projectId', $proj['id'])
            ->where('transactionType', 'ISSUE_PROJECT')
            ->count();
        $this->assertEquals(2, $txCount);
    }

    /** ทดสอบแปลง PO เป็นโครงการ, เบิกทั้งชุดตาม BOM, ออกใบขอซื้ออัตโนมัติเมื่อของใกล้หมด (กันซ้ำ) และรับของเข้าสต๊อก */
    public function test_convert_to_project_and_issue_bom_and_auto_replenishment_receive(): void
    {
        $session = $this->actingAsBackendAdmin();

        $prod = product::create([
            'product_type_id' => 0,
            'product_brand_id' => 0,
            'name' => 'FujiMAC 40RII Kit',
            'model_name' => 'MAC40RII',
            'amount_units' => 5,
            'original_price' => 5000,
            'sale_price' => 4500,
            'status' => 1,
        ]);

        $order = purchase_order::create([
            'user_id' => 0,
            'order_number' => 'PO-00101',
            'first_name' => 'Niran',
            'last_name' => 'Buyer',
            'address1' => '99 Chonburi',
            'phone' => '0890001111',
            'email' => 'niran@buyer.test',
            'sub_total' => 9000,
            'vat' => 630,
            'total_cost' => 9630,
            'status' => 1,
        ]);

        relate_order_product::create([
            'purchase_order_id' => $order->id,
            'product_id' => $prod->id,
            'amount' => 2,
            'price' => 4500,
        ]);

        // Stock item with qty = 5, minimumStock = 3, reorderQty = 10
        $diaphragm = $this->drdApi($session, 'createStockItem', [
            'itemCode' => 'SP-DIA-40',
            'itemGroup' => 'SPARE_PART',
            'name' => 'Diaphragm Kit 40RII',
            'unit' => 'ชุด',
            'openingQuantity' => 5,
            'minimumStock' => 3,
            'reorderQty' => 10,
            'defaultSupplier' => 'FujiMAC Japan',
            'unitCost' => 850,
        ])->assertStatus(200)->json();

        // BOM: 2 diaphragm kits per FujiMAC 40RII Kit
        $this->drdApi($session, 'saveBomItem', [
            'targetType' => 'PRODUCT',
            'targetId' => $prod->id,
            'stockItemId' => $diaphragm['id'],
            'qtyPerUnit' => 2,
        ])->assertStatus(200);

        // Convert PO (2 units -> needs 4 kits) to Project -> reserves 4 kits
        $converted = $this->drdApi($session, 'convertToProject', [
            'sourceType' => 'PURCHASE_ORDER',
            'sourceRefId' => $order->id,
        ])->assertStatus(200)->json();

        $this->assertEquals('RESERVED', $converted['bomStatus']);
        $this->assertEquals(4.0, (float) DB::table('drd_stock_items')->where('id', $diaphragm['id'])->value('reservedQuantity'));

        // Explicit full-kit BOM issue ("ยืนยันเบิกทั้งชุดตาม BOM")
        $issuedRes = $this->drdApi($session, 'issueProjectBom', [
            'projectId' => $converted['id'],
        ])->assertStatus(200)->json();

        $this->assertEquals('ISSUED', $issuedRes['project']['bomStatus']);
        // 5 - 4 = 1 left, which is <= minimumStock (3) -> auto-created Spare Part Requisition!
        $this->assertEquals(1.0, (float) DB::table('drd_stock_items')->where('id', $diaphragm['id'])->value('quantityOnHand'));
        $this->assertEquals(0.0, (float) DB::table('drd_stock_items')->where('id', $diaphragm['id'])->value('reservedQuantity'));

        $autoOrders = DB::table('drd_spare_part_orders')->get();
        $this->assertCount(1, $autoOrders);
        $spo = $autoOrders[0];
        $this->assertEquals('AUTO_LOW_STOCK', $spo->triggerSource);
        $this->assertEquals('REQUESTED', $spo->status);

        $spoItem = DB::table('drd_spare_part_order_items')->where('sparePartOrderId', $spo->id)->first();
        $this->assertEquals(10.0, (float) $spoItem->orderedQty);

        // Calling generateLowStockPurchaseOrders now should NOT duplicate the open order
        $genRes = $this->drdApi($session, 'generateLowStockPurchaseOrders', [])->assertStatus(200)->json();
        $this->assertEquals(0, $genRes['createdCount']);

        // Receive the spare part order -> updates quantityOnHand from 1 to 11 & creates RECEIVE transaction
        $received = $this->drdApi($session, 'receiveSparePartOrder', [
            'id' => $spo->id,
        ])->assertStatus(200)->json();

        $this->assertEquals('RECEIVED', $received['status']);
        $this->assertEquals(11.0, (float) DB::table('drd_stock_items')->where('id', $diaphragm['id'])->value('quantityOnHand'));

        $recvTx = DB::table('drd_stock_transactions')
            ->where('stockItemId', $diaphragm['id'])
            ->where('transactionType', 'RECEIVE')
            ->first();
        $this->assertNotNull($recvTx);
        $this->assertEquals(10.0, (float) $recvTx->quantity);

        // Verify /backend/dashboard renders the new BOM & Procurement UI strings cleanly
        $this->withSession($session)->get('/backend/dashboard')
            ->assertStatus(200)
            ->assertSee('สูตรอะไหล่ (BOM)')
            ->assertSee('ใบขอซื้อ/เติมอะไหล่ (PO)')
            ->assertSee('ยืนยันเบิกทั้งชุดตาม BOM');
    }
}
