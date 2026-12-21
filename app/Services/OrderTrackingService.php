<?php

namespace App\Services;

use App\Models\product;
use App\Models\purchase_order;
use App\Models\quatation;
use App\Models\relate_order_product;
use App\Models\solution;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Service: OrderTrackingService
 * ศูนย์กลางค้นหาและจัดรูปแบบข้อมูลติดตามสถานะคำสั่งซื้อ (PO/OR) และใบเสนอราคา (QT)
 * สำหรับหน้าติดตามสถานะสาธารณะและประวัติคำสั่งซื้อของสมาชิก
 *
 * แก้ปัญหาอะไร:
 * - รวมการค้นหาหลายรูปแบบรหัส (เช่น QT-00012, PO-00034, DRD-QT-2026-0842, เลขพัสดุ, หรือ ID ตัวเลข)
 * - ผูกสถานะจากระบบเว็บเข้ากับความคืบหน้าโครงการจริงในตาราง `drd_projects` / `drd_tasks`
 * - ปิดบังชื่อ บริษัท และอีเมลอัตโนมัติ (masking) เมื่อผู้ค้นหาไม่ใช่เจ้าของรายการ เพื่อความปลอดภัยตาม PDPA
 *
 * ข้อควรระวัง:
 * - ตาราง `quatation` สะกดแบบนี้ตามของเดิมในฐานข้อมูล
 * - ใช้ `Schema::hasColumn` / `Schema::hasTable` หลายจุดเพื่อรองรับ DB เวอร์ชันเก่าที่ยังไม่มีคอลัมน์เสริมหรือตาราง DRD
 */
class OrderTrackingService
{
    public const ORDER_STATUS_META = [
        0 => ['label' => 'ออเดอร์ใหม่ / รอชำระเงิน', 'short' => 'รอชำระเงิน', 'tone' => 'warning'],
        1 => ['label' => 'ชำระเงินเสร็จสิ้น', 'short' => 'ชำระเงินแล้ว', 'tone' => 'info'],
        2 => ['label' => 'กำลังเตรียมสินค้า', 'short' => 'เตรียมสินค้า', 'tone' => 'primary'],
        3 => ['label' => 'จัดส่งแล้ว / เสร็จสิ้น', 'short' => 'จัดส่งแล้ว', 'tone' => 'success'],
        4 => ['label' => 'ยกเลิก', 'short' => 'ยกเลิก', 'tone' => 'danger'],
    ];

    public const QUOTATION_STATUS_META = [
        0 => ['label' => 'รอดำเนินการ / วิศวกรตรวจสอบ', 'short' => 'รอดำเนินการ', 'tone' => 'warning'],
        1 => ['label' => 'ส่งใบเสนอราคาแล้ว / เสร็จสิ้น', 'short' => 'ส่งใบเสนอราคาแล้ว', 'tone' => 'success'],
        2 => ['label' => 'ยกเลิก', 'short' => 'ยกเลิก', 'tone' => 'danger'],
    ];

    public const PROJECT_STATUS_LABELS = [
        'PLANNING'  => 'วางแผน',
        'ACTIVE'    => 'กำลังดำเนินการ',
        'ON_HOLD'   => 'พักโครงการ',
        'DELIVERED' => 'ส่งงานให้ลูกค้าแล้ว',
        'COMPLETED' => 'เสร็จสิ้น',
        'CANCELLED' => 'ยกเลิก',
    ];

    /**
     * จัดรูปแบบรหัสคำสั่งซื้อสำหรับแสดงผล (ใช้ order_number ถ้ามี ไม่เช่นนั้นสร้างเป็น PO-00001)
     */
    public static function formatOrderCode($order): string
    {
        $orderNumber = trim((string) ($order->order_number ?? ''));
        if ($orderNumber !== '') {
            return ltrim($orderNumber, '#');
        }
        return 'PO-' . str_pad((string) $order->id, 5, '0', STR_PAD_LEFT);
    }

    /**
     * จัดรูปแบบรหัสใบเสนอราคาสำหรับแสดงผล (ใช้ quote_number ถ้ามี ไม่เช่นนั้นสร้างเป็น QT-00001)
     */
    public static function formatQuotationCode($quotation): string
    {
        $quoteNumber = trim((string) ($quotation->quote_number ?? ''));
        if ($quoteNumber !== '') {
            return ltrim($quoteNumber, '#');
        }
        return 'QT-' . str_pad((string) $quotation->id, 5, '0', STR_PAD_LEFT);
    }

    /**
     * ค้นหาใบเสนอราคาและคำสั่งซื้อด้วยรหัส QT / PO / OR, เลขพัสดุ หรือ ID ตัวเลข
     * ผลลัพธ์จะถูกจัดเรียงให้รายการที่รหัสตรงเป๊ะ (exact match) ขึ้นก่อน ตามด้วยรายการที่อัปเดตล่าสุด
     */
    public function searchByCode(string $rawCode, ?int $currentUserId = null): array
    {
        $cleaned = ltrim(trim($rawCode), '#');
        if ($cleaned === '') {
            return [];
        }

        $searchOrders = false;
        $searchQuotations = false;
        $orderIdMatch = null;
        $quoteIdMatch = null;

        if (preg_match('/^(?:DRD[-_]?)?QT[-_]?0*(\d+)$/i', $cleaned, $m) === 1) {
            $searchQuotations = true;
            $candidate = (int) $m[1];
            if ($candidate > 0) {
                $quoteIdMatch = $candidate;
            }
        } elseif (preg_match('/^(?:DRD[-_]?)?(?:PO|OR)[-_]?0*(\d+)$/i', $cleaned, $m) === 1) {
            $searchOrders = true;
            $candidate = (int) $m[1];
            if ($candidate > 0) {
                $orderIdMatch = $candidate;
            }
        } elseif (preg_match('/^0*(\d+)$/', $cleaned, $m) === 1) {
            $candidate = (int) $m[1];
            if ($candidate > 0) {
                $searchOrders = true;
                $searchQuotations = true;
                $orderIdMatch = $candidate;
                $quoteIdMatch = $candidate;
            }
        } else {
            // Custom multi-segment reference (e.g. DRD-QT-2026-0842 or custom PO/tracking code)
            $upper = strtoupper($cleaned);
            if (strpos($upper, 'QT') !== false) {
                $searchQuotations = true;
            }
            if (strpos($upper, 'PO') !== false || strpos($upper, 'OR') !== false) {
                $searchOrders = true;
            }
            if (!$searchOrders && !$searchQuotations) {
                $searchOrders = true;
                $searchQuotations = true;
            }
        }

        $orders = collect();
        if ($searchOrders) {
            $lower = mb_strtolower($cleaned, 'UTF-8');
            $hasTracking = Schema::hasColumn('purchase_order', 'tracking_number');
            $orders = purchase_order::where(function ($q) use ($lower, $orderIdMatch, $hasTracking) {
                $q->whereRaw('LOWER(order_number) = ?', [$lower])
                    ->orWhereRaw('LOWER(order_number) = ?', ['#' . $lower]);
                if ($hasTracking) {
                    $q->orWhereRaw('LOWER(tracking_number) = ?', [$lower]);
                }
                if ($orderIdMatch !== null) {
                    $q->orWhere('id', $orderIdMatch);
                }
            })
                ->orderByDesc('id')
                ->get();
        }

        $quotations = collect();
        if ($searchQuotations) {
            $lower = mb_strtolower($cleaned, 'UTF-8');
            $hasQuoteNumber = Schema::hasColumn('quatation', 'quote_number');
            $quotations = quatation::where(function ($q) use ($lower, $quoteIdMatch, $hasQuoteNumber) {
                if ($hasQuoteNumber) {
                    $q->whereRaw('LOWER(quote_number) = ?', [$lower])
                        ->orWhereRaw('LOWER(quote_number) = ?', ['#' . $lower]);
                }
                if ($quoteIdMatch !== null) {
                    $q->orWhere('id', $quoteIdMatch);
                }
            })
                ->orderByDesc('id')
                ->get();
        }

        $enrichedOrders = $this->enrichOrders($orders, $currentUserId);
        $enrichedQuotes = $this->enrichQuotations($quotations, $currentUserId);

        // Merge with quotations/orders ordered by exact code match first, then newest updated_at
        $merged = array_merge($enrichedQuotes, $enrichedOrders);
        $lowerCleaned = mb_strtolower($cleaned, 'UTF-8');
        usort($merged, function (array $a, array $b) use ($lowerCleaned): int {
            $aExact = mb_strtolower($a['code'], 'UTF-8') === $lowerCleaned ? 1 : 0;
            $bExact = mb_strtolower($b['code'], 'UTF-8') === $lowerCleaned ? 1 : 0;
            if ($aExact !== $bExact) {
                return $bExact <=> $aExact;
            }
            return strcmp((string) $b['updated_at'], (string) $a['updated_at']);
        });

        return $merged;
    }

    /**
     * โหลดประวัติคำสั่งซื้อและใบเสนอราคาทั้งหมดของสมาชิกที่ล็อกอินอยู่
     * สำหรับใบเสนอราคาจะดึงรายการที่ลูกค้าเคยส่งแบบ Guest (user_id = 0) ด้วยหากอีเมลตรงกัน
     */
    public function getMemberHistory(int $userId, ?string $email = null): array
    {
        if ($userId <= 0) {
            return ['orders' => [], 'quotations' => []];
        }

        $orders = purchase_order::where('user_id', $userId)
            ->orderByDesc('id')
            ->get();

        $quotations = quatation::where(function ($q) use ($userId, $email) {
            $q->where('user_id', $userId);
            $trimmedEmail = trim((string) $email);
            if ($trimmedEmail !== '') {
                $q->orWhere(function ($sub) use ($trimmedEmail) {
                    $sub->where('user_id', 0)
                        ->whereRaw('LOWER(email) = ?', [mb_strtolower($trimmedEmail, 'UTF-8')]);
                });
            }
        })
            ->orderByDesc('id')
            ->get();

        return [
            'orders' => $this->enrichOrders($orders, $userId),
            'quotations' => $this->enrichQuotations($quotations, $userId),
        ];
    }

    /**
     * ดึงข้อมูลโครงการ DRD ที่เชื่อมโยงกับเอกสารต้นทาง (`PURCHASE_ORDER` หรือ `QUOTATION`)
     */
    public function getLinkedProjectForRecord(string $sourceType, int $sourceRefId): ?array
    {
        $map = $this->loadLinkedProjects($sourceType, [$sourceRefId]);
        return $map[$sourceRefId] ?? null;
    }

    /**
     * แปลงรายการคำสั่งซื้อเป็นโครงสร้างมาตรฐานสำหรับ UI พร้อมคำนวณ step ความคืบหน้า 4 ขั้น
     * และปิดบังข้อมูลส่วนบุคคล (ชื่อ/อีเมล) หากผู้ดูไม่ใช่เจ้าของออเดอร์
     */
    protected function enrichOrders($orders, ?int $currentUserId = null): array
    {
        if ($orders->isEmpty()) {
            return [];
        }

        $orderIds = $orders->pluck('id')->map(function ($id) {
            return (int) $id;
        })->all();

        $itemsByOrder = $this->loadOrderItems($orderIds);
        $projectsByOrder = $this->loadLinkedProjects('PURCHASE_ORDER', $orderIds);

        $results = [];
        $orderStatusMap = __('commerce.tracking.order_status');
        $orderStepsLabels = __('commerce.tracking.order_steps');
        foreach ($orders as $order) {
            $id = (int) $order->id;
            $statusInt = (int) ($order->status ?? 0);
            $meta = self::ORDER_STATUS_META[$statusInt] ?? self::ORDER_STATUS_META[0];
            $locMeta = is_array($orderStatusMap) && isset($orderStatusMap[$statusInt]) ? $orderStatusMap[$statusInt] : $meta;
            $code = self::formatOrderCode($order);
            $isOwner = $currentUserId !== null && $currentUserId > 0 && (int) $order->user_id === $currentUserId;
            $linkedProject = $projectsByOrder[$id] ?? null;

            $stepDone = $statusInt === 4 ? 0 : min(4, $statusInt + 1);
            $steps = [
                ['label' => '1. ' . ($orderStepsLabels[0] ?? 'รับคำสั่งซื้อ'), 'done' => $statusInt !== 4 && $stepDone >= 1],
                ['label' => '2. ' . ($orderStepsLabels[1] ?? 'ชำระเงินแล้ว'), 'done' => $statusInt !== 4 && $stepDone >= 2],
                ['label' => '3. ' . ($orderStepsLabels[2] ?? 'เตรียมสินค้า'), 'done' => $statusInt !== 4 && $stepDone >= 3],
                ['label' => '4. ' . ($orderStepsLabels[3] ?? 'จัดส่งแล้ว'), 'done' => $statusInt !== 4 && $stepDone >= 4],
            ];

            $fullName = trim((string) ($order->first_name ?? '') . ' ' . (string) ($order->last_name ?? ''));
            $results[] = [
                'id' => $id,
                'record_type' => 'order',
                'type_label' => __('commerce.tracking.type_order'),
                'code' => $code,
                'alt_code' => 'PO-' . str_pad((string) $id, 5, '0', STR_PAD_LEFT),
                'status' => $statusInt,
                'status_label' => $locMeta['label'] ?? $meta['label'],
                'status_short' => $locMeta['short'] ?? $meta['short'],
                'status_tone' => $meta['tone'],
                'step_done' => $stepDone,
                'steps' => $steps,
                'tracking_number' => trim((string) ($order->tracking_number ?? '')),
                'admin_note' => trim((string) ($order->admin_note ?? '')),
                'total_cost' => (float) ($order->total_cost ?? 0),
                'sub_total' => (float) ($order->sub_total ?? 0),
                'vat' => (float) ($order->vat ?? 0),
                'customer_name' => $isOwner ? $fullName : $this->maskName($fullName),
                'company' => '',
                'contact_summary' => $isOwner
                    ? trim((string) ($order->email ?? ''))
                    : $this->maskEmail((string) ($order->email ?? '')),
                'items' => $itemsByOrder[$id] ?? [],
                'linked_project' => $linkedProject,
                'is_owner' => $isOwner,
                'detail_url' => $isOwner ? '/order_detail/' . $id : null,
                'cancel_url' => ($isOwner && $statusInt === 0) ? '/cancel_order/' . $id : null,
                'created_at' => $order->created_at ? (string) $order->created_at : '-',
                'updated_at' => $order->updated_at ? (string) $order->updated_at : ($order->created_at ? (string) $order->created_at : '-'),
            ];
        }

        return $results;
    }

    /**
     * แปลงรายการใบเสนอราคาเป็นโครงสร้างมาตรฐานสำหรับ UI
     * ความคืบหน้า 4 ขั้นจะรวมสถานะใบเสนอราคาเข้ากับสถานะโครงการใน DRD (หากมีการแปลงเป็นโครงการแล้ว)
     */
    protected function enrichQuotations($quotations, ?int $currentUserId = null): array
    {
        if ($quotations->isEmpty()) {
            return [];
        }

        $quoteIds = $quotations->pluck('id')->map(function ($id) {
            return (int) $id;
        })->all();

        $solutionIds = $quotations->pluck('solution_id')
            ->filter(function ($sid) {
                return (int) $sid > 0;
            })
            ->unique()
            ->values()
            ->all();

        $solutionsById = !empty($solutionIds)
            ? solution::whereIn('id', $solutionIds)->get()->keyBy('id')
            : collect();

        $projectsByQuote = $this->loadLinkedProjects('QUOTATION', $quoteIds);

        $results = [];
        $quoteStatusMap = __('commerce.tracking.quote_status');
        $quoteStepsLabels = __('commerce.tracking.quote_steps');
        foreach ($quotations as $quote) {
            $id = (int) $quote->id;
            $statusInt = (int) ($quote->status ?? 0);
            $meta = self::QUOTATION_STATUS_META[$statusInt] ?? self::QUOTATION_STATUS_META[0];
            $locMeta = is_array($quoteStatusMap) && isset($quoteStatusMap[$statusInt]) ? $quoteStatusMap[$statusInt] : $meta;
            $code = self::formatQuotationCode($quote);
            $isOwner = $currentUserId !== null && $currentUserId > 0 && (int) $quote->user_id === $currentUserId;
            $linkedProject = $projectsByQuote[$id] ?? null;

            $rawItems = !empty($quote->items_json) ? (json_decode((string) $quote->items_json, true) ?: []) : [];
            $items = [];
            foreach ($rawItems as $qi) {
                $items[] = [
                    'name' => (string) ($qi['name'] ?? '-'),
                    'detail' => trim((string) ($qi['brand'] ?? '') . (!empty($qi['type']) && ($qi['type'] ?? '') !== ($qi['brand'] ?? '') ? ' / ' . $qi['type'] : '')),
                    'amount' => max(1, (int) ($qi['amount'] ?? 1)),
                    'price' => null,
                ];
            }
            if (empty($items) && (int) $quote->solution_id > 0) {
                $sol = $solutionsById->get((int) $quote->solution_id);
                $items[] = [
                    'name' => $sol ? dr_t_field($sol, 'name') : ('Solution #' . $quote->solution_id),
                    'detail' => __('commerce.quote.solutions_group'),
                    'amount' => 1,
                    'price' => null,
                ];
            }

            // Progress steps combine quotation status + linked DRD backend project if converted
            $stepDone = 1;
            if ($statusInt === 2) {
                $stepDone = 0;
            } elseif ($linkedProject !== null) {
                $projSt = $linkedProject['status'];
                if (in_array($projSt, ['DELIVERED', 'COMPLETED'], true)) {
                    $stepDone = 4;
                } elseif (in_array($projSt, ['ACTIVE', 'ON_HOLD', 'PLANNING'], true)) {
                    $stepDone = 3;
                } else {
                    $stepDone = 2;
                }
            } elseif ($statusInt === 1) {
                $stepDone = 4;
            } else {
                $stepDone = 2;
            }

            $steps = [
                ['label' => '1. ' . ($quoteStepsLabels[0] ?? 'รับคำขอ'), 'done' => $statusInt !== 2 && $stepDone >= 1],
                ['label' => '2. ' . ($quoteStepsLabels[1] ?? 'ตรวจสอบสเปก'), 'done' => $statusInt !== 2 && $stepDone >= 2],
                ['label' => '3. ' . ($quoteStepsLabels[2] ?? 'ออกใบเสนอราคา'), 'done' => $statusInt !== 2 && $stepDone >= 3],
                ['label' => '4. ' . ($quoteStepsLabels[3] ?? 'ดำเนินการ/ส่งมอบ'), 'done' => $statusInt !== 2 && $stepDone >= 4],
            ];

            $rawName = trim((string) ($quote->name ?? ''));
            $rawCompany = trim((string) ($quote->company ?? ''));

            $results[] = [
                'id' => $id,
                'record_type' => 'quotation',
                'type_label' => __('commerce.tracking.type_quote'),
                'code' => $code,
                'alt_code' => 'QT-' . str_pad((string) $id, 5, '0', STR_PAD_LEFT),
                'status' => $statusInt,
                'status_label' => $locMeta['label'] ?? $meta['label'],
                'status_short' => $locMeta['short'] ?? $meta['short'],
                'status_tone' => $meta['tone'],
                'step_done' => $stepDone,
                'steps' => $steps,
                'tracking_number' => '',
                'admin_note' => trim((string) ($quote->admin_note ?? '')),
                'detail' => trim((string) ($quote->detail ?? '')),
                'quote_type' => (string) ($quote->quote_type ?? 'solution'),
                'total_cost' => isset($quote->total_amount) && $quote->total_amount !== null ? (float) $quote->total_amount : null,
                'pdf_path' => trim((string) ($quote->pdf_path ?? '')),
                'sent_at' => !empty($quote->sent_at) ? (string) $quote->sent_at : null,
                'customer_name' => $isOwner ? $rawName : $this->maskName($rawName),
                'company' => $isOwner ? $rawCompany : $this->maskName($rawCompany),
                'contact_summary' => $isOwner
                    ? trim((string) ($quote->email ?? ''))
                    : $this->maskEmail((string) ($quote->email ?? '')),
                'items' => $items,
                'linked_project' => $linkedProject,
                'is_owner' => $isOwner,
                'detail_url' => null,
                'cancel_url' => null,
                'created_at' => $quote->created_at ? (string) $quote->created_at : '-',
                'updated_at' => $quote->updated_at ? (string) $quote->updated_at : ($quote->created_at ? (string) $quote->created_at : '-'),
            ];
        }

        return $results;
    }

    /**
     * โหลดรายการสินค้าภายในแต่ละออเดอร์จาก `relate_order_product` join `product` แบบ batch
     * จัดกลุ่มคืนค่าเป็น `[purchase_order_id => [...items]]`
     */
    protected function loadOrderItems(array $orderIds): array
    {
        if (empty($orderIds) || !Schema::hasTable('relate_order_product')) {
            return [];
        }

        $rows = relate_order_product::select(
            'relate_order_product.purchase_order_id',
            'relate_order_product.product_id',
            'relate_order_product.amount',
            'relate_order_product.price',
            'product.name as product_name',
            'product.name_en as product_name_en',
            'product.model_name'
        )
            ->leftJoin('product', 'product.id', '=', 'relate_order_product.product_id')
            ->whereIn('relate_order_product.purchase_order_id', $orderIds)
            ->get();

        $grouped = [];
        foreach ($rows as $row) {
            $prodName = dr_t_field($row, 'product_name', 'Product #' . $row->product_id);
            $grouped[(int) $row->purchase_order_id][] = [
                'name' => $prodName,
                'detail' => (string) ($row->model_name ?? ''),
                'amount' => max(1, (int) $row->amount),
                'price' => (float) $row->price,
            ];
        }

        return $grouped;
    }

    /**
     * โหลดโครงการ DRD ที่ไม่ถูก archive ซึ่งผูกกับออเดอร์/ใบเสนอราคาต้นทาง
     * คำนวณเปอร์เซ็นต์ความคืบหน้าจากค่าเฉลี่ยของงานใน `drd_tasks` หากมีงานอยู่จริง
     */
    protected function loadLinkedProjects(string $sourceType, array $sourceRefIds): array
    {
        if (
            empty($sourceRefIds) ||
            !Schema::hasTable('drd_projects') ||
            !Schema::hasColumn('drd_projects', 'sourceType') ||
            !Schema::hasColumn('drd_projects', 'sourceRefId')
        ) {
            return [];
        }

        try {
            $projects = DB::table('drd_projects')
                ->where('sourceType', $sourceType)
                ->whereIn('sourceRefId', $sourceRefIds)
                ->where('isArchived', 0)
                ->get();

            if ($projects->isEmpty()) {
                return [];
            }

            $taskProgressByProject = [];
            if (Schema::hasTable('drd_tasks')) {
                $projIds = $projects->pluck('id')->all();
                $tasks = DB::table('drd_tasks')
                    ->select('projectId', 'progress')
                    ->whereIn('projectId', $projIds)
                    ->get();
                foreach ($tasks as $t) {
                    $taskProgressByProject[$t->projectId][] = (int) $t->progress;
                }
            }

            $result = [];
            foreach ($projects as $p) {
                $pTasks = $taskProgressByProject[$p->id] ?? [];
                $progress = !empty($pTasks)
                    ? (int) round(array_sum($pTasks) / count($pTasks))
                    : (int) ($p->progress ?? 0);
                $statusKey = (string) ($p->status ?? 'PLANNING');

                $projStatusMap = __('commerce.tracking.project_status');
                $result[(int) $p->sourceRefId] = [
                    'id' => (string) $p->id,
                    'name' => (string) $p->name,
                    'status' => $statusKey,
                    'status_label' => (is_array($projStatusMap) && isset($projStatusMap[$statusKey]))
                        ? $projStatusMap[$statusKey]
                        : (self::PROJECT_STATUS_LABELS[$statusKey] ?? $statusKey),
                    'progress' => max(0, min(100, $progress)),
                    'due_date' => !empty($p->dueDate) ? (string) $p->dueDate : null,
                    'delivery_date' => !empty($p->deliveryDate) ? (string) $p->deliveryDate : null,
                    'updated_at' => !empty($p->updatedAt) ? (string) $p->updatedAt : null,
                ];
            }

            return $result;
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * ปิดบังชื่อ/นามสกุลหรือชื่อบริษัทสำหรับผู้ดูที่ไม่ใช่เจ้าของ (เช่น "สมชาย" -> "สม***")
     */
    protected function maskName(string $value): string
    {
        $trimmed = trim($value);
        if ($trimmed === '') {
            return '';
        }
        $parts = preg_split('/\s+/u', $trimmed);
        $masked = array_map(function ($part) {
            $len = mb_strlen($part, 'UTF-8');
            if ($len <= 2) {
                return mb_substr($part, 0, 1, 'UTF-8') . '*';
            }
            return mb_substr($part, 0, 2, 'UTF-8') . str_repeat('*', min(4, $len - 2));
        }, $parts);
        return implode(' ', $masked);
    }

    /**
     * ปิดบังอีเมลสำหรับผู้ดูที่ไม่ใช่เจ้าของ (เช่น "somchai@mail.com" -> "so***@mail.com")
     */
    protected function maskEmail(string $email): string
    {
        $trimmed = trim($email);
        if ($trimmed === '' || strpos($trimmed, '@') === false) {
            return '';
        }
        [$local, $domain] = explode('@', $trimmed, 2);
        $len = mb_strlen($local, 'UTF-8');
        $prefix = $len > 2 ? mb_substr($local, 0, 2, 'UTF-8') : mb_substr($local, 0, 1, 'UTF-8');
        return $prefix . '***@' . $domain;
    }
}
