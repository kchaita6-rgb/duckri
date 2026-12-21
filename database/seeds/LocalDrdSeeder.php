<?php

/*
|--------------------------------------------------------------------------
| Seeder: ข้อมูลทดสอบระบบหลังบ้านและ DRD สำหรับเครื่อง Local Dev
|--------------------------------------------------------------------------
| ทำหน้าที่:
| 1. สร้าง/อัปเดตบัญชีแอดมินสำหรับทดสอบ (admin@duckriders.local)
| 2. เติมเลขที่อ้างอิง PO-xxxxx / QT-xxxxx และ tracking_number ตัวอย่างในแถวที่ยังว่าง
| 3. เติมแผนกและผู้ใช้งานฝั่ง DRD (drd_users, drd_departments)
| 4. สร้างโปรเจกต์ งาน ปัญหา และสต็อกตัวอย่างฝั่ง DRD เฉพาะเมื่อตารางยังว่าง
|
| คำเตือนสำคัญ: ห้ามรันไฟล์นี้บน Production เด็ดขาด เพราะมีการตั้งรหัสผ่านทดสอบตายตัว
| และสร้างข้อมูลจำลองสำหรับสภาพแวดล้อมพัฒนาเท่านั้น
*/

use App\Models\users;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class LocalDrdSeeder extends Seeder
{
    public function run()
    {
        $now = Carbon::now();
        $today = Carbon::today();

        // 1. Ensure local admin@duckriders.local account exists with DrdTest@2026
        if (Schema::hasTable('users')) {
            $admin = users::where('email', 'admin@duckriders.local')->first();
            if ($admin) {
                $admin->password = Hash::make('DrdTest@2026');
                $admin->user_type = 8;
                $admin->status = 1;
                $admin->email_verify = 1;
                if (empty($admin->username)) {
                    $admin->username = 'drd_admin';
                }
                $admin->save();
            } else {
                users::create([
                    'name' => 'System Administrator',
                    'username' => 'drd_admin',
                    'email' => 'admin@duckriders.local',
                    'password' => Hash::make('DrdTest@2026'),
                    'prefix' => 'คุณ',
                    'firstname' => 'System',
                    'surname' => 'Administrator',
                    'phone' => '021034404',
                    'level' => 1,
                    'user_type' => 8,
                    'status' => 1,
                    'email_verify' => 1,
                ]);
            }
        }

        // 2. Backfill standardized PO / QT reference numbers where empty
        if (Schema::hasTable('purchase_order') && Schema::hasColumn('purchase_order', 'order_number')) {
            $orders = DB::table('purchase_order')->orderBy('id')->get();
            foreach ($orders as $o) {
                $updates = [];
                if (trim((string) ($o->order_number ?? '')) === '') {
                    $updates['order_number'] = 'PO-' . str_pad((string) $o->id, 5, '0', STR_PAD_LEFT);
                }
                if (Schema::hasColumn('purchase_order', 'tracking_number') && (int) $o->status === 3 && trim((string) ($o->tracking_number ?? '')) === '') {
                    $updates['tracking_number'] = 'TH-KEX-' . str_pad((string) (884100 + (int) $o->id), 6, '0', STR_PAD_LEFT);
                }
                if (Schema::hasColumn('purchase_order', 'admin_note') && (int) $o->status >= 2 && trim((string) ($o->admin_note ?? '')) === '') {
                    $updates['admin_note'] = (int) $o->status === 3
                        ? 'จัดส่งสินค้าเรียบร้อย พร้อมคู่มือการใช้งาน'
                        : 'กำลังเตรียมประกอบและตรวจสอบคุณภาพก่อนจัดส่ง';
                }
                if (!empty($updates)) {
                    DB::table('purchase_order')->where('id', $o->id)->update($updates);
                }
            }
        }

        if (Schema::hasTable('quatation') && Schema::hasColumn('quatation', 'quote_number')) {
            $quotes = DB::table('quatation')->orderBy('id')->get();
            foreach ($quotes as $q) {
                $updates = [];
                if (trim((string) ($q->quote_number ?? '')) === '') {
                    $updates['quote_number'] = 'QT-' . str_pad((string) $q->id, 5, '0', STR_PAD_LEFT);
                }
                if (Schema::hasColumn('quatation', 'admin_note') && (int) $q->status === 1 && trim((string) ($q->admin_note ?? '')) === '') {
                    $updates['admin_note'] = 'ส่งใบเสนอราคาทางอีเมลเรียบร้อยแล้ว';
                }
                if (!empty($updates)) {
                    DB::table('quatation')->where('id', $q->id)->update($updates);
                }
            }
        }

        // 3. Ensure DRD users & departments exist
        if (Schema::hasTable('drd_users')) {
            DB::table('drd_users')->updateOrInsert(
                ['email' => 'admin@duckriders.local'],
                [
                    'id' => '00000000-0000-4000-8000-000000000001',
                    'fullName' => 'System Administrator',
                    'departmentName' => 'Administration',
                    'role' => 'ADMIN',
                    'isActive' => 1,
                    'position' => 'ผู้ประสานงานโครงการ',
                ]
            );
        }

        if (Schema::hasTable('drd_departments') && DB::table('drd_departments')->count() === 0) {
            $depts = [
                ['id' => 'dept-0001-eng', 'name' => 'Mechanical & Design', 'isActive' => 1],
                ['id' => 'dept-0002-plc', 'name' => 'Automation & PLC', 'isActive' => 1],
                ['id' => 'dept-0003-asm', 'name' => 'Assembly & Wiring', 'isActive' => 1],
                ['id' => 'dept-0004-str', 'name' => 'Store & Logistics', 'isActive' => 1],
                ['id' => 'dept-0005-adm', 'name' => 'Administration', 'isActive' => 1],
            ];
            foreach ($depts as $d) {
                DB::table('drd_departments')->insert($d);
            }
        }

        // 4. Seed DRD Projects, Tasks, and Issues when empty
        $pm = Schema::hasTable('drd_users')
            ? DB::table('drd_users')->where('role', 'PROJECT_MANAGER')->first()
            : null;
        $staff = Schema::hasTable('drd_users')
            ? DB::table('drd_users')->where('role', 'STAFF')->first()
            : null;
        $store = Schema::hasTable('drd_users')
            ? DB::table('drd_users')->where('role', 'STORE')->first()
            : null;

        $pmId = $pm ? $pm->id : '00000000-0000-4000-8000-000000000001';
        $pmName = $pm ? $pm->fullName : 'สมชาย วิศวกร';
        $pmEmail = $pm ? $pm->email : 'admin@duckriders.local';

        $staffId = $staff ? $staff->id : $pmId;
        $staffName = $staff ? $staff->fullName : 'สมศักดิ์ ช่างเทคนิค';
        $staffEmail = $staff ? $staff->email : $pmEmail;

        $storeId = $store ? $store->id : $pmId;
        $storeName = $store ? $store->fullName : 'สมหญิง คลังสินค้า';
        $storeEmail = $store ? $store->email : $pmEmail;

        $firstOrder = Schema::hasTable('purchase_order') ? DB::table('purchase_order')->orderBy('id')->first() : null;
        $firstQuote = Schema::hasTable('quatation') ? DB::table('quatation')->orderBy('id')->first() : null;

        $prj1Id = '11111111-1111-4111-8111-000000000001';
        $prj2Id = '11111111-1111-4111-8111-000000000002';
        $prj3Id = '11111111-1111-4111-8111-000000000003';

        if (Schema::hasTable('drd_projects') && DB::table('drd_projects')->count() === 0) {
            DB::table('drd_projects')->insert([
                [
                    'id' => $prj1Id,
                    'name' => 'PRJ-2026-019 · ระบบลำเลียงอัตโนมัติ & ตู้ PLC Siemens S7-1500',
                    'drawingNo' => 'DWG-DRD-2026-019',
                    'customerId' => '',
                    'customerName' => 'บจก. ไทยออโต้พาร์ท',
                    'projectType' => 'Automation System',
                    'source' => 'ลูกค้าองค์กร B2B',
                    'sourceType' => $firstOrder ? 'PURCHASE_ORDER' : null,
                    'sourceRefId' => $firstOrder ? (int) $firstOrder->id : null,
                    'status' => 'ACTIVE',
                    'priority' => 'HIGH',
                    'health' => 'AMBER',
                    'projectManagerId' => $pmId,
                    'projectManagerName' => $pmName,
                    'projectManagerEmail' => $pmEmail,
                    'startDate' => $today->copy()->subDays(12)->toDateString(),
                    'dueDate' => $today->copy()->addDays(10)->toDateString(),
                    'deliveryDate' => null,
                    'quantity' => 1,
                    'unit' => 'ระบบ',
                    'budget' => 450000,
                    'currency' => 'THB',
                    'estimatedHours' => 160,
                    'progress' => 65,
                    'description' => 'ออกแบบ ประกอบตู้ PLC S7-1500 และติดตั้งระบบสายพานลำเลียงหน้างาน',
                    'driveFolderUrl' => '',
                    'isArchived' => 0,
                ],
                [
                    'id' => $prj2Id,
                    'name' => 'PRJ-2026-018 · TOYO Pick-and-Place Cell #04',
                    'drawingNo' => 'DWG-DRD-2026-018',
                    'customerId' => '',
                    'customerName' => 'บจก. สยามฟู้ดเทค',
                    'projectType' => 'Linear Actuator Cell',
                    'source' => 'เว็บไซต์ / ขอใบเสนอราคา',
                    'sourceType' => $firstQuote ? 'QUOTATION' : null,
                    'sourceRefId' => $firstQuote ? (int) $firstQuote->id : null,
                    'status' => 'ACTIVE',
                    'priority' => 'MEDIUM',
                    'health' => 'GREEN',
                    'projectManagerId' => $pmId,
                    'projectManagerName' => $pmName,
                    'projectManagerEmail' => $pmEmail,
                    'startDate' => $today->copy()->subDays(8)->toDateString(),
                    'dueDate' => $today->copy()->addDays(16)->toDateString(),
                    'deliveryDate' => null,
                    'quantity' => 2,
                    'unit' => 'ชุด',
                    'budget' => 320000,
                    'currency' => 'THB',
                    'estimatedHours' => 110,
                    'progress' => 75,
                    'description' => 'ประกอบชุดแกน TOYO GTH4-L100 พร้อมโปรแกรม Servo ควบคุมตำแหน่ง',
                    'driveFolderUrl' => '',
                    'isArchived' => 0,
                ],
                [
                    'id' => $prj3Id,
                    'name' => 'PRJ-2026-016 · ตู้ควบคุมปั๊มน้ำอุตสาหกรรม VFD 45kW',
                    'drawingNo' => 'DWG-DRD-2026-016',
                    'customerId' => '',
                    'customerName' => 'บมจ. อีสเทิร์น วอเตอร์',
                    'projectType' => 'Electrical & Control',
                    'source' => 'ลูกค้าเดิม',
                    'sourceType' => null,
                    'sourceRefId' => null,
                    'status' => 'PLANNING',
                    'priority' => 'CRITICAL',
                    'health' => 'RED',
                    'projectManagerId' => $pmId,
                    'projectManagerName' => $pmName,
                    'projectManagerEmail' => $pmEmail,
                    'startDate' => $today->copy()->subDays(15)->toDateString(),
                    'dueDate' => $today->copy()->addDays(4)->toDateString(),
                    'deliveryDate' => null,
                    'quantity' => 3,
                    'unit' => 'ตู้',
                    'budget' => 210000,
                    'currency' => 'THB',
                    'estimatedHours' => 90,
                    'progress' => 45,
                    'description' => 'ตู้ควบคุม Inverter 45kW สำหรับระบบเติมอากาศและบำบัดน้ำเสีย',
                    'driveFolderUrl' => '',
                    'isArchived' => 0,
                ],
            ]);
        }

        $task1Id = '22222222-2222-4222-8222-000000000001';
        $task2Id = '22222222-2222-4222-8222-000000000002';
        $task3Id = '22222222-2222-4222-8222-000000000003';
        $task4Id = '22222222-2222-4222-8222-000000000004';
        $task5Id = '22222222-2222-4222-8222-000000000005';
        $task6Id = '22222222-2222-4222-8222-000000000006';

        if (Schema::hasTable('drd_tasks') && DB::table('drd_tasks')->count() === 0) {
            DB::table('drd_tasks')->insert([
                [
                    'id' => $task1Id,
                    'projectId' => $prj1Id,
                    'title' => 'T-101 · ออกแบบ Mechanical Drawing & Layout',
                    'phase' => 'Mechanical Design',
                    'description' => 'ออกแบบโครงสร้างสายพานและจุดยึดเซนเซอร์',
                    'status' => 'COMPLETED',
                    'priority' => 'HIGH',
                    'assigneeId' => $pmId,
                    'assigneeName' => $pmName,
                    'assigneeEmail' => $pmEmail,
                    'reviewerEmail' => 'admin@duckriders.local',
                    'startDate' => $today->copy()->subDays(12)->toDateString(),
                    'dueDate' => $today->copy()->subDays(5)->toDateString(),
                    'completedAt' => $now->copy()->subDays(5),
                    'estimatedHours' => 24,
                    'actualHours' => 22,
                    'progress' => 100,
                    'isBlocked' => 0,
                    'blockerSummary' => null,
                    'dependencyTaskId' => '',
                    'targetQuantity' => 1,
                    'completedQuantity' => 1,
                    'unit' => 'ชุดแบบ',
                ],
                [
                    'id' => $task2Id,
                    'projectId' => $prj1Id,
                    'title' => 'T-104 · เขียนโปรแกรม PLC Siemens S7-1500 & HMI',
                    'phase' => 'Software / PLC / HMI',
                    'description' => 'พัฒนา Logic ควบคุมสายพานและหน้าจอ Touch Panel',
                    'status' => 'IN_PROGRESS',
                    'priority' => 'HIGH',
                    'assigneeId' => $staffId,
                    'assigneeName' => $staffName,
                    'assigneeEmail' => $staffEmail,
                    'reviewerEmail' => $pmEmail,
                    'startDate' => $today->copy()->subDays(5)->toDateString(),
                    'dueDate' => $today->copy()->addDays(4)->toDateString(),
                    'completedAt' => null,
                    'estimatedHours' => 32,
                    'actualHours' => 24,
                    'progress' => 75,
                    'isBlocked' => 0,
                    'blockerSummary' => null,
                    'dependencyTaskId' => $task1Id,
                    'targetQuantity' => 0,
                    'completedQuantity' => 0,
                    'unit' => 'งาน',
                ],
                [
                    'id' => $task3Id,
                    'projectId' => $prj1Id,
                    'title' => 'T-105 · จัดซื้อ Servo Motor 400W และ Proximity Sensor',
                    'phase' => 'Procurement',
                    'description' => 'รอรับอะไหล่นำเข้าเข้าคลังเพื่อประกอบแกน X',
                    'status' => 'WAITING_MATERIAL',
                    'priority' => 'HIGH',
                    'assigneeId' => $storeId,
                    'assigneeName' => $storeName,
                    'assigneeEmail' => $storeEmail,
                    'reviewerEmail' => $pmEmail,
                    'startDate' => $today->copy()->subDays(4)->toDateString(),
                    'dueDate' => $today->copy()->addDays(2)->toDateString(),
                    'completedAt' => null,
                    'estimatedHours' => 8,
                    'actualHours' => 6,
                    'progress' => 50,
                    'isBlocked' => 0,
                    'blockerSummary' => 'รอซัพพลายเออร์ส่งมอบ Servo Motor 400W ล็อตใหม่',
                    'dependencyTaskId' => $task1Id,
                    'targetQuantity' => 10,
                    'completedQuantity' => 5,
                    'unit' => 'ชิ้น',
                ],
                [
                    'id' => $task4Id,
                    'projectId' => $prj1Id,
                    'title' => 'T-106 · ประกอบชุดขับเคลื่อนแกน X & เดินสายไฟ',
                    'phase' => 'Assembly & Wiring',
                    'description' => 'ประกอบ Linear Guide และ Servo Motor เข้ากับโครงสร้าง',
                    'status' => 'BLOCKED',
                    'priority' => 'CRITICAL',
                    'assigneeId' => $staffId,
                    'assigneeName' => $staffName,
                    'assigneeEmail' => $staffEmail,
                    'reviewerEmail' => $pmEmail,
                    'startDate' => $today->copy()->subDays(1)->toDateString(),
                    'dueDate' => $today->copy()->addDays(6)->toDateString(),
                    'completedAt' => null,
                    'estimatedHours' => 24,
                    'actualHours' => 6,
                    'progress' => 25,
                    'isBlocked' => 1,
                    'blockerSummary' => 'รออะไหล่ Servo Motor 400W (DRD-SM-400) ในคลังไม่พอเบิก',
                    'dependencyTaskId' => $task3Id,
                    'targetQuantity' => 4,
                    'completedQuantity' => 1,
                    'unit' => 'แกน',
                ],
                [
                    'id' => $task5Id,
                    'projectId' => $prj2Id,
                    'title' => 'T-205 · ประกอบ TOYO GTH4-L100 และทดสอบความแม่นยำ',
                    'phase' => 'Internal Testing',
                    'description' => 'ทดสอบ Repeatability ±0.02mm และส่งตรวจรับภายใน',
                    'status' => 'UNDER_REVIEW',
                    'priority' => 'MEDIUM',
                    'assigneeId' => $staffId,
                    'assigneeName' => $staffName,
                    'assigneeEmail' => $staffEmail,
                    'reviewerEmail' => $pmEmail,
                    'startDate' => $today->copy()->subDays(6)->toDateString(),
                    'dueDate' => $today->copy()->addDays(8)->toDateString(),
                    'completedAt' => null,
                    'estimatedHours' => 20,
                    'actualHours' => 18,
                    'progress' => 90,
                    'isBlocked' => 0,
                    'blockerSummary' => null,
                    'dependencyTaskId' => '',
                    'targetQuantity' => 2,
                    'completedQuantity' => 2,
                    'unit' => 'ชุด',
                ],
                [
                    'id' => $task6Id,
                    'projectId' => $prj3Id,
                    'title' => 'T-302 · เดินสายตู้ VFD 45kW & แก้ไข Harmonic Filter',
                    'phase' => 'Assembly & Wiring',
                    'description' => 'ปรับปรุงการเดินสาย Filter ตามผลทดสอบ Load Test',
                    'status' => 'REWORK',
                    'priority' => 'CRITICAL',
                    'assigneeId' => $staffId,
                    'assigneeName' => $staffName,
                    'assigneeEmail' => $staffEmail,
                    'reviewerEmail' => $pmEmail,
                    'startDate' => $today->copy()->subDays(7)->toDateString(),
                    'dueDate' => $today->copy()->addDays(2)->toDateString(),
                    'completedAt' => null,
                    'estimatedHours' => 16,
                    'actualHours' => 18,
                    'progress' => 60,
                    'isBlocked' => 0,
                    'blockerSummary' => 'ค่า Harmonic สูงกว่าเกณฑ์ระหว่างทดสอบ 80% Load',
                    'dependencyTaskId' => '',
                    'targetQuantity' => 3,
                    'completedQuantity' => 1,
                    'unit' => 'ตู้',
                ],
            ]);
        }

        if (Schema::hasTable('drd_issues') && DB::table('drd_issues')->count() === 0) {
            DB::table('drd_issues')->insert([
                [
                    'id' => '33333333-3333-4333-8333-000000000001',
                    'projectId' => $prj1Id,
                    'taskId' => $task4Id,
                    'title' => 'อะไหล่ Servo Motor 400W ขาดสต็อก',
                    'description' => 'เบิกใช้กับ PRJ-2026-019 ไม่เพียงพอ ต้องเร่งรับเข้าคลัง',
                    'issueType' => 'MATERIAL',
                    'severity' => 'CRITICAL',
                    'status' => 'OPEN',
                    'reporterEmail' => $staffEmail,
                    'ownerEmail' => $storeEmail,
                    'reportedAt' => $now->copy()->subHours(6),
                    'responseDueAt' => $today->toDateString(),
                    'resolutionDueAt' => $today->copy()->addDays(2)->toDateString(),
                    'rootCause' => 'รอบจัดซื้ออะไหล่นำเข้าล่าช้ากว่าแผน 3 วัน',
                ],
            ]);
        }

        // 5. Seed DRD Stock Items & Transactions when empty
        $stk1Id = '44444444-4444-4444-8444-000000000001';
        $stk2Id = '44444444-4444-4444-8444-000000000002';
        $stk3Id = '44444444-4444-4444-8444-000000000003';
        $stk4Id = '44444444-4444-4444-8444-000000000004';
        $stk5Id = '44444444-4444-4444-8444-000000000005';

        if (Schema::hasTable('drd_stock_items') && DB::table('drd_stock_items')->count() === 0) {
            $firstProduct = Schema::hasTable('product') ? DB::table('product')->orderBy('id')->first() : null;
            DB::table('drd_stock_items')->insert([
                [
                    'id' => $stk1Id,
                    'itemCode' => 'DRD-SM-400',
                    'itemGroup' => 'SPARE_PART',
                    'webProductId' => null,
                    'webSolutionId' => null,
                    'name' => 'Servo Motor 400W (220V AC, Encoder 20-bit)',
                    'category' => 'Motor / Servo / Drive',
                    'brand' => 'Mitsubishi',
                    'model' => 'HG-KR43',
                    'specification' => '400W 3000rpm 220V',
                    'unit' => 'ชิ้น',
                    'location' => 'Rack A-02-04',
                    'quantityOnHand' => 2,
                    'minimumStock' => 10,
                    'isActive' => 1,
                    'note' => 'อะไหล่สำคัญสำหรับชุดขับเคลื่อนแกน',
                ],
                [
                    'id' => $stk2Id,
                    'itemCode' => 'DRD-PS-M12',
                    'itemGroup' => 'SPARE_PART',
                    'webProductId' => null,
                    'webSolutionId' => null,
                    'name' => 'Proximity Sensor M12 NPN 4mm 24VDC',
                    'category' => 'Sensor & Switch',
                    'brand' => 'Omron',
                    'model' => 'E2E-X4MD1',
                    'specification' => 'M12 Shielded 24VDC',
                    'unit' => 'ชิ้น',
                    'location' => 'Rack B-01-12',
                    'quantityOnHand' => 4,
                    'minimumStock' => 20,
                    'isActive' => 1,
                    'note' => 'สต็อกต่ำกว่าเกณฑ์ขั้นต่ำ',
                ],
                [
                    'id' => $stk3Id,
                    'itemCode' => 'DRD-LG-1000',
                    'itemGroup' => 'SPARE_PART',
                    'webProductId' => null,
                    'webSolutionId' => null,
                    'name' => 'Linear Guide Rail 1000mm (HGR20)',
                    'category' => 'Mechanical / Bearing / Belt',
                    'brand' => 'HIWIN',
                    'model' => 'HGR20R-1000',
                    'specification' => 'Length 1000mm Heavy Load',
                    'unit' => 'เส้น',
                    'location' => 'Rack C-04-01',
                    'quantityOnHand' => 5,
                    'minimumStock' => 8,
                    'isActive' => 1,
                    'note' => 'ใกล้ถึงจุดสั่งซื้อ',
                ],
                [
                    'id' => $stk4Id,
                    'itemCode' => 'DRD-PLC-S71500',
                    'itemGroup' => 'SPARE_PART',
                    'webProductId' => null,
                    'webSolutionId' => null,
                    'name' => 'Siemens PLC S7-1500 CPU 1511-1 PN',
                    'category' => 'PLC / HMI / Controller',
                    'brand' => 'Siemens',
                    'model' => '6ES7511-1AK02-0AB0',
                    'specification' => 'PROFINET IO Controller',
                    'unit' => 'ชุด',
                    'location' => 'Rack A-01-02',
                    'quantityOnHand' => 14,
                    'minimumStock' => 5,
                    'isActive' => 1,
                    'note' => 'พร้อมเบิกใช้งานโครงการ',
                ],
                [
                    'id' => $stk5Id,
                    'itemCode' => 'DRD-FM-40RII',
                    'itemGroup' => 'FINISHED_PRODUCT',
                    'webProductId' => $firstProduct ? (int) $firstProduct->id : null,
                    'webSolutionId' => null,
                    'name' => 'FujiMAC 40RII Air Pump 40 L/min',
                    'category' => 'สินค้าพร้อมขาย (Products)',
                    'brand' => 'FujiMAC',
                    'model' => 'MAC40RII',
                    'specification' => '40 L/min Diaphragm Blower',
                    'unit' => 'เครื่อง',
                    'location' => 'Zone D-01-01',
                    'quantityOnHand' => 18,
                    'minimumStock' => 5,
                    'isActive' => 1,
                    'note' => 'เชื่อมกับสินค้าหน้าเว็บหลัก',
                ],
            ]);
        }

        if (Schema::hasTable('drd_stock_transactions') && DB::table('drd_stock_transactions')->count() === 0) {
            DB::table('drd_stock_transactions')->insert([
                [
                    'id' => '55555555-5555-4555-8555-000000000001',
                    'stockItemId' => $stk1Id,
                    'transactionType' => 'ISSUE_PROJECT',
                    'quantity' => 2,
                    'projectId' => $prj1Id,
                    'projectName' => 'PRJ-2026-019 · ระบบลำเลียงอัตโนมัติ & ตู้ PLC Siemens S7-1500',
                    'purpose' => 'เบิกประกอบแกน X',
                    'requestedByUserId' => $staffId,
                    'requestedByName' => $staffName,
                    'requestedByEmail' => $staffEmail,
                    'issuedByName' => $storeName,
                    'issuedByEmail' => $storeEmail,
                    'note' => 'เบิกตาม BOM โครงการ',
                    'createdAt' => $now->copy()->subHours(5),
                ],
                [
                    'id' => '55555555-5555-4555-8555-000000000002',
                    'stockItemId' => $stk4Id,
                    'transactionType' => 'RECEIVE',
                    'quantity' => 6,
                    'projectId' => '',
                    'projectName' => '',
                    'purpose' => 'รับเข้าสต็อกประจำเดือน',
                    'requestedByUserId' => $storeId,
                    'requestedByName' => $storeName,
                    'requestedByEmail' => $storeEmail,
                    'issuedByName' => 'System Administrator',
                    'issuedByEmail' => 'admin@duckriders.local',
                    'note' => 'PO-00001 รับเข้าคลังเรียบร้อย',
                    'createdAt' => $now->copy()->subDays(1),
                ],
            ]);
        }
    }
}
