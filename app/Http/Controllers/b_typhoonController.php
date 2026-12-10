<?php

namespace App\Http\Controllers;

use App\Models\product;
use App\Services\NewBackend\AuditLogger;
use App\Services\TyphoonService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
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
