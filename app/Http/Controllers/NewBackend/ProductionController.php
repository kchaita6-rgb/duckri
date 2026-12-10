<?php

namespace App\Http\Controllers\NewBackend;

use App\Http\Controllers\Controller;
use App\Models\InventoryStock;
use App\Models\MachineSchedule;
use App\Models\ProductionQueue;
use App\Models\product;
use App\Models\solution;
use App\Services\NewBackend\AuditLogger;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ProductionController extends Controller
{
    public function index()
    {
        $queues = ProductionQueue::orderByDesc('id')->get();
        $stocks = InventoryStock::orderByRaw('CASE WHEN current_qty <= min_qty THEN 0 ELSE 1 END')
            ->orderBy('item_name')
            ->get();
        $machines = MachineSchedule::orderBy('scheduled_start')->get();
        $products = product::select('id', 'name', 'model_name')->orderBy('name')->get();
        $solutions = solution::select('id', 'name')->orderBy('name')->get();

        return view('new-backend.production', [
            'queues' => $queues,
            'stocks' => $stocks,
            'machines' => $machines,
            'products' => $products,
            'solutions' => $solutions,
        ]);
    }

    public function saveQueue(Request $request)
    {
        $data = $request->validate([
            'id' => 'nullable|integer',
            'title' => 'required|string|max:255',
            'customer_name' => 'nullable|string|max:150',
            'qty' => 'required|integer|min:1',
            'completed_qty' => 'nullable|integer|min:0',
            'status' => 'required|in:queued,in_progress,qc,completed,delayed',
            'priority' => 'required|in:normal,high,urgent',
            'machine_name' => 'nullable|string|max:150',
            'assigned_to' => 'nullable|string|max:120',
            'start_date' => 'nullable|date',
            'due_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $isUpdate = !empty($data['id']);
        if ($isUpdate) {
            $queue = ProductionQueue::findOrFail($data['id']);
            $queue->update($data);
        } else {
            $nextNum = (ProductionQueue::max('id') ?? 0) + 1;
            $data['queue_code'] = 'PQ-' . date('Y') . '-' . str_pad((string) $nextNum, 3, '0', STR_PAD_LEFT);
            $data['completed_qty'] = $data['completed_qty'] ?? 0;
            $queue = ProductionQueue::create($data);
        }

        AuditLogger::log(
            $isUpdate ? 'production_queue_updated' : 'production_queue_created',
            'production_queues',
            $queue->id,
            ['queue_code' => $queue->queue_code, 'status' => $queue->status],
            $request
        );

        return response()->json(['ok' => true, 'queue' => $queue]);
    }

    public function updateQueueStatus(Request $request, $id)
    {
        $queue = ProductionQueue::findOrFail($id);
        $data = $request->validate([
            'status' => 'required|in:queued,in_progress,qc,completed,delayed',
        ]);

        $queue->status = $data['status'];
        if ($data['status'] === 'completed') {
            $queue->completed_qty = (int) $queue->qty;
        }
        $queue->save();

        AuditLogger::log(
            'production_queue_status_updated',
            'production_queues',
            $queue->id,
            ['status' => $queue->status],
            $request
        );

        return response()->json(['ok' => true, 'queue' => $queue]);
    }

    public function deleteQueue(Request $request, $id)
    {
        $queue = ProductionQueue::findOrFail($id);
        $queueCode = $queue->queue_code;
        $queue->delete();

        AuditLogger::log(
            'production_queue_deleted',
            'production_queues',
            $id,
            ['queue_code' => $queueCode],
            $request
        );

        return response()->json(['ok' => true]);
    }

    public function saveStock(Request $request)
    {
        $data = $request->validate([
            'id' => 'nullable|integer',
            'sku' => 'required|string|max:64',
            'item_name' => 'required|string|max:255',
            'category_name' => 'nullable|string|max:120',
            'current_qty' => 'required|integer|min:0',
            'min_qty' => 'required|integer|min:0',
            'unit' => 'required|string|max:32',
            'location' => 'required|string|max:120',
        ]);

        $isUpdate = !empty($data['id']);
        if ($isUpdate) {
            $stock = InventoryStock::findOrFail($data['id']);
            $stock->update($data);
        } else {
            $data['last_restocked_at'] = Carbon::now();
            $stock = InventoryStock::create($data);
        }

        AuditLogger::log(
            $isUpdate ? 'inventory_stock_updated' : 'inventory_stock_created',
            'inventory_stocks',
            $stock->id,
            ['sku' => $stock->sku, 'current_qty' => (int) $stock->current_qty],
            $request
        );

        return response()->json(['ok' => true, 'stock' => $stock]);
    }

    public function adjustStock(Request $request, $id)
    {
        $stock = InventoryStock::findOrFail($id);
        $data = $request->validate([
            'delta' => 'required|integer',
        ]);

        $delta = (int) $data['delta'];
        $newQty = max(0, (int) $stock->current_qty + $delta);
        $stock->current_qty = $newQty;
        if ($delta > 0) {
            $stock->last_restocked_at = Carbon::now();
        }
        $stock->save();

        if ($stock->product_id) {
            product::where('id', $stock->product_id)->update(['amount_units' => $newQty]);
        }

        AuditLogger::log(
            'inventory_stock_adjusted',
            'inventory_stocks',
            $stock->id,
            ['delta' => $delta, 'new_qty' => $newQty, 'product_id' => $stock->product_id],
            $request
        );

        return response()->json(['ok' => true, 'stock' => $stock]);
    }

    public function saveMachineSchedule(Request $request)
    {
        $data = $request->validate([
            'id' => 'nullable|integer',
            'machine_code' => 'required|string|max:40',
            'machine_name' => 'required|string|max:200',
            'task_title' => 'required|string|max:255',
            'task_type' => 'required|in:production,maintenance,calibration,standby',
            'status' => 'required|in:scheduled,running,maintenance,completed,paused',
            'operator_name' => 'nullable|string|max:120',
            'scheduled_start' => 'nullable|date',
            'scheduled_end' => 'nullable|date',
            'utilization_pct' => 'nullable|integer|min:0|max:100',
            'notes' => 'nullable|string',
        ]);

        $isUpdate = !empty($data['id']);
        if ($isUpdate) {
            $schedule = MachineSchedule::findOrFail($data['id']);
            $schedule->update($data);
        } else {
            $schedule = MachineSchedule::create($data);
        }

        AuditLogger::log(
            $isUpdate ? 'machine_schedule_updated' : 'machine_schedule_created',
            'machine_schedules',
            $schedule->id,
            ['machine_code' => $schedule->machine_code, 'status' => $schedule->status],
            $request
        );

        return response()->json(['ok' => true, 'schedule' => $schedule]);
    }

    public function updateMachineScheduleStatus(Request $request, $id)
    {
        $schedule = MachineSchedule::findOrFail($id);
        $data = $request->validate([
            'status' => 'required|in:scheduled,running,maintenance,completed,paused',
        ]);

        $status = $data['status'];
        $schedule->status = $status;
        if ($status === 'maintenance' || $status === 'paused') {
            $schedule->utilization_pct = 0;
        } elseif ($status === 'running' && (int) $schedule->utilization_pct === 0) {
            $schedule->utilization_pct = 85;
        }
        $schedule->save();

        AuditLogger::log(
            'machine_schedule_status_updated',
            'machine_schedules',
            $schedule->id,
            ['status' => $schedule->status],
            $request
        );

        return response()->json(['ok' => true, 'schedule' => $schedule]);
    }

    public function deleteMachineSchedule(Request $request, $id)
    {
        $schedule = MachineSchedule::findOrFail($id);
        $machineCode = $schedule->machine_code;
        $schedule->delete();

        AuditLogger::log(
            'machine_schedule_deleted',
            'machine_schedules',
            $id,
            ['machine_code' => $machineCode],
            $request
        );

        return response()->json(['ok' => true]);
    }
}
