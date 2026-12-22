<?php
declare(strict_types=1);

namespace App\Services\Drd;

use PDO;
use RuntimeException;
use SimpleXMLElement;
use ZipArchive;

/**
 * ExcelScheduleImporter (Zero-Dependency PHP 7.4)
 * อ่านไฟล์ "SCHEDULE PLAN-DUCK RIDERS PROJECT.xlsx" ด้วย ZipArchive + SimpleXML
 * รองรับทั้งโหมด Dry-Run (Preview + Anomaly Report) และ Commit (Idempotent Upsert ไม่เกิดข้อมูลซ้ำ)
 */
class ExcelScheduleImporter
{
    private const MAIN_NS = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';
    private const REL_NS = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships';
    private const PKG_REL_NS = 'http://schemas.openxmlformats.org/package/2006/relationships';

    /** @var array<int,string> */
    private $sharedStrings = [];
    /** @var array<int,bool> */
    private $dateStyles = [];
    /** @var array<string,string> */
    private $sheetTargets = [];

    /**
     * อ่านและผสานข้อมูลทั้ง Workbook พร้อมสร้าง Anomaly Report (ยังไม่เขียน DB)
     */
    public function parse(string $xlsxPath): array
    {
        if (!is_file($xlsxPath)) {
            throw new RuntimeException('ไม่พบไฟล์ Excel: ' . $xlsxPath);
        }
        if (!class_exists(ZipArchive::class)) {
            throw new RuntimeException('PHP ZipArchive extension ยังไม่ถูกเปิดใช้งาน');
        }

        $zip = new ZipArchive();
        if ($zip->open($xlsxPath) !== true) {
            throw new RuntimeException('ไม่สามารถเปิดไฟล์ .xlsx ได้: ' . $xlsxPath);
        }

        try {
            $this->loadSharedStrings($zip);
            $this->loadDateStyles($zip);
            $this->loadSheetMap($zip);

            $scheduleRows = $this->readSheetRows($zip, 'Project');
            $projectNoRows = $this->readSheetRows($zip, 'Project No.');
            $machinePartRows = $this->readSheetRows($zip, 'Machine Part');
            $tradingRows = $this->readSheetRows($zip, 'TRADING');
            $serialRows = $this->readSheetRows($zip, 'Serial Number MC.');
            $supplierRows = $this->readSheetRows($zip, 'ร้านที่ยังไม่ได้เครดิต');

            $addressLabels = $this->extractAddressLabels($zip);
            $merged = $this->mergeJobs(
                $scheduleRows,
                $projectNoRows,
                $machinePartRows,
                $tradingRows
            );
            $serials = $this->extractSerials($serialRows);
            $suppliers = $this->extractSuppliers($supplierRows);

            return [
                'file'          => basename($xlsxPath),
                'sheetsFound'   => array_keys($this->sheetTargets),
                'jobs'          => $merged['jobs'],
                'customers'     => $merged['customers'],
                'foremen'       => $merged['foremen'],
                'serials'       => $serials,
                'suppliers'     => $suppliers,
                'addressLabels' => $addressLabels,
                'summary'       => $merged['summary'],
                'anomalies'     => $merged['anomalies'],
            ];
        } finally {
            $zip->close();
        }
    }

    /**
     * จับคู่ชื่อ Foreman กับ drd_users (รองรับชื่อเล่น/ชื่อจริง/email/username และ explicit map)
     */
    public function suggestForemanMatches(PDO $pdo, array $foremanNames, array $explicitMap = []): array
    {
        $users = [];
        try {
            $users = $pdo->query('SELECT id, fullName, email, role, isActive FROM drd_users ORDER BY isActive DESC, fullName ASC')->fetchAll();
        } catch (\Throwable $e) {
            $users = [];
        }

        $matches = [];
        foreach ($foremanNames as $name) {
            $key = trim((string)$name);
            if ($key === '') {
                continue;
            }
            if (isset($explicitMap[$key]) && $explicitMap[$key] !== '') {
                $targetId = $explicitMap[$key];
                $found = null;
                foreach ($users as $u) {
                    if ($u['id'] === $targetId) {
                        $found = $u;
                        break;
                    }
                }
                $matches[$key] = [
                    'foremanName' => $key,
                    'userId'      => $found ? $found['id'] : '',
                    'userName'    => $found ? $found['fullName'] : '',
                    'matched'     => (bool)$found,
                ];
                continue;
            }

            $needle = strtolower($key);
            $matchedUser = null;
            foreach ($users as $u) {
                $hay = strtolower(trim($u['fullName'] . ' ' . $u['email']));
                if ($needle !== '' && strpos($hay, $needle) !== false) {
                    $matchedUser = $u;
                    break;
                }
            }
            $matches[$key] = [
                'foremanName' => $key,
                'userId'      => $matchedUser ? $matchedUser['id'] : '',
                'userName'    => $matchedUser ? $matchedUser['fullName'] : '',
                'matched'     => (bool)$matchedUser,
            ];
        }
        return $matches;
    }

    /**
     * นำเข้าข้อมูลลงฐานข้อมูลแบบ Idempotent Upsert พร้อมคงรหัสเดิมจาก Excel และดัน sequence high-water mark
     */
    public function import(PDO $pdo, array $parsed, array $foremanMap = [], string $actorEmail = 'system@duckriders.local'): array
    {
        require_once __DIR__ . '/db.php';
        require_once __DIR__ . '/schedule_ops.php';
        ensureSchedulePlanSchema($pdo);

        $foremanSuggestions = $this->suggestForemanMatches($pdo, $parsed['foremen'] ?? [], $foremanMap);
        $stats = [
            'customersCreated' => 0,
            'customersUpdated' => 0,
            'jobsCreated'      => 0,
            'jobsUpdated'      => 0,
            'serialsUpserted'  => 0,
            'suppliersCreated' => 0,
            'labelsCreated'    => 0,
        ];

        $startedTx = false;
        if (!$pdo->inTransaction()) {
            $pdo->beginTransaction();
            $startedTx = true;
        }

        try {
            // 1. Customers (normalize aliases)
            $customerIdByKey = [];
            foreach ($parsed['customers'] as $cMeta) {
                $canon = $cMeta['name'];
                $key = strtoupper($canon);
                $stmt = $pdo->prepare('SELECT * FROM drd_customers WHERE UPPER(name) = ? LIMIT 1');
                $stmt->execute([$key]);
                $existing = $stmt->fetch();
                if ($existing) {
                    $oldAliases = json_decode((string)($existing['aliasesJson'] ?? '[]'), true) ?: [];
                    $mergedAliases = array_values(array_unique(array_merge($oldAliases, $cMeta['aliases'])));
                    $pdo->prepare('UPDATE drd_customers SET shortCode = ?, aliasesJson = ?, labelTemplate = ?, updatedAt = ? WHERE id = ?')
                        ->execute([
                            $existing['shortCode'] ?: $cMeta['shortCode'],
                            json_encode($mergedAliases, JSON_UNESCAPED_UNICODE),
                            ($existing['labelTemplate'] && $existing['labelTemplate'] !== 'STANDARD') ? $existing['labelTemplate'] : $cMeta['labelTemplate'],
                            nowTimestamp(),
                            $existing['id'],
                        ]);
                    $customerIdByKey[$key] = $existing['id'];
                    $stats['customersUpdated']++;
                } else {
                    $cid = uuid4();
                    $pdo->prepare(
                        'INSERT INTO drd_customers (id, name, shortCode, aliasesJson, labelTemplate, isActive, createdAt, updatedAt) VALUES (?, ?, ?, ?, ?, 1, ?, ?)'
                    )->execute([
                        $cid,
                        $canon,
                        $cMeta['shortCode'],
                        json_encode(array_values(array_unique($cMeta['aliases'])), JSON_UNESCAPED_UNICODE),
                        $cMeta['labelTemplate'],
                        nowTimestamp(),
                        nowTimestamp(),
                    ]);
                    $customerIdByKey[$key] = $cid;
                    $stats['customersCreated']++;
                }
            }

            // 2. Jobs -> drd_projects (คงรหัสเดิมจาก Excel เป๊ะ ๆ)
            foreach ($parsed['jobs'] as $job) {
                $jobCode = $job['jobCode'] !== '' ? $job['jobCode'] : null;
                $cName = $job['customerName'] ?: 'ไม่ระบุลูกค้า';
                $cId = $customerIdByKey[strtoupper($cName)] ?? '';
                $fmName = trim((string)($job['foremanName'] ?? ''));
                $fmUserId = ($fmName !== '' && isset($foremanSuggestions[$fmName])) ? $foremanSuggestions[$fmName]['userId'] : '';
                $dueDate = $job['dueDate'] ?: ($job['poDate'] ?: ($job['actualDeliveryDate'] ?: date('Y-m-d')));
                $progress = in_array($job['status'], ['COMPLETED', 'DELIVERED'], true) ? 100 : 0;
                $closedAt = in_array($job['status'], ['COMPLETED', 'DELIVERED'], true) ? nowTimestamp() : null;

                $existing = null;
                if ($jobCode !== null) {
                    $st = $pdo->prepare('SELECT * FROM drd_projects WHERE jobCode = ? LIMIT 1');
                    $st->execute([$jobCode]);
                    $existing = $st->fetch() ?: null;
                } else {
                    $st = $pdo->prepare('SELECT * FROM drd_projects WHERE jobCode IS NULL AND name = ? AND customerName = ? LIMIT 1');
                    $st->execute([$job['name'], $cName]);
                    $existing = $st->fetch() ?: null;
                }

                $health = in_array($job['status'], ['COMPLETED', 'DELIVERED'], true)
                    ? 'GREEN'
                    : ($dueDate < date('Y-m-d') ? 'RED' : 'GREEN');

                if ($existing) {
                    $pdo->prepare(
                        'UPDATE drd_projects
                         SET name = ?, customerId = ?, customerName = ?, jobCategory = ?, poNumber = ?, poDate = ?,
                             dueDate = ?, deliveryDate = ?, actualDeliveryDate = ?, budget = ?, status = ?, health = ?,
                             progress = ?, foremanUserId = ?, foremanName = ?, excelStatusNote = ?, closedAt = ?, updatedAt = ?
                         WHERE id = ?'
                    )->execute([
                        $job['name'],
                        $cId ?: $existing['customerId'],
                        $cName,
                        $job['jobCategory'],
                        $job['poNumber'],
                        $job['poDate'],
                        $dueDate,
                        $job['dueDate'],
                        $job['actualDeliveryDate'],
                        $job['budget'],
                        $job['status'],
                        $health,
                        $progress,
                        $fmUserId ?: $existing['foremanUserId'],
                        $fmName,
                        $job['excelStatusNote'],
                        $closedAt ?: $existing['closedAt'],
                        nowTimestamp(),
                        $existing['id'],
                    ]);
                    $stats['jobsUpdated']++;
                } else {
                    $pid = uuid4();
                    $pdo->prepare(
                        "INSERT INTO drd_projects (
                            id, jobCode, jobCategory, name, drawingNo, customerId, customerName, projectType, source,
                            poNumber, poDate, status, priority, health, projectManagerEmail, startDate, dueDate,
                            deliveryDate, actualDeliveryDate, quantity, unit, budget, currency, estimatedHours,
                            progress, description, driveFolderUrl, closedAt, isArchived,
                            projectManagerId, projectManagerName, foremanUserId, foremanName, excelStatusNote,
                            createdAt, updatedAt
                        ) VALUES (?, ?, ?, ?, '', ?, ?, ?, 'EXCEL_IMPORT', ?, ?, ?, 'MEDIUM', ?, ?, ?, ?, ?, ?, 1, 'งาน', ?, 'THB', 0, ?, ?, '', ?, 0, '', '', ?, ?, ?, ?, ?)"
                    )->execute([
                        $pid,
                        $jobCode,
                        $job['jobCategory'],
                        $job['name'],
                        $cId,
                        $cName,
                        $job['jobCategory'],
                        $job['poNumber'],
                        $job['poDate'],
                        $job['status'],
                        $health,
                        $actorEmail,
                        $job['poDate'],
                        $dueDate,
                        $job['dueDate'],
                        $job['actualDeliveryDate'],
                        $job['budget'],
                        $progress,
                        'นำเข้าจาก Excel: ' . ($parsed['file'] ?? 'SCHEDULE PLAN') . ($job['excelStatusNote'] ? ' (' . $job['excelStatusNote'] . ')' : ''),
                        $closedAt,
                        $fmUserId,
                        $fmName,
                        $job['excelStatusNote'],
                        nowTimestamp(),
                        nowTimestamp(),
                    ]);
                    $stats['jobsCreated']++;
                }

                // ดัน sequence ของเดือนนั้นเพื่อกันรหัสใหม่ชนกับรหัสเก่า
                if ($jobCode !== null && preg_match('/^([PMT])(\d{4})(\d{3,})$/', $jobCode, $m)) {
                    syncDrdSequenceHighWaterMark($pdo, 'JOB_' . $m[1] . '_' . $m[2], (int)$m[3]);
                }
            }

            // 3. Machine Serials
            foreach ($parsed['serials'] as $sn) {
                $st = $pdo->prepare('SELECT id FROM drd_machine_serials WHERE serialNo = ? LIMIT 1');
                $st->execute([$sn['serialNo']]);
                $ex = $st->fetch();
                $cMeta = $sn['customerName'] ? normalizeCustomerMeta($sn['customerName']) : ['name' => ''];
                $cName = $cMeta['name'];
                $cId = $cName !== '' ? ($customerIdByKey[strtoupper($cName)] ?? null) : null;
                if ($ex) {
                    $pdo->prepare(
                        'UPDATE drd_machine_serials SET machineName = ?, machineCode = ?, customerId = ?, customerName = ?, poDate = ?, deliveryLabel = ?, status = ?, updatedAt = ? WHERE id = ?'
                    )->execute([
                        $sn['machineName'],
                        $sn['machineCode'],
                        $cId,
                        $cName,
                        $sn['poDate'],
                        $sn['deliveryLabel'],
                        $sn['status'],
                        nowTimestamp(),
                        $ex['id'],
                    ]);
                } else {
                    $pdo->prepare(
                        'INSERT INTO drd_machine_serials (id, serialNo, machineName, machineCode, projectId, customerId, customerName, poNumber, poDate, deliveryLabel, status, note, createdAt, updatedAt)
                         VALUES (?, ?, ?, ?, NULL, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
                    )->execute([
                        uuid4(),
                        $sn['serialNo'],
                        $sn['machineName'],
                        $sn['machineCode'],
                        $cId,
                        $cName,
                        '',
                        $sn['poDate'],
                        $sn['deliveryLabel'],
                        $sn['status'],
                        'นำเข้าจากชีต Serial Number MC.',
                        nowTimestamp(),
                        nowTimestamp(),
                    ]);
                }
                if (preg_match('/^(\d{3})\d{4}$/', $sn['serialNo'], $m)) {
                    syncDrdSequenceHighWaterMark($pdo, 'MC_SERIAL_GLOBAL', (int)$m[1]);
                }
                $stats['serialsUpserted']++;
            }

            // 4. Cash / No-Credit Suppliers
            foreach ($parsed['suppliers'] as $sup) {
                $st = $pdo->prepare('SELECT id FROM drd_suppliers WHERE name = ? LIMIT 1');
                $st->execute([$sup['name']]);
                if (!$st->fetch()) {
                    $pdo->prepare(
                        "INSERT INTO drd_suppliers (id, name, specialty, creditStatus, creditDays, contactName, phone, address, taxId, note, isActive, createdAt, updatedAt)
                         VALUES (?, ?, ?, 'CASH_NO_CREDIT', 0, '', '', '', '', 'นำเข้าจากชีต ร้านที่ยังไม่ได้เครดิต', 1, ?, ?)"
                    )->execute([uuid4(), $sup['name'], $sup['specialty'], nowTimestamp(), nowTimestamp()]);
                    $stats['suppliersCreated']++;
                }
            }

            // 5. Address labels
            foreach ($parsed['addressLabels'] as $lbl) {
                $st = $pdo->prepare('SELECT id FROM drd_address_labels WHERE labelType = ? AND name = ? LIMIT 1');
                $st->execute([$lbl['labelType'], $lbl['name']]);
                if (!$st->fetch()) {
                    $pdo->prepare(
                        'INSERT INTO drd_address_labels (id, labelType, title, name, phone, addressLines, taxId, isDefault, createdAt, updatedAt)
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
                    )->execute([
                        uuid4(),
                        $lbl['labelType'],
                        $lbl['title'],
                        $lbl['name'],
                        $lbl['phone'],
                        $lbl['addressLines'],
                        $lbl['taxId'],
                        $lbl['isDefault'] ? 1 : 0,
                        nowTimestamp(),
                        nowTimestamp(),
                    ]);
                    $stats['labelsCreated']++;
                }
            }

            if ($startedTx) {
                $pdo->commit();
            }
            return [
                'stats'              => $stats,
                'foremanSuggestions' => $foremanSuggestions,
            ];
        } catch (\Throwable $e) {
            if ($startedTx && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    private function mergeJobs(array $scheduleRows, array $pRows, array $mRows, array $tRows): array
    {
        require_once __DIR__ . '/schedule_ops.php';

        $anomalies = [];
        $jobsByCode = [];
        $uncodedJobs = [];
        $customers = [];
        $foremen = [];
        $seenSchedCodes = [];
        $seenP = [];
        $seenM = [];
        $seenT = [];

        $recordCustomer = function (string $raw) use (&$customers, &$anomalies): string {
            $raw = trim($raw);
            if ($raw === '') {
                return '';
            }
            $meta = normalizeCustomerMeta($raw);
            $key = strtoupper($meta['name']);
            if (!isset($customers[$key])) {
                $customers[$key] = [
                    'name'          => $meta['name'],
                    'shortCode'     => $meta['shortCode'],
                    'labelTemplate' => $meta['labelTemplate'],
                    'aliases'       => [],
                ];
            }
            if (!in_array($raw, $customers[$key]['aliases'], true)) {
                $customers[$key]['aliases'][] = $raw;
            }
            return $meta['name'];
        };

        $mapStatus = function (string $excelStatus, ?string $actualDel, ?string $poDate): string {
            $st = strtolower(trim($excelStatus));
            if ($st === 'finish' || $st === 'done' || $st === 'completed') {
                return $actualDel ? 'DELIVERED' : 'COMPLETED';
            }
            if ($st === 'in time' || $st === 'on time' || $st === 'in progress') {
                return 'ACTIVE';
            }
            if ($actualDel) {
                return 'DELIVERED';
            }
            return 'PLANNING';
        };

        $cleanDateOrNote = function ($raw): array {
            $s = trim((string)$raw);
            if ($s === '' || $s === '-') {
                return [null, ''];
            }
            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $s)) {
                return [$s, ''];
            }
            if (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $s, $m)) {
                return [sprintf('%04d-%02d-%02d', (int)$m[3], (int)$m[2], (int)$m[1]), ''];
            }
            return [null, $s];
        };

        $parseBudget = function ($raw): ?float {
            $s = str_replace([',', ' '], '', trim((string)$raw));
            if ($s === '' || !is_numeric($s)) {
                return null;
            }
            return (float)$s;
        };

        $cleanJobTitle = function (string $raw, string $code): string {
            $t = trim($raw);
            if ($code !== '') {
                $t = preg_replace('/^\(\s*[PMT]?' . preg_quote(ltrim($code, 'PMT'), '/') . '\s*\)\s*/i', '', $t);
                $t = preg_replace('/^\(\s*' . preg_quote($code, '/') . '\s*\)\s*/i', '', $t);
            }
            return trim($t) !== '' ? trim($t) : trim($raw);
        };

        // Pass 1: Register sheets (Project No., Machine Part, TRADING)
        $registerSets = [
            ['rows' => $pRows, 'cat' => 'PROJECT', 'sheet' => 'Project No.', 'isP' => true, 'seen' => &$seenP],
            ['rows' => $mRows, 'cat' => 'MACHINE_PART', 'sheet' => 'Machine Part', 'isP' => false, 'seen' => &$seenM],
            ['rows' => $tRows, 'cat' => 'TRADING', 'sheet' => 'TRADING', 'isP' => false, 'seen' => &$seenT],
        ];
        foreach ($registerSets as $cfg) {
            foreach ($cfg['rows'] as $rn => $cols) {
                if ($rn < 7) {
                    continue;
                }
                $a = strtolower(trim((string)($cols[1] ?? '')));
                if (strpos($a, 'total') === 0 || strpos($a, 'symbol') === 0 || strpos($a, 'subcontractor') === 0) {
                    break;
                }
                $code = strtoupper(trim((string)($cols[2] ?? '')));
                $name = trim((string)($cols[3] ?? ''));
                if ($code === '' && $name === '') {
                    continue;
                }
                if ($code !== '' && preg_match('/^([PMT])(\d{4})(\d{1,2})$/', $code, $cm)) {
                    $fixed = $cm[1] . $cm[2] . str_pad($cm[3], 3, '0', STR_PAD_LEFT);
                    $anomalies[] = ['type' => 'CODE_AUTO_FIXED', 'sheet' => $cfg['sheet'], 'row' => $rn, 'code' => $fixed, 'detail' => "แก้รหัสตกเลข 0 อัตโนมัติ: {$code} → {$fixed}"];
                    $code = $fixed;
                } elseif ($code !== '' && !preg_match('/^[PMT]\d{7}$/', $code)) {
                    $anomalies[] = ['type' => 'INVALID_CODE', 'sheet' => $cfg['sheet'], 'row' => $rn, 'code' => $code, 'detail' => 'รูปแบบรหัสไม่ตรง P/M/T + YYMMNNN'];
                }
                $budget = $parseBudget($cols[4] ?? '');
                [$poDate, $poNote] = $cleanDateOrNote($cols[5] ?? '');
                [$dueDate, $dueNote] = $cleanDateOrNote($cols[6] ?? '');
                if ($cfg['isP']) {
                    [$actualDel, $actNote] = $cleanDateOrNote($cols[7] ?? '');
                    $custRaw = (string)($cols[8] ?? '');
                    $poNo = trim((string)($cols[9] ?? ''));
                    $excelSt = trim((string)($cols[10] ?? ''));
                } else {
                    $actualDel = null;
                    $actNote = '';
                    $custRaw = (string)($cols[7] ?? '');
                    $poNo = trim((string)($cols[8] ?? ''));
                    $excelSt = trim((string)($cols[9] ?? ''));
                }
                $status = $mapStatus($excelSt, $actualDel, $poDate);
                $note = trim(implode(' | ', array_filter([$poNote, $dueNote, $actNote])));
                if ($excelSt === '' && $actualDel) {
                    $anomalies[] = ['type' => 'BLANK_STATUS_DELIVERED', 'sheet' => $cfg['sheet'], 'row' => $rn, 'code' => $code, 'detail' => 'สถานะว่างแต่มีวันส่งจริง ' . $actualDel . ' (แปลงเป็น DELIVERED)'];
                }

                $record = [
                    'jobCode'            => $code,
                    'jobCategory'        => $cfg['cat'],
                    'name'               => $name !== '' ? $name : ($code !== '' ? $code : 'Untitled'),
                    'budget'             => $budget,
                    'poDate'             => $poDate,
                    'dueDate'            => $dueDate,
                    'actualDeliveryDate' => $actualDel,
                    'customerName'       => $recordCustomer($custRaw),
                    'poNumber'           => $poNo,
                    'foremanName'        => '',
                    'status'             => $status,
                    'excelStatusNote'    => $note,
                    'sources'            => [$cfg['sheet'] . '!R' . $rn],
                ];
                if ($code !== '') {
                    $cfg['seen'][$code] = true;
                    $jobsByCode[$code] = $record;
                } else {
                    $anomalies[] = ['type' => 'MISSING_CODE', 'sheet' => $cfg['sheet'], 'row' => $rn, 'code' => '', 'detail' => 'ไม่มีรหัสงาน: ' . $name];
                    $uncodedJobs[] = $record;
                }
            }
        }

        // Pass 2: Master Schedule sheet ('Project')
        foreach ($scheduleRows as $rn => $cols) {
            if ($rn < 7 || $rn >= 293) {
                continue;
            }
            $cText = trim((string)($cols[3] ?? ''));
            $bCode = strtoupper(trim((string)($cols[2] ?? '')));
            if ($cText === '' && $bCode === '') {
                continue;
            }
            if (stripos($cText, 'total person') === 0 || stripos($cText, 'total ') === 0) {
                continue;
            }
            $parenCode = '';
            if (preg_match('/\(\s*([PMT]\d{7})\s*\)/i', $cText, $m)) {
                $parenCode = strtoupper($m[1]);
            }
            if ($bCode !== '' && $parenCode !== '' && $bCode !== $parenCode) {
                $anomalies[] = [
                    'type'   => 'CODE_MISMATCH',
                    'sheet'  => 'Project',
                    'row'    => $rn,
                    'code'   => $bCode,
                    'detail' => "คอลัมน์ B เป็น {$bCode} แต่ชื่อในคอลัมน์ C พิมพ์ ({$parenCode}): {$cText}",
                ];
            }
            $code = $bCode !== '' ? $bCode : $parenCode;
            $budget = $parseBudget($cols[4] ?? '');
            [$poDate, $poNote] = $cleanDateOrNote($cols[5] ?? '');
            [$dueDate, $dueNote] = $cleanDateOrNote($cols[6] ?? '');
            $custName = $recordCustomer((string)($cols[7] ?? ''));
            $foreman = trim((string)($cols[8] ?? ''));
            if ($foreman !== '') {
                $foremen[$foreman] = true;
            }
            $excelSt = trim((string)($cols[9] ?? ''));
            $cat = $code !== '' ? normalizeJobCategory($code[0]) : 'PROJECT';
            $cleanName = $cleanJobTitle($cText, $code);

            if ($code !== '') {
                $seenSchedCodes[$code] = true;
                if (isset($jobsByCode[$code])) {
                    $ex = &$jobsByCode[$code];
                    if ($foreman !== '') {
                        $ex['foremanName'] = $foreman;
                    }
                    if (!$ex['poDate'] && $poDate) {
                        $ex['poDate'] = $poDate;
                    }
                    if (!$ex['dueDate'] && $dueDate) {
                        $ex['dueDate'] = $dueDate;
                    }
                    if ($ex['budget'] === null && $budget !== null) {
                        $ex['budget'] = $budget;
                    }
                    if ($ex['customerName'] === '' && $custName !== '') {
                        $ex['customerName'] = $custName;
                    }
                    if ($ex['status'] === 'PLANNING' && $excelSt !== '') {
                        $ex['status'] = $mapStatus($excelSt, $ex['actualDeliveryDate'], $ex['poDate']);
                    }
                    $ex['sources'][] = 'Project!R' . $rn;
                    unset($ex);
                } else {
                    $jobsByCode[$code] = [
                        'jobCode'            => $code,
                        'jobCategory'        => $cat,
                        'name'               => $cleanName,
                        'budget'             => $budget,
                        'poDate'             => $poDate,
                        'dueDate'            => $dueDate,
                        'actualDeliveryDate' => null,
                        'customerName'       => $custName,
                        'poNumber'           => '',
                        'foremanName'        => $foreman,
                        'status'             => $mapStatus($excelSt, null, $poDate),
                        'excelStatusNote'    => trim(implode(' | ', array_filter([$poNote, $dueNote]))),
                        'sources'            => ['Project!R' . $rn],
                    ];
                }
            } else {
                $uncodedJobs[] = [
                    'jobCode'            => '',
                    'jobCategory'        => 'PROJECT',
                    'name'               => $cleanName,
                    'budget'             => $budget,
                    'poDate'             => $poDate,
                    'dueDate'            => $dueDate,
                    'actualDeliveryDate' => null,
                    'customerName'       => $custName,
                    'poNumber'           => '',
                    'foremanName'        => $foreman,
                    'status'             => $mapStatus($excelSt, null, $poDate),
                    'excelStatusNote'    => trim(implode(' | ', array_filter([$poNote, $dueNote]))),
                    'sources'            => ['Project!R' . $rn],
                ];
            }
        }

        // Anomaly checks across sheets
        foreach (array_keys($seenSchedCodes) as $code) {
            if ($code[0] === 'P' && !isset($seenP[$code])) {
                $anomalies[] = ['type' => 'MISSING_IN_REGISTER', 'sheet' => 'Project No.', 'row' => 0, 'code' => $code, 'detail' => 'อยู่ในชีต Project แต่ไม่มีในชีต Project No.'];
            }
            if ($code[0] === 'M' && !isset($seenM[$code])) {
                $anomalies[] = ['type' => 'MISSING_IN_REGISTER', 'sheet' => 'Machine Part', 'row' => 0, 'code' => $code, 'detail' => 'อยู่ในชีต Project แต่ไม่มีในชีต Machine Part'];
            }
        }
        foreach (array_keys($seenP) as $code) {
            if (!isset($seenSchedCodes[$code])) {
                $anomalies[] = ['type' => 'MISSING_IN_SCHEDULE', 'sheet' => 'Project', 'row' => 0, 'code' => $code, 'detail' => 'อยู่ใน Project No. แต่ไม่มีในชีต Project'];
            }
        }
        foreach (array_keys($seenM) as $code) {
            if (!isset($seenSchedCodes[$code])) {
                $anomalies[] = ['type' => 'MISSING_IN_SCHEDULE', 'sheet' => 'Project', 'row' => 0, 'code' => $code, 'detail' => 'อยู่ใน Machine Part แต่ไม่มีในชีต Project'];
            }
        }
        foreach ($customers as $cMeta) {
            if (count($cMeta['aliases']) > 1) {
                $anomalies[] = [
                    'type'   => 'CUSTOMER_ALIAS_MERGED',
                    'sheet'  => 'ALL',
                    'row'    => 0,
                    'code'   => $cMeta['shortCode'],
                    'detail' => 'รวมชื่อลูกค้าซ้ำ: ' . implode(', ', $cMeta['aliases']) . ' → ' . $cMeta['name'],
                ];
            }
        }

        $allJobs = array_merge(array_values($jobsByCode), $uncodedJobs);
        $summary = [
            'totalJobs'    => count($allJobs),
            'byCategory'   => [
                'PROJECT'      => ['count' => 0, 'value' => 0.0],
                'MACHINE_PART' => ['count' => 0, 'value' => 0.0],
                'TRADING'      => ['count' => 0, 'value' => 0.0],
            ],
            'totalValue'   => 0.0,
            'customerCount' => count($customers),
            'foremanCount'  => count($foremen),
            'anomalyCount'  => count($anomalies),
        ];
        foreach ($allJobs as $j) {
            $cat = $j['jobCategory'];
            $summary['byCategory'][$cat]['count']++;
            $val = $j['budget'] ?? 0.0;
            $summary['byCategory'][$cat]['value'] += $val;
            $summary['totalValue'] += $val;
        }
        foreach ($summary['byCategory'] as $k => $v) {
            $summary['byCategory'][$k]['value'] = round($v['value'], 2);
        }
        $summary['totalValue'] = round($summary['totalValue'], 2);

        return [
            'jobs'      => $allJobs,
            'customers' => array_values($customers),
            'foremen'   => array_keys($foremen),
            'summary'   => $summary,
            'anomalies' => $anomalies,
        ];
    }

    private function extractSerials(array $rows): array
    {
        $out = [];
        foreach ($rows as $rn => $cols) {
            if ($rn < 7) {
                continue;
            }
            $a = strtolower(trim((string)($cols[1] ?? '')));
            if (strpos($a, 'total') === 0 || strpos($a, 'symbol') === 0) {
                break;
            }
            $sn = trim((string)($cols[2] ?? ''));
            if ($sn === '') {
                continue;
            }
            $mName = trim((string)($cols[3] ?? ''));
            $mCode = trim((string)($cols[4] ?? ''));
            $poDate = preg_match('/^\d{4}-\d{2}-\d{2}$/', trim((string)($cols[5] ?? ''))) ? trim((string)$cols[5]) : null;
            $deliv = trim((string)($cols[6] ?? ''));
            $cust = trim((string)($cols[7] ?? ''));
            $stRaw = strtolower(trim((string)($cols[9] ?? '')));
            $status = ($stRaw === 'finish') ? 'DELIVERED' : ($mName === '' ? 'RESERVED' : 'IN_PRODUCTION');
            $out[] = [
                'serialNo'      => $sn,
                'machineName'   => $mName,
                'machineCode'   => $mCode,
                'poDate'        => $poDate,
                'deliveryLabel' => $deliv,
                'customerName'  => $cust,
                'status'        => $status,
            ];
        }
        return $out;
    }

    private function extractSuppliers(array $rows): array
    {
        $out = [];
        foreach ($rows as $rn => $cols) {
            $name = trim((string)($cols[2] ?? ''));
            if ($name === '') {
                continue;
            }
            $out[] = [
                'name'      => $name,
                'specialty' => trim((string)($cols[3] ?? '')),
            ];
        }
        return $out;
    }

    private function extractAddressLabels(ZipArchive $zip): array
    {
        $labels = [];
        $targets = [
            ['sheet' => 'ที่อยู่ DRD', 'type' => 'COMPANY_PROFILE', 'title' => 'ที่อยู่บริษัท DRD (สำนักงานใหญ่)', 'default' => true],
            ['sheet' => 'ส่งไปรษณีย์-ผู้ส่ง', 'type' => 'SENDER', 'title' => 'ผู้ส่ง: DRD (สำนักงานใหญ่)', 'default' => true],
            ['sheet' => 'ส่งไปรษณีย์-ผู้รับ', 'type' => 'RECIPIENT', 'title' => 'ผู้รับ: บัญชี/กฎหมาย (SSPT)', 'default' => false],
            ['sheet' => 'ส่งไปรษณีย์-ผู้รับ (2)', 'type' => 'RECIPIENT', 'title' => 'ผู้รับ: บจก. เมจิ (ประเทศไทย)', 'default' => false],
        ];
        foreach ($targets as $t) {
            $rows = $this->readSheetRows($zip, $t['sheet']);
            if (!$rows) {
                continue;
            }
            if ($t['type'] === 'COMPANY_PROFILE') {
                $name = trim((string)($rows[3][2] ?? 'บริษัท ดั๊ค ไรเดอร์ส ดีเวลลอปเมนท์ จำกัด'));
                $addr = trim((string)($rows[6][2] ?? ''));
                $phone = trim(str_replace(['โทร', ':'], '', (string)($rows[10][2] ?? '')));
                $taxId = trim(str_replace(['เลขผู้เสียภาษีอากร', ':'], '', (string)($rows[12][2] ?? '')));
                $labels[] = [
                    'labelType'    => $t['type'],
                    'title'        => $t['title'],
                    'name'         => $name,
                    'phone'        => $phone,
                    'addressLines' => $addr,
                    'taxId'        => $taxId,
                    'isDefault'    => $t['default'],
                ];
            } else {
                $name = trim((string)($rows[5][3] ?? ''));
                if ($name === '') {
                    continue;
                }
                $phone = trim((string)($rows[7][3] ?? ''));
                $addrParts = array_filter([
                    trim((string)($rows[9][3] ?? '')),
                    trim((string)($rows[11][3] ?? '')),
                    trim((string)($rows[13][3] ?? '')),
                    trim((string)($rows[15][3] ?? '')),
                ]);
                $labels[] = [
                    'labelType'    => $t['type'],
                    'title'        => $t['title'],
                    'name'         => $name,
                    'phone'        => $phone,
                    'addressLines' => implode("\n", $addrParts),
                    'taxId'        => '',
                    'isDefault'    => $t['default'],
                ];
            }
        }
        return $labels;
    }

    private function loadSharedStrings(ZipArchive $zip): void
    {
        $xml = $zip->getFromName('xl/sharedStrings.xml');
        if ($xml === false) {
            return;
        }
        $root = simplexml_load_string($xml);
        if (!$root instanceof SimpleXMLElement) {
            return;
        }
        $root->registerXPathNamespace('m', self::MAIN_NS);
        $this->sharedStrings = [];
        foreach ($root->xpath('//m:si') ?: [] as $si) {
            $si->registerXPathNamespace('m', self::MAIN_NS);
            $parts = [];
            foreach ($si->xpath('.//m:t') ?: [] as $t) {
                $parts[] = (string)$t;
            }
            $this->sharedStrings[] = implode('', $parts);
        }
    }

    private function loadDateStyles(ZipArchive $zip): void
    {
        $xml = $zip->getFromName('xl/styles.xml');
        if ($xml === false) {
            return;
        }
        $root = simplexml_load_string($xml);
        if (!$root instanceof SimpleXMLElement) {
            return;
        }
        $root->registerXPathNamespace('m', self::MAIN_NS);
        $customFmts = [];
        foreach ($root->xpath('//m:numFmts/m:numFmt') ?: [] as $nf) {
            $customFmts[(int)$nf['numFmtId']] = (string)$nf['formatCode'];
        }
        $builtin = [14,15,16,17,18,19,20,21,22,27,28,29,30,31,32,33,34,35,36,45,46,47];
        $idx = 0;
        foreach ($root->xpath('//m:cellXfs/m:xf') ?: [] as $xf) {
            $nfid = (int)$xf['numFmtId'];
            $fmt = $customFmts[$nfid] ?? '';
            $isDate = in_array($nfid, $builtin, true)
                || ($fmt !== '' && preg_match('/[dmy]/i', $fmt) && !preg_match('/0\.0|#|%/', $fmt));
            if ($isDate) {
                $this->dateStyles[$idx] = true;
            }
            $idx++;
        }
    }

    private function loadSheetMap(ZipArchive $zip): void
    {
        $relsXml = $zip->getFromName('xl/_rels/workbook.xml.rels');
        $wbXml = $zip->getFromName('xl/workbook.xml');
        if ($relsXml === false || $wbXml === false) {
            return;
        }
        $rels = simplexml_load_string($relsXml);
        $wb = simplexml_load_string($wbXml);
        if (!$rels instanceof SimpleXMLElement || !$wb instanceof SimpleXMLElement) {
            return;
        }
        $relMap = [];
        foreach ($rels->children(self::PKG_REL_NS) as $rel) {
            $attrs = $rel->attributes();
            $relMap[(string)$attrs['Id']] = (string)$attrs['Target'];
        }
        // Fallback when default namespace is used
        if (empty($relMap)) {
            foreach ($rels->Relationship as $rel) {
                $relMap[(string)$rel['Id']] = (string)$rel['Target'];
            }
        }
        $wb->registerXPathNamespace('m', self::MAIN_NS);
        foreach ($wb->xpath('//m:sheet') ?: [] as $sh) {
            $name = (string)$sh['name'];
            $rAttrs = $sh->attributes(self::REL_NS);
            $rid = (string)$rAttrs['id'];
            if (!isset($relMap[$rid])) {
                continue;
            }
            $tgt = $relMap[$rid];
            if (strpos($tgt, 'xl/') !== 0) {
                $tgt = 'xl/' . ltrim($tgt, '/');
            }
            $this->sheetTargets[$name] = $tgt;
        }
    }

    private function readSheetRows(ZipArchive $zip, string $sheetName): array
    {
        if (!isset($this->sheetTargets[$sheetName])) {
            return [];
        }
        $xml = $zip->getFromName($this->sheetTargets[$sheetName]);
        if ($xml === false) {
            return [];
        }
        $root = simplexml_load_string($xml);
        if (!$root instanceof SimpleXMLElement) {
            return [];
        }
        $root->registerXPathNamespace('m', self::MAIN_NS);
        $rows = [];
        foreach ($root->xpath('//m:sheetData/m:row') ?: [] as $rowEl) {
            $rn = (int)$rowEl['r'];
            $cols = [];
            foreach ($rowEl->c as $cEl) {
                $ref = (string)$cEl['r'];
                if (!preg_match('/^([A-Z]+)\d+$/', $ref, $m)) {
                    continue;
                }
                $cIdx = $this->colToIndex($m[1]);
                // ไม่จำเป็นต้องอ่านคอลัมน์ Gantt เกิน 12 เพราะใช้ข้อมูล metadata หลัก A..L
                if ($sheetName === 'Project' && $cIdx > 12) {
                    continue;
                }
                $t = (string)$cEl['t'];
                $s = (int)$cEl['s'];
                $val = '';
                if ($t === 's' && isset($cEl->v)) {
                    $si = (int)$cEl->v;
                    $val = $this->sharedStrings[$si] ?? '';
                } elseif ($t === 'inlineStr' && isset($cEl->is)) {
                    $cEl->is->registerXPathNamespace('m', self::MAIN_NS);
                    $parts = [];
                    foreach ($cEl->is->xpath('.//m:t') ?: [] as $tel) {
                        $parts[] = (string)$tel;
                    }
                    $val = implode('', $parts);
                } elseif ($t === 'b' && isset($cEl->v)) {
                    $val = ((string)$cEl->v === '1') ? 'TRUE' : 'FALSE';
                } elseif (isset($cEl->v)) {
                    $raw = (string)$cEl->v;
                    if (isset($this->dateStyles[$s]) && is_numeric($raw) && (float)$raw >= 35000 && (float)$raw <= 60000) {
                        $val = gmdate('Y-m-d', ((int)round((float)$raw) - 25569) * 86400);
                    } else {
                        $val = $raw;
                    }
                }
                if (trim($val) !== '') {
                    $cols[$cIdx] = trim($val);
                }
            }
            if (!empty($cols)) {
                $rows[$rn] = $cols;
            }
        }
        return $rows;
    }

    private function colToIndex(string $col): int
    {
        $idx = 0;
        $len = strlen($col);
        for ($i = 0; $i < $len; $i++) {
            $idx = $idx * 26 + (ord($col[$i]) - ord('A') + 1);
        }
        return $idx;
    }
}
