<?php
declare(strict_types=1);

/**
 * DRD Schedule Plan & Operations Helpers (`app/Services/Drd/schedule_ops.php`)
 * รวม business logic สำหรับโมดูลที่ย้ายมาจาก Excel "SCHEDULE PLAN-DUCK RIDERS PROJECT":
 * - Auto-running code generator (PYYMMNNN, MYYMMNNN, TYYMMNNN, DO, SR, Machine Serial) รีเซ็ตทุกเดือน
 * - คำนวณสถานะเวลาส่งมอบ (IN_ADVANCE / ON_TIME / DELAYED / DUE_SOON / TBD)
 * - การจัดมาตรฐานชื่อลูกค้า (Customer alias normalization & merge)
 * - Rollup มูลค่างานแยกหมวด P / M / T / Customer / Foreman (แก้ปัญหาสูตร Excel ตกหล่น)
 * - Pure PHP Code 128B SVG Barcode Generator (ISO/IEC 15417 — ยิงสแกนได้จริง ไม่พึ่ง CDN/package)
 * - CRUD helpers สำหรับ วันหยุด, Serial No., ซับฯ/ร้านเงินสด, DO, Service Report, ฉลากที่อยู่
 *
 * PHP 7.4 compatible.
 */

if (!function_exists('ensureSchedulePlanSchema')) {
function ensureSchedulePlanSchema(PDO $pdo): void
{
    static $checked = [];
    $key = function_exists('spl_object_id') ? spl_object_id($pdo) : 1;
    if (isset($checked[$key])) {
        return;
    }
    $checked[$key] = true;

    $isMysql = isMysqlDriver($pdo);
    $projectCols = [
        'jobCode'            => 'VARCHAR(32) NULL',
        'jobCategory'        => "VARCHAR(20) NOT NULL DEFAULT 'PROJECT'",
        'poNumber'           => "VARCHAR(100) NOT NULL DEFAULT ''",
        'poDate'             => 'DATE NULL',
        'actualDeliveryDate' => 'DATE NULL',
        'foremanUserId'      => "VARCHAR(36) NOT NULL DEFAULT ''",
        'foremanName'        => "VARCHAR(120) NOT NULL DEFAULT ''",
        'excelStatusNote'    => "VARCHAR(60) NOT NULL DEFAULT ''",
    ];
    $customerCols = [
        'shortCode'     => "VARCHAR(40) NOT NULL DEFAULT ''",
        'aliasesJson'   => 'TEXT NULL',
        'taxId'         => "VARCHAR(32) NOT NULL DEFAULT ''",
        'address'       => 'TEXT NULL',
        'placeDelivery' => "VARCHAR(255) NOT NULL DEFAULT ''",
        'fax'           => "VARCHAR(50) NOT NULL DEFAULT ''",
        'labelTemplate' => "VARCHAR(40) NOT NULL DEFAULT 'STANDARD'",
    ];

    try {
        if ($isMysql) {
            $existingP = $pdo->query('SHOW COLUMNS FROM drd_projects')->fetchAll(PDO::FETCH_COLUMN);
            foreach ($projectCols as $col => $def) {
                if (!in_array($col, $existingP, true)) {
                    $pdo->exec("ALTER TABLE drd_projects ADD COLUMN {$col} {$def}");
                }
            }
            $existingC = $pdo->query('SHOW COLUMNS FROM drd_customers')->fetchAll(PDO::FETCH_COLUMN);
            foreach ($customerCols as $col => $def) {
                if (!in_array($col, $existingC, true)) {
                    $pdo->exec("ALTER TABLE drd_customers ADD COLUMN {$col} {$def}");
                }
            }
        } else {
            $pRows = $pdo->query('PRAGMA table_info(drd_projects)')->fetchAll();
            $existingP = array_map(function ($r) { return $r['name'] ?? ''; }, $pRows);
            if (!empty($existingP)) {
                foreach ($projectCols as $col => $def) {
                    if (!in_array($col, $existingP, true)) {
                        $pdo->exec("ALTER TABLE drd_projects ADD COLUMN {$col} {$def}");
                    }
                }
            }
            $cRows = $pdo->query('PRAGMA table_info(drd_customers)')->fetchAll();
            $existingC = array_map(function ($r) { return $r['name'] ?? ''; }, $cRows);
            if (!empty($existingC)) {
                foreach ($customerCols as $col => $def) {
                    if (!in_array($col, $existingC, true)) {
                        $pdo->exec("ALTER TABLE drd_customers ADD COLUMN {$col} {$def}");
                    }
                }
            }
        }

        $engineSuffix = $isMysql ? ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci' : '';
        $tables = [
            "CREATE TABLE IF NOT EXISTS drd_code_sequences (
                id VARCHAR(36) PRIMARY KEY,
                seqKey VARCHAR(40) NOT NULL UNIQUE,
                lastNumber INT NOT NULL DEFAULT 0,
                updatedAt DATETIME NULL
            ){$engineSuffix}",
            "CREATE TABLE IF NOT EXISTS drd_company_holidays (
                id VARCHAR(36) PRIMARY KEY,
                holidayDate DATE NOT NULL UNIQUE,
                title VARCHAR(191) NOT NULL,
                isActive TINYINT(1) NOT NULL DEFAULT 1,
                createdAt DATETIME NULL
            ){$engineSuffix}",
            "CREATE TABLE IF NOT EXISTS drd_machine_serials (
                id VARCHAR(36) PRIMARY KEY,
                serialNo VARCHAR(32) NOT NULL UNIQUE,
                machineName VARCHAR(255) NOT NULL DEFAULT '',
                machineCode VARCHAR(100) NOT NULL DEFAULT '',
                projectId VARCHAR(36) NULL,
                customerId VARCHAR(36) NULL,
                customerName VARCHAR(191) NOT NULL DEFAULT '',
                poNumber VARCHAR(100) NOT NULL DEFAULT '',
                poDate DATE NULL,
                deliveryLabel VARCHAR(60) NOT NULL DEFAULT '',
                status VARCHAR(32) NOT NULL DEFAULT 'RESERVED',
                note TEXT NULL,
                createdAt DATETIME NULL,
                updatedAt DATETIME NULL
            ){$engineSuffix}",
            "CREATE TABLE IF NOT EXISTS drd_suppliers (
                id VARCHAR(36) PRIMARY KEY,
                name VARCHAR(191) NOT NULL,
                specialty VARCHAR(255) NOT NULL DEFAULT '',
                creditStatus VARCHAR(24) NOT NULL DEFAULT 'CASH_NO_CREDIT',
                creditDays INT NOT NULL DEFAULT 0,
                contactName VARCHAR(191) NOT NULL DEFAULT '',
                phone VARCHAR(50) NOT NULL DEFAULT '',
                address TEXT NULL,
                taxId VARCHAR(32) NOT NULL DEFAULT '',
                note TEXT NULL,
                isActive TINYINT(1) NOT NULL DEFAULT 1,
                createdAt DATETIME NULL,
                updatedAt DATETIME NULL
            ){$engineSuffix}",
            "CREATE TABLE IF NOT EXISTS drd_delivery_orders (
                id VARCHAR(36) PRIMARY KEY,
                doNumber VARCHAR(32) NOT NULL UNIQUE,
                issueDate DATE NULL,
                projectId VARCHAR(36) NULL,
                customerId VARCHAR(36) NULL,
                customerName VARCHAR(255) NOT NULL DEFAULT '',
                customerAddress TEXT NULL,
                customerTel VARCHAR(60) NOT NULL DEFAULT '',
                customerFax VARCHAR(60) NOT NULL DEFAULT '',
                placeDelivery VARCHAR(255) NOT NULL DEFAULT '',
                refPo VARCHAR(100) NOT NULL DEFAULT '',
                copyMode VARCHAR(20) NOT NULL DEFAULT 'ORIGINAL',
                status VARCHAR(24) NOT NULL DEFAULT 'DRAFT',
                note TEXT NULL,
                createdByEmail VARCHAR(191) NOT NULL DEFAULT '',
                createdAt DATETIME NULL,
                updatedAt DATETIME NULL
            ){$engineSuffix}",
            "CREATE TABLE IF NOT EXISTS drd_delivery_order_items (
                id VARCHAR(36) PRIMARY KEY,
                deliveryOrderId VARCHAR(36) NOT NULL,
                itemOrder INT NOT NULL DEFAULT 1,
                description TEXT NOT NULL,
                qty DECIMAL(12,2) NOT NULL DEFAULT 1,
                unit VARCHAR(40) NOT NULL DEFAULT 'PCS',
                remark VARCHAR(255) NOT NULL DEFAULT ''
            ){$engineSuffix}",
            "CREATE TABLE IF NOT EXISTS drd_service_reports (
                id VARCHAR(36) PRIMARY KEY,
                reportNo VARCHAR(32) NOT NULL UNIQUE,
                projectId VARCHAR(36) NULL,
                machineSerialId VARCHAR(36) NULL,
                customerName VARCHAR(255) NOT NULL DEFAULT '',
                requestedBy VARCHAR(191) NOT NULL DEFAULT '',
                address TEXT NULL,
                telephone VARCHAR(60) NOT NULL DEFAULT '',
                machineType VARCHAR(191) NOT NULL DEFAULT '',
                machineNo VARCHAR(100) NOT NULL DEFAULT '',
                machineDetail TEXT NULL,
                purposesJson TEXT NULL,
                partFeeType VARCHAR(20) NOT NULL DEFAULT 'NONE',
                serviceFeeType VARCHAR(20) NOT NULL DEFAULT 'NONE',
                partsUsedJson TEXT NULL,
                serviceEngineerName VARCHAR(191) NOT NULL DEFAULT '',
                acceptedByName VARCHAR(191) NOT NULL DEFAULT '',
                status VARCHAR(24) NOT NULL DEFAULT 'DRAFT',
                createdByEmail VARCHAR(191) NOT NULL DEFAULT '',
                createdAt DATETIME NULL,
                updatedAt DATETIME NULL
            ){$engineSuffix}",
            "CREATE TABLE IF NOT EXISTS drd_service_report_logs (
                id VARCHAR(36) PRIMARY KEY,
                serviceReportId VARCHAR(36) NOT NULL,
                workDate DATE NULL,
                startTime VARCHAR(10) NOT NULL DEFAULT '',
                finishTime VARCHAR(10) NOT NULL DEFAULT '',
                workingTimeLabel VARCHAR(60) NOT NULL DEFAULT '',
                description TEXT NULL,
                isComplete TINYINT(1) NOT NULL DEFAULT 0,
                sortOrder INT NOT NULL DEFAULT 1
            ){$engineSuffix}",
            "CREATE TABLE IF NOT EXISTS drd_address_labels (
                id VARCHAR(36) PRIMARY KEY,
                labelType VARCHAR(24) NOT NULL DEFAULT 'RECIPIENT',
                title VARCHAR(191) NOT NULL DEFAULT '',
                name VARCHAR(255) NOT NULL,
                phone VARCHAR(60) NOT NULL DEFAULT '',
                addressLines TEXT NULL,
                taxId VARCHAR(32) NOT NULL DEFAULT '',
                isDefault TINYINT(1) NOT NULL DEFAULT 0,
                createdAt DATETIME NULL,
                updatedAt DATETIME NULL
            ){$engineSuffix}",
        ];
        foreach ($tables as $ddl) {
            $pdo->exec($ddl);
        }
    } catch (Throwable $e) {
        // Non-fatal; migrations create schema in production.
    }
}

/**
 * สิทธิ์ในการเห็นมูลค่างาน (Project Value / budget)
 * ตามการยืนยันของผู้ใช้: ADMIN, PROGRAMMER, PROJECT_MANAGER, TEAM_LEADER (Foreman) และ STORE เห็นได้หมด (ซ่อนเฉพาะ STAFF)
 */
function canViewProjectBudget(string $role): bool
{
    return in_array(strtoupper(trim($role)), [
        'ADMIN',
        'PROGRAMMER',
        'PROJECT_MANAGER',
        'TEAM_LEADER',
        'STORE',
    ], true);
}

/**
 * กำหนด prefix ของรหัสงานตามหมวดหมู่ (PROJECT=P, MACHINE_PART=M, TRADING=T)
 */
function jobCategoryPrefix(string $category): string
{
    $cat = strtoupper(trim($category));
    if ($cat === 'MACHINE_PART' || $cat === 'M') {
        return 'M';
    }
    if ($cat === 'TRADING' || $cat === 'T') {
        return 'T';
    }
    return 'P';
}

function normalizeJobCategory(string $category): string
{
    $cat = strtoupper(trim($category));
    if ($cat === 'MACHINE_PART' || $cat === 'M') {
        return 'MACHINE_PART';
    }
    if ($cat === 'TRADING' || $cat === 'T') {
        return 'TRADING';
    }
    return 'PROJECT';
}

/**
 * ดัน high-water mark ของ sequence เพื่อไม่ให้เลขใหม่ชนกับรหัสที่นำเข้าจาก Excel
 */
function syncDrdSequenceHighWaterMark(PDO $pdo, string $seqKey, int $number): void
{
    if ($number <= 0) {
        return;
    }
    $lock = forUpdateClause($pdo);
    $stmt = $pdo->prepare('SELECT lastNumber FROM drd_code_sequences WHERE seqKey = ?' . $lock);
    $stmt->execute([$seqKey]);
    $row = $stmt->fetch();
    if ($row) {
        if ($number > (int)$row['lastNumber']) {
            $pdo->prepare('UPDATE drd_code_sequences SET lastNumber = ?, updatedAt = ? WHERE seqKey = ?')
                ->execute([$number, nowTimestamp(), $seqKey]);
        }
    } else {
        $pdo->prepare('INSERT INTO drd_code_sequences (id, seqKey, lastNumber, updatedAt) VALUES (?, ?, ?, ?)')
            ->execute([uuid4(), $seqKey, $number, nowTimestamp()]);
    }
}

/**
 * คำนวณเลขถัดไปโดยอ่านทั้ง drd_code_sequences และค่าสูงสุดที่มีอยู่จริงในตารางปลายทาง (สำหรับ preview หรือ atomic increment)
 */
function drdNextSequenceNumber(PDO $pdo, string $kind, ?string $refDate = null, bool $reserve = false): array
{
    $ts = $refDate && strtotime($refDate) !== false ? strtotime($refDate) : time();
    $yymm = date('ym', $ts);
    $yyyymm = date('Ym', $ts);
    $kindU = strtoupper(trim($kind));

    if (in_array($kindU, ['PROJECT', 'P', 'MACHINE_PART', 'M', 'TRADING', 'T'], true)) {
        $prefix = jobCategoryPrefix($kindU);
        $seqKey = 'JOB_' . $prefix . '_' . $yymm;
        $pattern = $prefix . $yymm . '%';
        $maxExisting = 0;
        try {
            $st = $pdo->prepare('SELECT jobCode FROM drd_projects WHERE jobCode LIKE ?');
            $st->execute([$pattern]);
            foreach ($st->fetchAll(PDO::FETCH_COLUMN) as $code) {
                if (preg_match('/^' . preg_quote($prefix . $yymm, '/') . '(\d{3,})$/', (string)$code, $m)) {
                    $maxExisting = max($maxExisting, (int)$m[1]);
                }
            }
        } catch (Throwable $e) {
            // Safe fallback
        }
        $formatter = function (int $n) use ($prefix, $yymm): string {
            return $prefix . $yymm . str_pad((string)$n, 3, '0', STR_PAD_LEFT);
        };
    } elseif ($kindU === 'DO' || $kindU === 'DELIVERY_ORDER') {
        $seqKey = 'DO_' . $yyyymm;
        $pattern = $yyyymm . '-%';
        $maxExisting = 0;
        try {
            $st = $pdo->prepare('SELECT doNumber FROM drd_delivery_orders WHERE doNumber LIKE ?');
            $st->execute([$pattern]);
            foreach ($st->fetchAll(PDO::FETCH_COLUMN) as $code) {
                if (preg_match('/^' . preg_quote($yyyymm . '-', '/') . '(\d{3,})$/', (string)$code, $m)) {
                    $maxExisting = max($maxExisting, (int)$m[1]);
                }
            }
        } catch (Throwable $e) {
            // Safe fallback
        }
        $formatter = function (int $n) use ($yyyymm): string {
            return $yyyymm . '-' . str_pad((string)$n, 3, '0', STR_PAD_LEFT);
        };
    } elseif ($kindU === 'SR' || $kindU === 'SERVICE_REPORT') {
        $seqKey = 'SR_' . $yyyymm;
        $pattern = 'SR-' . $yyyymm . '-%';
        $maxExisting = 0;
        try {
            $st = $pdo->prepare('SELECT reportNo FROM drd_service_reports WHERE reportNo LIKE ?');
            $st->execute([$pattern]);
            foreach ($st->fetchAll(PDO::FETCH_COLUMN) as $code) {
                if (preg_match('/^SR-' . preg_quote($yyyymm . '-', '/') . '(\d{3,})$/', (string)$code, $m)) {
                    $maxExisting = max($maxExisting, (int)$m[1]);
                }
            }
        } catch (Throwable $e) {
            // Safe fallback
        }
        $formatter = function (int $n) use ($yyyymm): string {
            return 'SR-' . $yyyymm . '-' . str_pad((string)$n, 3, '0', STR_PAD_LEFT);
        };
    } elseif ($kindU === 'SERIAL' || $kindU === 'MACHINE_SERIAL') {
        // รูปแบบ Serial Number MC. ใน Excel: NNNYYMM เช่น 0212607 (NNN นับต่อเนื่องตลอด, YYMM = ปีเดือนที่ออก)
        $seqKey = 'MC_SERIAL_GLOBAL';
        $maxExisting = 0;
        try {
            foreach ($pdo->query('SELECT serialNo FROM drd_machine_serials')->fetchAll(PDO::FETCH_COLUMN) as $sn) {
                if (preg_match('/^(\d{3})\d{4}$/', trim((string)$sn), $m)) {
                    $maxExisting = max($maxExisting, (int)$m[1]);
                }
            }
        } catch (Throwable $e) {
            // Safe fallback
        }
        $formatter = function (int $n) use ($yymm): string {
            return str_pad((string)$n, 3, '0', STR_PAD_LEFT) . $yymm;
        };
    } else {
        throw new RuntimeException('ไม่รู้จักประเภทเลขรหัส: ' . $kind);
    }

    $lock = $reserve ? forUpdateClause($pdo) : '';
    $row = null;
    try {
        $stmt = $pdo->prepare('SELECT lastNumber FROM drd_code_sequences WHERE seqKey = ?' . $lock);
        $stmt->execute([$seqKey]);
        $row = $stmt->fetch();
    } catch (Throwable $e) {
        $row = null;
    }
    $current = max($maxExisting, $row ? (int)$row['lastNumber'] : 0);
    $next = $current + 1;

    if ($reserve) {
        if ($row) {
            $pdo->prepare('UPDATE drd_code_sequences SET lastNumber = ?, updatedAt = ? WHERE seqKey = ?')
                ->execute([$next, nowTimestamp(), $seqKey]);
        } else {
            $pdo->prepare('INSERT INTO drd_code_sequences (id, seqKey, lastNumber, updatedAt) VALUES (?, ?, ?, ?)')
                ->execute([uuid4(), $seqKey, $next, nowTimestamp()]);
        }
    }

    return [
        'seqKey'     => $seqKey,
        'nextNumber' => $next,
        'code'       => $formatter($next),
    ];
}

function generateDrdSequenceCode(PDO $pdo, string $kind, ?string $refDate = null): string
{
    $info = drdNextSequenceNumber($pdo, $kind, $refDate, true);
    return $info['code'];
}

/**
 * คำนวณสถานะเวลาส่งมอบแทนสีพื้นเซลล์ใน Excel:
 * IN_ADVANCE (ฟ้า/เขียวมิ้นต์), ON_TIME (เขียว), DUE_SOON (ส้ม), DELAYED (แดง), TBD (เทา)
 */
function computeScheduleTimingStatus(array $project, ?string $today = null): string
{
    $todayStr = $today ?: date('Y-m-d');
    $status = strtoupper(trim((string)($project['status'] ?? '')));
    if ($status === 'CANCELLED') {
        return 'CANCELLED';
    }
    $due = cleanDate($project['dueDate'] ?? '');
    $actual = cleanDate($project['actualDeliveryDate'] ?? '') ?: (($status === 'DELIVERED') ? cleanDate($project['deliveryDate'] ?? '') : null);

    if ($actual && $due) {
        if ($actual < $due) {
            return 'IN_ADVANCE';
        }
        if ($actual === $due) {
            return 'ON_TIME';
        }
        return 'DELAYED';
    }
    if (in_array($status, ['COMPLETED', 'DELIVERED'], true)) {
        return 'ON_TIME';
    }
    if (!$due) {
        return 'TBD';
    }
    if ($due < $todayStr) {
        return 'DELAYED';
    }
    $diffDays = (int)floor((strtotime($due) - strtotime($todayStr)) / 86400);
    if ($diffDays <= 7) {
        return 'DUE_SOON';
    }
    return 'ON_TIME';
}

/**
 * จัดมาตรฐานชื่อลูกค้าที่สะกดต่างกันใน Excel ให้รวมเป็นรายเดียว
 */
function normalizeCustomerMeta(string $rawName): array
{
    $clean = preg_replace('/\s+/', ' ', trim($rawName));
    $key = strtoupper(str_replace(' ', '', $clean));

    $map = [
        'SANKO/THACOM'         => ['SANKO/THACOM', 'SANKO', 'SANKO'],
        'SANKO/MACO'           => ['SANKO/MACO', 'SANKO', 'SANKO'],
        'SANKO/MCCT'           => ['SANKO/MCCT', 'SANKO', 'SANKO'],
        'DOCKWIELER'           => ['DOCKWEILER', 'DOCKWEILER', 'DOCKWEILER'],
        'DOCKWEILER'           => ['DOCKWEILER', 'DOCKWEILER', 'DOCKWEILER'],
        'DOCKWEILERASIACOMPANYLIMITED' => ['DOCKWEILER', 'DOCKWEILER', 'DOCKWEILER'],
        'N2M'                  => ['N2M INNOVATION', 'N2M', 'N2M'],
        'N2MINNOVATION'        => ['N2M INNOVATION', 'N2M', 'N2M'],
        'N2MINNOVATIONCO.,LTD.' => ['N2M INNOVATION', 'N2M', 'N2M'],
        'MITSUBISHI'           => ['MITSUBISHI FA', 'MITSUBISHI', 'SCI'],
        'MITSUBISHIFA'         => ['MITSUBISHI FA', 'MITSUBISHI', 'SCI'],
        'SIAMCOM'              => ['SIAMCOM', 'SCI', 'SCI'],
        'ME-SCI'               => ['ME-SCI', 'SCI', 'SCI'],
        'RAISE'                => ['RAISE', 'RAISE', 'RAISE'],
        'RAISE/DAIKINCOMP'     => ['RAISE/DAIKIN COMP', 'RAISE', 'RAISE'],
        'SIGMA'                => ['SIGMA', 'SIGMA', 'SIGMA'],
        'THAIHASHI/THACOM'     => ['THAI HASHI/THACOM', 'THS', 'THS'],
        'THAISANG'             => ['THAI SENG', 'THAISENG', 'STANDARD'],
        'THAISENG'             => ['THAI SENG', 'THAISENG', 'STANDARD'],
    ];

    if (isset($map[$key])) {
        return [
            'name'          => $map[$key][0],
            'shortCode'     => $map[$key][1],
            'labelTemplate' => $map[$key][2],
            'alias'         => $clean,
            'wasNormalized' => ($clean !== $map[$key][0]),
        ];
    }

    return [
        'name'          => $clean,
        'shortCode'     => strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $clean), 0, 12)),
        'labelTemplate' => 'STANDARD',
        'alias'         => $clean,
        'wasNormalized' => false,
    ];
}

/**
 * คำนวณยอดสรุปมูลค่าและจำนวนงานจริงจากรายการโครงการ (ทดแทน SUM ที่ตกหล่นใน Excel)
 */
function getJobRollupSummary(array $projects, bool $canViewBudget = true): array
{
    $categories = ['ALL', 'PROJECT', 'MACHINE_PART', 'TRADING'];
    $byCategory = [];
    foreach ($categories as $cat) {
        $byCategory[$cat] = [
            'count'          => 0,
            'activeCount'    => 0,
            'completedCount' => 0,
            'delayedCount'   => 0,
            'totalValue'     => 0.0,
        ];
    }
    $byForeman = [];
    $byCustomer = [];
    $byTiming = [
        'IN_ADVANCE' => 0,
        'ON_TIME'    => 0,
        'DUE_SOON'   => 0,
        'DELAYED'    => 0,
        'TBD'        => 0,
    ];

    foreach ($projects as $p) {
        $cat = normalizeJobCategory((string)($p['jobCategory'] ?? 'PROJECT'));
        $status = strtoupper((string)($p['status'] ?? 'PLANNING'));
        $timing = (string)($p['timingStatus'] ?? computeScheduleTimingStatus($p));
        $val = (isset($p['budget']) && $p['budget'] !== '' && $p['budget'] !== null) ? (float)$p['budget'] : 0.0;
        $isDone = in_array($status, ['COMPLETED', 'DELIVERED'], true);
        $isDelayed = ($timing === 'DELAYED' && !$isDone && $status !== 'CANCELLED');

        foreach (['ALL', $cat] as $bucket) {
            $byCategory[$bucket]['count']++;
            if ($isDone) {
                $byCategory[$bucket]['completedCount']++;
            } elseif ($status !== 'CANCELLED') {
                $byCategory[$bucket]['activeCount']++;
            }
            if ($isDelayed) {
                $byCategory[$bucket]['delayedCount']++;
            }
            if ($canViewBudget) {
                $byCategory[$bucket]['totalValue'] += $val;
            }
        }

        if (isset($byTiming[$timing])) {
            $byTiming[$timing]++;
        }

        $fm = trim((string)($p['foremanName'] ?? '')) ?: 'ไม่ระบุ';
        if (!isset($byForeman[$fm])) {
            $byForeman[$fm] = ['name' => $fm, 'count' => 0, 'totalValue' => 0.0, 'delayed' => 0];
        }
        $byForeman[$fm]['count']++;
        if ($canViewBudget) {
            $byForeman[$fm]['totalValue'] += $val;
        }
        if ($isDelayed) {
            $byForeman[$fm]['delayed']++;
        }

        $cn = trim((string)($p['customerName'] ?? '')) ?: 'ไม่ระบุ';
        if (!isset($byCustomer[$cn])) {
            $byCustomer[$cn] = ['name' => $cn, 'count' => 0, 'totalValue' => 0.0];
        }
        $byCustomer[$cn]['count']++;
        if ($canViewBudget) {
            $byCustomer[$cn]['totalValue'] += $val;
        }
    }

    foreach ($byCategory as $k => $v) {
        $byCategory[$k]['totalValue'] = $canViewBudget ? round($v['totalValue'], 2) : null;
    }
    usort($byForeman, function ($a, $b) { return $b['count'] <=> $a['count']; });
    usort($byCustomer, function ($a, $b) use ($canViewBudget) {
        if ($canViewBudget) {
            return ($b['totalValue'] <=> $a['totalValue']) ?: ($b['count'] <=> $a['count']);
        }
        return $b['count'] <=> $a['count'];
    });

    return [
        'canViewBudget' => $canViewBudget,
        'byCategory'    => $byCategory,
        'byTiming'      => $byTiming,
        'byForeman'     => array_values($byForeman),
        'topCustomers'  => array_slice(array_values($byCustomer), 0, 12),
    ];
}

function getScheduleCustomers(PDO $pdo): array
{
    try {
        $rows = $pdo->query('SELECT * FROM drd_customers WHERE isActive = 1 ORDER BY name ASC')->fetchAll();
        return array_map(function (array $r): array {
            $aliases = [];
            if (!empty($r['aliasesJson'])) {
                $decoded = json_decode((string)$r['aliasesJson'], true);
                if (is_array($decoded)) {
                    $aliases = $decoded;
                }
            }
            $r['aliases'] = $aliases;
            $r['isActive'] = (bool)($r['isActive'] ?? true);
            $r['labelTemplate'] = (string)($r['labelTemplate'] ?? 'STANDARD');
            $r['shortCode'] = (string)($r['shortCode'] ?? '');
            return $r;
        }, $rows);
    } catch (Throwable $e) {
        return [];
    }
}

function getCompanyHolidays(PDO $pdo): array
{
    try {
        $rows = $pdo->query('SELECT * FROM drd_company_holidays WHERE isActive = 1 ORDER BY holidayDate ASC')->fetchAll();
        return array_map(function (array $r): array {
            $r['isActive'] = (bool)($r['isActive'] ?? true);
            return $r;
        }, $rows);
    } catch (Throwable $e) {
        return [];
    }
}

function getMachineSerials(PDO $pdo): array
{
    try {
        return $pdo->query('SELECT * FROM drd_machine_serials ORDER BY serialNo DESC')->fetchAll();
    } catch (Throwable $e) {
        return [];
    }
}

function getSuppliers(PDO $pdo): array
{
    try {
        $rows = $pdo->query('SELECT * FROM drd_suppliers ORDER BY isActive DESC, creditStatus ASC, name ASC')->fetchAll();
        return array_map(function (array $r): array {
            $r['isActive'] = (bool)($r['isActive'] ?? true);
            $r['creditDays'] = (int)($r['creditDays'] ?? 0);
            return $r;
        }, $rows);
    } catch (Throwable $e) {
        return [];
    }
}

function getDeliveryOrders(PDO $pdo): array
{
    try {
        $orders = $pdo->query('SELECT * FROM drd_delivery_orders ORDER BY createdAt DESC, doNumber DESC')->fetchAll();
        if (!$orders) {
            return [];
        }
        $itemsRows = $pdo->query('SELECT * FROM drd_delivery_order_items ORDER BY itemOrder ASC')->fetchAll();
        $itemsByOrder = [];
        foreach ($itemsRows as $it) {
            $it['qty'] = (float)$it['qty'];
            $it['itemOrder'] = (int)$it['itemOrder'];
            $itemsByOrder[$it['deliveryOrderId']][] = $it;
        }
        foreach ($orders as &$o) {
            $o['items'] = $itemsByOrder[$o['id']] ?? [];
        }
        unset($o);
        return $orders;
    } catch (Throwable $e) {
        return [];
    }
}

function getServiceReports(PDO $pdo): array
{
    try {
        $reports = $pdo->query('SELECT * FROM drd_service_reports ORDER BY createdAt DESC, reportNo DESC')->fetchAll();
        if (!$reports) {
            return [];
        }
        $logRows = $pdo->query('SELECT * FROM drd_service_report_logs ORDER BY sortOrder ASC, workDate ASC')->fetchAll();
        $logsByReport = [];
        foreach ($logRows as $lg) {
            $lg['isComplete'] = (bool)$lg['isComplete'];
            $lg['sortOrder'] = (int)$lg['sortOrder'];
            $logsByReport[$lg['serviceReportId']][] = $lg;
        }
        foreach ($reports as &$rp) {
            $rp['purposes'] = json_decode((string)($rp['purposesJson'] ?? '[]'), true) ?: [];
            $rp['partsUsed'] = json_decode((string)($rp['partsUsedJson'] ?? '[]'), true) ?: [];
            $rp['logs'] = $logsByReport[$rp['id']] ?? [];
        }
        unset($rp);
        return $reports;
    } catch (Throwable $e) {
        return [];
    }
}

function getAddressLabels(PDO $pdo): array
{
    try {
        $rows = $pdo->query('SELECT * FROM drd_address_labels ORDER BY labelType ASC, isDefault DESC, title ASC')->fetchAll();
        return array_map(function (array $r): array {
            $r['isDefault'] = (bool)($r['isDefault'] ?? false);
            return $r;
        }, $rows);
    } catch (Throwable $e) {
        return [];
    }
}

/**
 * Pure PHP Code 128B SVG Barcode Generator (ISO/IEC 15417)
 * สร้าง SVG บาร์โค้ดมาตรฐาน Code 128B ที่เครื่องยิงบาร์โค้ดอ่านได้จริง ไม่ต้องติดตั้งแพ็กเกจเพิ่ม
 */
function renderCode128Svg(string $text, int $height = 48, float $moduleWidth = 1.6, bool $showText = true): string
{
    $clean = trim($text);
    // Code 128B รองรับ Printable ASCII 32..126
    $clean = preg_replace('/[^\x20-\x7E]/', '', $clean);
    if ($clean === '') {
        return '';
    }

    // ตารางความกว้างแถบ (bar/space pairs รวม 11 modules ต่อ symbol, stop code = 13 modules)
    static $patterns = [
        '212222','222122','222221','121223','121322','131222','122213','122312','132212','221213',
        '221312','231212','112232','122132','122231','113222','123122','123221','223211','221132',
        '221231','213212','223112','312131','311222','321122','321221','312212','322112','322211',
        '212123','212321','232121','111323','131123','131321','112313','132113','132311','211313',
        '231113','231311','112133','112331','132131','113123','113321','133121','313121','211331',
        '231131','213113','213311','213131','311123','311321','331121','312113','312311','332111',
        '314111','221411','431111','111224','111422','121124','121421','141122','141221','112214',
        '112412','122114','122411','142112','142211','241211','221114','413111','241112','134111',
        '111242','121142','121241','114212','124112','124211','411212','421112','421211','212141',
        '214121','412121','111143','111341','131141','114113','114311','411113','411311','113141',
        '114131','311141','411131','211412','211214','211232','2331112',
    ];

    $codes = [104]; // Start Code B
    $checksum = 104;
    $len = strlen($clean);
    for ($i = 0; $i < $len; $i++) {
        $val = ord($clean[$i]) - 32;
        $codes[] = $val;
        $checksum += $val * ($i + 1);
    }
    $codes[] = $checksum % 103;
    $codes[] = 106; // Stop

    $quietModules = 10;
    $x = $quietModules;
    $rects = [];
    foreach ($codes as $codeVal) {
        $pat = $patterns[$codeVal];
        $patLen = strlen($pat);
        for ($j = 0; $j < $patLen; $j++) {
            $w = (int)$pat[$j];
            if ($j % 2 === 0) {
                $px = round($x * $moduleWidth, 2);
                $pw = round($w * $moduleWidth, 2);
                $rects[] = '<rect x="' . $px . '" y="2" width="' . $pw . '" height="' . $height . '" fill="#000"/>';
            }
            $x += $w;
        }
    }
    $totalWidth = round(($x + $quietModules) * $moduleWidth, 2);
    $textHeight = $showText ? 14 : 2;
    $svgHeight = $height + 2 + $textHeight;
    $safeText = htmlspecialchars($clean, ENT_QUOTES, 'UTF-8');

    $textEl = $showText
        ? '<text x="' . round($totalWidth / 2, 2) . '" y="' . ($height + 13) . '" text-anchor="middle" font-family="monospace, Arial" font-size="10.5" fill="#000">' . $safeText . '</text>'
        : '';

    return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . $totalWidth . ' ' . $svgHeight . '" class="drd-barcode-svg" role="img" aria-label="Code 128 barcode for ' . $safeText . '">'
        . '<rect width="' . $totalWidth . '" height="' . $svgHeight . '" fill="#fff"/>'
        . implode('', $rects)
        . $textEl
        . '</svg>';
}

/**
 * สร้างลิสต์แม่แบบสติกเกอร์บาร์โค้ดลูกค้า 7 ราย + STANDARD
 */
function drdBarcodeTemplates(): array
{
    return [
        'SANKO' => [
            'label'       => 'Sanko Shoji (Thailand)',
            'header'      => 'Sanko Shoji (Thailand) Co., Ltd.',
            'customer'    => 'THACOM',
            'refLabel'    => 'Ref No.',
            'defaultUnit' => 'Pcs',
        ],
        'THS' => [
            'label'       => 'Thai Hashinaty',
            'header'      => 'Thai Hashinaty Co., Ltd.',
            'customer'    => 'THACOM',
            'refLabel'    => 'Ref No.',
            'defaultUnit' => 'EA.',
        ],
        'SCI' => [
            'label'       => 'Mitsubishi Electric Siam Compressor',
            'header'      => 'Duck Riders Development Co., Ltd.',
            'customer'    => 'Mitsubishi Electric Siam Compressor',
            'refLabel'    => 'PO',
            'defaultUnit' => 'EA.',
        ],
        'DOCKWEILER' => [
            'label'       => 'DOCKWEILER ASIA',
            'header'      => 'Duck Riders Development Co., Ltd.',
            'customer'    => 'DOCKWEILER ASIA COMPANY LIMITED',
            'refLabel'    => 'PO',
            'defaultUnit' => 'Pcs',
        ],
        'SIGMA' => [
            'label'       => 'Sigma Machinery',
            'header'      => 'Duck Riders Development Co., Ltd.',
            'customer'    => 'Sigma Machinery Co., Ltd',
            'refLabel'    => 'PO',
            'defaultUnit' => 'EA.',
        ],
        'N2M' => [
            'label'       => 'N2M Innovation',
            'header'      => 'Duck Riders Development Co., Ltd.',
            'customer'    => 'N2M INNOVATION CO., LTD.',
            'refLabel'    => 'PO',
            'defaultUnit' => 'EA.',
        ],
        'RAISE' => [
            'label'       => 'Raise Engineering (Thailand)',
            'header'      => 'Duck Riders Development Co., Ltd.',
            'customer'    => 'Raise Engineering (Thailand)Co.,Ltd.',
            'refLabel'    => 'PO',
            'defaultUnit' => 'EA.',
        ],
        'STANDARD' => [
            'label'       => 'มาตรฐาน DRD (Standard)',
            'header'      => 'Duck Riders Development Co., Ltd.',
            'customer'    => '',
            'refLabel'    => 'PO',
            'defaultUnit' => 'Pcs',
        ],
    ];
}
}
