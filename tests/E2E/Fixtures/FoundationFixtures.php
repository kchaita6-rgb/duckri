<?php

namespace Tests\E2E\Fixtures;

use App\Models\users;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class FoundationFixtures
{
    /**
     * @var int
     */
    private static $seq = 1;

    private static function nextSeq(): int
    {
        return self::$seq++;
    }

    /**
     * Create a user record in `users` with Schema::hasColumn guards so it works
     * across both the base Laravel migration and legacy Duckriders columns.
     */
    public static function createUser(array $overrides = []): users
    {
        $n = self::nextSeq();
        $userType = isset($overrides['user_type']) ? (int) $overrides['user_type'] : 4;
        $status = isset($overrides['status']) ? (int) $overrides['status'] : 1;

        if (isset($overrides['sha256_password'])) {
            $passwordHash = hash('sha256', (string) $overrides['sha256_password']);
        } elseif (isset($overrides['plain_password'])) {
            $passwordHash = Hash::make((string) $overrides['plain_password']);
        } elseif (isset($overrides['password'])) {
            $passwordHash = (string) $overrides['password'];
        } else {
            $passwordHash = Hash::make('Secret1234!');
        }

        $username = $overrides['username'] ?? ('staff_' . $n . '_' . substr(md5((string) $n), 0, 5));
        $email = $overrides['email'] ?? ('user_' . $n . '_' . uniqid() . '@duckriders.test');
        $firstname = $overrides['firstname'] ?? 'Duck';
        $surname = $overrides['surname'] ?? ('Staff' . $n);

        $attributes = [
            'email' => $email,
            'password' => $passwordHash,
        ];

        $optionalColumns = [
            'name' => $overrides['name'] ?? ($firstname . ' ' . $surname),
            'username' => $username,
            'prefix' => $overrides['prefix'] ?? 'Mr.',
            'firstname' => $firstname,
            'surname' => $surname,
            'phone' => $overrides['phone'] ?? '0812345678',
            'level' => $overrides['level'] ?? 3,
            'user_type' => $userType,
            'status' => $status,
            'email_verify' => $overrides['email_verify'] ?? 1,
            'created_at' => $overrides['created_at'] ?? Carbon::now(),
            'updated_at' => $overrides['updated_at'] ?? Carbon::now(),
        ];

        foreach ($optionalColumns as $column => $value) {
            if (Schema::hasColumn('users', $column)) {
                $attributes[$column] = $value;
            }
        }

        $id = DB::table('users')->insertGetId($attributes);

        /** @var users $user */
        $user = users::findOrFail($id);

        return $user;
    }

    public static function createProgrammer(array $overrides = []): users
    {
        return self::createUser(array_merge([
            'user_type' => 8,
            'status' => 1,
            'firstname' => 'Programmer',
        ], $overrides));
    }

    public static function createMaster(array $overrides = []): users
    {
        return self::createUser(array_merge([
            'user_type' => 4,
            'status' => 1,
            'firstname' => 'Master',
        ], $overrides));
    }

    public static function createCustomer(array $overrides = []): users
    {
        return self::createUser(array_merge([
            'user_type' => 1,
            'status' => 1,
            'firstname' => 'Customer',
        ], $overrides));
    }

    public static function createInactiveStaff(int $userType = 4, array $overrides = []): users
    {
        return self::createUser(array_merge([
            'user_type' => $userType,
            'status' => 0,
            'firstname' => 'InactiveStaff',
        ], $overrides));
    }

    /**
     * Filter an associative array to columns that exist in the given table.
     */
    public static function filterColumns(string $table, array $data): array
    {
        $filtered = [];
        foreach ($data as $column => $value) {
            if (Schema::hasColumn($table, $column)) {
                $filtered[$column] = $value;
            }
        }

        return $filtered;
    }

    /**
     * Insert deterministic operational, catalog, order, and quotation data using
     * Schema::hasTable / Schema::hasColumn guards without coupling to unfinished M1-M5 models.
     */
    public static function seedOperationalData(): array
    {
        $n = self::nextSeq();
        $now = Carbon::now();
        $result = [
            'customer_id' => null,
            'type_id' => null,
            'category_id' => null,
            'brand_id' => null,
            'product_id' => null,
            'solution_id' => null,
            'order_ids' => [],
            'quotation_id' => null,
            'queue_ids' => [],
            'stock_ids' => [],
            'machine_ids' => [],
        ];

        $customer = self::createCustomer();
        $result['customer_id'] = $customer->id;

        if (Schema::hasTable('product_type')) {
            $result['type_id'] = DB::table('product_type')->insertGetId(
                self::filterColumns('product_type', [
                    'name' => 'Automation Type ' . $n,
                ])
            );
        }

        if (Schema::hasTable('product_category')) {
            $result['category_id'] = DB::table('product_category')->insertGetId(
                self::filterColumns('product_category', [
                    'product_type_id' => $result['type_id'] ?? 1,
                    'name' => 'Aerator Category ' . $n,
                ])
            );
        }

        if (Schema::hasTable('product_brand')) {
            $result['brand_id'] = DB::table('product_brand')->insertGetId(
                self::filterColumns('product_brand', [
                    'name' => 'DuckBrand ' . $n,
                ])
            );
        }

        if (Schema::hasTable('product')) {
            $result['product_id'] = DB::table('product')->insertGetId(
                self::filterColumns('product', [
                    'product_type_id' => $result['type_id'] ?? 1,
                    'product_category_id' => $result['category_id'] ?? 1,
                    'product_brand_id' => $result['brand_id'] ?? 1,
                    'name' => 'Industrial Air Blower ' . $n,
                    'amount_units' => 15,
                    'model_name' => 'DR-BLOW-' . $n,
                    'original_price' => 12000,
                    'sale_price' => 9500,
                    'about' => 'High-efficiency blower',
                    'description' => 'Deterministic E2E fixture product.',
                    'status' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ])
            );
        }

        if (Schema::hasTable('solution')) {
            $result['solution_id'] = DB::table('solution')->insertGetId(
                self::filterColumns('solution', [
                    'name' => 'CNC Assembly Line ' . $n,
                    'price' => 85000,
                    'about' => 'Automated assembly unit',
                    'description' => 'Deterministic E2E fixture machine solution.',
                    'status' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ])
            );
        }

        if (Schema::hasTable('purchase_order')) {
            $completedOrderId = DB::table('purchase_order')->insertGetId(
                self::filterColumns('purchase_order', [
                    'user_id' => $customer->id,
                    'order_number' => 'ORD-' . $n . '-A',
                    'first_name' => 'Somchai',
                    'last_name' => 'Dee',
                    'address1' => '100 Sukhumvit Rd',
                    'address2' => 'Watthana',
                    'address3' => 'Bangkok',
                    'postcode' => 10110,
                    'phone' => '0811112222',
                    'email' => $customer->email,
                    'sub_total' => 10000,
                    'vat' => 700,
                    'total_cost' => 10700,
                    'status' => 3,
                    'staff_id' => 0,
                    'img_pay_slip' => '',
                    'created_at' => $now,
                    'updated_at' => $now,
                ])
            );

            $newOrderId = DB::table('purchase_order')->insertGetId(
                self::filterColumns('purchase_order', [
                    'user_id' => $customer->id,
                    'order_number' => 'ORD-' . $n . '-B',
                    'first_name' => 'Suda',
                    'last_name' => 'Jaidee',
                    'address1' => '200 Rama 9',
                    'address2' => 'Huai Khwang',
                    'address3' => 'Bangkok',
                    'postcode' => 10310,
                    'phone' => '0822223333',
                    'email' => $customer->email,
                    'sub_total' => 5000,
                    'vat' => 350,
                    'total_cost' => 5350,
                    'status' => 0,
                    'staff_id' => 0,
                    'img_pay_slip' => '',
                    'created_at' => $now,
                    'updated_at' => $now,
                ])
            );

            $result['order_ids'] = [$completedOrderId, $newOrderId];

            if (Schema::hasTable('relate_order_product') && $result['product_id']) {
                DB::table('relate_order_product')->insert(
                    self::filterColumns('relate_order_product', [
                        'purchase_order_id' => $completedOrderId,
                        'product_id' => $result['product_id'],
                        'amount' => 2,
                        'price' => 9500,
                    ])
                );
            }
        }

        if (Schema::hasTable('quatation')) {
            $result['quotation_id'] = DB::table('quatation')->insertGetId(
                self::filterColumns('quatation', [
                    'user_id' => $customer->id,
                    'name' => 'Quotation Client ' . $n,
                    'email' => $customer->email,
                    'phone' => '0833334444',
                    'company' => 'Duck Test Co., Ltd.',
                    'solution_id' => $result['solution_id'] ?? 0,
                    'quote_type' => 'solution',
                    'detail' => 'Need turnkey line quote',
                    'items_json' => json_encode([]),
                    'status' => 0,
                    'created_at' => $now,
                    'updated_at' => $now,
                ])
            );
        }

        if (Schema::hasTable('production_queues')) {
            $q1 = DB::table('production_queues')->insertGetId(
                self::filterColumns('production_queues', [
                    'queue_code' => 'PQ-FIX-' . $n . '-1',
                    'product_id' => $result['product_id'],
                    'order_id' => $result['order_ids'][0] ?? null,
                    'title' => 'Urgent Blower Assembly ' . $n,
                    'customer_name' => 'Siam Aqua',
                    'qty' => 10,
                    'completed_qty' => 4,
                    'status' => 'in_progress',
                    'priority' => 'urgent',
                    'machine_name' => 'Line A',
                    'assigned_to' => 'Tech A',
                    'start_date' => $now->copy()->subDays(1)->toDateString(),
                    'due_date' => $now->copy()->addDays(1)->toDateString(),
                    'notes' => 'Urgent priority fixture',
                    'created_at' => $now,
                    'updated_at' => $now,
                ])
            );

            $q2 = DB::table('production_queues')->insertGetId(
                self::filterColumns('production_queues', [
                    'queue_code' => 'PQ-FIX-' . $n . '-2',
                    'product_id' => $result['product_id'],
                    'order_id' => $result['order_ids'][1] ?? null,
                    'title' => 'Normal Diffuser Build ' . $n,
                    'customer_name' => 'Green Farm',
                    'qty' => 20,
                    'completed_qty' => 20,
                    'status' => 'completed',
                    'priority' => 'normal',
                    'machine_name' => 'Line B',
                    'assigned_to' => 'Tech B',
                    'start_date' => $now->copy()->subDays(3)->toDateString(),
                    'due_date' => $now->copy()->addDays(2)->toDateString(),
                    'notes' => 'Completed fixture',
                    'created_at' => $now,
                    'updated_at' => $now,
                ])
            );

            $result['queue_ids'] = [$q1, $q2];
        }

        if (Schema::hasTable('inventory_stocks')) {
            $s1 = DB::table('inventory_stocks')->insertGetId(
                self::filterColumns('inventory_stocks', [
                    'product_id' => $result['product_id'],
                    'sku' => 'SKU-FIX-' . $n . '-LOW',
                    'item_name' => 'Low Stock Seal Kit ' . $n,
                    'category_name' => 'Spare Parts',
                    'current_qty' => 3,
                    'min_qty' => 10,
                    'unit' => 'pcs',
                    'location' => 'Rack A1',
                    'last_restocked_at' => $now,
                    'created_at' => $now,
                    'updated_at' => $now,
                ])
            );

            $s2 = DB::table('inventory_stocks')->insertGetId(
                self::filterColumns('inventory_stocks', [
                    'product_id' => null,
                    'sku' => 'SKU-FIX-' . $n . '-OK',
                    'item_name' => 'Healthy Valve Set ' . $n,
                    'category_name' => 'Valves',
                    'current_qty' => 45,
                    'min_qty' => 10,
                    'unit' => 'pcs',
                    'location' => 'Rack B2',
                    'last_restocked_at' => $now,
                    'created_at' => $now,
                    'updated_at' => $now,
                ])
            );

            $result['stock_ids'] = [$s1, $s2];
        }

        if (Schema::hasTable('machine_schedules')) {
            $m1 = DB::table('machine_schedules')->insertGetId(
                self::filterColumns('machine_schedules', [
                    'solution_id' => $result['solution_id'],
                    'machine_code' => 'MC-FIX-' . $n . '-1',
                    'machine_name' => 'CNC Lathe ' . $n,
                    'task_title' => 'Run Shaft Batch ' . $n,
                    'task_type' => 'production',
                    'status' => 'running',
                    'operator_name' => 'Operator A',
                    'scheduled_start' => $now->copy()->subHour(),
                    'scheduled_end' => $now->copy()->addHours(4),
                    'utilization_pct' => 90,
                    'notes' => 'Running fixture',
                    'created_at' => $now,
                    'updated_at' => $now,
                ])
            );

            $m2 = DB::table('machine_schedules')->insertGetId(
                self::filterColumns('machine_schedules', [
                    'solution_id' => $result['solution_id'],
                    'machine_code' => 'MC-FIX-' . $n . '-2',
                    'machine_name' => 'Laser Cutter ' . $n,
                    'task_title' => 'Preventive Maintenance ' . $n,
                    'task_type' => 'maintenance',
                    'status' => 'maintenance',
                    'operator_name' => 'Tech Maint',
                    'scheduled_start' => $now->copy()->addHours(2),
                    'scheduled_end' => $now->copy()->addHours(5),
                    'utilization_pct' => 0,
                    'notes' => 'Maintenance fixture',
                    'created_at' => $now,
                    'updated_at' => $now,
                ])
            );

            $result['machine_ids'] = [$m1, $m2];
        }

        return $result;
    }

    /**
     * Optional helper for isolated test fixtures if a table is absent in a future suite.
     * Note: Tier1FoundationTest & Tier2FoundationBoundaryTest rely directly on RefreshDatabase
     * migrations so Feature #3 genuinely verifies M1's SQLite-compatible migrations.
     */
    public static function ensureFixtureTablesIfMissing(): void
    {
        if (!Schema::hasTable('audit_logs')) {
            Schema::create('audit_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->integer('user_type')->nullable();
                $table->string('action', 100);
                $table->string('target_type', 100)->nullable();
                $table->string('target_id', 100)->nullable();
                $table->text('details')->nullable();
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->timestamps();
            });
        }
    }
}
