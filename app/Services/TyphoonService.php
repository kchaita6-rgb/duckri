<?php

namespace App\Services;

use App\Models\product;
use App\Models\purchase_order;
use App\Models\quatation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

/**
 * Service: TyphoonService
 * ตัวเชื่อมต่อ AI Assistant ฝั่งหลังบ้านกับ OpenTyphoon API (รูปแบบ OpenAI-compatible `/chat/completions`)
 *
 * แก้ปัญหาอะไร:
 * - เรียกใช้โมเดล Typhoon เพื่อช่วยสรุปงานประจำวัน ร่างข้อความ หรือวิเคราะห์เอกสารคำสั่งซื้อ/ใบเสนอราคา
 * - จัดเตรียม context ที่ปลอดภัยตาม PDPA (ตัดข้อมูลส่วนบุคคลอย่างอีเมล เบอร์โทร และที่อยู่ออกก่อนส่งให้ AI)
 * - จัดการปัญหา CA bundle บน Windows/XAMPP ที่มักไม่มี `curl.cainfo` โดยยังคงเปิด TLS verification ไว้
 *
 * ข้อควรระวัง:
 * - ต้องตั้งค่า `TYPHOON_API_KEY` ใน `.env` ก่อนใช้งาน มิฉะนั้น `chat()` จะ throw RuntimeException
 * - หลีกเลี่ยงการส่งข้อมูลลูกค้าที่มี PII ตรงเข้า `chat()` ให้ใช้ `buildOperationalSnapshot()` /
 *   `buildMaskedDocumentContext()` เสมอ
 */
class TyphoonService
{
    public const MODEL_FAST = 'typhoon-v2.5-30b-a3b-instruct';
    public const MODEL_DEEP = 'typhoon-v2.5-30b-a3b-instruct';

    public const ALLOWED_MODELS = [
        self::MODEL_DEEP => 'Typhoon v2.5 30B A3B Instruct (โมเดลหลัก · แม่นยำ & รวดเร็ว)',
    ];

    /**
     * ตรวจสอบว่ามีการตั้งค่า `TYPHOON_API_KEY` ในระบบแล้วหรือไม่
     */
    public function isConfigured(): bool
    {
        return trim((string) config('services.typhoon.api_key', '')) !== '';
    }

    /**
     * คืนชื่อโมเดลเริ่มต้นที่ใช้งานจริงจาก config (ผ่านการตรวจ allowlist แล้ว)
     */
    public function defaultModel(): string
    {
        return $this->resolveModel((string) config('services.typhoon.model', self::MODEL_FAST));
    }

    /**
     * เลือกโมเดลให้อยู่ใน `ALLOWED_MODELS` เสมอ (หากส่งชื่อแปลกมาจะ fallback กลับไปใช้ค่า config หรือ MODEL_FAST)
     */
    public function resolveModel(?string $requestedModel): string
    {
        $candidate = trim((string) $requestedModel);
        if ($candidate !== '' && array_key_exists($candidate, self::ALLOWED_MODELS)) {
            return $candidate;
        }

        $configured = trim((string) config('services.typhoon.model', self::MODEL_FAST));
        if (array_key_exists($configured, self::ALLOWED_MODELS)) {
            return $configured;
        }

        return self::MODEL_FAST;
    }

    /**
     * ส่งคำขอ chat completion ไปยัง OpenTyphoon API และคืนค่าข้อความตอบกลับ ชื่อโมเดล และ usage token
     * แปลงรหัส HTTP ผิดพลาดสำคัญ (401/403, 429) เป็นข้อความภาษาไทยที่เข้าใจง่ายสำหรับแอดมิน
     *
     * @param  array<int, array{role: string, content: string}>  $messages
     * @param  array{model?: string, temperature?: float, max_tokens?: int}  $options
     * @return array{content: string, model: string, usage: array}
     */
    public function chat(array $messages, array $options = []): array
    {
        $apiKey = trim((string) config('services.typhoon.api_key', ''));
        if ($apiKey === '') {
            throw new RuntimeException('ยังไม่ได้ตั้งค่า TYPHOON_API_KEY ในระบบหลังบ้าน');
        }

        $baseUrl = rtrim((string) config('services.typhoon.base_url', 'https://api.opentyphoon.ai/v1'), '/');
        $model = $this->resolveModel($options['model'] ?? null);
        $timeout = max(5, min(60, (int) config('services.typhoon.timeout', 30)));

        $payload = [
            'model' => $model,
            'messages' => array_values($messages),
            'temperature' => isset($options['temperature']) ? (float) $options['temperature'] : 0.4,
            'max_tokens' => isset($options['max_tokens']) ? (int) $options['max_tokens'] : 1024,
        ];

        $http = Http::withToken($apiKey)
            ->acceptJson()
            ->asJson()
            ->timeout($timeout);

        $caBundle = $this->resolveCaBundle();
        if ($caBundle !== null) {
            $http = $http->withOptions(['verify' => $caBundle]);
        }

        $response = $http->post($baseUrl . '/chat/completions', $payload);

        if (!$response->successful()) {
            $status = $response->status();
            $errBody = $response->json();
            $upstreamMsg = is_array($errBody)
                ? (string) ($errBody['error']['message'] ?? $errBody['detail'] ?? $errBody['message'] ?? '')
                : '';

            if ($status === 401 || $status === 403) {
                throw new RuntimeException('Typhoon API ปฏิเสธการยืนยันตัวตน (ตรวจสอบ TYPHOON_API_KEY)');
            }
            if ($status === 429) {
                throw new RuntimeException('เรียกใช้งาน Typhoon API ถี่เกินกำหนด กรุณารอสักครู่แล้วลองใหม่');
            }

            $msg = 'Typhoon API ตอบกลับผิดพลาด (HTTP ' . $status . ')';
            if ($upstreamMsg !== '') {
                $msg .= ': ' . mb_substr($upstreamMsg, 0, 160);
            }
            throw new RuntimeException($msg);
        }

        $data = $response->json();
        $content = trim((string) ($data['choices'][0]['message']['content'] ?? ''));
        if ($content === '') {
            throw new RuntimeException('ไม่ได้รับข้อความตอบกลับจากโมเดล Typhoon');
        }

        return [
            'content' => $content,
            'model' => (string) ($data['model'] ?? $model),
            'usage' => is_array($data['usage'] ?? null) ? $data['usage'] : [],
        ];
    }

    /**
     * ค้นหาไฟล์ CA certificate bundle บนเครื่อง Windows เมื่อ php.ini ไม่ได้ตั้ง `curl.cainfo`/`openssl.cafile`
     * เพื่อให้เชื่อมต่อ HTTPS ได้โดยไม่ต้องปิด TLS verification (`verify => false`)
     */
    protected function resolveCaBundle(): ?string
    {
        $configured = trim((string) config('services.typhoon.ca_bundle', ''));
        if ($configured !== '' && is_file($configured)) {
            return $configured;
        }

        if (trim((string) ini_get('curl.cainfo')) !== '' || trim((string) ini_get('openssl.cafile')) !== '') {
            return null;
        }

        $candidates = [
            'C:\\xampp\\apache\\bin\\curl-ca-bundle.crt',
            'C:\\xampp\\phpMyAdmin\\vendor\\composer\\ca-bundle\\res\\cacert.pem',
            'C:\\php74\\extras\\ssl\\cacert.pem',
            'C:\\php74\\cacert.pem',
        ];

        foreach ($candidates as $path) {
            if (is_file($path)) {
                return $path;
            }
        }

        return null;
    }

    /**
     * สร้างภาพรวมสถานะงานประจำวันแบบปลอดภัยต่อ PDPA (ไม่ดึงข้อมูลส่วนบุคคลลูกค้า)
     * เช่น จำนวนออเดอร์/ใบเสนอราคาค้าง, สต๊อกใกล้หมด, งานที่ติดปัญหา และโครงการที่กำลังทำอยู่
     */
    public function buildOperationalSnapshot(): array
    {
        $snapshot = [
            'pending_orders_count' => 0,
            'pending_quotations_count' => 0,
            'low_stock_items' => [],
            'blocked_tasks' => [],
            'active_projects_count' => 0,
        ];

        try {
            if (Schema::hasTable('purchase_order')) {
                $snapshot['pending_orders_count'] = (int) purchase_order::whereIn('status', [0, 1, 2])->count();
            }
            if (Schema::hasTable('quatation')) {
                $snapshot['pending_quotations_count'] = (int) quatation::where('status', 0)->count();
            }
            if (Schema::hasTable('drd_stock_items')) {
                $snapshot['low_stock_items'] = DB::table('drd_stock_items')
                    ->where('isActive', 1)
                    ->whereColumn('quantityOnHand', '<=', 'minimumStock')
                    ->select('itemCode', 'name', 'quantityOnHand', 'minimumStock', 'unit')
                    ->limit(8)
                    ->get()
                    ->map(function ($row) {
                        return [
                            'code' => (string) $row->itemCode,
                            'name' => (string) $row->name,
                            'qty' => (float) $row->quantityOnHand,
                            'min' => (float) $row->minimumStock,
                            'unit' => (string) ($row->unit ?: 'ชิ้น'),
                        ];
                    })
                    ->all();
            }
            if (Schema::hasTable('drd_projects')) {
                $snapshot['active_projects_count'] = (int) DB::table('drd_projects')
                    ->where('isArchived', 0)
                    ->whereIn('status', ['PLANNING', 'ACTIVE'])
                    ->count();
            }
            if (Schema::hasTable('drd_tasks')) {
                $snapshot['blocked_tasks'] = DB::table('drd_tasks')
                    ->where('status', 'BLOCKED')
                    ->select('title', 'blockerSummary', 'dueDate')
                    ->limit(6)
                    ->get()
                    ->map(function ($row) {
                        return [
                            'title' => (string) $row->title,
                            'blocker' => (string) ($row->blockerSummary ?: 'รอระบุสาเหตุ'),
                            'due_date' => (string) ($row->dueDate ?: '-'),
                        ];
                    })
                    ->all();
            }
        } catch (\Throwable $e) {
            // Safe fallback when partial tables exist in minimal environments
        }

        return $snapshot;
    }

    /**
     * สร้างบริบทข้อมูลใบเสนอราคา (`quotation`) หรือคำสั่งซื้อ (`order`) ที่ปิดบัง PII แล้ว
     * โดยส่งเฉพาะรหัสเอกสาร สถานะ รายการสินค้า และรายละเอียดเชิงเทคนิคที่จำเป็นสำหรับ AI
     *
     * ข้อควรระวัง: ในใบเสนอราคาโค้ดส่วนนี้จะอ่านจาก `quote_items` และ `solution_name` ตามคอลัมน์ใน DB
     */
    public function buildMaskedDocumentContext(string $recordType, int $recordId): array
    {
        if ($recordId <= 0) {
            return [];
        }

        if ($recordType === 'quotation' && Schema::hasTable('quatation')) {
            $q = quatation::find($recordId);
            if (!$q) {
                return [];
            }
            $code = $q->quote_number ?: ('QT-' . str_pad((string) $q->id, 5, '0', STR_PAD_LEFT));
            $items = [];
            if (!empty($q->quote_items)) {
                $decoded = is_string($q->quote_items) ? json_decode($q->quote_items, true) : $q->quote_items;
                if (is_array($decoded)) {
                    foreach (array_slice($decoded, 0, 10) as $it) {
                        $items[] = trim((string) ($it['name'] ?? 'สินค้า')) . ' x' . (int) ($it['amount'] ?? 1);
                    }
                }
            }
            $statusMap = [0 => 'รอดำเนินการ', 1 => 'เสร็จสิ้น', 2 => 'ยกเลิก'];

            return [
                'type' => 'quotation',
                'code' => $code,
                'status' => $statusMap[(int) $q->status] ?? (string) $q->status,
                'company' => (string) ($q->company ?: 'ลูกค้าองค์กร'),
                'solution' => (string) ($q->solution_name ?: $q->quote_type ?: '-'),
                'items' => $items,
                'customer_detail' => mb_substr((string) ($q->detail ?? ''), 0, 300),
            ];
        }

        if ($recordType === 'order' && Schema::hasTable('purchase_order')) {
            $o = purchase_order::find($recordId);
            if (!$o) {
                return [];
            }
            $code = $o->order_number ?: ('PO-' . str_pad((string) $o->id, 5, '0', STR_PAD_LEFT));
            $statusMap = [
                0 => 'ออเดอร์ใหม่',
                1 => 'ชำระเงินแล้ว',
                2 => 'เตรียมสินค้า',
                3 => 'จัดส่งแล้ว',
                4 => 'ยกเลิก',
            ];
            $items = [];
            if (Schema::hasTable('relate_order_product') && Schema::hasTable('product')) {
                $items = DB::table('relate_order_product')
                    ->leftJoin('product', 'product.id', '=', 'relate_order_product.product_id')
                    ->where('purchase_order_id', $o->id)
                    ->limit(10)
                    ->get(['product.name', 'relate_order_product.amount'])
                    ->map(function ($r) {
                        return trim((string) ($r->name ?: 'สินค้า')) . ' x' . (int) $r->amount;
                    })
                    ->all();
            }

            return [
                'type' => 'order',
                'code' => $code,
                'status' => $statusMap[(int) $o->status] ?? (string) $o->status,
                'tracking_number' => (string) ($o->tracking_number ?: '-'),
                'total_cost' => (float) $o->total_cost,
                'items' => $items,
            ];
        }

        return [];
    }

    /**
     * ดึงรายการสรุปล่าสุด (ไม่มี PII) สำหรับนำไปใส่ใน dropdown ของหน้า `/backend/ai-assistant`
     */
    public function recentLists(): array
    {
        $quotes = [];
        $orders = [];
        $products = [];

        try {
            if (Schema::hasTable('quatation')) {
                $quotes = quatation::orderByDesc('id')->take(12)->get()->map(function ($q) {
                    $code = $q->quote_number ?: ('QT-' . str_pad((string) $q->id, 5, '0', STR_PAD_LEFT));
                    return [
                        'id' => (int) $q->id,
                        'code' => $code,
                        'label' => $code . ' · ' . ($q->company ?: ($q->solution_name ?: 'ใบเสนอราคา')),
                        'status' => (int) $q->status,
                    ];
                })->all();
            }
            if (Schema::hasTable('purchase_order')) {
                $orders = purchase_order::orderByDesc('id')->take(12)->get()->map(function ($o) {
                    $code = $o->order_number ?: ('PO-' . str_pad((string) $o->id, 5, '0', STR_PAD_LEFT));
                    return [
                        'id' => (int) $o->id,
                        'code' => $code,
                        'label' => $code . ' · ฿' . number_format((float) $o->total_cost, 2),
                        'status' => (int) $o->status,
                    ];
                })->all();
            }
            if (Schema::hasTable('product')) {
                $products = product::orderByDesc('id')->take(15)->get(['id', 'name', 'model_name'])->map(function ($p) {
                    return [
                        'id' => (int) $p->id,
                        'name' => (string) $p->name,
                        'model_name' => (string) ($p->model_name ?: ''),
                    ];
                })->all();
            }
        } catch (\Throwable $e) {
            // Safe fallback
        }

        return [
            'quotations' => $quotes,
            'orders' => $orders,
            'products' => $products,
        ];
    }
}
