<?php

namespace Tests\E2E\Orders;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Tests\E2E\E2ETestCase;
use Tests\E2E\Fixtures\CommerceMemberFixtures;

class Tier1OrdersTest extends E2ETestCase
{
    /**
     * Send an HTTP write request to a parameterized route using its registered verb.
     * Avoids E2ETestCase::sendWriteRequest() which only matches exact non-parameterized URIs.
     *
     * @param  array<string, mixed>  $data
     * @param  array<int, string>    $preferredMethods
     * @param  array<string, string> $headers
     * @return \Illuminate\Testing\TestResponse
     */
    protected function sendParameterizedWrite(
        string $uri,
        array $data = [],
        array $preferredMethods = ['PUT', 'PATCH', 'POST'],
        array $headers = []
    ) {
        $method = CommerceMemberFixtures::resolveHttpMethodForUri($uri, $preferredMethods);

        return $this->call(
            $method,
            $uri,
            $data,
            [],
            [],
            $this->transformHeadersToServerVars($headers)
        );
    }

    /**
     * Resolve orders index or dedicated quotations index if registered.
     */
    protected function quotationsIndexUrl(): string
    {
        return CommerceMemberFixtures::resolveFirstExistingUrl([
            '/new-backend/quotations',
            '/new-backend/orders',
        ], 'GET');
    }

    /* =========================================================================
     *  FEATURE #9: Orders CRUD & Print (6 tests)
     * ========================================================================= */

    public function test_orders_index_renders_orders_and_quotations_for_master_and_programmer(): void
    {
        $seeded = CommerceMemberFixtures::createOrder([
            'order_number' => 'ORD-T1-IDX1',
            'first_name' => 'Kittisak',
            'last_name' => 'OrdersView',
            'sub_total' => 2000.0,
            'vat' => 140.0,
            'total_cost' => 2140.0,
            'status' => 0,
        ]);
        $quote = CommerceMemberFixtures::createQuotation([
            'name' => 'QuoteIdxClient',
            'company' => 'QuoteIdxCorp',
            'status' => 0,
        ]);

        foreach ([4, 8] as $role) {
            $this->actingAsRole($role);

            $response = $this->get('/new-backend/orders');
            $response->assertStatus(200);
            $response->assertSee($seeded['order']->order_number);
            $response->assertSee('Kittisak');
            $response->assertSee($quote->name);
        }
    }

    public function test_create_order_persists_purchase_order_items_computes_vat_and_logs_audit(): void
    {
        $admin = $this->actingAsMaster();
        $member = CommerceMemberFixtures::createMember([
            'email' => 'order.buyer@duckriders.test',
            'phone' => '0891112233',
        ]);
        $product = CommerceMemberFixtures::createProduct([
            'name' => 'Turbine Pump X1',
            'sale_price' => 1500.0,
        ]);

        $createUrl = CommerceMemberFixtures::resolveParameterizedUrl(
            ['new-backend.orders.create'],
            [],
            '/new-backend/orders/create'
        );
        $createPage = $this->get($createUrl);
        $createPage->assertStatus(200);
        $createPage->assertSee('<form', false);
        $createPage->assertSee('name="_token"', false);

        $storeUrl = CommerceMemberFixtures::resolveParameterizedUrl(
            ['new-backend.orders.store'],
            [],
            '/new-backend/orders'
        );

        $response = $this->post($storeUrl, [
            '_token' => $this->csrfToken(),
            'user_id' => $member->id,
            'first_name' => 'Somying',
            'last_name' => 'Buyer',
            'address1' => '88/12 Rama 4 Rd',
            'address2' => 'Khlong Toei',
            'address3' => 'Bangkok',
            'postcode' => '10110',
            'phone' => '0891112233',
            'email' => 'order.buyer@duckriders.test',
            'status' => 0,
            'items' => [
                [
                    'product_id' => $product->id,
                    'id' => $product->id,
                    'amount' => 2,
                ],
            ],
        ]);

        $this->assertTrue(
            in_array($response->getStatusCode(), [200, 201, 302], true),
            'Expected order creation to succeed with 200/201/302, got ' . $response->getStatusCode()
        );

        $order = DB::table('purchase_order')
            ->where('first_name', 'Somying')
            ->where('last_name', 'Buyer')
            ->orderByDesc('id')
            ->first();

        $this->assertNotNull($order, 'Expected purchase_order row to be persisted.');
        $this->assertEquals(3000.0, (float) $order->sub_total);
        $this->assertEquals(210.0, (float) $order->vat);
        $this->assertEquals(3210.0, (float) $order->total_cost);

        $this->assertDatabaseHas('relate_order_product', [
            'purchase_order_id' => $order->id,
            'product_id' => $product->id,
            'amount' => 2,
        ]);

        $auditRows = DB::table('audit_logs')->where('user_id', $admin->id)->get();
        $this->assertGreaterThanOrEqual(1, $auditRows->count());
        $hasOrderCreateAudit = $auditRows->contains(function ($row) {
            return strpos((string) $row->action, 'order') !== false;
        });
        $this->assertTrue($hasOrderCreateAudit, 'Expected an order-related audit log entry.');

        foreach ($auditRows as $row) {
            $details = (string) $row->details;
            $this->assertStringNotContainsString('order.buyer@duckriders.test', $details);
            $this->assertStringNotContainsString('0891112233', $details);
            $this->assertStringNotContainsString('88/12 Rama 4 Rd', $details);
        }
    }

    public function test_view_order_deep_detail_displays_customer_shipping_items_and_pay_slip(): void
    {
        $this->actingAsProgrammer();

        $productA = CommerceMemberFixtures::createProduct([
            'name' => 'Aerator Model Alpha',
            'model_name' => 'AL-900',
            'sale_price' => 1000.0,
        ]);
        $productB = CommerceMemberFixtures::createProduct([
            'name' => 'Diffuser Nozzle Beta',
            'model_name' => 'BN-200',
            'sale_price' => 500.0,
        ]);

        $created = CommerceMemberFixtures::createOrder([
            'order_number' => 'ORD-DET-001',
            'first_name' => 'Niran',
            'last_name' => 'DetailTest',
            'address1' => '45/7 Phahonyothin Rd',
            'address2' => 'Chatuchak',
            'address3' => 'Bangkok',
            'postcode' => '10900',
            'phone' => '0845556677',
            'email' => 'niran.detail@duckriders.test',
            'img_pay_slip' => 'slip_niran_001.jpg',
            'status' => 1,
        ], [
            ['product' => $productA, 'amount' => 2, 'price' => 1000.0],
            ['product' => $productB, 'amount' => 1, 'price' => 500.0],
        ]);
        $order = $created['order'];

        $showUrl = CommerceMemberFixtures::resolveParameterizedUrl(
            ['new-backend.orders.show'],
            [$order->id],
            '/new-backend/orders/' . $order->id
        );

        $response = $this->get($showUrl);
        $response->assertStatus(200);
        $response->assertSee($order->order_number);
        $response->assertSee('Niran');
        $response->assertSee('DetailTest');
        $response->assertSee('45/7 Phahonyothin Rd');
        $response->assertSee('10900');
        $response->assertSee('Aerator Model Alpha');
        $response->assertSee('AL-900');
        $response->assertSee('Diffuser Nozzle Beta');
        $response->assertSee('slip_niran_001.jpg');

        $html = $response->getContent();
        $this->assertTrue(
            strpos($html, '2,500') !== false || strpos($html, '2500') !== false,
            'Expected subtotal 2500 to appear on order detail page.'
        );
        $this->assertTrue(
            strpos($html, '175') !== false,
            'Expected 7% VAT (175) to appear on order detail page.'
        );
        $this->assertTrue(
            strpos($html, '2,675') !== false || strpos($html, '2675') !== false,
            'Expected total_cost (2675) to appear on order detail page.'
        );
    }

    public function test_update_order_and_status_persists_changes_and_updates_nav_badge(): void
    {
        $this->actingAsMaster();

        $product = CommerceMemberFixtures::createProduct(['sale_price' => 1200.0]);
        $created = CommerceMemberFixtures::createOrder([
            'first_name' => 'BeforeOrder',
            'last_name' => 'Customer',
            'address1' => '11 Old Street',
            'status' => 0,
        ], [
            ['product' => $product, 'amount' => 1, 'price' => 1200.0],
        ]);
        $order = $created['order'];

        $beforeDashboard = $this->get('/new-backend/dashboard')->assertStatus(200);
        $this->assertSame(1, (int) $beforeDashboard->viewData('navBadges')['new_orders']);

        $editUrl = CommerceMemberFixtures::resolveParameterizedUrl(
            ['new-backend.orders.edit'],
            [$order->id],
            '/new-backend/orders/' . $order->id . '/edit'
        );
        $editPage = $this->get($editUrl);
        $editPage->assertStatus(200);
        $editPage->assertSee('name="_token"', false);

        $updateUrl = CommerceMemberFixtures::resolveParameterizedUrl(
            ['new-backend.orders.update'],
            [$order->id],
            '/new-backend/orders/' . $order->id
        );
        $updateRes = $this->sendParameterizedWrite($updateUrl, [
            '_token' => $this->csrfToken(),
            'first_name' => 'AfterOrder',
            'last_name' => 'Updated',
            'address1' => '99 New Avenue',
            'address2' => 'Sathorn',
            'address3' => 'Bangkok',
            'postcode' => '10120',
            'phone' => '0898887766',
            'email' => $order->email,
            'status' => 1,
            'items' => [
                ['product_id' => $product->id, 'id' => $product->id, 'amount' => 2],
            ],
        ]);

        $this->assertTrue(in_array($updateRes->getStatusCode(), [200, 302], true));
        $this->assertDatabaseHas('purchase_order', [
            'id' => $order->id,
            'first_name' => 'AfterOrder',
            'address1' => '99 New Avenue',
        ]);

        $updatedOrder = DB::table('purchase_order')->where('id', $order->id)->first();
        $this->assertNotNull($updatedOrder);
        $this->assertEquals(2400.0, (float) $updatedOrder->sub_total);
        $this->assertEquals(168.0, (float) $updatedOrder->vat);
        $this->assertEquals(2568.0, (float) $updatedOrder->total_cost);

        $this->assertDatabaseHas('relate_order_product', [
            'purchase_order_id' => $order->id,
            'product_id' => $product->id,
            'amount' => 2,
        ]);
        $this->assertSame(1, DB::table('relate_order_product')->where('purchase_order_id', $order->id)->count());

        foreach ([1, 2, 3] as $nextStatus) {
            $statusRes = $this->postJson('/new-backend/order/' . $order->id . '/status', [
                '_token' => $this->csrfToken(),
                'status' => $nextStatus,
            ]);
            $statusRes->assertStatus(200)->assertJson([
                'ok' => true,
                'status' => $nextStatus,
            ]);
            $this->assertDatabaseHas('purchase_order', [
                'id' => $order->id,
                'status' => $nextStatus,
            ]);
        }

        $afterDashboard = $this->get('/new-backend/dashboard')->assertStatus(200);
        $this->assertSame(0, (int) $afterDashboard->viewData('navBadges')['new_orders']);
        $this->assertAuditLogExists('order_status_updated', ['target_id' => (string) $order->id]);
    }

    public function test_print_order_invoice_renders_printable_document_with_totals(): void
    {
        $this->actingAsMaster();

        $product = CommerceMemberFixtures::createProduct([
            'name' => 'Printable Jet Blower',
            'model_name' => 'PJB-77',
            'sale_price' => 2000.0,
        ]);
        $created = CommerceMemberFixtures::createOrder([
            'order_number' => 'ORD-PRT-001',
            'first_name' => 'Pranee',
            'last_name' => 'Invoice',
            'address1' => '55 Silom Rd',
        ], [
            ['product' => $product, 'amount' => 3, 'price' => 2000.0],
        ]);
        $order = $created['order'];

        $printUrl = CommerceMemberFixtures::resolveParameterizedUrl(
            ['new-backend.orders.print'],
            [$order->id],
            '/new-backend/orders/' . $order->id . '/print'
        );

        $response = $this->get($printUrl);
        $response->assertStatus(200);
        $response->assertSee($order->order_number);
        $response->assertSee('Pranee');
        $response->assertSee('55 Silom Rd');
        $response->assertSee('Printable Jet Blower');

        $html = $response->getContent();
        $this->assertTrue(
            strpos($html, '6,000') !== false || strpos($html, '6000') !== false,
            'Expected subtotal 6000 on printable invoice.'
        );
        $this->assertTrue(
            strpos($html, '420') !== false,
            'Expected 7% VAT (420) on printable invoice.'
        );
        $this->assertTrue(
            strpos($html, '6,420') !== false || strpos($html, '6420') !== false,
            'Expected total 6420 on printable invoice.'
        );
        $this->assertTrue(
            stripos($html, 'print') !== false || strpos($html, 'พิมพ์') !== false,
            'Expected print trigger or print stylesheet marker on printable invoice.'
        );
    }

    public function test_delete_order_removes_purchase_order_and_relate_order_product_rows(): void
    {
        $admin = $this->actingAsProgrammer();

        $created = CommerceMemberFixtures::createOrder([
            'order_number' => 'ORD-DEL-001',
        ]);
        $order = $created['order'];

        $this->assertDatabaseHas('purchase_order', ['id' => $order->id]);
        $this->assertDatabaseHas('relate_order_product', ['purchase_order_id' => $order->id]);

        $deleteUrl = CommerceMemberFixtures::resolveParameterizedUrl(
            ['new-backend.orders.destroy'],
            [$order->id],
            '/new-backend/orders/' . $order->id
        );

        $response = $this->delete($deleteUrl, [
            '_token' => $this->csrfToken(),
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [200, 302], true));
        $this->assertDatabaseMissing('purchase_order', ['id' => $order->id]);
        $this->assertDatabaseMissing('relate_order_product', ['purchase_order_id' => $order->id]);

        $deletedAudit = DB::table('audit_logs')
            ->where('user_id', $admin->id)
            ->where('target_id', (string) $order->id)
            ->exists();
        $this->assertTrue($deletedAudit, 'Expected audit log entry when order is deleted.');
    }

    /* =========================================================================
     *  FEATURE #10: Quotations CRUD & Print (6 tests)
     * ========================================================================= */

    public function test_create_solution_and_product_quotations_persists_records_and_logs_audit(): void
    {
        $admin = $this->actingAsMaster();
        $solution = CommerceMemberFixtures::createSolution(['name' => 'Turnkey Pump Line S1']);
        $product = CommerceMemberFixtures::createProduct(['name' => 'Quoted Air Pump P1']);

        $createUrl = CommerceMemberFixtures::resolveParameterizedUrl(
            ['new-backend.quotations.create'],
            [],
            '/new-backend/quotations/create'
        );
        $createRes = $this->get($createUrl);
        $createRes->assertStatus(200);
        $createRes->assertSee('name="_token"', false);

        $storeUrl = CommerceMemberFixtures::resolveParameterizedUrl(
            ['new-backend.quotations.store'],
            [],
            '/new-backend/quotations'
        );

        $solRes = $this->post($storeUrl, [
            '_token' => $this->csrfToken(),
            'name' => 'Ananda SolutionReq',
            'email' => 'ananda.sol@duckriders.test',
            'phone' => '0812223344',
            'company' => 'Siam Engineering Co.',
            'quote_type' => 'solution',
            'solution_id' => $solution->id,
            'detail' => 'Need 2-phase pump installation',
            'status' => 0,
        ]);
        $this->assertTrue(in_array($solRes->getStatusCode(), [200, 201, 302], true));

        $prodRes = $this->post($storeUrl, [
            '_token' => $this->csrfToken(),
            'name' => 'Boonchu ProductReq',
            'email' => 'boonchu.prod@duckriders.test',
            'phone' => '0823334455',
            'company' => 'Aqua Farm Group',
            'quote_type' => 'product',
            'solution_id' => 0,
            'detail' => 'Bulk blower pricing request',
            'items' => [
                ['product_id' => $product->id, 'id' => $product->id, 'amount' => 5],
            ],
            'status' => 0,
        ]);
        $this->assertTrue(in_array($prodRes->getStatusCode(), [200, 201, 302], true));

        $this->assertDatabaseHas('quatation', [
            'name' => 'Ananda SolutionReq',
            'quote_type' => 'solution',
            'solution_id' => $solution->id,
            'status' => 0,
        ]);

        $prodQuote = DB::table('quatation')->where('name', 'Boonchu ProductReq')->first();
        $this->assertNotNull($prodQuote);
        $this->assertSame('product', $prodQuote->quote_type);
        $decoded = json_decode((string) $prodQuote->items_json, true);
        $this->assertIsArray($decoded);
        $this->assertNotEmpty($decoded);

        $auditRows = DB::table('audit_logs')->where('user_id', $admin->id)->get();
        $this->assertGreaterThanOrEqual(2, $auditRows->count());
        foreach ($auditRows as $row) {
            $details = (string) $row->details;
            $this->assertStringNotContainsString('ananda.sol@duckriders.test', $details);
            $this->assertStringNotContainsString('0812223344', $details);
            $this->assertStringNotContainsString('boonchu.prod@duckriders.test', $details);
        }
    }

    public function test_view_quotation_deep_detail_renders_solution_and_product_items(): void
    {
        $this->actingAsProgrammer();

        $solution = CommerceMemberFixtures::createSolution(['name' => 'Robotic Welder RW-5']);
        $solQuote = CommerceMemberFixtures::createQuotation([
            'name' => 'SolDetailRequester',
            'company' => 'SolCorp Ltd',
            'quote_type' => 'solution',
            'solution_id' => $solution->id,
            'detail' => 'Custom 220V power spec',
        ]);

        $prod = CommerceMemberFixtures::createProduct(['name' => 'Submersible Pump SP-9']);
        $prodQuote = CommerceMemberFixtures::createQuotation([
            'name' => 'ProdDetailRequester',
            'company' => 'ProdCorp Ltd',
            'quote_type' => 'product',
            'solution_id' => 0,
            'items' => [
                [
                    'id' => $prod->id,
                    'name' => $prod->name,
                    'brand' => 'DuckBrand',
                    'type' => 'Pumps',
                    'amount' => 7,
                ],
            ],
            'detail' => 'Delivery to Chiang Mai',
        ]);

        $solShowUrl = CommerceMemberFixtures::resolveParameterizedUrl(
            ['new-backend.quotations.show'],
            [$solQuote->id],
            '/new-backend/quotations/' . $solQuote->id
        );
        $solView = $this->get($solShowUrl);
        $solView->assertStatus(200);
        $solView->assertSee('SolDetailRequester');
        $solView->assertSee('SolCorp Ltd');
        $solView->assertSee('Robotic Welder RW-5');
        $solView->assertSee('Custom 220V power spec');

        $prodShowUrl = CommerceMemberFixtures::resolveParameterizedUrl(
            ['new-backend.quotations.show'],
            [$prodQuote->id],
            '/new-backend/quotations/' . $prodQuote->id
        );
        $prodView = $this->get($prodShowUrl);
        $prodView->assertStatus(200);
        $prodView->assertSee('ProdDetailRequester');
        $prodView->assertSee('Submersible Pump SP-9');
        $prodView->assertSee('7');
    }

    public function test_update_quotation_details_and_items_persists_changes(): void
    {
        $admin = $this->actingAsMaster();
        $product = CommerceMemberFixtures::createProduct(['name' => 'Updated Quote Blower']);

        $quotation = CommerceMemberFixtures::createQuotation([
            'name' => 'BeforeQuoteName',
            'company' => 'BeforeQuoteCo',
            'quote_type' => 'product',
            'detail' => 'Old requirement',
            'status' => 0,
        ]);

        $editUrl = CommerceMemberFixtures::resolveParameterizedUrl(
            ['new-backend.quotations.edit'],
            [$quotation->id],
            '/new-backend/quotations/' . $quotation->id . '/edit'
        );
        $editPage = $this->get($editUrl);
        $editPage->assertStatus(200);
        $editPage->assertSee('name="_token"', false);

        $updateUrl = CommerceMemberFixtures::resolveParameterizedUrl(
            ['new-backend.quotations.update'],
            [$quotation->id],
            '/new-backend/quotations/' . $quotation->id
        );
        $response = $this->sendParameterizedWrite($updateUrl, [
            '_token' => $this->csrfToken(),
            'name' => 'AfterQuoteName',
            'email' => $quotation->email,
            'phone' => '0897776655',
            'company' => 'AfterQuoteCo',
            'quote_type' => 'product',
            'detail' => 'Updated requirement with 5 units',
            'status' => 2,
            'items' => [
                ['product_id' => $product->id, 'id' => $product->id, 'amount' => 5],
            ],
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [200, 302], true));
        $this->assertDatabaseHas('quatation', [
            'id' => $quotation->id,
            'name' => 'AfterQuoteName',
            'company' => 'AfterQuoteCo',
            'detail' => 'Updated requirement with 5 units',
            'status' => 2,
        ]);

        $this->assertTrue(
            DB::table('audit_logs')
                ->where('user_id', $admin->id)
                ->where('target_id', (string) $quotation->id)
                ->exists(),
            'Expected audit log for quotation update.'
        );
    }

    public function test_quotation_quick_status_update_supports_all_statuses_0_1_2(): void
    {
        $this->actingAsProgrammer();

        $quotation = CommerceMemberFixtures::createQuotation(['status' => 0]);

        $beforeDash = $this->get('/new-backend/dashboard')->assertStatus(200);
        $this->assertSame(1, (int) $beforeDash->viewData('navBadges')['quotations']);

        foreach ([1, 2, 0] as $status) {
            $res = $this->postJson('/new-backend/quotation/' . $quotation->id . '/status', [
                '_token' => $this->csrfToken(),
                'status' => $status,
            ]);
            $res->assertStatus(200)->assertJson([
                'ok' => true,
                'status' => $status,
            ]);
            $this->assertDatabaseHas('quatation', [
                'id' => $quotation->id,
                'status' => $status,
            ]);
        }

        $this->postJson('/new-backend/quotation/' . $quotation->id . '/status', [
            '_token' => $this->csrfToken(),
            'status' => 2,
        ])->assertStatus(200);

        $afterDash = $this->get('/new-backend/dashboard')->assertStatus(200);
        $this->assertSame(0, (int) $afterDash->viewData('navBadges')['quotations']);
        $this->assertAuditLogExists('quotation_status_updated', ['target_id' => (string) $quotation->id]);
    }

    public function test_print_quotation_renders_printable_quote_document(): void
    {
        $this->actingAsMaster();

        $solution = CommerceMemberFixtures::createSolution(['name' => 'Printable CNC Mill M2']);
        $quotation = CommerceMemberFixtures::createQuotation([
            'name' => 'Chatchai PrintQuote',
            'company' => 'PrintQuote Industries',
            'quote_type' => 'solution',
            'solution_id' => $solution->id,
            'detail' => 'Include 1-year onsite warranty',
            'status' => 1,
        ]);

        $printUrl = CommerceMemberFixtures::resolveParameterizedUrl(
            ['new-backend.quotations.print'],
            [$quotation->id],
            '/new-backend/quotations/' . $quotation->id . '/print'
        );

        $response = $this->get($printUrl);
        $response->assertStatus(200);
        $response->assertSee('Chatchai PrintQuote');
        $response->assertSee('PrintQuote Industries');
        $response->assertSee('Printable CNC Mill M2');
        $response->assertSee('Include 1-year onsite warranty');

        $html = $response->getContent();
        $this->assertTrue(
            stripos($html, 'print') !== false || strpos($html, 'พิมพ์') !== false,
            'Expected print trigger or print stylesheet marker on printable quotation.'
        );
    }

    public function test_delete_quotation_removes_record_and_logs_audit(): void
    {
        $admin = $this->actingAsProgrammer();

        $quotation = CommerceMemberFixtures::createQuotation([
            'name' => 'QuoteToDelete',
        ]);

        $this->assertDatabaseHas('quatation', ['id' => $quotation->id]);

        $deleteUrl = CommerceMemberFixtures::resolveParameterizedUrl(
            ['new-backend.quotations.destroy'],
            [$quotation->id],
            '/new-backend/quotations/' . $quotation->id
        );

        $response = $this->delete($deleteUrl, [
            '_token' => $this->csrfToken(),
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [200, 302], true));
        $this->assertDatabaseMissing('quatation', ['id' => $quotation->id]);
        $this->assertTrue(
            DB::table('audit_logs')
                ->where('user_id', $admin->id)
                ->where('target_id', (string) $quotation->id)
                ->exists(),
            'Expected audit log entry when quotation is deleted.'
        );
    }

    /* =========================================================================
     *  FEATURE #11: Orders Server Pagination & Filtering (5 tests)
     * ========================================================================= */

    public function test_orders_list_paginates_server_side_across_pages(): void
    {
        $this->actingAsMaster();

        CommerceMemberFixtures::seedOrdersDataset(30);

        $page1 = $this->get('/new-backend/orders');
        $page1->assertStatus(200);
        $page1Html = $page1->getContent();

        // Newest order (#30) should be visible on page 1, oldest (#1) pushed to page 2
        $this->assertStringContainsString('ORD-DS-0030', $page1Html);
        $this->assertStringNotContainsString('ORD-DS-0001', $page1Html);

        $matched = preg_match('/href=["\']([^"\']*orders_page=2[^"\']*)["\']/i', $page1Html, $matches);
        if ($matched !== 1) {
            $matched = preg_match('/href=["\']([^"\']*[?&]page=2[^"\']*)["\']/i', $page1Html, $matches);
        }
        $this->assertSame(1, $matched, 'Expected pagination link for orders page 2 in rendered HTML.');

        $rawHref = html_entity_decode($matches[1], ENT_QUOTES, 'UTF-8');
        $parsed = parse_url($rawHref);
        $page2Url = ($parsed['path'] ?? '/new-backend/orders')
            . (isset($parsed['query']) ? ('?' . $parsed['query']) : '');

        $page2 = $this->get($page2Url);
        $page2->assertStatus(200);
        $page2Html = $page2->getContent();
        $this->assertStringNotContainsString('ORD-DS-0030', $page2Html);
        $this->assertStringContainsString('ORD-DS-0001', $page2Html);
    }

    public function test_orders_filter_by_order_number_and_customer_search(): void
    {
        $this->actingAsProgrammer();

        $target = CommerceMemberFixtures::createOrder([
            'order_number' => 'ORD-MATCH-909',
            'first_name' => 'SearchTargetFirst',
            'last_name' => 'UniqueBuyer',
        ]);
        $other = CommerceMemberFixtures::createOrder([
            'order_number' => 'ORD-OTHER-101',
            'first_name' => 'UnrelatedPerson',
            'last_name' => 'Noise',
        ]);

        // Assert non-queried attributes of matching row so echoed <input value="..."> cannot pass falsely
        $byNumber = $this->get('/new-backend/orders?order_number=ORD-MATCH-909&search=ORD-MATCH-909');
        $byNumber->assertStatus(200);
        $byNumber->assertSee('SearchTargetFirst');
        $byNumber->assertSee('UniqueBuyer');
        $byNumber->assertDontSee($other['order']->order_number);
        $byNumber->assertDontSee('UnrelatedPerson');

        $byCustomer = $this->get('/new-backend/orders?order_number=SearchTargetFirst&search=SearchTargetFirst');
        $byCustomer->assertStatus(200);
        $byCustomer->assertSee($target['order']->order_number);
        $byCustomer->assertSee('UniqueBuyer');
        $byCustomer->assertDontSee($other['order']->order_number);
        $byCustomer->assertDontSee('UnrelatedPerson');
    }

    public function test_orders_filter_by_status_checkboxes_or_status_param(): void
    {
        $this->actingAsMaster();

        $status0 = CommerceMemberFixtures::createOrder(['order_number' => 'ORD-ST-000', 'status' => 0]);
        $status2 = CommerceMemberFixtures::createOrder(['order_number' => 'ORD-ST-002', 'status' => 2]);
        $status3 = CommerceMemberFixtures::createOrder(['order_number' => 'ORD-ST-003', 'status' => 3]);
        $status4 = CommerceMemberFixtures::createOrder(['order_number' => 'ORD-ST-004', 'status' => 4]);

        $res = $this->get('/new-backend/orders?check0=1&check2=1&statuses[]=0&statuses[]=2');
        $res->assertStatus(200);
        $res->assertSee($status0['order']->order_number);
        $res->assertSee($status2['order']->order_number);
        $res->assertDontSee($status3['order']->order_number);
        $res->assertDontSee($status4['order']->order_number);
    }

    public function test_orders_filter_by_date_range_narrows_results(): void
    {
        $this->actingAsProgrammer();

        $today = Carbon::now();
        $oldDate = Carbon::now()->subDays(30);

        $recent = CommerceMemberFixtures::createOrder([
            'order_number' => 'ORD-DATE-NEW',
            'created_at' => $today,
            'updated_at' => $today,
        ]);
        $old = CommerceMemberFixtures::createOrder([
            'order_number' => 'ORD-DATE-OLD',
            'created_at' => $oldDate,
            'updated_at' => $oldDate,
        ]);

        $fromSlash = $today->copy()->subDays(2)->format('m/d/Y');
        $toSlash = $today->copy()->addDay()->format('m/d/Y');
        $fromIso = $today->copy()->subDays(2)->format('Y-m-d');
        $toIso = $today->copy()->addDay()->format('Y-m-d');

        $query = http_build_query([
            'daterange' => $fromSlash . ' - ' . $toSlash,
            'date_from' => $fromIso,
            'date_to' => $toIso,
        ]);

        $res = $this->get('/new-backend/orders?' . $query);
        $res->assertStatus(200);
        $res->assertSee($recent['order']->order_number);
        $res->assertDontSee($old['order']->order_number);
    }

    public function test_quotations_filter_by_status_0_1_2_and_pagination(): void
    {
        $this->actingAsMaster();

        $q0 = CommerceMemberFixtures::createQuotation(['name' => 'QuoteFilterPending', 'status' => 0]);
        $q1 = CommerceMemberFixtures::createQuotation(['name' => 'QuoteFilterReplied', 'status' => 1]);
        $q2 = CommerceMemberFixtures::createQuotation(['name' => 'QuoteFilterClosed', 'status' => 2]);

        $baseUrl = $this->quotationsIndexUrl();

        $res0 = $this->get($baseUrl . '?status=0&quote_status=0');
        $res0->assertStatus(200);
        $res0->assertSee($q0->name);
        $res0->assertDontSee($q1->name);
        $res0->assertDontSee($q2->name);

        $res2 = $this->get($baseUrl . '?status=2&quote_status=2');
        $res2->assertStatus(200);
        $res2->assertSee($q2->name);
        $res2->assertDontSee($q0->name);

        $resAll = $this->get($baseUrl . '?status=-1&quote_status=-1');
        $resAll->assertStatus(200);
        $resAll->assertSee($q0->name);
        $resAll->assertSee($q1->name);
        $resAll->assertSee($q2->name);

        // Seed >= 30 quotations to verify genuine multi-page pagination
        CommerceMemberFixtures::seedQuotationsDataset(30);

        $qPage1 = $this->get($baseUrl);
        $qPage1->assertStatus(200);
        $qPage1Html = $qPage1->getContent();

        $this->assertStringContainsString('QuoteSet Client 30', $qPage1Html);
        $this->assertNotSame(1, preg_match('/QuoteSet Client 1(?![0-9])/', $qPage1Html));

        $matched = preg_match('/href=["\']([^"\']*quotes_page=2[^"\']*)["\']/i', $qPage1Html, $matches);
        if ($matched !== 1) {
            $matched = preg_match('/href=["\']([^"\']*[?&]page=2[^"\']*)["\']/i', $qPage1Html, $matches);
        }
        $this->assertSame(1, $matched, 'Expected pagination link for quotations page 2 in rendered HTML.');

        $rawHref = html_entity_decode($matches[1], ENT_QUOTES, 'UTF-8');
        $parsed = parse_url($rawHref);
        $qPage2Url = ($parsed['path'] ?? $baseUrl)
            . (isset($parsed['query']) ? ('?' . $parsed['query']) : '');

        $qPage2 = $this->get($qPage2Url);
        $qPage2->assertStatus(200);
        $qPage2Html = $qPage2->getContent();
        $this->assertStringNotContainsString('QuoteSet Client 30', $qPage2Html);
        $this->assertSame(
            1,
            preg_match('/QuoteSet Client 1(?![0-9])/', $qPage2Html),
            'Expected older quotation QuoteSet Client 1 to appear on quotations page 2.'
        );
    }
}
