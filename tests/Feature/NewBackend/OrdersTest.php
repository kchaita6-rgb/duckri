<?php

namespace Tests\Feature\NewBackend;

use App\Http\Middleware\VerifyCsrfToken;
use App\Models\AuditLog;
use App\Models\product;
use App\Models\product_brand;
use App\Models\product_type;
use App\Models\purchase_order;
use App\Models\quatation;
use App\Models\relate_order_product;
use App\Models\solution;
use App\Models\users;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class OrdersTest extends TestCase
{
    use RefreshDatabase;

    protected function createUser(array $overrides = []): users
    {
        $defaults = [
            'name' => '',
            'username' => 'staff_user_' . uniqid(),
            'email' => 'staff_' . uniqid() . '@duckriders.test',
            'password' => Hash::make('SecretPass123!'),
            'prefix' => 'คุณ',
            'firstname' => 'สมชาย',
            'surname' => 'ใจดี',
            'phone' => '0812345678',
            'level' => 1,
            'user_type' => 4,
            'status' => 1,
            'email_verify' => 1,
        ];

        return users::create(array_merge($defaults, $overrides));
    }

    protected function actingAsStaff(users $user): self
    {
        return $this->withSession([
            'backend_user_id' => $user->id,
            'backend_username' => $user->username,
            'backend_user_type' => (int) $user->user_type,
            'backend_email' => $user->email,
            'backend_logined' => true,
        ]);
    }

    protected function createSampleCatalog(): array
    {
        $type = product_type::create(['name' => 'Air Pump']);
        $brand = product_brand::create(['name' => 'FujiMAC']);
        $prod1 = product::create([
            'product_type_id' => $type->id,
            'product_brand_id' => $brand->id,
            'name' => 'Air Pump 100R',
            'model_name' => 'MAC-100R',
            'amount_units' => 25,
            'original_price' => 5000,
            'sale_price' => 4500,
            'status' => 1,
        ]);
        $prod2 = product::create([
            'product_type_id' => $type->id,
            'product_brand_id' => $brand->id,
            'name' => 'Diffuser Disc',
            'model_name' => 'DD-250',
            'amount_units' => 40,
            'original_price' => 800,
            'sale_price' => 650,
            'status' => 1,
        ]);
        $sol = solution::create([
            'name' => 'Waste Water System A',
            'price' => 120000,
            'about' => 'Industrial treatment unit',
            'status' => 1,
        ]);

        return [$prod1, $prod2, $sol, $type, $brand];
    }

    public function test_roles_4_and_8_are_allowed_while_customers_and_guests_are_denied()
    {
        [$prod1, , $sol] = $this->createSampleCatalog();

        $order = purchase_order::create([
            'order_number' => 'OR-00001',
            'first_name' => 'Somchai',
            'last_name' => 'Jaidee',
            'address1' => '123 Road',
            'phone' => '0811111111',
            'email' => 'somchai@example.com',
            'sub_total' => 1000,
            'vat' => 70,
            'total_cost' => 1070,
            'status' => 0,
        ]);

        $quote = quatation::create([
            'name' => 'Suda',
            'email' => 'suda@example.com',
            'phone' => '0822222222',
            'company' => 'Acme Co',
            'quote_type' => 'solution',
            'solution_id' => $sol->id,
            'status' => 0,
        ]);

        $routes = [
            '/new-backend/orders',
            '/new-backend/orders/create',
            '/new-backend/orders/' . $order->id,
            '/new-backend/orders/' . $order->id . '/edit',
            '/new-backend/orders/' . $order->id . '/print',
            '/new-backend/quotations',
            '/new-backend/quotations/create',
            '/new-backend/quotations/' . $quote->id,
            '/new-backend/quotations/' . $quote->id . '/edit',
            '/new-backend/quotations/' . $quote->id . '/print',
        ];

        $customer = $this->createUser(['user_type' => 1]);
        $role4 = $this->createUser(['user_type' => 4]);
        $role8 = $this->createUser(['user_type' => 8]);

        foreach ($routes as $uri) {
            $this->flushSession();
            $this->get($uri)->assertRedirect('/new-backend-login');
            $this->getJson($uri)->assertStatus(401);

            $this->actingAsStaff($customer)->get($uri)->assertRedirect('/new-backend-login');
            $this->actingAsStaff($customer)->getJson($uri)->assertStatus(403);

            $this->actingAsStaff($role4)->get($uri)->assertStatus(200);
            $this->actingAsStaff($role8)->get($uri)->assertStatus(200);
        }

        // Verify customers cannot mutate orders/quotations either
        $this->actingAsStaff($customer)
            ->postJson('/new-backend/orders', ['first_name' => 'X'])
            ->assertStatus(403);
        $this->actingAsStaff($customer)
            ->postJson('/new-backend/quotations', ['name' => 'X'])
            ->assertStatus(403);
    }

    public function test_orders_crud_server_side_totals_print_non_stock_mutation_and_audit_logs()
    {
        [$prod1, $prod2] = $this->createSampleCatalog();
        $staff = $this->createUser(['user_type' => 4]);
        $customer = $this->createUser(['user_type' => 1, 'username' => 'buyer_1']);

        // Create form renders
        $this->actingAsStaff($staff)
            ->get('/new-backend/orders/create')
            ->assertStatus(200)
            ->assertSee($prod1->name);

        // Store order: item 1 uses product.sale_price (4500 * 2 = 9000), item 2 overrides price (600 * 3 = 1800)
        // Expected sub_total = 10800.00, vat = 756.00, total_cost = 11556.00
        $storeRes = $this->actingAsStaff($staff)->post('/new-backend/orders', [
            'user_id' => $customer->id,
            'first_name' => 'Ananda',
            'last_name' => 'Wongsawat',
            'email' => 'ananda@example.com',
            'phone' => '0891234567',
            'address1' => '99 Sukhumvit Rd',
            'address2' => 'Khlong Toei',
            'address3' => 'Bangkok',
            'postcode' => '10110',
            'status' => 0,
            'items' => [
                ['product_id' => $prod1->id, 'amount' => 2, 'price' => null],
                ['product_id' => $prod2->id, 'amount' => 3, 'price' => 600],
            ],
        ]);

        $order = purchase_order::latest('id')->first();
        $this->assertNotNull($order);
        $storeRes->assertRedirect('/new-backend/orders/' . $order->id);

        $this->assertLessThanOrEqual(16, strlen($order->order_number));
        $this->assertStringStartsWith('OR-', $order->order_number);
        $this->assertEquals(10800.00, round((float) $order->sub_total, 2));
        $this->assertEquals(756.00, round((float) $order->vat, 2));
        $this->assertEquals(11556.00, round((float) $order->total_cost, 2));
        $this->assertSame($staff->id, (int) $order->staff_id);
        $this->assertSame(2, relate_order_product::where('purchase_order_id', $order->id)->count());

        // Product stock must NOT be mutated
        $this->assertSame(25, (int) $prod1->fresh()->amount_units);
        $this->assertSame(40, (int) $prod2->fresh()->amount_units);

        // AuditLog created without PII leakage
        $createLog = AuditLog::where('action', 'order_created')->where('target_id', (string) $order->id)->first();
        $this->assertNotNull($createLog);
        $this->assertSame($order->order_number, $createLog->details['order_number']);
        $this->assertSame(2, $createLog->details['items_count']);
        $this->assertArrayNotHasKey('email', $createLog->details);
        $this->assertArrayNotHasKey('phone', $createLog->details);
        $this->assertArrayNotHasKey('address1', $createLog->details);

        // Deep detail & print views
        $showRes = $this->actingAsStaff($staff)->get('/new-backend/orders/' . $order->id);
        $showRes->assertStatus(200)
            ->assertSee($order->order_number)
            ->assertSee('Ananda')
            ->assertSee($prod1->name)
            ->assertSee('11,556.00')
            ->assertDontSee('/backend/purchaseorder_view');

        $printRes = $this->actingAsStaff($staff)->get('/new-backend/orders/' . $order->id . '/print');
        $printRes->assertStatus(200)
            ->assertSee($order->order_number)
            ->assertSee('11,556.00')
            ->assertDontSee('2023-10-08');

        // Edit & Update
        $this->actingAsStaff($staff)
            ->get('/new-backend/orders/' . $order->id . '/edit')
            ->assertStatus(200)
            ->assertSee($order->order_number);

        $this->actingAsStaff($staff)->put('/new-backend/orders/' . $order->id, [
            'user_id' => $customer->id,
            'order_number' => $order->order_number,
            'first_name' => 'Ananda Updated',
            'last_name' => 'Wongsawat',
            'email' => 'ananda.new@example.com',
            'phone' => '0891234567',
            'address1' => '100 Rama IV',
            'status' => 1,
            'items' => [
                ['product_id' => $prod1->id, 'amount' => 1],
            ],
        ])->assertRedirect('/new-backend/orders/' . $order->id);

        $order->refresh();
        $this->assertSame('Ananda Updated', $order->first_name);
        $this->assertEquals(4500.00, round((float) $order->sub_total, 2));
        $this->assertEquals(315.00, round((float) $order->vat, 2));
        $this->assertEquals(4815.00, round((float) $order->total_cost, 2));
        $this->assertSame(1, relate_order_product::where('purchase_order_id', $order->id)->count());
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'order_updated',
            'target_id' => (string) $order->id,
        ]);

        // Status update via JSON and via form redirect + invalid rejection
        $this->actingAsStaff($staff)
            ->postJson('/new-backend/order/' . $order->id . '/status', ['status' => 3])
            ->assertStatus(200)
            ->assertJson(['ok' => true, 'status' => 3]);

        $this->actingAsStaff($staff)
            ->from('/new-backend/orders/' . $order->id)
            ->post('/new-backend/orders/' . $order->id . '/status', ['status' => 2])
            ->assertRedirect('/new-backend/orders/' . $order->id);

        $this->assertSame(2, (int) $order->fresh()->status);

        $this->actingAsStaff($staff)
            ->postJson('/new-backend/orders/' . $order->id . '/status', ['status' => 9])
            ->assertStatus(422);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'order_status_updated',
            'target_id' => (string) $order->id,
        ]);

        // Destroy cascades relate_order_product & leaves product.amount_units untouched
        $this->actingAsStaff($staff)
            ->delete('/new-backend/orders/' . $order->id)
            ->assertRedirect('/new-backend/orders');

        $this->assertDatabaseMissing('purchase_order', ['id' => $order->id]);
        $this->assertSame(0, relate_order_product::where('purchase_order_id', $order->id)->count());
        $this->assertSame(25, (int) $prod1->fresh()->amount_units);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'order_deleted',
            'target_id' => (string) $order->id,
        ]);
    }

    public function test_quotations_crud_for_solution_and_product_types_status_2_print_and_audit()
    {
        [$prod1, $prod2, $sol] = $this->createSampleCatalog();
        $staff = $this->createUser(['user_type' => 8]);

        // Create view
        $this->actingAsStaff($staff)
            ->get('/new-backend/quotations/create')
            ->assertStatus(200)
            ->assertSee($sol->name);

        // 1. Solution quotation
        $resSol = $this->actingAsStaff($staff)->post('/new-backend/quotations', [
            'name' => 'Niran Tech',
            'email' => 'niran@factory.co.th',
            'phone' => '0833334444',
            'company' => 'Niran Industries',
            'quote_type' => 'solution',
            'solution_id' => $sol->id,
            'detail' => 'Need installation quote',
            'status' => 0,
        ]);
        $qtSol = quatation::latest('id')->first();
        $resSol->assertRedirect('/new-backend/quotations/' . $qtSol->id);
        $this->assertSame('solution', $qtSol->quote_type);
        $this->assertSame((int) $sol->id, (int) $qtSol->solution_id);
        $this->assertNull($qtSol->items_json);

        // 2. Product quotation (builds canonical items_json with brand & type)
        $resProd = $this->actingAsStaff($staff)->post('/new-backend/quotations', [
            'name' => 'Mali Farm',
            'email' => 'mali@farm.co.th',
            'phone' => '0855556666',
            'company' => 'Mali Aqua',
            'quote_type' => 'product',
            'detail' => 'Bulk order inquiry',
            'status' => 0,
            'items' => [
                ['id' => $prod1->id, 'amount' => 4],
                ['id' => $prod2->id, 'amount' => 10],
            ],
        ]);
        $qtProd = quatation::latest('id')->first();
        $resProd->assertRedirect('/new-backend/quotations/' . $qtProd->id);
        $this->assertSame('product', $qtProd->quote_type);
        $this->assertSame(0, (int) $qtProd->solution_id);
        $decoded = json_decode($qtProd->items_json, true);
        $this->assertCount(2, $decoded);
        $this->assertSame($prod1->id, $decoded[0]['id']);
        $this->assertSame('Air Pump 100R', $decoded[0]['name']);
        $this->assertSame('FujiMAC', $decoded[0]['brand']);
        $this->assertSame('Air Pump', $decoded[0]['type']);
        $this->assertSame(4, $decoded[0]['amount']);

        // Show & print views for both
        $this->actingAsStaff($staff)->get('/new-backend/quotations/' . $qtSol->id)
            ->assertStatus(200)
            ->assertSee($sol->name)
            ->assertDontSee('/backend/view_quatation');
        $this->actingAsStaff($staff)->get('/new-backend/quotations/' . $qtSol->id . '/print')
            ->assertStatus(200)
            ->assertSee($sol->name);

        $this->actingAsStaff($staff)->get('/new-backend/quotations/' . $qtProd->id)
            ->assertStatus(200)
            ->assertSee('Air Pump 100R')
            ->assertSee('FujiMAC');
        $this->actingAsStaff($staff)->get('/new-backend/quotations/' . $qtProd->id . '/print')
            ->assertStatus(200)
            ->assertSee('Air Pump 100R');

        // Edit & Update (including converting solution -> product or updating status to 2)
        $this->actingAsStaff($staff)->get('/new-backend/quotations/' . $qtSol->id . '/edit')
            ->assertStatus(200);
        $this->actingAsStaff($staff)->put('/new-backend/quotations/' . $qtSol->id, [
            'name' => 'Niran Tech Updated',
            'email' => 'niran@factory.co.th',
            'phone' => '0833334444',
            'company' => 'Niran Industries',
            'quote_type' => 'solution',
            'solution_id' => $sol->id,
            'detail' => 'Confirmed scope',
            'status' => 1,
        ])->assertRedirect('/new-backend/quotations/' . $qtSol->id);

        $this->assertSame('Niran Tech Updated', $qtSol->fresh()->name);
        $this->assertSame(1, (int) $qtSol->fresh()->status);

        // Status 0, 1, 2 supported; 3 rejected
        $this->actingAsStaff($staff)
            ->postJson('/new-backend/quotation/' . $qtProd->id . '/status', ['status' => 2])
            ->assertStatus(200)
            ->assertJson(['ok' => true, 'status' => 2]);
        $this->assertSame(2, (int) $qtProd->fresh()->status);

        $this->actingAsStaff($staff)
            ->postJson('/new-backend/quotations/' . $qtProd->id . '/status', ['status' => 3])
            ->assertStatus(422);

        // Ensure orders.blade.php includes status 2 option ("ยกเลิก") and no legacy /backend links
        $hubRes = $this->actingAsStaff($staff)->get('/new-backend/orders');
        $hubRes->assertStatus(200)
            ->assertSee('ยกเลิก')
            ->assertDontSee('/backend/list_purchaseorder')
            ->assertDontSee('/backend/purchaseorder_view')
            ->assertDontSee('/backend/view_quatation');

        // Delete
        $this->actingAsStaff($staff)
            ->delete('/new-backend/quotations/' . $qtProd->id)
            ->assertRedirect('/new-backend/orders');
        $this->assertDatabaseMissing('quatation', ['id' => $qtProd->id]);

        $this->assertDatabaseHas('audit_logs', ['action' => 'quotation_created', 'target_id' => (string) $qtSol->id]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'quotation_updated', 'target_id' => (string) $qtSol->id]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'quotation_status_updated', 'target_id' => (string) $qtProd->id]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'quotation_deleted', 'target_id' => (string) $qtProd->id]);
    }

    public function test_server_side_pagination_and_filters_preserve_query_params()
    {
        [, , $sol] = $this->createSampleCatalog();
        $staff = $this->createUser(['user_type' => 4]);

        // Create 18 orders across different dates & statuses
        $targetOrder = null;
        for ($i = 1; $i <= 18; $i++) {
            $status = ($i <= 16) ? 1 : 3;
            $order = purchase_order::create([
                'order_number' => 'OR-' . str_pad((string) $i, 5, '0', STR_PAD_LEFT),
                'first_name' => $i === 17 ? 'SpecialTarget' : 'Customer' . $i,
                'last_name' => 'Tester',
                'address1' => '100 Test Rd',
                'phone' => '080000000' . ($i % 10),
                'email' => 'cust' . $i . '@example.com',
                'sub_total' => 1000,
                'vat' => 70,
                'total_cost' => 1070,
                'status' => $status,
            ]);
            // Set distinct created_at timestamps
            $order->created_at = ($i <= 10) ? '2026-01-10 10:00:00' : '2026-02-15 12:00:00';
            $order->save();
            if ($i === 17) {
                $targetOrder = $order;
            }
        }

        // Create 18 quotations across statuses 0, 1, 2
        for ($j = 1; $j <= 18; $j++) {
            quatation::create([
                'name' => $j === 18 ? 'PriorityQuoteBuyer' : 'QuoteUser' . $j,
                'email' => 'q' . $j . '@example.com',
                'phone' => '0811111111',
                'company' => 'Company ' . $j,
                'quote_type' => 'solution',
                'solution_id' => $sol->id,
                'status' => ($j <= 16) ? 0 : 2,
            ]);
        }

        // Pagination check (page 1 has 15, page 2 has 3)
        $p1 = $this->actingAsStaff($staff)->get('/new-backend/orders');
        $p1->assertStatus(200);
        $this->assertCount(15, $p1->viewData('orders'));
        $this->assertCount(15, $p1->viewData('quotations'));

        $p2 = $this->actingAsStaff($staff)->get('/new-backend/orders?orders_page=2&quotes_page=2');
        $p2->assertStatus(200);
        $this->assertCount(3, $p2->viewData('orders'));
        $this->assertCount(3, $p2->viewData('quotations'));

        // Filter orders by status=1 (16 records -> 2 pages) and verify query param preserved in pagination links
        $filteredOrders = $this->actingAsStaff($staff)->get('/new-backend/orders?statuses[]=1&date_from=2026-01-01&date_to=2026-02-28');
        $filteredOrders->assertStatus(200);
        $ordersPaginator = $filteredOrders->viewData('orders');
        $this->assertSame(16, $ordersPaginator->total());
        $nextUrl = $ordersPaginator->nextPageUrl();
        $this->assertNotNull($nextUrl);
        $this->assertStringContainsString('statuses', $nextUrl);
        $this->assertStringContainsString('date_from=2026-01-01', $nextUrl);

        // Filter by #OR-00017 numeric ID extraction
        $byOrCode = $this->actingAsStaff($staff)->get('/new-backend/orders?q=%23OR-' . str_pad((string) $targetOrder->id, 5, '0', STR_PAD_LEFT));
        $byOrCode->assertStatus(200);
        $this->assertSame(1, $byOrCode->viewData('orders')->total());
        $this->assertSame($targetOrder->id, $byOrCode->viewData('orders')->first()->id);

        // Safe daterange fallback (valid MM/DD/YYYY - MM/DD/YYYY and malformed string must not crash)
        $byRange = $this->actingAsStaff($staff)->get('/new-backend/orders?daterange=' . urlencode('01/01/2026 - 01/31/2026'));
        $byRange->assertStatus(200);
        $this->assertSame(10, $byRange->viewData('orders')->total());

        $badRange = $this->actingAsStaff($staff)->get('/new-backend/orders?daterange=invalid-date-string');
        $badRange->assertStatus(200);

        // Legacy check0..check4 compatibility
        $legacyCheck = $this->actingAsStaff($staff)->get('/new-backend/orders?check3=1');
        $legacyCheck->assertStatus(200);
        $this->assertSame(2, $legacyCheck->viewData('orders')->total());

        // Filter quotations by quote_status=0 (16 records -> 2 pages) & verify query params preserved
        $filteredQuotes = $this->actingAsStaff($staff)->get('/new-backend/quotations?quote_status=0&quote_q=QuoteUser');
        $filteredQuotes->assertStatus(200);
        $quotesPaginator = $filteredQuotes->viewData('quotations');
        $this->assertSame(16, $quotesPaginator->total());
        $quoteNextUrl = $quotesPaginator->nextPageUrl();
        $this->assertNotNull($quoteNextUrl);
        $this->assertStringContainsString('quote_status=0', $quoteNextUrl);
        $this->assertStringContainsString('quote_q=QuoteUser', $quoteNextUrl);

        // Filter quotations by status=2
        $cancelledQuotes = $this->actingAsStaff($staff)->get('/new-backend/quotations?quote_status=2');
        $cancelledQuotes->assertStatus(200);
        $this->assertSame(2, $cancelledQuotes->viewData('quotations')->total());
    }

    public function test_http_method_and_csrf_enforcement_on_mutation_routes()
    {
        $staff = $this->createUser(['user_type' => 4]);

        // GET on POST-only status endpoints is rejected (404 via fallback) and causes zero mutations
        $this->actingAsStaff($staff)->get('/new-backend/order/1/status')->assertStatus(404);
        $this->actingAsStaff($staff)->get('/new-backend/orders/1/status')->assertStatus(404);
        $this->actingAsStaff($staff)->get('/new-backend/quotation/1/status')->assertStatus(404);
        $this->actingAsStaff($staff)->get('/new-backend/quotations/1/status')->assertStatus(404);
        $this->assertSame(0, AuditLog::whereIn('action', ['order_status_updated', 'quotation_status_updated'])->count());

        // Wrong HTTP methods on non-GET routes must return 405
        $this->actingAsStaff($staff)->put('/new-backend/order/1/status')->assertStatus(405);
        $this->actingAsStaff($staff)->put('/new-backend/orders/1/status')->assertStatus(405);
        $this->actingAsStaff($staff)->put('/new-backend/quotation/1/status')->assertStatus(405);
        $this->actingAsStaff($staff)->post('/new-backend/orders/1/print')->assertStatus(405);
        $this->actingAsStaff($staff)->delete('/new-backend/orders/create')->assertStatus(405);

        // Enable real VerifyCsrfToken check for this request to prove CSRF is enforced (419 without token)
        $this->app->instance(VerifyCsrfToken::class, new class($this->app, $this->app->make(\Illuminate\Contracts\Encryption\Encrypter::class)) extends VerifyCsrfToken {
            protected function runningUnitTests()
            {
                return false;
            }
        });

        $this->actingAsStaff($staff)
            ->post('/new-backend/orders', ['first_name' => 'NoCsrf'])
            ->assertStatus(419);

        $this->actingAsStaff($staff)
            ->post('/new-backend/quotations', ['name' => 'NoCsrf'])
            ->assertStatus(419);
    }
}
