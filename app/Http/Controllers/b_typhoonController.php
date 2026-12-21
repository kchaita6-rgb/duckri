<?php

namespace App\Http\Controllers;

use App\Models\product;
use App\Services\AuditLogger;
use App\Services\TyphoonService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

/**
 * Controller ผู้ช่วย AI (Typhoon Ops Copilot) ประจำระบบหลังบ้าน /backend
 * รองรับการสรุปสถานการณ์ประจำวัน, ร่างข้อความ/หมายเหตุถึงลูกค้า, สร้างเนื้อหาบทความ/สเปคสินค้า 2 ภาษา,
 * แชตถามขั้นตอนการทำงานระบบ และช่วยกรอกข้อมูลโปรเจกต์/แตก Task จากใบเสนอราคา (พร้อม fallback กรณี AI ไม่ตอบ)
 */
class b_typhoonController extends BaseController
{
    /**
     * @var TyphoonService
     */
    protected $typhoon;

    /** รับ TyphoonService สำหรับเรียก API และสร้าง snapshot ข้อมูลระบบ */
    public function __construct(TyphoonService $typhoon)
    {
        $this->typhoon = $typhoon;
    }

    /** แสดงหน้าผู้ช่วย AI (/backend/ai-assistant) พร้อมข้อมูล snapshot, รายการโมเดล และเอกสารล่าสุดสำหรับเลือกเป็นบริบท */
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

    /** สร้างสรุปสถานการณ์ประจำวันเป็นภาษาไทยจาก snapshot ตัวเลขจริงของระบบ (JSON) พร้อมจัดลำดับความสำคัญ */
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

    /**
     * ร่างข้อความหรือหมายเหตุสำหรับช่องกรอกต่างๆ ในระบบหลังบ้าน
     * ดึงบริบทแบบปิดบังข้อมูลอ่อนไหว (masked) ของ quotation/order ผ่าน TyphoonService
     */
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

    /** สร้างหรือแปลเนื้อหาการตลาด/เทคนิค (โครงร่างบทความ 2 ภาษา, คำอธิบายสเปคสินค้า, หรือแปลอังกฤษเชิงธุรกิจ B2B) */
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

    /** แชตถาม-ตอบ Typhoon Ops Copilot เกี่ยวกับขั้นตอนการทำงานจริงใน /backend โดยรองรับประวัติสนทนาย้อนหลังสูงสุด 10 รอบ */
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

    /**
     * วิเคราะห์ใบเสนอราคา (quotation_id) หรือโจทย์อิสระ เพื่อช่วยกรอกฟิลด์สร้างโปรเจกต์ DRD อัตโนมัติในรูปแบบ JSON
     * หากเรียก AI ไม่สำเร็จแต่มีบริบทใบเสนอราคาหรือคำใบ้อยู่ จะคืนค่าเริ่มต้นจาก buildProjectAutofillDefaults แทน (fallback)
     */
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

    /** สร้างค่าเริ่มต้นสำหรับฟอร์มโครงการจากข้อมูลใบเสนอราคา/สินค้า เพื่อใช้เป็นทั้ง base value และ fallback เมื่อ AI ล่ม */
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

    /** แกะ JSON Object ออกจากข้อความตอบกลับของ AI (รองรับทั้งแบบห่อด้วย code block ```json ... ``` และข้อความปน) */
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

    /** ตรวจสอบและทำความสะอาดค่าที่ได้จาก AI เทียบกับค่าที่อนุญาต (status, priority, bomTarget, วันที่, ตัวเลข) */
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

    /**
     * ผู้ช่วย AI สำหรับจัดการโครงการและ Task (รองรับ 4 โหมด: project_adjust, generate_tasks, task_update_assist, task_create_assist)
     * หาก AI ตอบไม่ตรงรูปแบบ JSON หรือเกิดข้อผิดพลาดจะคืนผลลัพธ์จาก fallback helper เพื่อให้หน้างานทำงานต่อได้
     */
    public function projectAssist(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'mode' => 'required|string|in:project_adjust,generate_tasks,task_update_assist,task_create_assist',
            'model' => 'nullable|string|max:64',
            'instruction' => 'nullable|string|max:1200',
            'project' => 'nullable|array',
            'task' => 'nullable|array',
            'tasks' => 'nullable|array|max:40',
            'employees' => 'nullable|array|max:80',
        ]);

        $mode = (string) $validated['mode'];
        $instruction = trim((string) ($validated['instruction'] ?? ''));
        $project = is_array($validated['project'] ?? null) ? $validated['project'] : [];
        $task = is_array($validated['task'] ?? null) ? $validated['task'] : [];
        $existingTasks = array_slice((array) ($validated['tasks'] ?? []), 0, 30);
        $employees = array_slice((array) ($validated['employees'] ?? []), 0, 50);

        $systemPrompt = $this->buildProjectAssistSystemPrompt($mode, !empty($existingTasks));
        $userPayload = [
            'today' => date('Y-m-d'),
            'mode' => $mode,
            'instruction' => $instruction,
            'project' => $this->sanitizeProjectContextForAi($project),
            'task' => $task,
            'existing_tasks' => array_map(static function ($t) {
                return [
                    'title' => (string) ($t['title'] ?? ''),
                    'phase' => (string) ($t['phase'] ?? ''),
                    'status' => (string) ($t['status'] ?? ''),
                    'progress' => (int) ($t['progress'] ?? 0),
                    'assigneeName' => (string) ($t['assigneeName'] ?? ''),
                ];
            }, $existingTasks),
            'employees' => $employees,
        ];

        $fallbackResult = $this->buildProjectAssistFallback($mode, $project, $task, $existingTasks, $employees, $instruction);
        $resolvedModel = $this->typhoon->resolveModel($validated['model'] ?? null);

        try {
            $result = $this->typhoon->chat([
                ['role' => 'system', 'content' => $systemPrompt],
                ['role' => 'user', 'content' => json_encode($userPayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)],
            ], [
                'model' => $resolvedModel,
                'temperature' => 0.25,
                'max_tokens' => 1400,
            ]);

            $parsed = $this->parseJsonObject((string) ($result['content'] ?? ''));
            if (empty($parsed)) {
                return response()->json([
                    'ok' => true,
                    'mode' => $mode,
                    'data' => $fallbackResult,
                    'fallback' => true,
                    'warning' => 'AI ตอบกลับไม่ตรงรูปแบบ JSON จึงใช้การวิเคราะห์เบื้องต้นแทน',
                ]);
            }

            $normalized = $this->normalizeProjectAssistResponse($mode, $parsed, $fallbackResult, $project, $task, $existingTasks, $employees);

            AuditLogger::log('typhoon_ai_assist', 'drd_project', null, [
                'mode' => 'project_assist_' . $mode,
                'model' => $result['model'],
                'total_tokens' => $result['usage']['total_tokens'] ?? null,
            ], $request);

            return response()->json([
                'ok' => true,
                'mode' => $mode,
                'data' => $normalized,
                'model' => $result['model'],
                'usage' => $result['usage'] ?? null,
            ]);
        } catch (Throwable $e) {
            if ($instruction !== '' || !empty($project) || !empty($task)) {
                return response()->json([
                    'ok' => true,
                    'mode' => $mode,
                    'data' => $fallbackResult,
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

    /** ประกอบ System Prompt และโครงสร้าง JSON ที่คาดหวังตามโหมดของ projectAssist */
    protected function buildProjectAssistSystemPrompt(string $mode, bool $hasTasks): string
    {
        $base = 'คุณคือวิศวกรหัวหน้าโครงการ (Senior Engineering PM) ประจำระบบ DuckRiders Industrial Console '
            . 'จงตอบกลับเป็น JSON Object เพียงก้อนเดียวเท่านั้น (ห้ามมีข้อความหรือ Markdown อื่นนอก JSON) ';

        if ($mode === 'generate_tasks') {
            return $base
                . 'สำหรับโหมด generate_tasks ให้แตกแผนงานวิศวกรรม 3-6 Task ที่สมเหตุสมผลและไม่ซ้ำกับ existing_tasks '
                . 'รูปแบบ JSON: {"summary":"คำอธิบายสั้นภาษาไทย","tasks":[{"title":"ชื่องาน","phase":"Phase ...","assigneeId":"id จาก employees","priority":"LOW|MEDIUM|HIGH|CRITICAL","startDate":"YYYY-MM-DD","dueDate":"YYYY-MM-DD","estimatedHours":8,"targetQuantity":1,"unit":"ชุด","description":"รายละเอียดงาน"}]}.';
        }

        if ($mode === 'task_update_assist') {
            return $base
                . 'สำหรับโหมด task_update_assist ให้ช่วยเขียนบันทึกความคืบหน้างานภาษาไทยที่ชัดเจนเป็นมืออาชีพ และปรับค่าสถานะ/ความคืบหน้า/ชั่วโมงตามคำสั่ง '
                . 'status เลือกได้เฉพาะ NOT_STARTED, IN_PROGRESS, WAITING_INFORMATION, WAITING_MATERIAL, WAITING_APPROVAL, BLOCKED, UNDER_REVIEW, REWORK, COMPLETED, CANCELLED '
                . 'รูปแบบ JSON: {"summary":"สรุปสิ่งที่ปรับ","updates":{"status":"...","progress":0,"quantityCompletedAdded":0,"actualHoursAdded":0,"note":"บันทึกความคืบหน้าภาษาไทย","blockerSummary":"ระบุเมื่อ BLOCKED เท่านั้น มิฉะนั้นว่าง"}}.';
        }

        if ($mode === 'task_create_assist') {
            return $base
                . 'สำหรับโหมด task_create_assist ให้ช่วยออกแบบและกรอกข้อมูล Task ใหม่ 1 รายการตามโจทย์ '
                . 'รูปแบบ JSON: {"summary":"สรุปสิ่งที่ช่วยร่าง","updates":{"title":"ชื่องาน","phase":"Phase ...","assigneeId":"id จาก employees","startDate":"YYYY-MM-DD","dueDate":"YYYY-MM-DD","priority":"LOW|MEDIUM|HIGH|CRITICAL","estimatedHours":8,"targetQuantity":1,"unit":"ชุด","description":"รายละเอียดงานภาษาไทย"}}.';
        }

        $progressHint = $hasTasks
            ? 'หมายเหตุ: โครงการนี้มี Task อยู่แล้ว ค่า progress ของโครงการจะคำนวณจากค่าเฉลี่ยของ Task จึงไม่ต้องบังคับแก้ progress ยกเว้นแนะนำใน suggestedTasks '
            : 'โครงการนี้ยังไม่มี Task สามารถปรับ progress (0-100) ของโครงการได้โดยตรง ';

        return $base
            . 'สำหรับโหมด project_adjust ให้ช่วยปรับค่าข้อมูลโครงการ เขียนรายละเอียด/บันทึกความคืบหน้า ตั้งค่าผู้ดูแล/ผู้รับ/ผู้รับช่วงต่อ และแนะนำ Task เพิ่มเติม (ถ้าผู้ใช้ขอ) '
            . $progressHint
            . 'status เลือกได้เฉพาะ PLANNING, ACTIVE, ON_HOLD, COMPLETED, CANCELLED; priority เลือกได้เฉพาะ LOW, MEDIUM, HIGH, CRITICAL; '
            . 'projectManagerId, assigneeUserId, handoverToUserId ให้เลือก id จาก employees เท่านั้น; isHandedOver เป็น "0" หรือ "1"; handoverKpiSplit เป็นตัวเลข 0-100. '
            . 'ใส่เฉพาะฟิลด์ที่ควรเปลี่ยนหรือปรับปรุงใน updates: '
            . '{"summary":"สรุปคำแนะนำภาษาไทย","updates":{"status":"...","progress":0,"priority":"...","dueDate":"YYYY-MM-DD","estimatedHours":0,"budget":null,"projectManagerId":"","assigneeUserId":"","isHandedOver":"0","handoverToUserId":"","handoverKpiSplit":70,"handoverNote":"","description":"รายละเอียดขอบเขตงานที่ปรับปรุงแล้ว","progressNote":"ข้อความอัปเดตความคืบหน้าสั้นกระชับ"},"suggestedTasks":[]}.';
    }

    /** คัดกรองเฉพาะฟิลด์ที่จำเป็นและจำกัดความยาว description ก่อนส่งบริบทโครงการออกไปให้ AI */
    protected function sanitizeProjectContextForAi(array $project): array
    {
        return [
            'id' => (string) ($project['id'] ?? ''),
            'name' => (string) ($project['name'] ?? ''),
            'drawingNo' => (string) ($project['drawingNo'] ?? ''),
            'projectType' => (string) ($project['projectType'] ?? ''),
            'status' => (string) ($project['status'] ?? 'PLANNING'),
            'priority' => (string) ($project['priority'] ?? 'MEDIUM'),
            'progress' => (int) ($project['progress'] ?? 0),
            'projectManagerId' => (string) ($project['projectManagerId'] ?? ''),
            'projectManagerName' => (string) ($project['projectManagerName'] ?? ''),
            'assigneeUserId' => (string) ($project['assigneeUserId'] ?? ''),
            'assigneeUserName' => (string) ($project['assigneeUserName'] ?? ''),
            'isHandedOver' => !empty($project['isHandedOver']),
            'handoverToUserId' => (string) ($project['handoverToUserId'] ?? ''),
            'handoverToName' => (string) ($project['handoverToName'] ?? ''),
            'handoverKpiSplit' => (int) ($project['handoverKpiSplit'] ?? 70),
            'handoverNote' => (string) ($project['handoverNote'] ?? ''),
            'startDate' => (string) ($project['startDate'] ?? ''),
            'dueDate' => (string) ($project['dueDate'] ?? ''),
            'quantity' => $project['quantity'] ?? 1,
            'unit' => (string) ($project['unit'] ?? 'ชุด'),
            'estimatedHours' => $project['estimatedHours'] ?? 0,
            'budget' => $project['budget'] ?? null,
            'description' => mb_substr((string) ($project['description'] ?? ''), 0, 1200),
        ];
    }

    /** สร้างผลลัพธ์สำรองแบบ rule-based / regex (ดึง %, ชั่วโมง, จำนวนชิ้น, คีย์เวิร์ดสถานะ) เมื่อ AI ไม่พร้อมใช้งาน */
    protected function buildProjectAssistFallback(
        string $mode,
        array $project,
        array $task,
        array $existingTasks,
        array $employees,
        string $instruction
    ): array {
        $today = date('Y-m-d');
        $projStart = !empty($project['startDate']) ? substr((string) $project['startDate'], 0, 10) : $today;
        $projDue = !empty($project['dueDate']) ? substr((string) $project['dueDate'], 0, 10) : date('Y-m-d', strtotime('+14 days'));
        $defaultEmpId = !empty($project['projectManagerId'])
            ? (string) $project['projectManagerId']
            : (!empty($employees[0]['id']) ? (string) $employees[0]['id'] : '');
        $projName = trim((string) ($project['name'] ?? 'โครงการวิศวกรรม'));
        $unit = trim((string) ($project['unit'] ?? 'ชุด')) ?: 'ชุด';
        $qty = max(1, (int) round((float) ($project['quantity'] ?? 1)));

        if ($mode === 'generate_tasks') {
            $startTs = strtotime($projStart) ?: time();
            $endTs = max($startTs + 3 * 86400, strtotime($projDue) ?: ($startTs + 14 * 86400));
            $span = $endTs - $startTs;
            $d1 = date('Y-m-d', (int) ($startTs + $span * 0.25));
            $d2 = date('Y-m-d', (int) ($startTs + $span * 0.6));
            $d3 = date('Y-m-d', (int) ($startTs + $span * 0.85));
            $d4 = date('Y-m-d', $endTs);

            return [
                'summary' => 'ร่างแผนงานมาตรฐาน 4 ขั้นตอนสำหรับ ' . $projName,
                'tasks' => [
                    [
                        'title' => 'ตรวจสเปค แบบ Drawing และยืนยันรายการอะไหล่ (BOM)',
                        'phase' => 'Phase 1: เตรียมการ',
                        'assigneeId' => $defaultEmpId,
                        'priority' => 'HIGH',
                        'startDate' => $projStart,
                        'dueDate' => $d1,
                        'estimatedHours' => 4,
                        'targetQuantity' => 1,
                        'unit' => 'ชุด',
                        'description' => 'ตรวจสอบสเปคเทคนิคและรายการอุปกรณ์ของโครงการ ' . $projName,
                    ],
                    [
                        'title' => 'เบิกอะไหล่และประกอบงานหลัก',
                        'phase' => 'Phase 2: ผลิต/ประกอบ',
                        'assigneeId' => $defaultEmpId,
                        'priority' => 'MEDIUM',
                        'startDate' => $d1,
                        'dueDate' => $d2,
                        'estimatedHours' => max(8, $qty * 6),
                        'targetQuantity' => $qty,
                        'unit' => $unit,
                        'description' => 'ดำเนินการผลิตและประกอบชิ้นงานตาม Drawing',
                    ],
                    [
                        'title' => 'ทดสอบระบบและตรวจรับคุณภาพ (QC / Testing)',
                        'phase' => 'Phase 3: ทดสอบ/QC',
                        'assigneeId' => $defaultEmpId,
                        'priority' => 'HIGH',
                        'startDate' => $d2,
                        'dueDate' => $d3,
                        'estimatedHours' => 6,
                        'targetQuantity' => $qty,
                        'unit' => $unit,
                        'description' => 'ทดสอบการทำงาน ความปลอดภัย และความสมบูรณ์ของชิ้นงานก่อนส่งมอบ',
                    ],
                    [
                        'title' => 'แพ็คสินค้า เตรียมเอกสาร และส่งมอบลูกค้า',
                        'phase' => 'Phase 4: ส่งมอบ',
                        'assigneeId' => $defaultEmpId,
                        'priority' => 'MEDIUM',
                        'startDate' => $d3,
                        'dueDate' => $d4,
                        'estimatedHours' => 4,
                        'targetQuantity' => $qty,
                        'unit' => $unit,
                        'description' => 'จัดเตรียมเอกสารส่งมอบและการจัดส่งตามกำหนด',
                    ],
                ],
            ];
        }

        if ($mode === 'task_update_assist') {
            $curProgress = (int) ($task['progress'] ?? 0);
            $nextProgress = $curProgress;
            if (preg_match('/(\d{1,3})\s*%/', $instruction, $m)) {
                $nextProgress = max(0, min(100, (int) $m[1]));
            }
            $hoursAdd = 0.0;
            if (preg_match('/(\d+(?:\.\d+)?)\s*(?:ชม\.|ชั่วโมง|hr|hrs)/iu', $instruction, $m)) {
                $hoursAdd = max(0.0, (float) $m[1]);
            }
            $qtyAdd = 0.0;
            if (preg_match('/(\d+(?:\.\d+)?)\s*(?:ชิ้น|ตัว|ชุด|เครื่อง)/u', $instruction, $m)) {
                $qtyAdd = max(0.0, (float) $m[1]);
            }

            $nextStatus = (string) ($task['status'] ?? 'IN_PROGRESS');
            $blocker = '';
            if (mb_strpos($instruction, 'เสร็จ') !== false || $nextProgress >= 100) {
                $nextStatus = 'COMPLETED';
                $nextProgress = 100;
            } elseif (mb_strpos($instruction, 'ติดปัญหา') !== false || mb_strpos($instruction, 'ไม่พอ') !== false || mb_strpos($instruction, 'เสีย') !== false) {
                $nextStatus = 'BLOCKED';
                $blocker = $instruction;
            } elseif (mb_strpos($instruction, 'รออะไหล่') !== false || mb_strpos($instruction, 'รอของ') !== false) {
                $nextStatus = 'WAITING_MATERIAL';
            } elseif (mb_strpos($instruction, 'รออนุมัติ') !== false) {
                $nextStatus = 'WAITING_APPROVAL';
            } elseif (mb_strpos($instruction, 'ตรวจ') !== false) {
                $nextStatus = 'UNDER_REVIEW';
            } elseif ($nextProgress > 0 || $qtyAdd > 0 || $hoursAdd > 0) {
                $nextStatus = 'IN_PROGRESS';
            }

            return [
                'summary' => 'เรียบเรียงบันทึกและปรับค่าตามข้อความที่ระบุ',
                'updates' => [
                    'status' => $nextStatus,
                    'progress' => $nextProgress,
                    'quantityCompletedAdded' => $qtyAdd,
                    'actualHoursAdded' => $hoursAdd,
                    'note' => $instruction !== '' ? ('อัปเดตความคืบหน้า: ' . $instruction) : 'อัปเดตความคืบหน้าการปฏิบัติงานตามแผน',
                    'blockerSummary' => $blocker,
                ],
            ];
        }

        if ($mode === 'task_create_assist') {
            $title = $instruction !== '' ? mb_substr($instruction, 0, 120) : ('งานปฏิบัติการ: ' . $projName);
            return [
                'summary' => 'ร่างรายละเอียด Task ใหม่จากโจทย์ที่ระบุ',
                'updates' => [
                    'title' => $title,
                    'phase' => 'Phase 2: ดำเนินการ',
                    'assigneeId' => $defaultEmpId,
                    'startDate' => $projStart,
                    'dueDate' => $projDue,
                    'priority' => 'MEDIUM',
                    'estimatedHours' => 8,
                    'targetQuantity' => $qty,
                    'unit' => $unit,
                    'description' => $instruction !== '' ? ("ขอบเขตงาน:\n- " . $instruction) : 'ดำเนินการตามแผนงานโครงการ',
                ],
            ];
        }

        // project_adjust
        $updates = [];
        $curProgress = (int) ($project['progress'] ?? 0);
        if (empty($existingTasks) && preg_match('/(\d{1,3})\s*%/', $instruction, $m)) {
            $pct = max(0, min(100, (int) $m[1]));
            $updates['progress'] = $pct;
            if ($pct >= 100) {
                $updates['status'] = 'COMPLETED';
            } elseif ($pct > 0 && ($project['status'] ?? 'PLANNING') === 'PLANNING') {
                $updates['status'] = 'ACTIVE';
            }
        }
        if (mb_strpos($instruction, 'เสร็จ') !== false && empty($updates['status'])) {
            $updates['status'] = 'COMPLETED';
            if (empty($existingTasks)) {
                $updates['progress'] = 100;
            }
        } elseif ((mb_strpos($instruction, 'เริ่ม') !== false || mb_strpos($instruction, 'กำลังทำ') !== false || mb_strpos($instruction, 'ดำเนินการ') !== false) && empty($updates['status'])) {
            $updates['status'] = 'ACTIVE';
        } elseif (mb_strpos($instruction, 'พัก') !== false) {
            $updates['status'] = 'ON_HOLD';
        }
        if (mb_strpos($instruction, 'ด่วน') !== false || mb_strpos($instruction, 'เร่ง') !== false) {
            $updates['priority'] = 'CRITICAL';
        } elseif (mb_strpos($instruction, 'สำคัญ') !== false || mb_strpos($instruction, 'สูง') !== false) {
            $updates['priority'] = 'HIGH';
        }

        $curDesc = trim((string) ($project['description'] ?? ''));
        $noteLine = $instruction !== '' ? $instruction : ('สรุปสถานะโครงการ ' . $projName . ' (ความคืบหน้า ' . ($updates['progress'] ?? $curProgress) . '%)');
        $updates['progressNote'] = $noteLine;
        $updates['description'] = $curDesc !== ''
            ? ($curDesc . "\n\n[อัปเดต " . $today . "] " . $noteLine)
            : ("ขอบเขตโครงการ: " . $projName . "\n[อัปเดต " . $today . "] " . $noteLine);

        return [
            'summary' => 'ปรับปรุงค่าและร่างข้อความอัปเดตจากคำสั่งเรียบร้อย',
            'updates' => $updates,
            'suggestedTasks' => [],
        ];
    }

    /** ตรวจสอบและปรับรูปแบบข้อมูลตอบกลับจาก AI ในแต่ละโหมดของ projectAssist ให้ตรงตามสคีมาของฝั่ง UI */
    protected function normalizeProjectAssistResponse(
        string $mode,
        array $ai,
        array $fallback,
        array $project,
        array $task,
        array $existingTasks,
        array $employees
    ): array {
        $validEmpIds = array_map(static function ($e) { return (string) ($e['id'] ?? ''); }, $employees);
        $validPriorities = ['LOW', 'MEDIUM', 'HIGH', 'CRITICAL'];
        $validProjStatuses = ['PLANNING', 'ACTIVE', 'ON_HOLD', 'COMPLETED', 'CANCELLED'];
        $validTaskStatuses = [
            'NOT_STARTED', 'IN_PROGRESS', 'WAITING_INFORMATION', 'WAITING_MATERIAL',
            'WAITING_APPROVAL', 'BLOCKED', 'UNDER_REVIEW', 'REWORK', 'COMPLETED', 'CANCELLED',
        ];

        $summary = isset($ai['summary']) && is_string($ai['summary']) && trim($ai['summary']) !== ''
            ? trim($ai['summary'])
            : ($fallback['summary'] ?? 'ปรับข้อมูลเรียบร้อย');

        if ($mode === 'generate_tasks') {
            $rawTasks = is_array($ai['tasks'] ?? null) ? $ai['tasks'] : [];
            $normalizedTasks = $this->normalizeSuggestedTasks($rawTasks, $project, $validEmpIds, $validPriorities);
            if (empty($normalizedTasks)) {
                $normalizedTasks = $fallback['tasks'] ?? [];
            }
            return [
                'summary' => $summary,
                'tasks' => $normalizedTasks,
            ];
        }

        $rawUpdates = is_array($ai['updates'] ?? null) ? $ai['updates'] : $ai;
        $fallbackUpdates = $fallback['updates'] ?? [];

        if ($mode === 'task_update_assist') {
            $out = [];
            $out['status'] = (isset($rawUpdates['status']) && in_array($rawUpdates['status'], $validTaskStatuses, true))
                ? $rawUpdates['status']
                : ($fallbackUpdates['status'] ?? ($task['status'] ?? 'IN_PROGRESS'));
            $out['progress'] = (isset($rawUpdates['progress']) && is_numeric($rawUpdates['progress']))
                ? max(0, min(100, (int) round((float) $rawUpdates['progress'])))
                : (int) ($fallbackUpdates['progress'] ?? ($task['progress'] ?? 0));
            $out['quantityCompletedAdded'] = (isset($rawUpdates['quantityCompletedAdded']) && is_numeric($rawUpdates['quantityCompletedAdded']))
                ? max(0.0, round((float) $rawUpdates['quantityCompletedAdded'], 2))
                : (float) ($fallbackUpdates['quantityCompletedAdded'] ?? 0);
            $out['actualHoursAdded'] = (isset($rawUpdates['actualHoursAdded']) && is_numeric($rawUpdates['actualHoursAdded']))
                ? max(0.0, round((float) $rawUpdates['actualHoursAdded'], 2))
                : (float) ($fallbackUpdates['actualHoursAdded'] ?? 0);
            $out['note'] = (isset($rawUpdates['note']) && is_string($rawUpdates['note']) && trim($rawUpdates['note']) !== '')
                ? trim($rawUpdates['note'])
                : ($fallbackUpdates['note'] ?? '');
            $out['blockerSummary'] = ($out['status'] === 'BLOCKED' && isset($rawUpdates['blockerSummary']) && is_string($rawUpdates['blockerSummary']))
                ? trim($rawUpdates['blockerSummary'])
                : ($out['status'] === 'BLOCKED' ? ($fallbackUpdates['blockerSummary'] ?? '') : '');

            return ['summary' => $summary, 'updates' => $out];
        }

        if ($mode === 'task_create_assist') {
            $normalized = $this->normalizeSuggestedTasks([$rawUpdates], $project, $validEmpIds, $validPriorities);
            return [
                'summary' => $summary,
                'updates' => !empty($normalized[0]) ? $normalized[0] : ($fallbackUpdates),
            ];
        }

        // project_adjust
        $out = [];
        if (isset($rawUpdates['status']) && in_array($rawUpdates['status'], $validProjStatuses, true)) {
            $out['status'] = $rawUpdates['status'];
        }
        if (empty($existingTasks) && isset($rawUpdates['progress']) && is_numeric($rawUpdates['progress'])) {
            $out['progress'] = max(0, min(100, (int) round((float) $rawUpdates['progress'])));
        }
        if (isset($rawUpdates['priority']) && in_array($rawUpdates['priority'], $validPriorities, true)) {
            $out['priority'] = $rawUpdates['priority'];
        }
        if (isset($rawUpdates['dueDate']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $rawUpdates['dueDate'])) {
            $out['dueDate'] = (string) $rawUpdates['dueDate'];
        }
        if (isset($rawUpdates['estimatedHours']) && is_numeric($rawUpdates['estimatedHours']) && (float) $rawUpdates['estimatedHours'] > 0) {
            $out['estimatedHours'] = round((float) $rawUpdates['estimatedHours'], 1);
        }
        if (isset($rawUpdates['budget']) && is_numeric($rawUpdates['budget']) && (float) $rawUpdates['budget'] >= 0) {
            $out['budget'] = round((float) $rawUpdates['budget'], 2);
        }
        if (isset($rawUpdates['description']) && is_string($rawUpdates['description']) && trim($rawUpdates['description']) !== '') {
            $out['description'] = trim($rawUpdates['description']);
        }
        if (isset($rawUpdates['progressNote']) && is_string($rawUpdates['progressNote']) && trim($rawUpdates['progressNote']) !== '') {
            $out['progressNote'] = trim($rawUpdates['progressNote']);
        }
        if (isset($rawUpdates['projectManagerId']) && in_array((string) $rawUpdates['projectManagerId'], $validEmpIds, true)) {
            $out['projectManagerId'] = (string) $rawUpdates['projectManagerId'];
        }
        if (isset($rawUpdates['assigneeUserId']) && in_array((string) $rawUpdates['assigneeUserId'], $validEmpIds, true)) {
            $out['assigneeUserId'] = (string) $rawUpdates['assigneeUserId'];
        }
        if (array_key_exists('isHandedOver', $rawUpdates)) {
            $rawHo = $rawUpdates['isHandedOver'];
            $out['isHandedOver'] = ($rawHo === true || $rawHo === 1 || $rawHo === '1' || $rawHo === 'true') ? '1' : '0';
        }
        if (isset($rawUpdates['handoverToUserId']) && in_array((string) $rawUpdates['handoverToUserId'], $validEmpIds, true)) {
            $out['handoverToUserId'] = (string) $rawUpdates['handoverToUserId'];
            if (!isset($out['isHandedOver'])) {
                $out['isHandedOver'] = '1';
            }
        }
        if (isset($rawUpdates['handoverKpiSplit']) && is_numeric($rawUpdates['handoverKpiSplit'])) {
            $out['handoverKpiSplit'] = max(0, min(100, (int) round((float) $rawUpdates['handoverKpiSplit'])));
        }
        if (isset($rawUpdates['handoverNote']) && is_string($rawUpdates['handoverNote']) && trim($rawUpdates['handoverNote']) !== '') {
            $out['handoverNote'] = trim($rawUpdates['handoverNote']);
        }
        if (empty($out)) {
            $out = $fallbackUpdates;
        }

        $suggestedTasks = [];
        if (!empty($ai['suggestedTasks']) && is_array($ai['suggestedTasks'])) {
            $suggestedTasks = $this->normalizeSuggestedTasks($ai['suggestedTasks'], $project, $validEmpIds, $validPriorities);
        }

        return [
            'summary' => $summary,
            'updates' => $out,
            'suggestedTasks' => $suggestedTasks,
        ];
    }

    /** ทำความสะอาดรายการ Task ที่ AI เสนอ (จำกัดสูงสุด 8 รายการ, ตรวจ assigneeId/priority/วันที่ให้อยู่ในขอบเขตที่ถูกต้อง) */
    protected function normalizeSuggestedTasks(array $rawTasks, array $project, array $validEmpIds, array $validPriorities): array
    {
        $defaultEmpId = !empty($project['projectManagerId']) && in_array((string) $project['projectManagerId'], $validEmpIds, true)
            ? (string) $project['projectManagerId']
            : (!empty($validEmpIds[0]) ? (string) $validEmpIds[0] : '');
        $projStart = !empty($project['startDate']) ? substr((string) $project['startDate'], 0, 10) : date('Y-m-d');
        $projDue = !empty($project['dueDate']) ? substr((string) $project['dueDate'], 0, 10) : date('Y-m-d', strtotime('+14 days'));
        $defaultUnit = !empty($project['unit']) ? (string) $project['unit'] : 'ชุด';

        $out = [];
        foreach (array_slice($rawTasks, 0, 8) as $item) {
            if (!is_array($item)) {
                continue;
            }
            $title = trim((string) ($item['title'] ?? ''));
            if ($title === '') {
                continue;
            }
            $empId = isset($item['assigneeId']) && in_array((string) $item['assigneeId'], $validEmpIds, true)
                ? (string) $item['assigneeId']
                : $defaultEmpId;
            $out[] = [
                'title' => $title,
                'phase' => trim((string) ($item['phase'] ?? '')),
                'assigneeId' => $empId,
                'priority' => (isset($item['priority']) && in_array($item['priority'], $validPriorities, true)) ? $item['priority'] : 'MEDIUM',
                'startDate' => (isset($item['startDate']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $item['startDate'])) ? (string) $item['startDate'] : $projStart,
                'dueDate' => (isset($item['dueDate']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $item['dueDate'])) ? (string) $item['dueDate'] : $projDue,
                'estimatedHours' => (isset($item['estimatedHours']) && is_numeric($item['estimatedHours']) && (float) $item['estimatedHours'] > 0) ? round((float) $item['estimatedHours'], 1) : 4.0,
                'targetQuantity' => (isset($item['targetQuantity']) && is_numeric($item['targetQuantity']) && (float) $item['targetQuantity'] >= 0) ? round((float) $item['targetQuantity'], 2) : 0,
                'unit' => (isset($item['unit']) && is_string($item['unit']) && trim($item['unit']) !== '') ? trim($item['unit']) : $defaultUnit,
                'description' => trim((string) ($item['description'] ?? '')),
            ];
        }

        return $out;
    }

    /** Helper กลางสำหรับเรียก TyphoonService::chat บันทึก Audit Log และคืนผลลัพธ์เป็น JsonResponse (HTTP 502 เมื่อล้มเหลว) */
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
