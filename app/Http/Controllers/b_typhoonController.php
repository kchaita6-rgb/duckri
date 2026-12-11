<?php

namespace App\Http\Controllers;

use App\Models\product;
use App\Services\NewBackend\AuditLogger;
use App\Services\TyphoonService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

class b_typhoonController extends BaseController
{
    /**
     * @var TyphoonService
     */
    protected $typhoon;

    public function __construct(TyphoonService $typhoon)
    {
        $this->typhoon = $typhoon;
    }

    public function index(Request $request)
    {
        $snapshot = $this->typhoon->buildOperationalSnapshot();
        $lists = $this->typhoon->recentLists();

        return view('backend/system/ai_assistant', [
            'isConfigured' => $this->typhoon->isConfigured(),
            'defaultModel' => $this->typhoon->defaultModel(),
            'models' => TyphoonService::ALLOWED_MODELS,
            'snapshot' => $snapshot,
            'quotations' => $lists['quotations'],
            'orders' => $lists['orders'],
            'products' => $lists['products'],
            'staffName' => (string) ($request->session()->get('backend_username') ?: 'Admin'),
        ]);
    }

    public function dailyBriefing(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'model' => 'nullable|string|max:64',
            'focus' => 'nullable|string|max:300',
        ]);

        $snapshot = $this->typhoon->buildOperationalSnapshot();
        $focus = trim((string) ($validated['focus'] ?? ''));

        $systemPrompt = 'คุณคือผู้ช่วยปฏิบัติการโรงงานและ B2B E-Commerce ประจำระบบ DuckRiders Industrial Console (/backend) '
            . 'จงสรุปสถานการณ์ประจำวันเป็นภาษาไทยที่กระชับ ชัดเจน และจัดลำดับความสำคัญ 1-2-3 พร้อมแนะนำเมนูที่แอดมินควรกดเข้าไปจัดการต่อ '
            . '(เช่น /backend/list_quotation, /backend/list_purchaseorder, /backend/dashboard?view=stock, /backend/dashboard?view=tasks) '
            . 'ห้ามแต่งตัวเลขขึ้นมาเอง ให้ยึดตามข้อมูล JSON ที่ได้รับเท่านั้น';

        $userPrompt = "ข้อมูลสรุประบบปัจจุบัน (JSON):\n"
            . json_encode($snapshot, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
            . ($focus !== '' ? "\n\nโจทย์เพิ่มเติมจากผู้ดูแล: " . $focus : '');

        return $this->runTyphoonTask(
            'daily_briefing',
            $validated['model'] ?? null,
            [
                ['role' => 'system', 'content' => $systemPrompt],
                ['role' => 'user', 'content' => $userPrompt],
            ],
            ['temperature' => 0.3, 'max_tokens' => 1100],
            $request
        );
    }

    public function draftCustomerNote(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'model' => 'nullable|string|max:64',
            'record_type' => 'nullable|string|in:quotation,order,general',
            'record_id' => 'nullable|integer|min:1',
            'tone' => 'nullable|string|in:formal_b2b,concise,follow_up',
            'field_label' => 'nullable|string|max:140',
            'page_title' => 'nullable|string|max:160',
            'page_path' => 'nullable|string|max:160',
            'existing_text' => 'nullable|string|max:1000',
            'instruction' => 'nullable|string|max:600',
        ]);

        $recordType = (string) ($validated['record_type'] ?? 'general');
        $recordId = (int) ($validated['record_id'] ?? 0);
        $tone = (string) ($validated['tone'] ?? 'formal_b2b');
        $instruction = trim((string) ($validated['instruction'] ?? ''));

        $toneMap = [
            'formal_b2b' => 'สุภาพ เป็นทางการระดับองค์กร B2B',
            'concise' => 'สั้น กระชับ ชัดเจน พร้อมนำไปใช้ทันที',
            'follow_up' => 'เป็นมิตร เน้นติดตาม/แจ้งความคืบหน้าให้ลูกค้ามั่นใจ',
        ];

        $docContext = [];
        if ($recordType !== 'general' && $recordId > 0) {
            $docContext = $this->typhoon->buildMaskedDocumentContext($recordType, $recordId);
        }

        if (empty($docContext) && $instruction === '' && trim((string) ($validated['existing_text'] ?? '')) === '') {
            $instruction = 'ช่วยร่างข้อความ/หมายเหตุมาตรฐานสำหรับฟิลด์นี้ให้เหมาะสมกับหน้า ' . ($validated['page_title'] ?? '/backend');
        }

        $systemPrompt = 'คุณคือผู้ช่วยเขียนข้อความและหมายเหตุในระบบหลังบ้าน DuckRiders Industrial Console '
            . 'ให้ร่างเฉพาะตัวข้อความที่พร้อมนำไปวางใช้งานทันที (ไม่ต้องใส่คำนำหรืออธิบายเพิ่มนอกเหนือจากเนื้อหา) '
            . 'โทนภาษา: ' . ($toneMap[$tone] ?? $toneMap['formal_b2b']) . ' '
            . 'หากเป็นการร่างหมายเหตุถึงลูกค้า (/purchase_history) ห้ามใส่ข้อมูลส่วนตัวเกินจำเป็น และต้องสุภาพชัดเจน';

        $contextPayload = [
            'page_title' => (string) ($validated['page_title'] ?? ''),
            'page_path' => (string) ($validated['page_path'] ?? ''),
            'field_label' => (string) ($validated['field_label'] ?? 'หมายเหตุ'),
            'document_context' => $docContext,
            'existing_text' => mb_substr(trim((string) ($validated['existing_text'] ?? '')), 0, 500),
            'instruction' => $instruction,
        ];

        return $this->runTyphoonTask(
            'draft_note_' . $recordType,
            $validated['model'] ?? null,
            [
                ['role' => 'system', 'content' => $systemPrompt],
                ['role' => 'user', 'content' => "บริบทสำหรับร่างข้อความ:\n" . json_encode($contextPayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)],
            ],
            ['temperature' => 0.45, 'max_tokens' => 700],
            $request,
            $recordType !== 'general' ? $recordType : null,
            $recordId > 0 ? $recordId : null
        );
    }

    public function generateCopy(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'model' => 'nullable|string|max:64',
            'copy_mode' => 'required|string|in:bilingual_article,product_spec,translate_en',
            'product_id' => 'nullable|integer|min:1',
            'topic' => 'nullable|string|max:400',
            'source_text' => 'nullable|string|max:2000',
        ]);

        $productInfo = null;
        if (!empty($validated['product_id']) && Schema::hasTable('product')) {
            $p = product::find((int) $validated['product_id']);
            if ($p) {
                $productInfo = [
                    'name' => (string) $p->name,
                    'model_name' => (string) ($p->model_name ?: '-'),
                    'sale_price' => (float) $p->sale_price,
                    'about' => mb_substr(strip_tags((string) ($p->about ?? '')), 0, 500),
                ];
            }
        }

        $mode = $validated['copy_mode'];
        if ($mode === 'bilingual_article') {
            $systemPrompt = 'คุณคือบรรณาธิการเทคนิคด้านระบบอัตโนมัติอุตสาหกรรมและปั๊มลมของ DuckRiders '
                . 'จงเขียนโครงร่างบทความ 2 ภาษา โดยแยกหัวข้อชัดเจนเป็น [ภาษาไทย] (หัวข้อ, บทนำ, จุดเด่น, การนำไปใช้งาน) และ [English Version]';
        } elseif ($mode === 'product_spec') {
            $systemPrompt = 'คุณคือวิศวกรฝ่ายขาย B2B ของ DuckRiders จงเรียบเรียงคำอธิบายสินค้า/เครื่องจักรให้น่าเชื่อถือ แบ่งเป็น จุดเด่นทางวิศวกรรม, การใช้งานที่เหมาะสม, และคำแนะนำก่อนสั่งซื้อ';
        } else {
            $systemPrompt = 'คุณคือนักแปลเทคนิคด้านวิศวกรรมอุตสาหกรรม แปลและเรียบเรียงข้อความต่อไปนี้เป็นภาษาอังกฤษเชิงธุรกิจ B2B ที่เป็นธรรมชาติและถูกต้องตามศัพท์เทคนิค';
        }

        $payloadText = json_encode([
            'topic' => trim((string) ($validated['topic'] ?? '')),
            'product' => $productInfo,
            'source_text' => trim((string) ($validated['source_text'] ?? '')),
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        return $this->runTyphoonTask(
            'generate_copy_' . $mode,
            $validated['model'] ?? null,
            [
                ['role' => 'system', 'content' => $systemPrompt],
                ['role' => 'user', 'content' => "ข้อมูลต้นทาง:\n" . $payloadText],
            ],
            ['temperature' => 0.5, 'max_tokens' => 1400],
            $request,
            $productInfo ? 'product' : null,
            !empty($validated['product_id']) ? (int) $validated['product_id'] : null
        );
    }

    public function chat(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'model' => 'nullable|string|max:64',
            'message' => 'required|string|max:1500',
            'history' => 'nullable|array|max:10',
            'history.*.role' => 'required_with:history|string|in:user,assistant',
            'history.*.content' => 'required_with:history|string|max:1500',
        ]);

        $systemPrompt = 'คุณคือ Typhoon Ops Copilot ประจำระบบหลังบ้าน DuckRiders Industrial Console (/backend) '
            . 'ช่วยตอบคำถามเกี่ยวกับขั้นตอนการทำงานจริงในระบบ: '
            . '1) DRD Operations (/backend/dashboard): โปรเจกต์ Kanban/Table, 10 สถานะงาน Gantt (NOT_STARTED..COMPLETED, BLOCKED), KPI (On-Time 35% + Completion 25% + Quality 25% + Update 15%), '
            . '2) คลังสต๊อก & BOM (?view=stock): 4 กลุ่ม (FINISHED_PRODUCT, SPARE_PART, RAW_MATERIAL, CONSUMABLE), จอง/เบิก BOM, สร้าง PO เติมสต๊อกอัตโนมัติ และรับเข้า RECEIVE, '
            . '3) E-Commerce & Sync: สถานะ PO (0-4), QT (0-2), แปลงเป็น Project และซิงก์ /backend/tracking-sync กับหน้า /purchase_history (รองรับ preview=guest), '
            . '4) System: /backend/list_article, /backend/mail, /backend/audit-logs, /backend/manual และ /backend/sandbox-guide. '
            . 'ตอบเป็นภาษาไทยอย่างสุภาพ กระชับ ตรงประเด็น และห้ามเปิดเผยข้อมูลรหัสผ่านหรือ API Key';

        $messages = [['role' => 'system', 'content' => $systemPrompt]];
        foreach (($validated['history'] ?? []) as $turn) {
            $messages[] = [
                'role' => $turn['role'],
                'content' => (string) $turn['content'],
            ];
        }
        $messages[] = [
            'role' => 'user',
            'content' => trim((string) $validated['message']),
        ];

        return $this->runTyphoonTask(
            'ops_copilot_chat',
            $validated['model'] ?? null,
            $messages,
            ['temperature' => 0.4, 'max_tokens' => 1100],
            $request
        );
    }

    public function autofillProject(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'model' => 'nullable|string|max:64',
            'quotation_id' => 'nullable|integer|min:1',
            'hint' => 'nullable|string|max:1000',
            'bom_targets' => 'nullable|array|max:120',
            'employees' => 'nullable|array|max:80',
        ]);

        $quotationContext = null;
        $quotationId = !empty($validated['quotation_id']) ? (int) $validated['quotation_id'] : null;

        if ($quotationId && Schema::hasTable('quatation')) {
            $q = DB::table('quatation')
                ->leftJoin('solution', 'solution.id', '=', 'quatation.solution_id')
                ->where('quatation.id', $quotationId)
                ->select([
                    'quatation.id',
                    'quatation.quote_number',
                    'quatation.name',
                    'quatation.company',
                    'quatation.email',
                    'quatation.phone',
                    'quatation.quote_type',
                    'quatation.items_json',
                    'quatation.total_amount',
                    'quatation.admin_note',
                    'quatation.detail',
                    'quatation.solution_id',
                    'solution.name as solution_name',
                ])
                ->first();

            if ($q) {
                $items = [];
                if (!empty($q->items_json)) {
                    $decoded = json_decode((string) $q->items_json, true);
                    if (is_array($decoded)) {
                        $items = $decoded;
                    }
                }
                $qtCode = !empty($q->quote_number)
                    ? (string) $q->quote_number
                    : ('QT-' . str_pad((string) $q->id, 5, '0', STR_PAD_LEFT));

                $quotationContext = [
                    'id' => (int) $q->id,
                    'qt_code' => $qtCode,
                    'customer_name' => trim((string) ($q->company ?: $q->name ?: '')),
                    'contact_name' => trim((string) ($q->name ?: '')),
                    'email' => trim((string) ($q->email ?: '')),
                    'phone' => trim((string) ($q->phone ?: '')),
                    'solution_id' => $q->solution_id ? (int) $q->solution_id : null,
                    'solution_name' => trim((string) ($q->solution_name ?: '')),
                    'items' => $items,
                    'total_amount' => $q->total_amount !== null ? (float) $q->total_amount : null,
                    'admin_note' => trim((string) ($q->admin_note ?: '')),
                    'detail' => trim((string) ($q->detail ?: '')),
                ];
            }
        }

        $bomTargets = array_slice((array) ($validated['bom_targets'] ?? []), 0, 80);
        $employees = array_slice((array) ($validated['employees'] ?? []), 0, 50);
        $hint = trim((string) ($validated['hint'] ?? ''));

        $defaults = $this->buildProjectAutofillDefaults($quotationContext, $bomTargets, $employees, $hint);

        $systemPrompt = 'คุณคือวิศวกรวางแผนโครงการ (Project Manager) ของบริษัท DuckRiders Industrial Console '
            . 'จงวิเคราะห์ข้อมูลใบเสนอราคา/โจทย์ที่ได้รับ แล้วตอบกลับเป็น JSON Object เพียงก้อนเดียว (ห้ามมีคำอธิบายหรือ Markdown อื่นนอก JSON) '
            . 'โดยต้องมี key ครบทุกช่องดังนี้: '
            . 'name (ชื่อโครงการภาษาไทยที่ชัดเจน), '
            . 'drawingNo (รหัส Drawing เช่น DRW-QT-00022 หรือ DRW-2026-001), '
            . 'customerName (ชื่อบริษัท/ลูกค้า), '
            . 'projectType (ประเภทงาน เช่น งานติดตั้งระบบ, งานผลิตตามสั่ง, งานซ่อมบำรุง), '
            . 'projectManagerId (เลือก id ที่เหมาะสมจาก employees หรือ ""), '
            . 'status (เลือกได้เฉพาะ "PLANNING" หรือ "ACTIVE"), '
            . 'priority (เลือกได้เฉพาะ "LOW", "MEDIUM", "HIGH", "CRITICAL"), '
            . 'source (แหล่งที่มา เช่น เลข QT-00022 หรือ "ลูกค้าติดต่อตรง"), '
            . 'bomTarget (เลือก value ที่ตรงกับสินค้า/เครื่องจักรจาก bom_targets เช่น "PRODUCT:12" หรือ "SOLUTION:3" ถ้าไม่มีให้ใส่ ""), '
            . 'bomMode (เลือกได้เฉพาะ "", "RESERVE", "ISSUE", "NONE"), '
            . 'startDate (รูปแบบ YYYY-MM-DD), '
            . 'dueDate (รูปแบบ YYYY-MM-DD หลัง startDate อย่างน้อย 7-30 วัน), '
            . 'quantity (ตัวเลขจำนวนผลิต >= 1), '
            . 'unit (หน่วย เช่น ชิ้น, เครื่อง, ชุด), '
            . 'budget (ตัวเลขงบประมาณ หรือ null), '
            . 'estimatedHours (ตัวเลขชั่วโมงประมาณการ เช่น 16, 24, 40), '
            . 'description (รายละเอียดขอบเขตงานภาษาไทยที่ครบถ้วนพร้อมรายการสินค้า/หมายเหตุ).';

        $userPayload = [
            'today' => date('Y-m-d'),
            'quotation' => $quotationContext,
            'hint' => $hint,
            'bom_targets' => $bomTargets,
            'employees' => $employees,
        ];

        $resolvedModel = $this->typhoon->resolveModel($validated['model'] ?? null);

        try {
            $result = $this->typhoon->chat([
                ['role' => 'system', 'content' => $systemPrompt],
                ['role' => 'user', 'content' => json_encode($userPayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)],
            ], [
                'model' => $resolvedModel,
                'temperature' => 0.25,
                'max_tokens' => 1200,
            ]);

            $parsed = $this->parseJsonObject((string) ($result['content'] ?? ''));
            $fields = $this->normalizeProjectAutofillFields($parsed, $defaults, $bomTargets, $employees);

            AuditLogger::log('typhoon_ai_assist', $quotationContext ? 'quatation' : null, $quotationId, [
                'mode' => 'autofill_project',
                'model' => $result['model'],
                'total_tokens' => $result['usage']['total_tokens'] ?? null,
            ], $request);

            return response()->json([
                'ok' => true,
                'fields' => $fields,
                'model' => $result['model'],
                'usage' => $result['usage'] ?? null,
            ]);
        } catch (Throwable $e) {
            if ($quotationContext !== null || $hint !== '') {
                return response()->json([
                    'ok' => true,
                    'fields' => $defaults,
                    'fallback' => true,
                    'warning' => $e->getMessage(),
                ]);
            }

            return response()->json([
                'ok' => false,
                'message' => $e->getMessage(),
            ], 502);
        }
    }

    protected function buildProjectAutofillDefaults(?array $qt, array $bomTargets, array $employees, string $hint): array
    {
        $today = date('Y-m-d');
        $due = date('Y-m-d', strtotime('+14 days'));

        $matchedBom = '';
        $totalQty = 1;
        $firstItemName = '';

        if ($qt) {
            if (!empty($qt['solution_id'])) {
                $candidate = 'SOLUTION:' . $qt['solution_id'];
                foreach ($bomTargets as $bt) {
                    if (($bt['value'] ?? '') === $candidate) {
                        $matchedBom = $candidate;
                        break;
                    }
                }
            }
            if (!empty($qt['items']) && is_array($qt['items'])) {
                $sumQty = 0;
                foreach ($qt['items'] as $idx => $it) {
                    if ($idx === 0) {
                        $firstItemName = trim((string) ($it['name'] ?? $it['product_name'] ?? ''));
                    }
                    $sumQty += max(1, (int) ($it['amount'] ?? $it['qty'] ?? 1));
                    $pid = (int) ($it['id'] ?? $it['product_id'] ?? 0);
                    if ($matchedBom === '' && $pid > 0) {
                        $candidate = 'PRODUCT:' . $pid;
                        foreach ($bomTargets as $bt) {
                            if (($bt['value'] ?? '') === $candidate) {
                                $matchedBom = $candidate;
                                break;
                            }
                        }
                    }
                }
                if ($sumQty > 0) {
                    $totalQty = $sumQty;
                }
            }
        }

        $firstEmpId = !empty($employees[0]['id']) ? (string) $employees[0]['id'] : '';
        $qtCode = $qt['qt_code'] ?? '';
        $customer = $qt['customer_name'] ?? '';
        $subject = $firstItemName ?: ($qt['solution_name'] ?? '') ?: ($hint ?: 'งานโครงการใหม่');

        return [
            'name' => $qtCode ? "{$qtCode}: {$subject}" . ($customer ? " ({$customer})" : '') : $subject,
            'drawingNo' => $qtCode ? ('DRW-' . preg_replace('/[^A-Za-z0-9_-]/', '', $qtCode)) : ('DRW-' . date('Ymd')),
            'customerName' => $customer ?: 'ลูกค้าทั่วไป',
            'projectType' => ($qt && !empty($qt['solution_id'])) ? 'งานติดตั้งโซลูชันวิศวกรรม' : 'งานผลิตและจัดส่งสินค้าตามใบเสนอราคา',
            'projectManagerId' => $firstEmpId,
            'status' => 'PLANNING',
            'priority' => 'MEDIUM',
            'source' => $qtCode ?: 'สร้างจากระบบหลังบ้าน',
            'bomTarget' => $matchedBom,
            'bomMode' => $matchedBom ? 'RESERVE' : '',
            'startDate' => $today,
            'dueDate' => $due,
            'quantity' => $totalQty,
            'unit' => 'ชุด',
            'budget' => ($qt && $qt['total_amount'] !== null) ? round((float) $qt['total_amount'], 2) : null,
            'estimatedHours' => max(8, $totalQty * 8),
            'description' => trim(implode("\n", array_filter([
                $qtCode ? "อ้างอิงใบเสนอราคา: {$qtCode}" : '',
                $firstItemName ? "รายการหลัก: {$firstItemName} (จำนวน {$totalQty})" : '',
                ($qt && $qt['admin_note'] !== '') ? "หมายเหตุทีมขาย: {$qt['admin_note']}" : '',
                ($qt && $qt['detail'] !== '') ? "รายละเอียดจากลูกค้า: {$qt['detail']}" : '',
                $hint !== '' ? $hint : '',
            ]))) ?: 'ดำเนินงานผลิต ตรวจสอบคุณภาพ และจัดส่งตามกำหนด',
        ];
    }

    protected function parseJsonObject(string $raw): array
    {
        $clean = trim($raw);
        if (preg_match('/```(?:json)?\s*(\{.*\})\s*```/s', $clean, $m)) {
            $clean = $m[1];
        } elseif (preg_match('/(\{.*\})/s', $clean, $m)) {
            $clean = $m[1];
        }
        $decoded = json_decode($clean, true);
        return is_array($decoded) ? $decoded : [];
    }

    protected function normalizeProjectAutofillFields(array $ai, array $defaults, array $bomTargets, array $employees): array
    {
        $out = $defaults;
        $strKeys = ['name', 'drawingNo', 'customerName', 'projectType', 'source', 'unit', 'description'];
        foreach ($strKeys as $k) {
            if (isset($ai[$k]) && is_string($ai[$k]) && trim($ai[$k]) !== '') {
                $out[$k] = trim($ai[$k]);
            }
        }

        if (isset($ai['status']) && in_array($ai['status'], ['PLANNING', 'ACTIVE'], true)) {
            $out['status'] = $ai['status'];
        }
        if (isset($ai['priority']) && in_array($ai['priority'], ['LOW', 'MEDIUM', 'HIGH', 'CRITICAL'], true)) {
            $out['priority'] = $ai['priority'];
        }
        if (isset($ai['bomMode']) && in_array($ai['bomMode'], ['', 'RESERVE', 'ISSUE', 'NONE'], true)) {
            $out['bomMode'] = $ai['bomMode'];
        }

        $validEmpIds = array_map(static function ($e) { return (string) ($e['id'] ?? ''); }, $employees);
        if (isset($ai['projectManagerId']) && in_array((string) $ai['projectManagerId'], $validEmpIds, true)) {
            $out['projectManagerId'] = (string) $ai['projectManagerId'];
        }

        $validBomValues = array_map(static function ($b) { return (string) ($b['value'] ?? ''); }, $bomTargets);
        if (isset($ai['bomTarget']) && in_array((string) $ai['bomTarget'], $validBomValues, true)) {
            $out['bomTarget'] = (string) $ai['bomTarget'];
        }

        if (isset($ai['startDate']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $ai['startDate'])) {
            $out['startDate'] = (string) $ai['startDate'];
        }
        if (isset($ai['dueDate']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $ai['dueDate'])) {
            $out['dueDate'] = (string) $ai['dueDate'];
        }

        if (isset($ai['quantity']) && is_numeric($ai['quantity']) && (float) $ai['quantity'] >= 1) {
            $out['quantity'] = (int) round((float) $ai['quantity']);
        }
        if (isset($ai['budget']) && is_numeric($ai['budget']) && (float) $ai['budget'] >= 0) {
            $out['budget'] = round((float) $ai['budget'], 2);
        }
        if (isset($ai['estimatedHours']) && is_numeric($ai['estimatedHours']) && (float) $ai['estimatedHours'] > 0) {
            $out['estimatedHours'] = round((float) $ai['estimatedHours'], 1);
        }

        return $out;
    }

    protected function runTyphoonTask(
        string $mode,
        ?string $requestedModel,
        array $messages,
        array $options,
        Request $request,
        ?string $targetType = null,
        ?int $targetId = null
    ): JsonResponse {
        $resolvedModel = $this->typhoon->resolveModel($requestedModel);
        $options['model'] = $resolvedModel;

        try {
            $result = $this->typhoon->chat($messages, $options);

            AuditLogger::log('typhoon_ai_assist', $targetType, $targetId, [
                'mode' => $mode,
                'model' => $result['model'],
                'total_tokens' => $result['usage']['total_tokens'] ?? null,
            ], $request);

            return response()->json([
                'ok' => true,
                'content' => $result['content'],
                'model' => $result['model'],
                'usage' => $result['usage'],
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'ok' => false,
                'message' => $e->getMessage(),
            ], 502);
        }
    }
}
