<?php

namespace Tests\Feature;

use App\Services\Drd\ExcelScheduleImporter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * ทดสอบโมดูล Schedule Plan, Auto Running Codes (P/M/T/Serial/DO/SR),
 * สิทธิ์การเห็นมูลค่างาน (รวม TEAM_LEADER & STORE), Customer Alias Merge,
 * Rollup มูลค่างานจริง, SVG Code 128 Barcode และ Excel Importer (Dry-run + Idempotency)
 */
class DrdSchedulePlanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        require_once app_path('Services/Drd/db.php');
        require_once app_path('Services/Drd/schedule_ops.php');
        $this->ensureBaseDrdTables();
        ensureSchedulePlanSchema(DB::connection()->getPdo());
    }

    protected function ensureBaseDrdTables(): void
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
        if (!Schema::hasTable('drd_customers')) {
            Schema::create('drd_customers', function ($table) {
                $table->string('id', 36)->primary();
                $table->string('name', 191);
                $table->string('contactName', 191)->default('');
                $table->string('phone', 50)->default('');
                $table->string('email', 191)->default('');
                $table->tinyInteger('isActive')->default(1);
                $table->dateTime('createdAt')->nullable();
                $table->dateTime('updatedAt')->nullable();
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
    }

    public function test_budget_visibility_allows_team_leader_and_store_but_hides_staff(): void
    {
        $this->assertTrue(canViewProjectBudget('ADMIN'));
        $this->assertTrue(canViewProjectBudget('PROGRAMMER'));
        $this->assertTrue(canViewProjectBudget('PROJECT_MANAGER'));
        $this->assertTrue(canViewProjectBudget('TEAM_LEADER'));
        $this->assertTrue(canViewProjectBudget('STORE'));
        $this->assertFalse(canViewProjectBudget('STAFF'));
    }

    public function test_running_codes_reset_monthly_and_respect_high_water_mark(): void
    {
        $pdo = DB::connection()->getPdo();

        $this->assertSame('P2612001', generateDrdSequenceCode($pdo, 'PROJECT', '2026-12-05'));
        $this->assertSame('P2612002', generateDrdSequenceCode($pdo, 'PROJECT', '2026-12-20'));
        // เดือนใหม่รีเซ็ตเป็น 001
        $this->assertSame('P2701001', generateDrdSequenceCode($pdo, 'PROJECT', '2027-01-02'));
        // แยกตามหมวด M / T
        $this->assertSame('M2612001', generateDrdSequenceCode($pdo, 'MACHINE_PART', '2026-12-10'));
        $this->assertSame('T2612001', generateDrdSequenceCode($pdo, 'TRADING', '2026-12-10'));
        // ดัน high-water mark แบบนำเข้า Excel
        syncDrdSequenceHighWaterMark($pdo, 'JOB_P_2612', 15);
        $this->assertSame('P2612016', generateDrdSequenceCode($pdo, 'PROJECT', '2026-12-25'));
        // DO / SR / Serial
        $this->assertSame('202612-001', generateDrdSequenceCode($pdo, 'DO', '2026-12-17'));
        $this->assertSame('SR-202612-001', generateDrdSequenceCode($pdo, 'SR', '2026-12-17'));
        $this->assertSame('0012612', generateDrdSequenceCode($pdo, 'SERIAL', '2026-12-17'));
    }

    public function test_customer_alias_normalization_and_timing_status(): void
    {
        $this->assertSame('SANKO/THACOM', normalizeCustomerMeta('SANKO / THACOM')['name']);
        $this->assertSame('DOCKWEILER', normalizeCustomerMeta('DOCKWIELER')['name']);
        $this->assertSame('N2M INNOVATION', normalizeCustomerMeta('N2M')['name']);
        $this->assertSame('THAI SENG', normalizeCustomerMeta('THAISANG')['name']);

        $this->assertSame('IN_ADVANCE', computeScheduleTimingStatus(['status' => 'DELIVERED', 'dueDate' => '2026-12-20', 'actualDeliveryDate' => '2026-12-18'], '2026-12-21'));
        $this->assertSame('ON_TIME', computeScheduleTimingStatus(['status' => 'DELIVERED', 'dueDate' => '2026-12-20', 'actualDeliveryDate' => '2026-12-20'], '2026-12-21'));
        $this->assertSame('DELAYED', computeScheduleTimingStatus(['status' => 'DELIVERED', 'dueDate' => '2026-12-20', 'actualDeliveryDate' => '2026-12-22'], '2026-12-21'));
        $this->assertSame('DUE_SOON', computeScheduleTimingStatus(['status' => 'ACTIVE', 'dueDate' => '2026-12-25'], '2026-12-21'));
        $this->assertSame('DELAYED', computeScheduleTimingStatus(['status' => 'ACTIVE', 'dueDate' => '2026-12-10'], '2026-12-21'));
    }

    public function test_rollup_summary_sums_all_rows_without_off_by_one(): void
    {
        $projects = [
            ['jobCategory' => 'PROJECT', 'budget' => 425000, 'status' => 'COMPLETED', 'foremanName' => 'Wasin', 'customerName' => 'SANKO/THACOM', 'timingStatus' => 'ON_TIME'],
            ['jobCategory' => 'PROJECT', 'budget' => 3277500, 'status' => 'ACTIVE', 'foremanName' => 'Wasin', 'customerName' => 'THAI HASHI/THACOM', 'timingStatus' => 'ON_TIME'],
            ['jobCategory' => 'MACHINE_PART', 'budget' => 10355, 'status' => 'COMPLETED', 'foremanName' => 'Boat', 'customerName' => 'DOCKWEILER', 'timingStatus' => 'ON_TIME'],
            ['jobCategory' => 'TRADING', 'budget' => 4489997, 'status' => 'COMPLETED', 'foremanName' => 'Boat', 'customerName' => 'SANKO/THACOM', 'timingStatus' => 'ON_TIME'],
        ];
        $rollup = getJobRollupSummary($projects, true);
        $this->assertSame(8202852.0, $rollup['byCategory']['ALL']['totalValue']);
        $this->assertSame(3702500.0, $rollup['byCategory']['PROJECT']['totalValue']);
        $this->assertSame(10355.0, $rollup['byCategory']['MACHINE_PART']['totalValue']);
        $this->assertSame(4489997.0, $rollup['byCategory']['TRADING']['totalValue']);

        $hidden = getJobRollupSummary($projects, false);
        $this->assertNull($hidden['byCategory']['ALL']['totalValue']);
    }

    public function test_code128_svg_barcode_generates_valid_vector_markup(): void
    {
        $svg = renderCode128Svg('4500167973', 40, 1.5, true);
        $this->assertStringStartsWith('<svg xmlns="http://www.w3.org/2000/svg"', $svg);
        $this->assertStringContainsString('<rect ', $svg);
        $this->assertStringContainsString('>4500167973</text>', $svg);
        $this->assertSame('', renderCode128Svg(''));
    }

    public function test_excel_importer_is_idempotent_and_preserves_legacy_codes(): void
    {
        $pdo = DB::connection()->getPdo();
        DB::table('drd_users')->insert([
            'id' => 'u-wasin',
            'email' => 'wasin@duckriders.local',
            'fullName' => 'Wasin Rungwitree',
            'role' => 'TEAM_LEADER',
            'isActive' => 1,
        ]);

        $parsed = [
            'file' => 'test.xlsx',
            'foremen' => ['Wasin', 'Boat'],
            'customers' => [
                ['name' => 'SANKO/THACOM', 'shortCode' => 'SANKO', 'labelTemplate' => 'SANKO', 'aliases' => ['SANKO / THACOM', 'SANKO/THACOM']],
            ],
            'jobs' => [
                [
                    'jobCode' => 'P2610002',
                    'jobCategory' => 'PROJECT',
                    'name' => 'Test Machine',
                    'budget' => 100000,
                    'poDate' => '2026-10-01',
                    'dueDate' => '2026-11-01',
                    'actualDeliveryDate' => '2026-10-29',
                    'customerName' => 'SANKO/THACOM',
                    'poNumber' => '35-26101371',
                    'foremanName' => 'Wasin',
                    'status' => 'DELIVERED',
                    'excelStatusNote' => '',
                ],
                [
                    'jobCode' => 'M2610001',
                    'jobCategory' => 'MACHINE_PART',
                    'name' => 'Pin',
                    'budget' => 5000,
                    'poDate' => '2026-10-05',
                    'dueDate' => '2026-10-20',
                    'actualDeliveryDate' => null,
                    'customerName' => 'SANKO/THACOM',
                    'poNumber' => '35-26101372',
                    'foremanName' => 'Boat',
                    'status' => 'ACTIVE',
                    'excelStatusNote' => '',
                ],
            ],
            'serials' => [
                ['serialNo' => '0212607', 'machineName' => 'Test MC', 'machineCode' => 'TMC-2607', 'poDate' => null, 'deliveryLabel' => '', 'customerName' => 'SANKO/THACOM', 'status' => 'IN_PRODUCTION'],
            ],
            'suppliers' => [
                ['name' => 'เอ็มเจริญ', 'specialty' => 'วายคัต'],
            ],
            'addressLabels' => [
                ['labelType' => 'COMPANY_PROFILE', 'title' => 'DRD HQ', 'name' => 'บริษัท ดั๊ค ไรเดอร์ส', 'phone' => '02-103-4404', 'addressLines' => '57/2 ม.2', 'taxId' => '0115554009122', 'isDefault' => true],
            ],
        ];

        $imp = new ExcelScheduleImporter();
        $first = $imp->import($pdo, $parsed, [], 'admin@duckriders.local');
        $this->assertSame(2, $first['stats']['jobsCreated']);
        $this->assertSame('u-wasin', DB::table('drd_projects')->where('jobCode', 'P2610002')->value('foremanUserId'));
        // Boat ยังไม่มีบัญชี ต้องเก็บชื่อเดิมไว้ได้
        $this->assertSame('Boat', DB::table('drd_projects')->where('jobCode', 'M2610001')->value('foremanName'));
        $this->assertSame('', DB::table('drd_projects')->where('jobCode', 'M2610001')->value('foremanUserId'));
        // รหัสถัดไปในเดือน 2610 ต้องต่อจาก P2610002 -> P2610003
        $this->assertSame('P2610003', generateDrdSequenceCode($pdo, 'PROJECT', '2026-10-15'));

        // Import ซ้ำอีกครั้งต้องไม่เกิดแถวเบิ้ล
        $second = $imp->import($pdo, $parsed, [], 'admin@duckriders.local');
        $this->assertSame(0, $second['stats']['jobsCreated']);
        $this->assertSame(2, $second['stats']['jobsUpdated']);
        $this->assertSame(2, DB::table('drd_projects')->count());
        $this->assertSame(1, DB::table('drd_suppliers')->count());
    }
}
