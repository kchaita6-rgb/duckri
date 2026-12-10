<?php

namespace Tests\E2E\Fixtures;

use App\Models\address;
use App\Models\product;
use App\Models\purchase_order;
use App\Models\quatation;
use App\Models\relate_order_product;
use App\Models\solution;
use App\Models\users;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

class CommerceMemberFixtures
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
     * Create an active frontend member (user_type = 1) compatible with both
     * SQLite migrations and legacy non-null MySQL columns.
     */
    public static function createMember(array $overrides = []): users
    {
        $n = self::nextSeq();

        return FoundationFixtures::createCustomer(array_merge([
            'username' => 'member_' . $n,
            'prefix' => 'คุณ',
            'firstname' => 'สมชาย',
            'surname' => 'ลูกค้า' . $n,
            'email' => 'member_' . $n . '_' . uniqid() . '@duckriders.test',
            'phone' => '08' . str_pad((string) (10000000 + ($n % 89999999)), 8, '0', STR_PAD_LEFT),
            'level' => 1,
            'status' => 1,
            'user_type' => 1,
            'email_verify' => 1,
            'plain_password' => 'MemberPass123!',
        ], $overrides));
    }

    public static function createSuspendedMember(array $overrides = []): users
    {
        return self::createMember(array_merge([
            'status' => 0,
        ], $overrides));
    }

    public static function createStaffTarget(int $userType = 4, array $overrides = []): users
    {
        if ($userType === 8) {
            return FoundationFixtures::createProgrammer($overrides);
        }

        return FoundationFixtures::createMaster(array_merge([
            'user_type' => $userType,
        ], $overrides));
    }

    /**
     * Create a shipping address row for a member with all legacy non-null fields populated.
     */
    public static function createAddress(int $userId, array $overrides = []): address
    {
        $n = self::nextSeq();
        $now = Carbon::now();

        $attributes = FoundationFixtures::filterColumns('address', array_merge([
            'user_id' => $userId,
            'first_name' => 'สมชาย',
            'last_name' => 'ใจดี' . $n,
            'address1' => $n . '/99 ถนนสุขุมวิท',
            'address2' => 'แขวงคลองตันเหนือ เขตวัฒนา',
            'address3' => 'กรุงเทพมหานคร',
            'postcode' => '10110',
            'phone' => '08' . str_pad((string) (20000000 + ($n % 79999999)), 8, '0', STR_PAD_LEFT),
            'created_at' => $now,
            'updated_at' => $now,
        ], $overrides));

        $id = DB::table('address')->insertGetId($attributes);

        /** @var address $record */
        $record = address::findOrFail($id);

        return $record;
    }

    /**
     * Create a member together with N distinct shipping addresses.
     *
     * @return array{member: users, addresses: array<int, address>}
     */
    public static function createMemberWithAddresses(
        int $addressCount = 2,
        array $memberOverrides = [],
        array $addressOverrides = []
    ): array {
        $member = self::createMember($memberOverrides);
        $addresses = [];

        for ($i = 0; $i < $addressCount; $i++) {
            $addresses[] = self::createAddress($member->id, array_merge([
                'first_name' => $member->firstname ?: 'Member',
                'last_name' => $member->surname ?: 'Recipient',
            ], $addressOverrides));
        }

        return [
            'member' => $member,
            'addresses' => $addresses,
        ];
    }

    /**
     * Create a product with valid taxonomy parents so order/quotation relations resolve cleanly.
     */
    public static function createProduct(array $overrides = []): product
    {
        $n = self::nextSeq();
        $now = Carbon::now();

        $typeId = $overrides['product_type_id'] ?? null;
        if ($typeId === null && Schema::hasTable('product_type')) {
            $typeId = DB::table('product_type')->insertGetId(
                FoundationFixtures::filterColumns('product_type', [
                    'name' => 'CommerceType ' . $n,
                ])
            );
        }

        $categoryId = $overrides['product_category_id'] ?? null;
        if ($categoryId === null && Schema::hasTable('product_category')) {
            $categoryId = DB::table('product_category')->insertGetId(
                FoundationFixtures::filterColumns('product_category', [
                    'product_type_id' => $typeId ?: 1,
                    'name' => 'CommerceCategory ' . $n,
                ])
            );
        }

        $brandId = $overrides['product_brand_id'] ?? null;
        if ($brandId === null && Schema::hasTable('product_brand')) {
            $brandId = DB::table('product_brand')->insertGetId(
                FoundationFixtures::filterColumns('product_brand', [
                    'name' => 'CommerceBrand ' . $n,
                ])
            );
        }

        $attributes = FoundationFixtures::filterColumns('product', array_merge([
            'product_type_id' => $typeId ?: 1,
            'product_category_id' => $categoryId ?: 1,
            'product_brand_id' => $brandId ?: 1,
            'name' => 'Duck Blower Unit ' . $n,
            'amount_units' => 25,
            'model_name' => 'DB-' . str_pad((string) $n, 4, '0', STR_PAD_LEFT),
            'original_price' => 1200.0,
            'sale_price' => 1000.0,
            'about' => 'High efficiency duckriders blower',
            'description' => 'Fixture product for commerce E2E tests.',
            'status' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ], $overrides));

        $id = DB::table('product')->insertGetId($attributes);

        /** @var product $record */
        $record = product::findOrFail($id);

        return $record;
    }

    /**
     * Create a machine solution record for solution-based quotations.
     */
    public static function createSolution(array $overrides = []): solution
    {
        $n = self::nextSeq();
        $now = Carbon::now();

        $attributes = FoundationFixtures::filterColumns('solution', array_merge([
            'name' => 'Auto Assembly Solution ' . $n,
            'price' => 125000.0,
            'about' => 'Automated turnkey machine line',
            'description' => 'Fixture solution for quotation E2E tests.',
            'status' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ], $overrides));

        $id = DB::table('solution')->insertGetId($attributes);

        /** @var solution $record */
        $record = solution::findOrFail($id);

        return $record;
    }

    /**
     * Create a purchase_order with relate_order_product line items and 7% VAT totals.
     * Enforces <= 16-char order_number and no timestamps on relate_order_product.
     *
     * @param  array<int, array<string, mixed>>  $items
     * @return array{order: purchase_order, items: array<int, relate_order_product>, products: array<int, product>}
     */
    public static function createOrder(array $overrides = [], array $items = []): array
    {
        $n = self::nextSeq();
        $now = Carbon::now();
        $skipItems = !empty($overrides['_skip_items']);
        unset($overrides['_skip_items']);

        $userId = isset($overrides['user_id']) ? (int) $overrides['user_id'] : 0;
        if ($userId === 0) {
            $member = self::createMember();
            $userId = $member->id;
        }

        $products = [];
        $resolvedItems = [];

        if (!empty($items)) {
            foreach ($items as $entry) {
                $prod = null;
                if (isset($entry['product']) && $entry['product'] instanceof product) {
                    $prod = $entry['product'];
                } elseif (isset($entry['product_id'])) {
                    $prod = product::find((int) $entry['product_id']);
                }
                if ($prod === null) {
                    $prod = self::createProduct();
                }
                $products[] = $prod;
                $resolvedItems[] = [
                    'product_id' => $prod->id,
                    'amount' => isset($entry['amount']) ? (int) $entry['amount'] : 1,
                    'price' => isset($entry['price']) ? (float) $entry['price'] : (float) $prod->sale_price,
                ];
            }
        } elseif (!$skipItems) {
            $prod = self::createProduct(['sale_price' => 1000.0]);
            $products[] = $prod;
            $resolvedItems[] = [
                'product_id' => $prod->id,
                'amount' => 2,
                'price' => 1000.0,
            ];
        }

        $computedSubTotal = 0.0;
        foreach ($resolvedItems as $line) {
            $computedSubTotal += ((float) $line['price']) * ((int) $line['amount']);
        }

        $subTotal = isset($overrides['sub_total']) ? (float) $overrides['sub_total'] : $computedSubTotal;
        $vat = isset($overrides['vat']) ? (float) $overrides['vat'] : round($subTotal * 0.07, 2);
        $totalCost = isset($overrides['total_cost']) ? (float) $overrides['total_cost'] : round($subTotal + $vat, 2);

        $orderNumber = isset($overrides['order_number'])
            ? substr((string) $overrides['order_number'], 0, 16)
            : ('ORD-' . str_pad((string) $n, 5, '0', STR_PAD_LEFT));

        $orderAttributes = FoundationFixtures::filterColumns('purchase_order', array_merge([
            'user_id' => $userId,
            'order_number' => $orderNumber,
            'first_name' => 'Somchai',
            'last_name' => 'Order' . $n,
            'address1' => $n . '/10 Rama 2 Rd',
            'address2' => 'Bang Khun Thian',
            'address3' => 'Bangkok',
            'postcode' => '10150',
            'phone' => '08' . str_pad((string) (30000000 + ($n % 69999999)), 8, '0', STR_PAD_LEFT),
            'email' => 'order_' . $n . '_' . uniqid() . '@duckriders.test',
            'sub_total' => $subTotal,
            'vat' => $vat,
            'total_cost' => $totalCost,
            'status' => 0,
            'staff_id' => 0,
            'img_pay_slip' => '',
            'created_at' => $now,
            'updated_at' => $now,
        ], $overrides, ['order_number' => $orderNumber]));

        $orderId = DB::table('purchase_order')->insertGetId($orderAttributes);

        /** @var purchase_order $order */
        $order = purchase_order::findOrFail($orderId);

        $createdItems = [];
        foreach ($resolvedItems as $line) {
            $createdItems[] = self::createOrderItem(
                $order->id,
                (int) $line['product_id'],
                (int) $line['amount'],
                (float) $line['price']
            );
        }

        return [
            'order' => $order,
            'items' => $createdItems,
            'products' => $products,
        ];
    }

    /**
     * Insert a relate_order_product line item ($timestamps = false).
     */
    public static function createOrderItem(
        int $orderId,
        int $productId,
        int $amount = 1,
        ?float $price = null
    ): relate_order_product {
        if ($price === null) {
            $prod = product::find($productId);
            $price = $prod ? (float) $prod->sale_price : 0.0;
        }

        $id = DB::table('relate_order_product')->insertGetId(
            FoundationFixtures::filterColumns('relate_order_product', [
                'purchase_order_id' => $orderId,
                'product_id' => $productId,
                'amount' => $amount,
                'price' => $price,
            ])
        );

        /** @var relate_order_product $item */
        $item = relate_order_product::findOrFail($id);

        return $item;
    }

    /**
     * Seed N orders across statuses 0..4 and distinct dates for pagination/filter tests.
     *
     * @return array<int, purchase_order>
     */
    public static function seedOrdersDataset(int $count = 20): array
    {
        $orders = [];
        $baseProduct = self::createProduct(['sale_price' => 500.0]);
        $baseMember = self::createMember();

        for ($i = 0; $i < $count; $i++) {
            $status = $i % 5;
            $ts = Carbon::now()->subDays($count - 1 - $i);
            $created = self::createOrder([
                'user_id' => $baseMember->id,
                'order_number' => 'ORD-DS-' . str_pad((string) ($i + 1), 4, '0', STR_PAD_LEFT),
                'first_name' => 'DatasetFirst' . ($i + 1),
                'last_name' => 'DatasetLast' . ($i + 1),
                'status' => $status,
                'created_at' => $ts,
                'updated_at' => $ts,
            ], [
                ['product' => $baseProduct, 'amount' => ($i % 3) + 1, 'price' => 500.0],
            ]);

            $orders[] = $created['order'];
        }

        return $orders;
    }

    /**
     * Create a quotation in `quatation` supporting both 'solution' and 'product' quote_type.
     */
    public static function createQuotation(array $overrides = []): quatation
    {
        $n = self::nextSeq();
        $now = Carbon::now();
        $quoteType = $overrides['quote_type'] ?? 'solution';

        $solutionId = isset($overrides['solution_id']) ? (int) $overrides['solution_id'] : 0;
        if ($quoteType === 'solution' && $solutionId === 0) {
            $sol = self::createSolution();
            $solutionId = $sol->id;
        }

        $itemsJson = $overrides['items_json'] ?? null;
        if ($itemsJson === null) {
            if (isset($overrides['items']) && is_array($overrides['items'])) {
                $itemsJson = json_encode($overrides['items'], JSON_UNESCAPED_UNICODE);
            } elseif ($quoteType === 'product') {
                $prod = self::createProduct();
                $itemsJson = json_encode([
                    [
                        'id' => $prod->id,
                        'name' => $prod->name,
                        'brand' => 'CommerceBrand',
                        'type' => 'CommerceType',
                        'amount' => 3,
                    ],
                ], JSON_UNESCAPED_UNICODE);
            } else {
                $itemsJson = json_encode([]);
            }
        }
        unset($overrides['items']);

        $attributes = FoundationFixtures::filterColumns('quatation', array_merge([
            'user_id' => 0,
            'name' => 'Quote Requester ' . $n,
            'email' => 'quote_' . $n . '_' . uniqid() . '@duckriders.test',
            'phone' => '08' . str_pad((string) (40000000 + ($n % 59999999)), 8, '0', STR_PAD_LEFT),
            'company' => 'Duck Partner Co., Ltd. ' . $n,
            'solution_id' => $solutionId,
            'quote_type' => $quoteType,
            'detail' => 'Quotation specification detail #' . $n,
            'items_json' => $itemsJson,
            'status' => 0,
            'created_at' => $now,
            'updated_at' => $now,
        ], $overrides));

        $id = DB::table('quatation')->insertGetId($attributes);

        /** @var quatation $record */
        $record = quatation::findOrFail($id);

        return $record;
    }

    /**
     * Seed N quotations across statuses 0, 1, 2 and both solution & product quote types.
     *
     * @return array<int, quatation>
     */
    public static function seedQuotationsDataset(int $count = 20): array
    {
        $quotations = [];
        $solution = self::createSolution();
        $product = self::createProduct();

        for ($i = 0; $i < $count; $i++) {
            $status = $i % 3;
            $type = ($i % 2 === 0) ? 'solution' : 'product';
            $ts = Carbon::now()->subDays($count - 1 - $i);

            $quotations[] = self::createQuotation([
                'name' => 'QuoteSet Client ' . ($i + 1),
                'company' => 'QuoteSet Corp ' . ($i + 1),
                'quote_type' => $type,
                'solution_id' => $type === 'solution' ? $solution->id : 0,
                'items' => $type === 'product' ? [
                    [
                        'id' => $product->id,
                        'name' => $product->name,
                        'brand' => 'CommerceBrand',
                        'type' => 'CommerceType',
                        'amount' => ($i % 4) + 1,
                    ],
                ] : [],
                'status' => $status,
                'created_at' => $ts,
                'updated_at' => $ts,
            ]);
        }

        return $quotations;
    }

    /**
     * Resolve a candidate named route with positional or associative parameters,
     * falling back to the canonical URI when the named route is not registered.
     *
     * @param  array<int, string>  $candidateRouteNames
     * @param  array<int|string, mixed>  $params
     */
    public static function resolveParameterizedUrl(
        array $candidateRouteNames,
        array $params,
        string $fallbackUri
    ): string {
        foreach ($candidateRouteNames as $name) {
            if (!Route::has($name)) {
                continue;
            }

            $route = Route::getRoutes()->getByName($name);
            if ($route === null) {
                return route($name, $params, false);
            }

            $paramNames = $route->parameterNames();
            if (!empty($paramNames) && array_keys($params) === range(0, count($params) - 1)) {
                $mapped = [];
                foreach ($paramNames as $idx => $paramName) {
                    if (array_key_exists($idx, $params)) {
                        $mapped[$paramName] = $params[$idx];
                    }
                }

                return route($name, $mapped, false);
            }

            return route($name, $params, false);
        }

        return $fallbackUri;
    }

    /**
     * Pick the first candidate URI that matches a registered route for the given HTTP method,
     * falling back to the first candidate if none are registered yet.
     *
     * @param  array<int, string>  $candidateUris
     */
    public static function resolveFirstExistingUrl(array $candidateUris, string $method = 'GET'): string
    {
        foreach ($candidateUris as $uri) {
            if (self::routeExistsForUriAndMethod($uri, $method)) {
                return $uri;
            }
        }

        return $candidateUris[0];
    }

    /**
     * Match a concrete URI (e.g. /new-backend/orders/5) against parameterized Laravel routes
     * and return the first preferred HTTP verb supported by that route.
     *
     * @param  array<int, string>  $preferredMethods
     */
    public static function resolveHttpMethodForUri(
        string $uri,
        array $preferredMethods = ['PUT', 'PATCH', 'POST']
    ): string {
        $cleanPath = ltrim(parse_url($uri, PHP_URL_PATH) ?: $uri, '/');

        foreach (Route::getRoutes() as $route) {
            $wheres = (isset($route->wheres) && is_array($route->wheres)) ? $route->wheres : [];
            if (!self::routePatternMatchesPath($route->uri(), $cleanPath, $wheres)) {
                continue;
            }

            $methods = $route->methods();
            foreach ($preferredMethods as $candidate) {
                $upper = strtoupper($candidate);
                if (in_array($upper, $methods, true)) {
                    return $upper;
                }
            }
        }

        return strtoupper($preferredMethods[0]);
    }

    public static function routeExistsForUriAndMethod(string $uri, string $method): bool
    {
        $cleanPath = ltrim(parse_url($uri, PHP_URL_PATH) ?: $uri, '/');
        $upperMethod = strtoupper($method);

        foreach (Route::getRoutes() as $route) {
            $wheres = (isset($route->wheres) && is_array($route->wheres)) ? $route->wheres : [];
            if (
                self::routePatternMatchesPath($route->uri(), $cleanPath, $wheres)
                && in_array($upperMethod, $route->methods(), true)
            ) {
                return true;
            }
        }

        return false;
    }

    /**
     * Match a Laravel route URI pattern against a normalized request path,
     * honoring any parameter regex constraints defined in $route->wheres.
     *
     * @param  array<string, string>  $wheres
     */
    private static function routePatternMatchesPath(string $routeUri, string $cleanPath, array $wheres = []): bool
    {
        $normalizedRoute = ltrim($routeUri, '/');
        if ($normalizedRoute === $cleanPath) {
            return true;
        }

        $parts = preg_split('/(\{[^}]+\})/', $normalizedRoute, -1, PREG_SPLIT_DELIM_CAPTURE);
        if ($parts === false) {
            return false;
        }

        $regex = '#^';
        foreach ($parts as $part) {
            if ($part === '') {
                continue;
            }

            if (substr($part, 0, 1) === '{' && substr($part, -1) === '}') {
                $isOptional = (substr($part, -2) === '?}');
                $paramName = substr($part, 1, $isOptional ? -2 : -1);

                if (isset($wheres[$paramName]) && is_string($wheres[$paramName]) && $wheres[$paramName] !== '') {
                    $safeConstraint = preg_replace('/(?<!\\\\)#/', '\\#', $wheres[$paramName]);
                    $segmentPattern = '(?:' . $safeConstraint . ')';
                    $regex .= $isOptional ? ($segmentPattern . '?') : $segmentPattern;
                } else {
                    $regex .= $isOptional ? '[^/]*' : '[^/]+';
                }
            } else {
                $regex .= preg_quote($part, '#');
            }
        }
        $regex .= '$#';

        return preg_match($regex, $cleanPath) === 1;
    }
}
