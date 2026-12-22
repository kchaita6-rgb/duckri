<?php

namespace App\Http\Controllers;

use App\Services\Drd\ExcelScheduleImporter;
use App\Support\BackendRole;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\DB;

/**
 * Controller สำหรับ Print Center (80x50 mm สติกเกอร์บาร์โค้ด SVG Code 128, ฉลากที่อยู่,
 * ใบส่งของ A4, Service Report A4), ส่งออก CSV และนำเข้าไฟล์ Excel Schedule Plan (Dry-run/Commit)
 */
class DrdDocumentController extends BaseController
{
    public function __construct()
    {
        require_once app_path('Services/Drd/db.php');
        require_once app_path('Services/Drd/schedule_ops.php');
    }

    /**
     * ส่งออกทะเบียนงาน (P/M/T) เป็น CSV (UTF-8 BOM เปิดภาษาไทยใน Excel ได้ทันที)
     */
    public function exportJobsCsv(Request $request)
    {
        $pdo = DB::connection()->getPdo();
        ensureSchedulePlanSchema($pdo);
        $role = BackendRole::currentFromSession();
        $canViewBudget = canViewProjectBudget($role);

        $category = strtoupper(trim((string) $request->query('category', '')));
        $status = strtoupper(trim((string) $request->query('status', '')));
        $search = trim((string) $request->query('q', ''));

        $sql = 'SELECT * FROM drd_projects WHERE isArchived = 0';
        $params = [];
        if (in_array($category, ['PROJECT', 'MACHINE_PART', 'TRADING'], true)) {
            $sql .= ' AND jobCategory = ?';
            $params[] = $category;
        }
        if ($status !== '') {
            $sql .= ' AND status = ?';
            $params[] = $status;
        }
        if ($search !== '') {
            $like = '%' . $search . '%';
            $sql .= ' AND (name LIKE ? OR jobCode LIKE ? OR customerName LIKE ? OR poNumber LIKE ? OR foremanName LIKE ?)';
            array_push($params, $like, $like, $like, $like, $like);
        }
        $sql .= ' ORDER BY CASE WHEN jobCode IS NULL OR jobCode = "" THEN 1 ELSE 0 END ASC, jobCode DESC, createdAt DESC';

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="drd-schedule-jobs-' . date('Ymd-His') . '.csv"',
        ];

        $callback = function () use ($rows, $canViewBudget) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM for Microsoft Excel
            fwrite($out, "\xEF\xBB\xBF");
            $head = [
                'Job Code',
                'Category',
                'Project / Part Name',
                'Customer',
                'PO Number',
                'PO Date',
                'Due Date',
                'Actual Delivery Date',
                'Foreman',
                'Status',
                'Timing Status',
                'Progress (%)',
                'Note',
            ];
            if ($canViewBudget) {
                array_splice($head, 3, 0, ['Value (THB)']);
            }
            fputcsv($out, $head);

            foreach ($rows as $r) {
                $timing = computeScheduleTimingStatus($r);
                $line = [
                    (string) ($r['jobCode'] ?? ''),
                    (string) ($r['jobCategory'] ?? 'PROJECT'),
                    (string) ($r['name'] ?? ''),
                    (string) ($r['customerName'] ?? ''),
                    (string) ($r['poNumber'] ?? ''),
                    (string) ($r['poDate'] ?? ''),
                    (string) ($r['dueDate'] ?? ''),
                    (string) ($r['actualDeliveryDate'] ?? ''),
                    (string) ($r['foremanName'] ?? ''),
                    (string) ($r['status'] ?? ''),
                    $timing,
                    (int) ($r['progress'] ?? 0),
                    (string) ($r['excelStatusNote'] ?? ''),
                ];
                if ($canViewBudget) {
                    $b = ($r['budget'] !== null && $r['budget'] !== '') ? (string) $r['budget'] : '';
                    array_splice($line, 3, 0, [$b]);
                }
                fputcsv($out, $line);
            }
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * พิมพ์สติกเกอร์บาร์โค้ด 80x50 mm (SVG Code 128 จริง ยิงสแกนได้)
     */
    public function printBarcodeLabel(Request $request)
    {
        $pdo = DB::connection()->getPdo();
        ensureSchedulePlanSchema($pdo);
        $templates = drdBarcodeTemplates();

        $project = null;
        $projectId = trim((string) $request->query('projectId', ''));
        if ($projectId !== '') {
            $st = $pdo->prepare('SELECT * FROM drd_projects WHERE id = ? LIMIT 1');
            $st->execute([$projectId]);
            $project = $st->fetch(\PDO::FETCH_ASSOC) ?: null;
        }

        $tplKey = strtoupper(trim((string) $request->query('template', '')));
        if ($tplKey === '' && $project && !empty($project['customerName'])) {
            $meta = normalizeCustomerMeta((string) $project['customerName']);
            $tplKey = $meta['labelTemplate'];
        }
        if (!isset($templates[$tplKey])) {
            $tplKey = 'STANDARD';
        }
        $tpl = $templates[$tplKey];

        $customer = trim((string) $request->query('customer', $project ? (string) $project['customerName'] : $tpl['customer']));
        $refNo = trim((string) $request->query('refNo', $project ? (string) ($project['poNumber'] ?: $project['jobCode']) : ''));
        $partName = trim((string) $request->query('partName', $project ? (string) $project['name'] : ''));
        $drawingNo = trim((string) $request->query('drawingNo', $project ? (string) ($project['drawingNo'] ?? '') : ''));
        $qty = trim((string) $request->query('qty', $project && (float) ($project['quantity'] ?? 0) > 0 ? (string) (float) $project['quantity'] : '1'));
        $unit = trim((string) $request->query('unit', $project && !empty($project['unit']) ? (string) $project['unit'] : $tpl['defaultUnit']));
        $deliveryDate = trim((string) $request->query('deliveryDate', $project ? (string) ($project['dueDate'] ?: '') : date('Y-m-d')));
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $deliveryDate)) {
            $deliveryDate = date('d/m/Y', strtotime($deliveryDate));
        }
        $copies = max(1, min(50, (int) $request->query('copies', 1)));

        $barcodeSource = strtoupper(trim((string) $request->query('barcodeBy', 'AUTO')));
        if ($barcodeSource === 'DRAWING' && $drawingNo !== '' && $drawingNo !== '-') {
            $barcodeValue = $drawingNo;
        } elseif ($barcodeSource === 'JOBCODE' && $project && !empty($project['jobCode'])) {
            $barcodeValue = (string) $project['jobCode'];
        } else {
            $barcodeValue = $refNo !== '' ? $refNo : ($drawingNo !== '' && $drawingNo !== '-' ? $drawingNo : ($project && !empty($project['jobCode']) ? (string) $project['jobCode'] : 'DRD-LABEL'));
        }
        $barcodeSvg = renderCode128Svg($barcodeValue, 34, 1.45, true);

        return view('backend.drd.print.barcode_label', [
            'templates'    => $templates,
            'tplKey'       => $tplKey,
            'tpl'          => $tpl,
            'customer'     => $customer,
            'refNo'        => $refNo,
            'partName'     => $partName,
            'drawingNo'    => $drawingNo,
            'qty'          => $qty,
            'unit'         => $unit,
            'deliveryDate' => $deliveryDate,
            'barcodeValue' => $barcodeValue,
            'barcodeSvg'   => $barcodeSvg,
            'copies'       => $copies,
        ]);
    }

    /**
     * พิมพ์ฉลากที่อยู่ 80x50 mm (ที่อยู่บริษัท DRD / ผู้ส่ง / ผู้รับไปรษณีย์)
     */
    public function printAddressLabel(Request $request, string $id)
    {
        $pdo = DB::connection()->getPdo();
        ensureSchedulePlanSchema($pdo);
        $st = $pdo->prepare('SELECT * FROM drd_address_labels WHERE id = ? LIMIT 1');
        $st->execute([$id]);
        $label = $st->fetch(\PDO::FETCH_ASSOC);
        if (!$label) {
            abort(404, 'ไม่พบข้อมูลฉลากที่อยู่');
        }
        $copies = max(1, min(30, (int) $request->query('copies', 1)));

        return view('backend.drd.print.address_label', [
            'label'  => $label,
            'copies' => $copies,
        ]);
    }

    /**
     * พิมพ์ใบส่งของ (Delivery Order) A4
     */
    public function printDeliveryOrder(Request $request, string $id)
    {
        $pdo = DB::connection()->getPdo();
        ensureSchedulePlanSchema($pdo);
        $st = $pdo->prepare('SELECT * FROM drd_delivery_orders WHERE id = ? LIMIT 1');
        $st->execute([$id]);
        $order = $st->fetch(\PDO::FETCH_ASSOC);
        if (!$order) {
            abort(404, 'ไม่พบใบส่งของ');
        }
        $iSt = $pdo->prepare('SELECT * FROM drd_delivery_order_items WHERE deliveryOrderId = ? ORDER BY itemOrder ASC');
        $iSt->execute([$id]);
        $items = $iSt->fetchAll(\PDO::FETCH_ASSOC);

        $company = $pdo->query("SELECT * FROM drd_address_labels WHERE labelType = 'COMPANY_PROFILE' ORDER BY isDefault DESC LIMIT 1")->fetch(\PDO::FETCH_ASSOC) ?: null;
        $copyMode = strtoupper(trim((string) $request->query('copy', (string) ($order['copyMode'] ?: 'ORIGINAL'))));
        $pages = $copyMode === 'BOTH' ? ['ORIGINAL', 'CUSTOMER'] : [$copyMode === 'CUSTOMER' ? 'CUSTOMER' : 'ORIGINAL'];

        return view('backend.drd.print.delivery_order', [
            'order'      => $order,
            'items'      => $items,
            'company'    => $company,
            'pages'      => $pages,
            'barcodeSvg' => renderCode128Svg((string) $order['doNumber'], 26, 1.3, false),
        ]);
    }

    /**
     * พิมพ์ Service Report A4
     */
    public function printServiceReport(string $id)
    {
        $pdo = DB::connection()->getPdo();
        ensureSchedulePlanSchema($pdo);
        $st = $pdo->prepare('SELECT * FROM drd_service_reports WHERE id = ? LIMIT 1');
        $st->execute([$id]);
        $report = $st->fetch(\PDO::FETCH_ASSOC);
        if (!$report) {
            abort(404, 'ไม่พบ Service Report');
        }
        $lSt = $pdo->prepare('SELECT * FROM drd_service_report_logs WHERE serviceReportId = ? ORDER BY sortOrder ASC, workDate ASC');
        $lSt->execute([$id]);
        $logs = $lSt->fetchAll(\PDO::FETCH_ASSOC);
        $company = $pdo->query("SELECT * FROM drd_address_labels WHERE labelType = 'COMPANY_PROFILE' ORDER BY isDefault DESC LIMIT 1")->fetch(\PDO::FETCH_ASSOC) ?: null;

        return view('backend.drd.print.service_report', [
            'report'     => $report,
            'purposes'   => json_decode((string) ($report['purposesJson'] ?? '[]'), true) ?: [],
            'partsUsed'  => json_decode((string) ($report['partsUsedJson'] ?? '[]'), true) ?: [],
            'logs'       => $logs,
            'company'    => $company,
            'barcodeSvg' => renderCode128Svg((string) $report['reportNo'], 24, 1.25, false),
        ]);
    }

    /**
     * อัปโหลดไฟล์ Excel (.xlsx) เพื่อวิเคราะห์ Dry-run Preview หรือยืนยันนำเข้าจริง (ADMIN / PROGRAMMER เท่านั้น)
     */
    public function importScheduleExcel(Request $request)
    {
        $mode = strtolower(trim((string) $request->input('mode', 'preview')));
        $foremanMapRaw = $request->input('foremanMap', '{}');
        $foremanMap = is_array($foremanMapRaw) ? $foremanMapRaw : (json_decode((string) $foremanMapRaw, true) ?: []);

        $file = $request->file('excel_file');
        $storedPath = '';
        if ($file && $file->isValid()) {
            $ext = strtolower($file->getClientOriginalExtension());
            if ($ext !== 'xlsx') {
                return response()->json(['error' => 'รองรับเฉพาะไฟล์ .xlsx เท่านั้น'], 422);
            }
            $dir = storage_path('app/drd_imports');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $token = 'schedule_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.xlsx';
            $file->move($dir, $token);
            $storedPath = $dir . DIRECTORY_SEPARATOR . $token;
            $request->session()->put('drd_last_excel_import_path', $storedPath);
        } else {
            $storedPath = (string) $request->session()->get('drd_last_excel_import_path', '');
        }

        if ($storedPath === '' || !is_file($storedPath)) {
            return response()->json(['error' => 'กรุณาอัปโหลดไฟล์ .xlsx ก่อนดำเนินการ'], 422);
        }

        try {
            $importer = new ExcelScheduleImporter();
            $parsed = $importer->parse($storedPath);
            $pdo = DB::connection()->getPdo();
            ensureSchedulePlanSchema($pdo);
            $foremanMatches = $importer->suggestForemanMatches($pdo, $parsed['foremen'], $foremanMap);

            if ($mode === 'commit') {
                $actorEmail = (string) $request->session()->get('backend_email', 'admin@duckriders.local');
                $result = $importer->import($pdo, $parsed, $foremanMap, $actorEmail);
                $request->session()->forget('drd_last_excel_import_path');
                @unlink($storedPath);
                return response()->json([
                    'mode'               => 'commit',
                    'summary'            => $parsed['summary'],
                    'stats'              => $result['stats'],
                    'foremanSuggestions' => $result['foremanSuggestions'],
                    'anomalies'          => $parsed['anomalies'],
                ]);
            }

            $users = $pdo->query('SELECT id, fullName, email, role FROM drd_users WHERE isActive = 1 ORDER BY fullName ASC')->fetchAll(\PDO::FETCH_ASSOC);
            return response()->json([
                'mode'               => 'preview',
                'file'               => $parsed['file'],
                'summary'            => $parsed['summary'],
                'serialCount'        => count($parsed['serials']),
                'supplierCount'      => count($parsed['suppliers']),
                'labelCount'         => count($parsed['addressLabels']),
                'foremen'            => $parsed['foremen'],
                'foremanSuggestions' => $foremanMatches,
                'users'              => $users,
                'anomalies'          => $parsed['anomalies'],
                'sampleJobs'         => array_slice($parsed['jobs'], 0, 15),
            ]);
        } catch (\Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }
}
