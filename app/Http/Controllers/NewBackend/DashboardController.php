<?php

namespace App\Http\Controllers\NewBackend;

use App\Http\Controllers\Controller;
use App\Models\InventoryStock;
use App\Models\MachineSchedule;
use App\Models\ProductionQueue;
use App\Models\product;
use App\Models\product_type;
use App\Models\purchase_order;
use App\Models\users;
use Carbon\Carbon;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalIncome = (float) purchase_order::where('status', 3)->sum('total_cost');
        $totalOrder = purchase_order::where('status', 3)->count();
        $allOrdersCount = purchase_order::count();
        $amountUserPurchase = purchase_order::where('status', 3)->distinct('user_id')->count('user_id');
        $amountUser = users::where('user_type', 1)->count();

        $hotProducts = product::select(
            'product.id',
            'product.name',
            'product.model_name',
            'product.sale_price',
            'product_type.name as type_name',
            DB::raw('COALESCE(SUM(relate_order_product.amount), 0) as sold_amount')
        )
            ->leftJoin('product_type', 'product_type.id', '=', 'product.product_type_id')
            ->leftJoin('relate_order_product', 'relate_order_product.product_id', '=', 'product.id')
            ->groupBy('product.id', 'product.name', 'product.model_name', 'product.sale_price', 'product_type.name')
            ->orderByDesc('sold_amount')
            ->take(5)
            ->get();

        $recentOrders = purchase_order::orderByDesc('id')->take(6)->get();
        $orderStatusConfig = Config::get('globalconfig.order_status_text');

        $queues = ProductionQueue::orderByRaw(
            "CASE priority WHEN 'urgent' THEN 1 WHEN 'high' THEN 2 WHEN 'normal' THEN 3 ELSE 4 END ASC"
        )->orderBy('due_date')->get();

        $queueCounts = [
            'queued' => $queues->where('status', 'queued')->count(),
            'in_progress' => $queues->where('status', 'in_progress')->count(),
            'qc' => $queues->where('status', 'qc')->count(),
            'completed' => $queues->where('status', 'completed')->count(),
            'delayed' => $queues->where('status', 'delayed')->count(),
        ];

        $lowStocks = InventoryStock::whereColumn('current_qty', '<=', 'min_qty')
            ->orderBy('current_qty')
            ->take(5)
            ->get();
        $totalStockItems = InventoryStock::count();
        $totalStockUnits = (int) InventoryStock::sum('current_qty');

        $machineSchedules = MachineSchedule::orderBy('scheduled_start')->get();
        $avgUtilization = (int) round($machineSchedules->where('status', '!=', 'maintenance')->avg('utilization_pct') ?? 82);

        $trendLabels = [];
        $trendValues = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = Carbon::today()->subDays($i);
            $trendLabels[] = $d->format('d M');
            $daySum = (float) purchase_order::whereDate('created_at', $d->toDateString())->sum('total_cost');
            $trendValues[] = $daySum;
        }

        $categoryBars = product_type::select('product_type.name', DB::raw('COUNT(product.id) as cnt'))
            ->leftJoin('product', 'product.product_type_id', '=', 'product_type.id')
            ->groupBy('product_type.id', 'product_type.name')
            ->orderByDesc('cnt')
            ->take(5)
            ->get();

        return view('new-backend.dashboard', [
            'totalIncome' => $totalIncome,
            'totalOrder' => $totalOrder,
            'allOrdersCount' => $allOrdersCount,
            'amountUserPurchase' => $amountUserPurchase,
            'amountUser' => $amountUser,
            'hotProducts' => $hotProducts,
            'recentOrders' => $recentOrders,
            'orderStatusConfig' => $orderStatusConfig,
            'queues' => $queues,
            'queueCounts' => $queueCounts,
            'lowStocks' => $lowStocks,
            'totalStockItems' => $totalStockItems,
            'totalStockUnits' => $totalStockUnits,
            'machineSchedules' => $machineSchedules,
            'avgUtilization' => $avgUtilization,
            'trendLabels' => $trendLabels,
            'trendValues' => $trendValues,
            'categoryBars' => $categoryBars,
        ]);
    }
}
