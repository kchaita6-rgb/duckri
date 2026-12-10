<?php

namespace App\Services\NewBackend;

use Illuminate\Support\Facades\Schema;
use App\Models\purchase_order;
use App\Models\quatation;
use App\Models\ProductionQueue;
use App\Models\InventoryStock;
use App\Models\MachineSchedule;
use App\Models\users;

class NavBadgeService
{
    /**
     * Build shared navigation badges and admin user context without mutating DB state.
     *
     * @return array
     */
    public function getSharedData(): array
    {
        $newOrderCount = Schema::hasTable('purchase_order')
            ? purchase_order::where('status', 0)->count()
            : 0;

        $quotationCount = Schema::hasTable('quatation')
            ? quatation::where('status', 0)->count()
            : 0;

        $activeQueueCount = Schema::hasTable('production_queues')
            ? ProductionQueue::whereIn('status', ['queued', 'in_progress', 'qc', 'delayed'])->count()
            : 0;

        $lowStockCount = Schema::hasTable('inventory_stocks')
            ? InventoryStock::whereColumn('current_qty', '<=', 'min_qty')->count()
            : 0;

        $runningMachineCount = Schema::hasTable('machine_schedules')
            ? MachineSchedule::where('status', 'running')->count()
            : 0;

        $sessionUserId = (int) session('backend_user_id', 0);
        $activeAdmin = ($sessionUserId > 0 && Schema::hasTable('users'))
            ? users::select('id', 'username', 'email', 'user_type')
                ->where('id', $sessionUserId)
                ->whereIn('user_type', [4, 8])
                ->where('status', 1)
                ->first()
            : null;

        return [
            'navBadges' => [
                'orders' => $newOrderCount + $quotationCount,
                'new_orders' => $newOrderCount,
                'quotations' => $quotationCount,
                'queues' => $activeQueueCount,
                'low_stock' => $lowStockCount,
                'running_machines' => $runningMachineCount,
                'total_alerts' => $newOrderCount + $quotationCount + $lowStockCount,
            ],
            'adminUser' => [
                'id' => $activeAdmin ? (int) $activeAdmin->id : 0,
                'name' => $activeAdmin ? (string) ($activeAdmin->username ?: 'Admin') : 'Admin',
                'email' => $activeAdmin ? (string) ($activeAdmin->email ?: '') : '',
                'type' => $activeAdmin ? (int) $activeAdmin->user_type : 4,
            ],
        ];
    }
}
