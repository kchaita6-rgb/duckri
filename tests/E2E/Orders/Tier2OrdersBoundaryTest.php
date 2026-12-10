<?php

namespace Tests\E2E\Orders;

use Illuminate\Support\Facades\DB;
use Tests\E2E\E2ETestCase;
use Tests\E2E\Fixtures\CommerceMemberFixtures;

class Tier2OrdersBoundaryTest extends E2ETestCase
{
    /**
     * Send an HTTP write request to a parameterized route using its registered verb.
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
     * Assert that both missing and invalid CSRF tokens are rejected with HTTP 419.
     *
     * @param  array<string, mixed> $payload
     */
    protected function verifyCsrfRejected(string $method, string $uri, array $payload = []): void
    {
        $cleanPayload = $payload;
        unset($cleanPayload['_token']);

        $this->withCsrfProtection();

        try {
            $missingRes = $this->call($method, $uri, $cleanPayload);
            $missingRes->assertStatus(419);

            $invalidPayload = array_merge($cleanPayload, ['_token' => 'invalid-csrf-token-xyz']);
            $invalidRes = $this->call($method, $uri, $invalidPayload);
            $invalidRes->assertStatus(419);
        } finally {
            $this->withoutCsrfProtection();
        }
    }

    protected function quotationsIndexUrl(): string
    {
        return CommerceMemberFixtures::resolveFirstExistingUrl([
            '/new-backend/quotations',
            '/new-backend/orders',
        ], 'GET');
    }

    /* =========================================================================
     *  FEATURE #9: Orders Boundaries & Security (6 tests)
     * ========================================================================= */

    public function test_order_create_and_update_reject_invalid_payloads_and_unknown_products(): void
    {
        $this->actingAsMaster();

        $storeUrl = CommerceMemberFixtures::resolveParameterizedUrl(
            ['new-backend.orders.store'],
            [],
            '/new-backend/orders'
        );

        // Missing customer fields and invalid items (non-existent product_id, amount <= 0)
        $badCreate = $this->post($storeUrl, [
            '_token' => $this->csrfToken(),
            'first_name' => '',
            'last_name' => '',
            'email' => 'not-an-email',
            'items' => [
                ['product_id' => 999999, 'id' => 999999, 'amount' => 0],
            ],
        ]);

        $this->assertTrue(in_array($badCreate->getStatusCode(), [302, 422], true));
        $this->assertSame(0, DB::table('purchase_order')->count());
        $this->assertSame(0, DB::table('relate_order_product')->count());

        // Invalid update must leave existing order unchanged
        $existing = CommerceMemberFixtures::createOrder(['first_name' => 'IntactName']);
        $order = $existing['order'];

        $updateUrl = CommerceMemberFixtures::resolveParameterizedUrl(
            ['new-backend.orders.update'],
            [$order->id],
            '/new-backend/orders/' . $order->id
        );
        $badUpdate = $this->sendParameterizedWrite($updateUrl, [
            '_token' => $this->csrfToken(),
            'first_name' => '',
            'email' => 'invalid-email',
            'items' => [
                ['product_id' => 999999, 'id' => 999999, 'amount' => -3],
            ],
        ]);

        $this->assertTrue(in_array($badUpdate->getStatusCode(), [302, 422], true));
        $this->assertSame('IntactName', DB::table('purchase_order')->where('id', $order->id)->value('first_name'));
    }

    public function test_order_status_rejects_out_of_range_and_non_integer_values(): void
    {
        $this->actingAsProgrammer();

        $created = CommerceMemberFixtures::createOrder(['status' => 1]);
        $order = $created['order'];

        foreach ([-1, 5, 99, 'shipped', ''] as $invalidStatus) {
            $res = $this->postJson('/new-backend/order/' . $order->id . '/status', [
                '_token' => $this->csrfToken(),
                'status' => $invalidStatus,
            ]);
            $res->assertStatus(422);
            $this->assertSame(1, (int) DB::table('purchase_order')->where('id', $order->id)->value('status'));
        }
    }

    public function test_order_endpoints_return_404_for_nonexistent_order_id(): void
    {
        $this->actingAsMaster();
        $missingId = 999999;

        $this->get('/new-backend/orders/' . $missingId)->assertStatus(404);
        $this->get('/new-backend/orders/' . $missingId . '/edit')->assertStatus(404);
        $this->get('/new-backend/orders/' . $missingId . '/print')->assertStatus(404);

        $updateUrl = '/new-backend/orders/' . $missingId;
        $this->sendParameterizedWrite($updateUrl, [
            '_token' => $this->csrfToken(),
            'first_name' => 'Ghost',
            'last_name' => 'Order',
            'email' => 'ghost@duckriders.test',
            'status' => 0,
        ])->assertStatus(404);

        $this->delete('/new-backend/orders/' . $missingId, [
            '_token' => $this->csrfToken(),
        ])->assertStatus(404);

        $this->postJson('/new-backend/order/' . $missingId . '/status', [
            '_token' => $this->csrfToken(),
            'status' => 1,
        ])->assertStatus(404);
    }

    public function test_order_mutations_reject_missing_or_invalid_csrf_with_419(): void
    {
        $this->actingAsProgrammer();

        $product = CommerceMemberFixtures::createProduct();
        $created = CommerceMemberFixtures::createOrder();
        $order = $created['order'];

        $storeUrl = CommerceMemberFixtures::resolveParameterizedUrl(
            ['new-backend.orders.store'],
            [],
            '/new-backend/orders'
        );
        $this->verifyCsrfRejected('POST', $storeUrl, [
            'first_name' => 'CsrfTest',
            'last_name' => 'Order',
            'email' => 'csrf.order@duckriders.test',
            'phone' => '0811111111',
            'address1' => '1 Test Rd',
            'postcode' => '10110',
            'items' => [['product_id' => $product->id, 'id' => $product->id, 'amount' => 1]],
        ]);

        $updateUrl = CommerceMemberFixtures::resolveParameterizedUrl(
            ['new-backend.orders.update'],
            [$order->id],
            '/new-backend/orders/' . $order->id
        );
        $updateMethod = CommerceMemberFixtures::resolveHttpMethodForUri($updateUrl, ['PUT', 'PATCH', 'POST']);
        $this->verifyCsrfRejected($updateMethod, $updateUrl, [
            'first_name' => 'CsrfUpdate',
            'last_name' => 'Order',
            'email' => $order->email,
            'status' => 1,
        ]);

        $this->verifyCsrfRejected('POST', '/new-backend/order/' . $order->id . '/status', [
            'status' => 2,
        ]);

        $deleteUrl = CommerceMemberFixtures::resolveParameterizedUrl(
            ['new-backend.orders.destroy'],
            [$order->id],
            '/new-backend/orders/' . $order->id
        );
        $this->verifyCsrfRejected('DELETE', $deleteUrl);
        $this->assertDatabaseHas('purchase_order', ['id' => $order->id]);
    }

    public function test_unauthenticated_and_customer_role_1_cannot_access_or_mutate_orders(): void
    {
        $product = CommerceMemberFixtures::createProduct();
        $created = CommerceMemberFixtures::createOrder(['status' => 0]);
        $order = $created['order'];

        // 1. Unauthenticated guest
        $this->get('/new-backend/orders')->assertStatus(302)->assertRedirect('/new-backend-login');
        $this->get('/new-backend/orders/' . $order->id)->assertStatus(302)->assertRedirect('/new-backend-login');
        $this->get('/new-backend/orders/' . $order->id . '/print')->assertStatus(302)->assertRedirect('/new-backend-login');
        $this->post('/new-backend/orders', ['first_name' => 'Hack'])->assertStatus(302)->assertRedirect('/new-backend-login');
        $this->delete('/new-backend/orders/' . $order->id)->assertStatus(302)->assertRedirect('/new-backend-login');
        $this->postJson('/new-backend/order/' . $order->id . '/status', ['status' => 4])->assertStatus(401);

        // 2. Customer role 1
        $this->actingAsCustomer();
        $this->get('/new-backend/orders')->assertStatus(302)->assertRedirect('/new-backend-login');
        $this->get('/new-backend/orders/' . $order->id)->assertStatus(302)->assertRedirect('/new-backend-login');
        $this->post('/new-backend/orders', [
            'first_name' => 'CustHack',
            'items' => [['product_id' => $product->id, 'id' => $product->id, 'amount' => 1]],
        ])->assertStatus(302)->assertRedirect('/new-backend-login');
        $this->delete('/new-backend/orders/' . $order->id)->assertStatus(302)->assertRedirect('/new-backend-login');
        $this->postJson('/new-backend/order/' . $order->id . '/status', ['status' => 4])->assertStatus(403);

        $this->assertSame(1, DB::table('purchase_order')->count());
        $this->assertSame(0, (int) DB::table('purchase_order')->where('id', $order->id)->value('status'));
    }

    public function test_order_audit_logs_redact_customer_email_phone_and_shipping_address(): void
    {
        $admin = $this->actingAsMaster();
        $product = CommerceMemberFixtures::createProduct();

        $secretEmail = 'secret.order.pii@duckriders.test';
        $secretPhone = '0896543210';
        $secretAddr = '777 Secret Villa Alley';

        $storeUrl = CommerceMemberFixtures::resolveParameterizedUrl(
            ['new-backend.orders.store'],
            [],
            '/new-backend/orders'
        );

        $this->post($storeUrl, [
            '_token' => $this->csrfToken(),
            'first_name' => 'PiiOrder',
            'last_name' => 'Guard',
            'address1' => $secretAddr,
            'address2' => 'Secret Subdistrict',
            'address3' => 'Bangkok',
            'postcode' => '10110',
            'phone' => $secretPhone,
            'email' => $secretEmail,
            'status' => 0,
            'items' => [['product_id' => $product->id, 'id' => $product->id, 'amount' => 1]],
        ]);

        $logs = DB::table('audit_logs')->where('user_id', $admin->id)->get();
        $this->assertGreaterThanOrEqual(1, $logs->count());

        foreach ($logs as $log) {
            $details = (string) $log->details;
            $this->assertStringNotContainsString($secretEmail, $details);
            $this->assertStringNotContainsString($secretPhone, $details);
            $this->assertStringNotContainsString($secretAddr, $details);
        }
    }

    /* =========================================================================
     *  FEATURE #10: Quotations Boundaries & Security (6 tests)
     * ========================================================================= */

    public function test_quotation_create_and_update_reject_invalid_email_missing_name_and_bad_items(): void
    {
        $this->actingAsProgrammer();

        $storeUrl = CommerceMemberFixtures::resolveParameterizedUrl(
            ['new-backend.quotations.store'],
            [],
            '/new-backend/quotations'
        );

        $badCreate = $this->post($storeUrl, [
            '_token' => $this->csrfToken(),
            'name' => '',
            'email' => 'not-valid-email',
            'quote_type' => 'invalid_type',
            'items' => [
                ['product_id' => 999999, 'id' => 999999, 'amount' => 0],
            ],
        ]);
        $this->assertTrue(in_array($badCreate->getStatusCode(), [302, 422], true));
        $this->assertSame(0, DB::table('quatation')->count());

        $existing = CommerceMemberFixtures::createQuotation(['name' => 'ValidOriginalQuote']);
        $updateUrl = CommerceMemberFixtures::resolveParameterizedUrl(
            ['new-backend.quotations.update'],
            [$existing->id],
            '/new-backend/quotations/' . $existing->id
        );

        $badUpdate = $this->sendParameterizedWrite($updateUrl, [
            '_token' => $this->csrfToken(),
            'name' => '',
            'email' => 'bad-email-format',
            'status' => 99,
        ]);
        $this->assertTrue(in_array($badUpdate->getStatusCode(), [302, 422], true));
        $this->assertSame('ValidOriginalQuote', DB::table('quatation')->where('id', $existing->id)->value('name'));
    }

    public function test_quotation_status_rejects_out_of_range_values_outside_0_to_2(): void
    {
        $this->actingAsMaster();
        $quotation = CommerceMemberFixtures::createQuotation(['status' => 1]);

        foreach ([-1, 3, 10, 'approved', ''] as $invalidStatus) {
            $res = $this->postJson('/new-backend/quotation/' . $quotation->id . '/status', [
                '_token' => $this->csrfToken(),
                'status' => $invalidStatus,
            ]);
            $res->assertStatus(422);
            $this->assertSame(1, (int) DB::table('quatation')->where('id', $quotation->id)->value('status'));
        }
    }

    public function test_quotation_endpoints_return_404_for_nonexistent_id(): void
    {
        $this->actingAsProgrammer();
        $missingId = 999999;

        $this->get('/new-backend/quotations/' . $missingId)->assertStatus(404);
        $this->get('/new-backend/quotations/' . $missingId . '/edit')->assertStatus(404);
        $this->get('/new-backend/quotations/' . $missingId . '/print')->assertStatus(404);

        $this->sendParameterizedWrite('/new-backend/quotations/' . $missingId, [
            '_token' => $this->csrfToken(),
            'name' => 'Ghost Quote',
            'email' => 'ghost.q@duckriders.test',
            'status' => 0,
        ])->assertStatus(404);

        $this->delete('/new-backend/quotations/' . $missingId, [
            '_token' => $this->csrfToken(),
        ])->assertStatus(404);

        $this->postJson('/new-backend/quotation/' . $missingId . '/status', [
            '_token' => $this->csrfToken(),
            'status' => 1,
        ])->assertStatus(404);
    }

    public function test_quotation_view_and_print_handle_malformed_or_empty_items_json_and_missing_solution_gracefully(): void
    {
        $this->actingAsMaster();

        $corruptQuote = CommerceMemberFixtures::createQuotation([
            'name' => 'CorruptJsonQuote',
            'quote_type' => 'product',
            'solution_id' => 999999,
            'items_json' => '{malformed-json:::',
            'status' => 0,
        ]);

        $showUrl = CommerceMemberFixtures::resolveParameterizedUrl(
            ['new-backend.quotations.show'],
            [$corruptQuote->id],
            '/new-backend/quotations/' . $corruptQuote->id
        );
        $printUrl = CommerceMemberFixtures::resolveParameterizedUrl(
            ['new-backend.quotations.print'],
            [$corruptQuote->id],
            '/new-backend/quotations/' . $corruptQuote->id . '/print'
        );

        $this->get($showUrl)->assertStatus(200)->assertSee('CorruptJsonQuote');
        $this->get($printUrl)->assertStatus(200)->assertSee('CorruptJsonQuote');
    }

    public function test_quotation_mutations_reject_missing_or_invalid_csrf_with_419(): void
    {
        $this->actingAsMaster();

        $quotation = CommerceMemberFixtures::createQuotation();

        $storeUrl = CommerceMemberFixtures::resolveParameterizedUrl(
            ['new-backend.quotations.store'],
            [],
            '/new-backend/quotations'
        );
        $this->verifyCsrfRejected('POST', $storeUrl, [
            'name' => 'CsrfQuote',
            'email' => 'csrf.quote@duckriders.test',
            'phone' => '0812345678',
            'quote_type' => 'solution',
        ]);

        $updateUrl = CommerceMemberFixtures::resolveParameterizedUrl(
            ['new-backend.quotations.update'],
            [$quotation->id],
            '/new-backend/quotations/' . $quotation->id
        );
        $updateMethod = CommerceMemberFixtures::resolveHttpMethodForUri($updateUrl, ['PUT', 'PATCH', 'POST']);
        $this->verifyCsrfRejected($updateMethod, $updateUrl, [
            'name' => 'CsrfQuoteUpdate',
            'email' => $quotation->email,
            'status' => 1,
        ]);

        $this->verifyCsrfRejected('POST', '/new-backend/quotation/' . $quotation->id . '/status', [
            'status' => 2,
        ]);

        $deleteUrl = CommerceMemberFixtures::resolveParameterizedUrl(
            ['new-backend.quotations.destroy'],
            [$quotation->id],
            '/new-backend/quotations/' . $quotation->id
        );
        $this->verifyCsrfRejected('DELETE', $deleteUrl);
        $this->assertDatabaseHas('quatation', ['id' => $quotation->id]);
    }

    public function test_unauthenticated_and_customer_role_1_blocked_and_quotation_audit_redacts_pii(): void
    {
        $quotation = CommerceMemberFixtures::createQuotation(['status' => 0]);

        // Guest blocked
        $this->get('/new-backend/quotations/' . $quotation->id)->assertStatus(302)->assertRedirect('/new-backend-login');
        $this->post('/new-backend/quotations', ['name' => 'Unauth'])->assertStatus(302)->assertRedirect('/new-backend-login');
        $this->postJson('/new-backend/quotation/' . $quotation->id . '/status', ['status' => 2])->assertStatus(401);

        // Customer blocked
        $this->actingAsCustomer();
        $this->get('/new-backend/quotations/' . $quotation->id)->assertStatus(302)->assertRedirect('/new-backend-login');
        $this->delete('/new-backend/quotations/' . $quotation->id)->assertStatus(302)->assertRedirect('/new-backend-login');
        $this->postJson('/new-backend/quotation/' . $quotation->id . '/status', ['status' => 2])->assertStatus(403);
        $this->assertSame(0, (int) DB::table('quatation')->where('id', $quotation->id)->value('status'));

        // Programmer creates quotation -> PII redacted in audit_logs
        $admin = $this->actingAsProgrammer();
        $secretEmail = 'secret.quote.pii@duckriders.test';
        $secretPhone = '0887654321';

        $this->post('/new-backend/quotations', [
            '_token' => $this->csrfToken(),
            'name' => 'PiiQuoteClient',
            'email' => $secretEmail,
            'phone' => $secretPhone,
            'company' => 'Privacy Co',
            'quote_type' => 'solution',
            'solution_id' => CommerceMemberFixtures::createSolution()->id,
            'detail' => 'Secret quote body',
            'status' => 0,
        ]);

        $logs = DB::table('audit_logs')->where('user_id', $admin->id)->get();
        $this->assertGreaterThanOrEqual(1, $logs->count());
        foreach ($logs as $log) {
            $details = (string) $log->details;
            $this->assertStringNotContainsString($secretEmail, $details);
            $this->assertStringNotContainsString($secretPhone, $details);
        }
    }

    /* =========================================================================
     *  FEATURE #11: Pagination & Filter Boundaries (5 tests)
     * ========================================================================= */

    public function test_orders_and_quotations_render_cleanly_on_empty_database_with_zero_counts(): void
    {
        $this->actingAsMaster();

        $this->assertSame(0, DB::table('purchase_order')->count());
        $this->assertSame(0, DB::table('quatation')->count());

        $ordersRes = $this->get('/new-backend/orders');
        $ordersRes->assertStatus(200);

        $quotesRes = $this->get($this->quotationsIndexUrl());
        $quotesRes->assertStatus(200);
    }

    public function test_orders_filter_handles_malformed_daterange_and_inverted_dates_without_500(): void
    {
        $this->actingAsProgrammer();
        CommerceMemberFixtures::createOrder(['order_number' => 'ORD-DR-001']);

        $malformed = $this->get('/new-backend/orders?daterange=not-a-valid-date-range&date_from=bad&date_to=bad');
        $this->assertTrue(in_array($malformed->getStatusCode(), [200, 302, 422], true));
        $this->assertNotSame(500, $malformed->getStatusCode());

        $inverted = $this->get('/new-backend/orders?daterange=' . urlencode('12/31/2026 - 01/01/2026') . '&date_from=2026-12-31&date_to=2026-01-01');
        $this->assertTrue(in_array($inverted->getStatusCode(), [200, 302, 422], true));
        $this->assertNotSame(500, $inverted->getStatusCode());
    }

    public function test_orders_filter_handles_sql_wildcard_and_xss_in_search_query(): void
    {
        $this->actingAsMaster();

        $order = CommerceMemberFixtures::createOrder(['order_number' => 'ORD-SAFE-001']);

        $wildcardRes = $this->get('/new-backend/orders?' . http_build_query([
            'order_number' => '%',
            'search' => '%',
        ]));
        $wildcardRes->assertStatus(200);

        $sqliXss = "' OR 1=1 -- <script>alert(1)</script>";
        $xssRes = $this->get('/new-backend/orders?' . http_build_query([
            'order_number' => $sqliXss,
            'search' => $sqliXss,
        ]));
        $xssRes->assertStatus(200);
        $xssRes->assertDontSee('<script>alert(1)</script>', false);
        $xssRes->assertDontSee($order['order']->order_number);
    }

    public function test_orders_pagination_out_of_range_page_and_negative_page_handled_cleanly(): void
    {
        $this->actingAsProgrammer();
        CommerceMemberFixtures::createOrder(['order_number' => 'ORD-PG-001']);

        foreach (['9999', '0', '-5', 'abc'] as $pageValue) {
            $res = $this->get('/new-backend/orders?page=' . $pageValue);
            $res->assertStatus(200);
        }
    }

    public function test_combined_order_filters_preserve_query_params_and_handle_no_matches(): void
    {
        $this->actingAsMaster();

        CommerceMemberFixtures::createOrder([
            'order_number' => 'ORD-COMBO-1',
            'first_name' => 'ComboHiddenCustomer',
            'last_name' => 'ComboHiddenSurname',
            'status' => 2,
        ]);

        $query = http_build_query([
            'order_number' => 'ORD-COMBO-1',
            'search' => 'ORD-COMBO-1',
            'check0' => '1',
            'statuses' => [0],
            'daterange' => '01/01/2020 - 01/02/2020',
            'date_from' => '2020-01-01',
            'date_to' => '2020-01-02',
        ]);

        $res = $this->get('/new-backend/orders?' . $query);
        $res->assertStatus(200);

        // Order row itself must NOT render (filters exclude it), while queried filter param IS preserved in UI
        $res->assertDontSee('ComboHiddenCustomer');
        $res->assertDontSee('ComboHiddenSurname');
        $res->assertSee('ORD-COMBO-1');
    }
}
