<?php

/*
|--------------------------------------------------------------------------
| Seeder: ข้อมูลตัวอย่างฝ่ายปฏิบัติการ (คิวผลิต สต็อก ตารางเครื่องจักร)
|--------------------------------------------------------------------------
| ใช้เติมข้อมูลสาธิตให้กับตาราง production_queues, inventory_stocks และ machine_schedules
| ทำงานแบบ Idempotent (เช็ก count() === 0 ก่อนเติม และใช้ firstOrCreate)
| ใช้สำหรับเครื่อง Local / Staging / Sandbox ไม่ควรรันทับข้อมูลจริงบน Production
*/

use Illuminate\Database\Seeder;
use Carbon\Carbon;
use App\Models\product;
use App\Models\solution;
use App\Models\ProductionQueue;
use App\Models\InventoryStock;
use App\Models\MachineSchedule;

class OperationalSeeder extends Seeder
{
    /**
     * Seed operational demo data for /new-backend (idempotent).
     *
     * @return void
     */
    public function run()
    {
        if (ProductionQueue::count() === 0) {
            $today = Carbon::today();
            $sampleQueues = [
                [
                    'queue_code' => 'PQ-2026-001',
                    'title' => 'ประกอบชุดเครื่องเติมอากาศ FujiMAC 40R2',
                    'customer_name' => 'บจก. สยามฟาร์ม อะควา',
                    'qty' => 12,
                    'completed_qty' => 9,
                    'status' => 'in_progress',
                    'priority' => 'urgent',
                    'machine_name' => 'Line A - CNC Assembly',
                    'assigned_to' => 'ช่างสมชาย',
                    'start_date' => $today->copy()->subDays(2)->toDateString(),
                    'due_date' => $today->copy()->addDays(1)->toDateString(),
                    'notes' => 'เร่งด่วนสำหรับลูกค้าโครงการฟาร์มกุ้ง',
                ],
                [
                    'queue_code' => 'PQ-2026-002',
                    'title' => 'ผลิตชุดท่อกระจายลม Fine Bubble Diffuser',
                    'customer_name' => 'คุณวิชัย เกษตรรุ่งเรือง',
                    'qty' => 40,
                    'completed_qty' => 40,
                    'status' => 'qc',
                    'priority' => 'high',
                    'machine_name' => 'Line B - Extrusion & Weld',
                    'assigned_to' => 'ช่างนพดล',
                    'start_date' => $today->copy()->subDays(3)->toDateString(),
                    'due_date' => $today->copy()->toDateString(),
                    'notes' => 'รอทดสอบแรงดันรั่วซึมก่อนจัดส่ง',
                ],
                [
                    'queue_code' => 'PQ-2026-003',
                    'title' => 'ประกอบตู้ควบคุมระบบเติมอากาศอัตโนมัติ',
                    'customer_name' => 'เทศบาลตำบลบางปู',
                    'qty' => 5,
                    'completed_qty' => 0,
                    'status' => 'queued',
                    'priority' => 'normal',
                    'machine_name' => 'Line C - Electrical Panel',
                    'assigned_to' => 'ช่างเอกพล',
                    'start_date' => $today->copy()->addDays(1)->toDateString(),
                    'due_date' => $today->copy()->addDays(4)->toDateString(),
                    'notes' => 'รอเบิกอุปกรณ์ PLC จากคลัง',
                ],
                [
                    'queue_code' => 'PQ-2026-004',
                    'title' => 'ซ่อมบำรุงและเปลี่ยนไดอะแฟรม Air Pump',
                    'customer_name' => 'โรงงานอาหารทะเลมหาชัย',
                    'qty' => 8,
                    'completed_qty' => 8,
                    'status' => 'completed',
                    'priority' => 'normal',
                    'machine_name' => 'Service Bay 1',
                    'assigned_to' => 'ช่างกิตติ',
                    'start_date' => $today->copy()->subDays(5)->toDateString(),
                    'due_date' => $today->copy()->subDays(1)->toDateString(),
                    'notes' => 'ส่งมอบเรียบร้อย',
                ],
            ];

            foreach ($sampleQueues as $q) {
                ProductionQueue::firstOrCreate(
                    ['queue_code' => $q['queue_code']],
                    $q
                );
            }
        }

        if (InventoryStock::count() === 0) {
            $products = product::select('id', 'name', 'model_name', 'amount_units')->take(8)->get();
            $locations = ['คลังหลัก A1', 'คลังอะไหล่ B2', 'โซนเครื่องจักร C1', 'คลังพร้อมส่ง D1'];

            foreach ($products as $idx => $p) {
                $qty = is_numeric($p->amount_units) && (int) $p->amount_units > 0
                    ? (int) $p->amount_units
                    : (($idx % 3 === 0) ? 4 : 25 + ($idx * 5));
                $sku = 'DR-' . str_pad((string) $p->id, 4, '0', STR_PAD_LEFT);

                InventoryStock::firstOrCreate(
                    ['sku' => $sku],
                    [
                        'product_id' => $p->id,
                        'item_name' => $p->name ?: ('สินค้า #' . $p->id),
                        'category_name' => $p->model_name ?: 'อุปกรณ์เติมอากาศ',
                        'current_qty' => $qty,
                        'min_qty' => 10,
                        'unit' => 'ชิ้น',
                        'location' => $locations[$idx % count($locations)],
                        'last_restocked_at' => Carbon::now()->subDays($idx + 1),
                    ]
                );
            }

            if ($products->count() === 0) {
                InventoryStock::firstOrCreate(
                    ['sku' => 'DR-0001'],
                    [
                        'item_name' => 'FujiMAC 40R2 Air Pump',
                        'category_name' => 'Air Pump',
                        'current_qty' => 6,
                        'min_qty' => 10,
                        'unit' => 'เครื่อง',
                        'location' => 'คลังหลัก A1',
                        'last_restocked_at' => Carbon::now()->subDays(2),
                    ]
                );
            }
        }

        if (MachineSchedule::count() === 0) {
            $solutions = solution::select('id', 'name')->take(5)->get();
            $now = Carbon::now();
            $defaults = [
                ['code' => 'MC-01', 'name' => isset($solutions[0]) ? $solutions[0]->name : 'CNC Lathe & Milling #1', 'task' => 'กลึงหน้าแปลนสแตนเลส Batch #12', 'type' => 'production', 'status' => 'running', 'op' => 'สมชาย', 'util' => 92, 'offsetH' => -2, 'durH' => 6],
                ['code' => 'MC-02', 'name' => isset($solutions[1]) ? $solutions[1]->name : 'Auto Welding Robot #2', 'task' => 'เชื่อมโครงฐานเครื่องเติมอากาศ', 'type' => 'production', 'status' => 'scheduled', 'op' => 'นพดล', 'util' => 78, 'offsetH' => 4, 'durH' => 5],
                ['code' => 'MC-03', 'name' => isset($solutions[2]) ? $solutions[2]->name : 'Pressure Test Rig #1', 'task' => 'ทดสอบแรงดันและอัตราไหลลม', 'type' => 'calibration', 'status' => 'running', 'op' => 'กิตติ', 'util' => 85, 'offsetH' => 0, 'durH' => 4],
                ['code' => 'MC-04', 'name' => isset($solutions[3]) ? $solutions[3]->name : 'Injection Molding #3', 'task' => 'ตรวจเช็คระบบไฮดรอลิกประจำเดือน', 'type' => 'maintenance', 'status' => 'maintenance', 'op' => 'ทีมช่าง PM', 'util' => 0, 'offsetH' => 24, 'durH' => 4],
            ];

            foreach ($defaults as $idx => $d) {
                MachineSchedule::firstOrCreate(
                    ['machine_code' => $d['code']],
                    [
                        'solution_id' => isset($solutions[$idx]) ? $solutions[$idx]->id : null,
                        'machine_name' => $d['name'],
                        'task_title' => $d['task'],
                        'task_type' => $d['type'],
                        'status' => $d['status'],
                        'operator_name' => $d['op'],
                        'scheduled_start' => $now->copy()->addHours($d['offsetH']),
                        'scheduled_end' => $now->copy()->addHours($d['offsetH'] + $d['durH']),
                        'utilization_pct' => $d['util'],
                    ]
                );
            }
        }
    }
}
