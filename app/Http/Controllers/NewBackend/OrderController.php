<?php

namespace App\Http\Controllers\NewBackend;

use App\Http\Controllers\Controller;
use App\Models\product;
use App\Models\purchase_order;
use App\Models\quatation;
use App\Models\relate_order_product;
use App\Models\solution;
use App\Models\users;
use App\Services\NewBackend\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class OrderController extends Controller
{
    /**
     * Combined Orders & Quotations Hub with server-side filters & pagination.
     */
    public function index(Request $request)
    {
        $orderStatusConfig = Config::get('globalconfig.order_status_text', []);
        $orderCounts = $this->getOrderKpiCounts();
        $quoteCounts = $this->getQuotationKpiCounts();

        // Orders filtering
        $orderSearch = trim((string) $request->input('q', $request->input('order_number', '')));
        $selectedStatuses = $this->resolveOrderStatusesFilter($request);
        [$dateFrom, $dateTo, $daterange] = $this->resolveDateRange($request);

        $ordersQuery = purchase_order::query();

        if ($orderSearch !== '') {
            $like = '%' . $orderSearch . '%';
            $numericMatch = null;
            if (preg_match('/^(?:#?OR[-_]?)?0*(\d+)$/i', $orderSearch, $matches) === 1) {
                $candidateId = (int) $matches[1];
                if ($candidateId > 0) {
                    $numericMatch = $candidateId;
                }
            }

            $ordersQuery->where(function ($sub) use ($like, $numericMatch) {
                $sub->where('order_number', 'like', $like)
                    ->orWhere('first_name', 'like', $like)
                    ->orWhere('last_name', 'like', $like)
                    ->orWhere('email', 'like', $like);
                if ($numericMatch !== null) {
                    $sub->orWhere('id', $numericMatch);
                }
            });
        }

        if (!empty($selectedStatuses)) {
            $ordersQuery->whereIn('status', $selectedStatuses);
        }

        if ($dateFrom !== null && $dateTo !== null) {
            $ordersQuery->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59']);
        } elseif ($dateFrom !== null) {
            $ordersQuery->where('created_at', '>=', $dateFrom . ' 00:00:00');
        } elseif ($dateTo !== null) {
            $ordersQuery->where('created_at', '<=', $dateTo . ' 23:59:59');
        }

        $orders = $ordersQuery
            ->orderByDesc('id')
            ->paginate(15, ['*'], 'orders_page')
            ->appends($request->except('orders_page'));

        // Quotations filtering
        $quoteFilters = $this->extractQuotationFilters($request, false);
        $quotations = $this->buildQuotationsQuery($quoteFilters)
            ->orderByDesc('quatation.id')
            ->paginate(15, ['*'], 'quotes_page')
            ->appends($request->except('quotes_page'));

        return view('new-backend.orders', [
            'orders' => $orders,
            'quotations' => $quotations,
            'orderStatusConfig' => $orderStatusConfig,
            'orderCounts' => $orderCounts,
            'quoteCounts' => $quoteCounts,
            'filters' => [
                'q' => $orderSearch,
                'date_from' => $dateFrom,
                'date_to' => $dateTo,
                'daterange' => $daterange,
                'statuses' => $selectedStatuses,
                'quote_q' => $quoteFilters['quote_q'],
                'quote_status' => $quoteFilters['quote_status'],
            ],
        ]);
    }

    /**
     * Dedicated Quotations Index with server-side filters & pagination.
     */
    public function quotationsIndex(Request $request)
    {
        $quoteCounts = $this->getQuotationKpiCounts();
        $quoteFilters = $this->extractQuotationFilters($request, true);

        $quotations = $this->buildQuotationsQuery($quoteFilters)
            ->orderByDesc('quatation.id')
            ->paginate(15, ['*'], 'quotes_page')
            ->appends($request->except('quotes_page'));

        return view('new-backend.orders.quotations', [
            'quotations' => $quotations,
            'quoteCounts' => $quoteCounts,
            'filters' => $quoteFilters,
        ]);
    }

    /**
     * Show Create Order form.
     */
    public function create()
    {
        $products = product::orderBy('name')
            ->get(['id', 'name', 'model_name', 'sale_price', 'amount_units', 'status']);
        $customers = users::where('user_type', 1)
            ->orderByDesc('id')
            ->get(['id', 'username', 'firstname', 'surname']);
        $orderStatusConfig = Config::get('globalconfig.order_status_text', []);

        return view('new-backend.orders.create', [
            'products' => $products,
            'customers' => $customers,
            'orderStatusConfig' => $orderStatusConfig,
        ]);
    }

    /**
     * Store a new Purchase Order and its line items inside a transaction.
     */
    public function store(Request $request)
    {
        $data = $this->validateOrderPayload($request);

        $order = DB::transaction(function () use ($data, $request) {
            [$lineItems, $subTotal, $vat, $totalCost] = $this->buildOrderLineItems($data['items']);
            $providedOrderNumber = trim((string) ($data['order_number'] ?? ''));

            $order = purchase_order::create([
                'user_id' => (int) ($data['user_id'] ?? 0),
                'order_number' => $providedOrderNumber,
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'address1' => $data['address1'],
                'address2' => (string) ($data['address2'] ?? ''),
                'address3' => (string) ($data['address3'] ?? ''),
                'postcode' => (string) ($data['postcode'] ?? ''),
                'phone' => $data['phone'],
                'email' => $data['email'],
                'sub_total' => $subTotal,
                'vat' => $vat,
                'total_cost' => $totalCost,
                'status' => (int) $data['status'],
                'staff_id' => (int) session('backend_user_id', 0),
                'img_pay_slip' => '',
            ]);

            if ($providedOrderNumber === '') {
                $order->order_number = substr('OR-' . str_pad((string) $order->id, 5, '0', STR_PAD_LEFT), 0, 16);
                $order->save();
            }

            foreach ($lineItems as $line) {
                relate_order_product::create([
                    'purchase_order_id' => $order->id,
                    'product_id' => $line['product_id'],
                    'amount' => $line['amount'],
                    'price' => $line['price'],
                ]);
            }

            AuditLogger::log(
                'order_created',
                'purchase_order',
                $order->id,
                [
                    'order_number' => $order->order_number,
                    'status' => $order->status,
                    'total_cost' => $order->total_cost,
                    'items_count' => count($lineItems),
                ],
                $request
            );

            return $order;
        });

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'order' => $order], 201);
        }

        return redirect()
            ->route('new-backend.orders.show', $order->id)
            ->with('red_status', 'สร้างคำสั่งซื้อ #' . $order->order_number . ' เรียบร้อยแล้ว');
    }

    /**
     * Deep detail view for a single Purchase Order.
     */
    public function show($id)
    {
        $order = purchase_order::findOrFail($id);
        $items = $this->getOrderItemsWithProductDetails($order->id);
        $customer = ((int) $order->user_id > 0) ? users::find((int) $order->user_id) : null;
        $orderStatusConfig = Config::get('globalconfig.order_status_text', []);

        return view('new-backend.orders.show', [
            'order' => $order,
            'items' => $items,
            'customer' => $customer,
            'orderStatusConfig' => $orderStatusConfig,
        ]);
    }

    /**
     * Show Edit Order form.
     */
    public function edit($id)
    {
        $order = purchase_order::findOrFail($id);
        $items = relate_order_product::where('purchase_order_id', $order->id)->get();
        $products = product::orderBy('name')
            ->get(['id', 'name', 'model_name', 'sale_price', 'amount_units', 'status']);
        $customers = users::where('user_type', 1)
            ->orderByDesc('id')
            ->get(['id', 'username', 'firstname', 'surname']);
        $orderStatusConfig = Config::get('globalconfig.order_status_text', []);

        return view('new-backend.orders.edit', [
            'order' => $order,
            'items' => $items,
            'products' => $products,
            'customers' => $customers,
            'orderStatusConfig' => $orderStatusConfig,
        ]);
    }

    /**
     * Update an existing Purchase Order and replace its line items inside a transaction.
     */
    public function update(Request $request, $id)
    {
        $order = purchase_order::findOrFail($id);
        $data = $this->validateOrderPayload($request);

        DB::transaction(function () use ($order, $data, $request) {
            [$lineItems, $subTotal, $vat, $totalCost] = $this->buildOrderLineItems($data['items']);
            $providedOrderNumber = trim((string) ($data['order_number'] ?? ''));

            $orderNumber = $providedOrderNumber !== ''
                ? $providedOrderNumber
                : ($order->order_number !== '' ? $order->order_number : substr('OR-' . str_pad((string) $order->id, 5, '0', STR_PAD_LEFT), 0, 16));

            $order->fill([
                'user_id' => array_key_exists('user_id', $data) && $data['user_id'] !== null
                    ? (int) $data['user_id']
                    : (int) ($order->user_id ?? 0),
                'order_number' => $orderNumber,
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'address1' => $data['address1'],
                'address2' => (string) ($data['address2'] ?? ''),
                'address3' => (string) ($data['address3'] ?? ''),
                'postcode' => (string) ($data['postcode'] ?? ''),
                'phone' => $data['phone'],
                'email' => $data['email'],
                'sub_total' => $subTotal,
                'vat' => $vat,
                'total_cost' => $totalCost,
                'status' => (int) $data['status'],
                'img_pay_slip' => (string) ($order->img_pay_slip ?? ''),
            ]);
            $order->save();

            relate_order_product::where('purchase_order_id', $order->id)->delete();
            foreach ($lineItems as $line) {
                relate_order_product::create([
                    'purchase_order_id' => $order->id,
                    'product_id' => $line['product_id'],
                    'amount' => $line['amount'],
                    'price' => $line['price'],
                ]);
            }

            AuditLogger::log(
                'order_updated',
                'purchase_order',
                $order->id,
                [
                    'order_number' => $order->order_number,
                    'status' => $order->status,
                    'total_cost' => $order->total_cost,
                    'items_count' => count($lineItems),
                ],
                $request
            );
        });

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'order' => $order->fresh()]);
        }

        return redirect()
            ->route('new-backend.orders.show', $order->id)
            ->with('red_status', 'อัปเดตคำสั่งซื้อเรียบร้อยแล้ว');
    }

    /**
     * Delete a Purchase Order and cascade delete relate_order_product rows.
     */
    public function destroy(Request $request, $id)
    {
        $order = purchase_order::findOrFail($id);

        DB::transaction(function () use ($order, $request) {
            $orderId = $order->id;
            $orderNumber = $order->order_number !== ''
                ? $order->order_number
                : ('OR-' . str_pad((string) $orderId, 5, '0', STR_PAD_LEFT));
            $totalCost = $order->total_cost;

            relate_order_product::where('purchase_order_id', $orderId)->delete();
            $order->delete();

            AuditLogger::log(
                'order_deleted',
                'purchase_order',
                $orderId,
                [
                    'order_number' => $orderNumber,
                    'total_cost' => $totalCost,
                ],
                $request
            );
        });

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return redirect()
            ->route('new-backend.orders')
            ->with('red_status', 'ลบคำสั่งซื้อเรียบร้อยแล้ว');
    }

    /**
     * Printable A4 Invoice / Purchase Order document.
     */
    public function printOrder($id)
    {
        $order = purchase_order::findOrFail($id);
        $items = $this->getOrderItemsWithProductDetails($order->id);
        $customer = ((int) $order->user_id > 0) ? users::find((int) $order->user_id) : null;
        $orderStatusConfig = Config::get('globalconfig.order_status_text', []);

        return view('new-backend.orders.print', [
            'order' => $order,
            'items' => $items,
            'customer' => $customer,
            'orderStatusConfig' => $orderStatusConfig,
        ]);
    }

    /**
     * Update Purchase Order status (supports JSON AJAX & standard form POST).
     */
    public function updateOrderStatus(Request $request, $id)
    {
        $order = purchase_order::findOrFail($id);
        $data = $request->validate([
            'status' => 'required|integer|between:0,4',
        ]);

        $existingCols = $this->getTableColumns('purchase_order');

        $order->status = (int) $data['status'];
        if ((empty($existingCols) || isset($existingCols['tracking_number'])) && $request->has('tracking_number')) {
            $order->tracking_number = trim((string) $request->input('tracking_number', ''));
        }
        if ((empty($existingCols) || isset($existingCols['admin_note'])) && $request->has('admin_note')) {
            $order->admin_note = trim((string) $request->input('admin_note', ''));
        }
        $order->save();

        AuditLogger::log(
            'order_status_updated',
            'purchase_order',
            $order->id,
            [
                'order_number' => $order->order_number ?: ('OR-' . str_pad((string) $order->id, 5, '0', STR_PAD_LEFT)),
                'status' => $order->status,
            ],
            $request
        );

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'status' => $order->status]);
        }

        return redirect()
            ->back()
            ->with('red_status', 'อัปเดตสถานะคำสั่งซื้อเรียบร้อยแล้ว');
    }

    /**
     * Show Create Quotation form.
     */
    public function createQuotation()
    {
        $products = product::orderBy('name')->get(['id', 'name', 'model_name', 'sale_price']);
        $solutions = solution::orderBy('name')->get(['id', 'name', 'price']);
        $customers = users::where('user_type', 1)
            ->orderByDesc('id')
            ->get(['id', 'username', 'firstname', 'surname']);

        return view('new-backend.orders.quotation_create', [
            'products' => $products,
            'solutions' => $solutions,
            'customers' => $customers,
        ]);
    }

    /**
     * Store a new Quotation (solution or product items_json).
     */
    public function storeQuotation(Request $request)
    {
        $data = $this->validateQuotationPayload($request);
        [$solutionId, $itemsJson, $itemsCount] = $this->buildQuotationTargetData($request, $data);

        $quotation = quatation::create([
            'user_id' => (int) ($data['user_id'] ?? 0),
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => (string) ($data['phone'] ?? ''),
            'company' => (string) ($data['company'] ?? ''),
            'quote_type' => $data['quote_type'],
            'solution_id' => $solutionId,
            'detail' => (string) ($data['detail'] ?? ''),
            'items_json' => $itemsJson,
            'status' => (int) $data['status'],
        ]);
        if (empty($quotation->quote_number)) {
            $quotation->quote_number = 'QT-' . str_pad((string) $quotation->id, 5, '0', STR_PAD_LEFT);
            $quotation->save();
        }

        AuditLogger::log(
            'quotation_created',
            'quatation',
            $quotation->id,
            [
                'quote_type' => $quotation->quote_type,
                'status' => $quotation->status,
                'items_count' => $itemsCount,
            ],
            $request
        );

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'quotation' => $quotation], 201);
        }

        return redirect()
            ->route('new-backend.quotations.show', $quotation->id)
            ->with('red_status', 'สร้างใบเสนอราคา #QT-' . str_pad((string) $quotation->id, 5, '0', STR_PAD_LEFT) . ' เรียบร้อยแล้ว');
    }

    /**
     * Deep detail view for a single Quotation.
     */
    public function showQuotation($id)
    {
        $quotation = $this->findQuotationWithSolutionOrFail($id);
        $quoteItems = !empty($quotation->items_json)
            ? (json_decode($quotation->items_json, true) ?: [])
            : [];
        $customer = ((int) $quotation->user_id > 0) ? users::find((int) $quotation->user_id) : null;

        return view('new-backend.orders.quotation_show', [
            'quotation' => $quotation,
            'quoteItems' => $quoteItems,
            'customer' => $customer,
        ]);
    }

    /**
     * Show Edit Quotation form.
     */
    public function editQuotation($id)
    {
        $quotation = quatation::findOrFail($id);
        $quoteItems = !empty($quotation->items_json)
            ? (json_decode($quotation->items_json, true) ?: [])
            : [];
        $products = product::orderBy('name')->get(['id', 'name', 'model_name', 'sale_price']);
        $solutions = solution::orderBy('name')->get(['id', 'name', 'price']);
        $customers = users::where('user_type', 1)
            ->orderByDesc('id')
            ->get(['id', 'username', 'firstname', 'surname']);

        return view('new-backend.orders.quotation_edit', [
            'quotation' => $quotation,
            'quoteItems' => $quoteItems,
            'products' => $products,
            'solutions' => $solutions,
            'customers' => $customers,
        ]);
    }

    /**
     * Update an existing Quotation.
     */
    public function updateQuotation(Request $request, $id)
    {
        $quotation = quatation::findOrFail($id);
        $data = $this->validateQuotationPayload($request);
        [$solutionId, $itemsJson, $itemsCount] = $this->buildQuotationTargetData($request, $data);

        $quotation->fill([
            'user_id' => array_key_exists('user_id', $data) && $data['user_id'] !== null
                ? (int) $data['user_id']
                : (int) ($quotation->user_id ?? 0),
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => (string) ($data['phone'] ?? ''),
            'company' => (string) ($data['company'] ?? ''),
            'quote_type' => $data['quote_type'],
            'solution_id' => $solutionId,
            'detail' => (string) ($data['detail'] ?? ''),
            'items_json' => $itemsJson,
            'status' => (int) $data['status'],
        ]);
        $quotation->save();

        AuditLogger::log(
            'quotation_updated',
            'quatation',
            $quotation->id,
            [
                'quote_type' => $quotation->quote_type,
                'status' => $quotation->status,
                'items_count' => $itemsCount,
            ],
            $request
        );

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'quotation' => $quotation->fresh()]);
        }

        return redirect()
            ->route('new-backend.quotations.show', $quotation->id)
            ->with('red_status', 'อัปเดตใบเสนอราคาเรียบร้อยแล้ว');
    }

    /**
     * Delete a Quotation.
     */
    public function destroyQuotation(Request $request, $id)
    {
        $quotation = quatation::findOrFail($id);
        $quoteId = $quotation->id;
        $quoteType = $quotation->quote_type ?: 'solution';

        $quotation->delete();

        AuditLogger::log(
            'quotation_deleted',
            'quatation',
            $quoteId,
            [
                'quote_type' => $quoteType,
            ],
            $request
        );

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return redirect()
            ->route('new-backend.orders')
            ->with('red_status', 'ลบใบเสนอราคาเรียบร้อยแล้ว');
    }

    /**
     * Printable A4 Quotation document.
     */
    public function printQuotation($id)
    {
        $quotation = $this->findQuotationWithSolutionOrFail($id);
        $quoteItems = !empty($quotation->items_json)
            ? (json_decode($quotation->items_json, true) ?: [])
            : [];
        $customer = ((int) $quotation->user_id > 0) ? users::find((int) $quotation->user_id) : null;

        return view('new-backend.orders.quotation_print', [
            'quotation' => $quotation,
            'quoteItems' => $quoteItems,
            'customer' => $customer,
        ]);
    }

    /**
     * Update Quotation status (0=pending, 1=sent, 2=cancelled).
     */
    public function updateQuotationStatus(Request $request, $id)
    {
        $quotation = quatation::findOrFail($id);
        $data = $request->validate([
            'status' => 'required|integer|between:0,2',
        ]);

        $existingCols = $this->getTableColumns('quatation');

        $quotation->status = (int) $data['status'];
        if ((empty($existingCols) || isset($existingCols['admin_note'])) && $request->has('admin_note')) {
            $quotation->admin_note = trim((string) $request->input('admin_note', ''));
        }
        $quotation->save();

        AuditLogger::log(
            'quotation_status_updated',
            'quatation',
            $quotation->id,
            [
                'status' => $quotation->status,
                'quote_type' => $quotation->quote_type ?: 'solution',
            ],
            $request
        );

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'status' => $quotation->status]);
        }

        return redirect()
            ->back()
            ->with('red_status', 'อัปเดตสถานะใบเสนอราคาเรียบร้อยแล้ว');
    }

    // -------------------------------------------------------------------------
    // Internal Helpers (ANSI SQL / Eloquent compatible)
    // -------------------------------------------------------------------------

    protected function getOrderKpiCounts(): array
    {
        $grouped = purchase_order::select('status', DB::raw('COUNT(*) as cnt'))
            ->groupBy('status')
            ->pluck('cnt', 'status')
            ->all();

        $counts = [
            0 => (int) ($grouped[0] ?? 0),
            1 => (int) ($grouped[1] ?? 0),
            2 => (int) ($grouped[2] ?? 0),
            3 => (int) ($grouped[3] ?? 0),
            4 => (int) ($grouped[4] ?? 0),
        ];
        $counts['all'] = array_sum($counts);

        return $counts;
    }

    protected function getQuotationKpiCounts(): array
    {
        $grouped = quatation::select('status', DB::raw('COUNT(*) as cnt'))
            ->groupBy('status')
            ->pluck('cnt', 'status')
            ->all();

        $counts = [
            0 => (int) ($grouped[0] ?? 0),
            1 => (int) ($grouped[1] ?? 0),
            2 => (int) ($grouped[2] ?? 0),
        ];
        $counts['all'] = array_sum($counts);

        return $counts;
    }

    protected function resolveOrderStatusesFilter(Request $request): array
    {
        $selected = [];

        if ($request->has('statuses')) {
            $raw = $request->input('statuses');
            $items = is_array($raw) ? $raw : explode(',', (string) $raw);
            foreach ($items as $val) {
                if ($val !== '' && $val !== null && is_numeric($val)) {
                    $intVal = (int) $val;
                    if ($intVal >= 0 && $intVal <= 4) {
                        $selected[] = $intVal;
                    }
                }
            }
            return array_values(array_unique($selected));
        }

        if ($request->hasAny(['check0', 'check1', 'check2', 'check3', 'check4'])) {
            for ($i = 0; $i <= 4; $i++) {
                if ($request->boolean('check' . $i)) {
                    $selected[] = $i;
                }
            }
            return $selected;
        }

        return [];
    }

    protected function resolveDateRange(Request $request): array
    {
        $dateFrom = null;
        $dateTo = null;
        $daterange = trim((string) $request->input('daterange', ''));

        $rawFrom = trim((string) $request->input('date_from', ''));
        $rawTo = trim((string) $request->input('date_to', ''));

        if ($rawFrom !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $rawFrom) === 1) {
            $dt = \DateTime::createFromFormat('Y-m-d', $rawFrom);
            if ($dt !== false && $dt->format('Y-m-d') === $rawFrom) {
                $dateFrom = $rawFrom;
            }
        }

        if ($rawTo !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $rawTo) === 1) {
            $dt = \DateTime::createFromFormat('Y-m-d', $rawTo);
            if ($dt !== false && $dt->format('Y-m-d') === $rawTo) {
                $dateTo = $rawTo;
            }
        }

        if ($dateFrom === null && $dateTo === null && $daterange !== '') {
            $parts = explode('-', $daterange, 2);
            if (count($parts) === 2) {
                $p1 = trim($parts[0]);
                $p2 = trim($parts[1]);
                $d1 = \DateTime::createFromFormat('m/d/Y', $p1);
                $d2 = \DateTime::createFromFormat('m/d/Y', $p2);
                if (
                    $d1 !== false && $d1->format('m/d/Y') === $p1 &&
                    $d2 !== false && $d2->format('m/d/Y') === $p2
                ) {
                    $dateFrom = $d1->format('Y-m-d');
                    $dateTo = $d2->format('Y-m-d');
                }
            }
        }

        return [$dateFrom, $dateTo, $daterange];
    }

    protected function extractQuotationFilters(Request $request, bool $allowGenericFallback): array
    {
        $quoteQ = trim((string) $request->input(
            'quote_q',
            $allowGenericFallback ? $request->input('q', '') : ''
        ));

        $rawStatus = $request->input(
            'quote_status',
            $allowGenericFallback ? $request->input('status', '-1') : '-1'
        );
        $quoteStatus = ($rawStatus === null || $rawStatus === '') ? '-1' : (string) $rawStatus;

        return [
            'quote_q' => $quoteQ,
            'quote_status' => $quoteStatus,
        ];
    }

    protected function buildQuotationsQuery(array $filters)
    {
        $query = quatation::select('quatation.*', 'solution.name as solution_name')
            ->leftJoin('solution', 'solution.id', '=', 'quatation.solution_id');

        if ($filters['quote_status'] !== '-1' && in_array($filters['quote_status'], ['0', '1', '2'], true)) {
            $query->where('quatation.status', (int) $filters['quote_status']);
        }

        if ($filters['quote_q'] !== '') {
            $q = $filters['quote_q'];
            $like = '%' . $q . '%';
            $numericMatch = null;
            if (preg_match('/^(?:#?QT[-_]?)?0*(\d+)$/i', $q, $matches) === 1) {
                $candidateId = (int) $matches[1];
                if ($candidateId > 0) {
                    $numericMatch = $candidateId;
                }
            }

            $query->where(function ($sub) use ($like, $numericMatch) {
                $sub->where('quatation.name', 'like', $like)
                    ->orWhere('quatation.company', 'like', $like)
                    ->orWhere('quatation.email', 'like', $like)
                    ->orWhere('solution.name', 'like', $like);
                if ($numericMatch !== null) {
                    $sub->orWhere('quatation.id', $numericMatch);
                }
            });
        }

        return $query;
    }

    protected function validateOrderPayload(Request $request): array
    {
        return $request->validate([
            'user_id' => 'nullable|integer|min:0',
            'order_number' => 'nullable|string|max:16',
            'first_name' => 'required|string|max:64',
            'last_name' => 'required|string|max:64',
            'email' => 'required|email|max:256',
            'phone' => 'required|string|max:20',
            'address1' => 'required|string|max:256',
            'address2' => 'nullable|string|max:256',
            'address3' => 'nullable|string|max:256',
            'postcode' => 'nullable|string|max:16',
            'status' => 'required|integer|between:0,4',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer|exists:product,id',
            'items.*.amount' => 'required|integer|min:1|max:99999',
            'items.*.price' => 'nullable|numeric|min:0',
        ]);
    }

    protected function buildOrderLineItems(array $items): array
    {
        $productIds = array_unique(array_map(function ($it) {
            return (int) $it['product_id'];
        }, $items));

        $productsById = product::whereIn('id', $productIds)->get()->keyBy('id');

        $lineItems = [];
        $subTotal = 0.0;

        foreach ($items as $item) {
            $pid = (int) $item['product_id'];
            $prod = $productsById->get($pid);
            $amount = (int) $item['amount'];
            $unitPrice = (isset($item['price']) && $item['price'] !== '' && $item['price'] !== null)
                ? round((float) $item['price'], 2)
                : round((float) ($prod ? $prod->sale_price : 0), 2);

            $subTotal += ($unitPrice * $amount);
            $lineItems[] = [
                'product_id' => $pid,
                'amount' => $amount,
                'price' => $unitPrice,
            ];
        }

        $subTotal = round($subTotal, 2);
        $vat = round($subTotal * 0.07, 2);
        $totalCost = round($subTotal + $vat, 2);

        return [$lineItems, $subTotal, $vat, $totalCost];
    }

    protected function getOrderItemsWithProductDetails(int $orderId)
    {
        return relate_order_product::select(
            'relate_order_product.id',
            'relate_order_product.product_id',
            'relate_order_product.amount',
            'relate_order_product.price',
            'product.name as product_name',
            'product.model_name',
            'product.about',
            'product_type.name as type_name',
            'product_brand.name as brand_name'
        )
            ->leftJoin('product', 'product.id', '=', 'relate_order_product.product_id')
            ->leftJoin('product_type', 'product_type.id', '=', 'product.product_type_id')
            ->leftJoin('product_brand', 'product_brand.id', '=', 'product.product_brand_id')
            ->where('relate_order_product.purchase_order_id', $orderId)
            ->get();
    }

    protected function validateQuotationPayload(Request $request): array
    {
        return $request->validate([
            'user_id' => 'nullable|integer|min:0',
            'name' => 'required|string|max:256',
            'email' => 'required|email|max:256',
            'phone' => 'nullable|string|max:64',
            'company' => 'nullable|string|max:255',
            'quote_type' => 'required|in:solution,product',
            'solution_id' => 'nullable|integer|min:0',
            'detail' => 'nullable|string|max:5000',
            'status' => 'required|integer|between:0,2',
            'items' => 'nullable|array',
            'items.*.id' => 'required_with:items|integer|exists:product,id',
            'items.*.amount' => 'required_with:items|integer|min:1|max:99999',
        ]);
    }

    protected function buildQuotationTargetData(Request $request, array $data): array
    {
        if ($data['quote_type'] === 'solution') {
            $request->validate([
                'solution_id' => 'required|integer|exists:solution,id',
            ]);

            return [(int) $data['solution_id'], null, 0];
        }

        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|integer|exists:product,id',
            'items.*.amount' => 'required|integer|min:1|max:99999',
        ]);

        $productIds = array_unique(array_map(function ($it) {
            return (int) $it['id'];
        }, $data['items']));

        $products = product::select(
            'product.id',
            'product.name',
            'product_brand.name as brand_name',
            'product_type.name as type_name'
        )
            ->leftJoin('product_brand', 'product_brand.id', '=', 'product.product_brand_id')
            ->leftJoin('product_type', 'product_type.id', '=', 'product.product_type_id')
            ->whereIn('product.id', $productIds)
            ->get()
            ->keyBy('id');

        $builtItems = [];
        foreach ($data['items'] as $it) {
            $pid = (int) $it['id'];
            $p = $products->get($pid);
            if ($p) {
                $builtItems[] = [
                    'id' => (int) $p->id,
                    'name' => (string) $p->name,
                    'brand' => (string) ($p->brand_name ?? ''),
                    'type' => (string) ($p->type_name ?? ''),
                    'amount' => (int) $it['amount'],
                ];
            }
        }

        return [0, json_encode($builtItems, JSON_UNESCAPED_UNICODE), count($builtItems)];
    }

    /**
     * Get flipped column names for a table to guard optional schema fields.
     */
    private function getTableColumns(string $table): array
    {
        try {
            return array_flip(Schema::getColumnListing($table));
        } catch (\Exception $e) {
            return [];
        }
    }

    protected function findQuotationWithSolutionOrFail($id)
    {
        return quatation::select(
            'quatation.*',
            'solution.name as solution_name',
            'solution.price as solution_price',
            'solution.about as solution_about'
        )
            ->leftJoin('solution', 'solution.id', '=', 'quatation.solution_id')
            ->where('quatation.id', $id)
            ->firstOrFail();
    }
}
