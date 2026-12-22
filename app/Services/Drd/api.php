<?php
declare(strict_types=1);

/**
 * DRD API Router & Business Logic (`app/Services/Drd/api.php`)
 * Endpoint หลักของระบบ DRD Project Management / ERP (projects, tasks, stock, BOM, spare part PO, KPI, notifications)
 * รองรับการเรียก 2 รูปแบบ:
 * - ผ่าน Laravel bridge (กำหนดค่าคงที่ `DRD_LARAVEL_BRIDGE` และส่ง `$GLOBALS['drd_action']`, `$GLOBALS['drd_raw_input']`)
 * - เรียกไฟล์ตรงแบบ standalone JSON API (`?action=...`)
 *
 * โครงสร้างภายในไฟล์:
 * - ส่วนที่ 1 (บรรทัดต้นๆ): ฟังก์ชันช่วยกรองข้อมูลตามสิทธิ์ (visibility), คำนวณ health/workload/KPI,
 *   ตรวจสอบ schema เสริม (`ensureErpSchema`), โหลดข้อมูลเว็บ (`product`, `solution`, `quatation`, `purchase_order`)
 * - ส่วนที่ 2 (`switch ($action)`): ตัวจัดการ API actions ทั้งหมด 30+ คำสั่ง
 *   เช่น getBootstrapData, createProject, updateProject, createTask, recordStockTransaction,
 *   getKpiReport, convertToProject, saveBomItem, reserveProjectBom, issueProjectBom, receiveSparePartOrder
 *
 * ข้อควรระวัง:
 * - ครอบฟังก์ชันด้วย `if (!function_exists('sanitizeUser'))` เพื่อป้องกัน redeclare เมื่อไฟล์ถูก include ซ้ำใน test/bridge
 * - ทุกข้อผิดพลาดที่เกิดขึ้นจะ rollback transaction อัตโนมัติ (ถ้าเปิดค้างอยู่) และคืน JSON `{ "error": "..." }` พร้อม status 400
 */

if (!defined('DRD_LARAVEL_BRIDGE') && !headers_sent()) {
    header('Content-Type: application/json; charset=utf-8');
}
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/bom_procurement.php';
require_once __DIR__ . '/schedule_ops.php';

if (!function_exists('sanitizeUser')) {
/**
 * กรองเฉพาะฟิลด์ข้อมูลผู้ใช้ที่ปลอดภัยสำหรับส่งให้ frontend (ไม่ส่งข้อมูลลับ)
 */
function sanitizeUser(array $user): array
{
    return [
        'id'             => $user['id'],
        'username'       => $user['username'] ?? '',
        'email'          => $user['email'] ?? '',
        'fullName'       => $user['fullName'] ?? '',
        'position'       => $user['position'] ?? '',
        'role'           => $user['role'] ?? 'STAFF',
        'departmentName' => $user['departmentName'] ?? '',
        'isActive'       => (bool)$user['isActive'],
    ];
}

/**
 * ประเมินสุขภาพโครงการ (`GREEN` / `AMBER` / `RED`) จากสถานะงานที่ติดปัญหา วันกำหนดส่ง และการรอวัสดุ/อนุมัติ
 */
function projectHealth(array $project, array $tasks): string
{
    if (in_array($project['status'] ?? '', ['COMPLETED', 'DELIVERED'], true)) {
        return 'GREEN';
    }
    foreach ($tasks as $task) {
        if (($task['status'] ?? '') === 'BLOCKED' || (bool)($task['isBlocked'] ?? false)) {
            return 'RED';
        }
    }
    $remainingDays = 999;
    if (!empty($project['dueDate'])) {
        $today = new DateTimeImmutable('today');
        $due = new DateTimeImmutable(substr((string)$project['dueDate'], 0, 10));
        $remainingDays = (int)$today->diff($due)->format('%r%a');
    }
    if ($remainingDays < 0) {
        return 'RED';
    }
    foreach ($tasks as $task) {
        if (in_array($task['status'] ?? '', ['WAITING_MATERIAL', 'WAITING_APPROVAL'], true)) {
            return 'AMBER';
        }
    }
    if ($remainingDays <= 7) {
        return 'AMBER';
    }
    return 'GREEN';
}

/**
 * ปรับชนิดข้อมูลแถวโครงการ คำนวณ progress เฉลี่ยจากงานย่อย และกำหนด flag `canManage` ตาม role
 */
function normalizeProjectRow(array $row, array $tasks, string $userRole): array
{
    $row['isArchived'] = (bool)$row['isArchived'];
    $row['quantity'] = (float)$row['quantity'];
    $row['estimatedHours'] = (float)$row['estimatedHours'];
    $row['progress'] = $tasks
        ? (int)round(array_sum(array_map(function ($t) { return (int)$t['progress']; }, $tasks)) / count($tasks))
        : (int)$row['progress'];
    $row['health'] = projectHealth($row, $tasks);
    $row['startDate'] = $row['startDate'] ?? '';
    $row['dueDate'] = $row['dueDate'] ?? '';
    $row['deliveryDate'] = $row['deliveryDate'] ?? '';
    $row['budget'] = (!canViewProjectBudget($userRole) || $row['budget'] === null || $row['budget'] === '') ? '' : (float)$row['budget'];
    $row['jobCode'] = (string)($row['jobCode'] ?? '');
    $row['jobCategory'] = normalizeJobCategory((string)($row['jobCategory'] ?? 'PROJECT'));
    $row['poNumber'] = (string)($row['poNumber'] ?? '');
    $row['poDate'] = $row['poDate'] ?? '';
    $row['actualDeliveryDate'] = $row['actualDeliveryDate'] ?? '';
    $row['foremanUserId'] = (string)($row['foremanUserId'] ?? '');
    $row['foremanName'] = (string)($row['foremanName'] ?? '');
    $row['excelStatusNote'] = (string)($row['excelStatusNote'] ?? '');
    $row['timingStatus'] = computeScheduleTimingStatus($row);
    $row['assigneeUserId'] = (string)($row['assigneeUserId'] ?? ($row['projectManagerId'] ?? ''));
    $row['assigneeUserName'] = (string)($row['assigneeUserName'] ?? ($row['projectManagerName'] ?? ''));
    $row['assigneeUserEmail'] = (string)($row['assigneeUserEmail'] ?? ($row['projectManagerEmail'] ?? ''));
    $row['isHandedOver'] = (bool)($row['isHandedOver'] ?? false);
    $row['handoverToUserId'] = (string)($row['handoverToUserId'] ?? '');
    $row['handoverToName'] = (string)($row['handoverToName'] ?? '');
    $row['handoverToEmail'] = (string)($row['handoverToEmail'] ?? '');
    $row['handoverNote'] = (string)($row['handoverNote'] ?? '');
    $row['handedOverAt'] = $row['handedOverAt'] ?? '';
    $row['handoverKpiSplit'] = isset($row['handoverKpiSplit']) ? max(0, min(100, (int)$row['handoverKpiSplit'])) : 70;
    return $row;
}

function normalizeTaskRow(array $row, ?array $project): array
{
    $row['isBlocked'] = (bool)$row['isBlocked'];
    $row['progress'] = (int)$row['progress'];
    $row['estimatedHours'] = (float)$row['estimatedHours'];
    $row['actualHours'] = (float)$row['actualHours'];
    $row['targetQuantity'] = (float)$row['targetQuantity'];
    $row['completedQuantity'] = (float)$row['completedQuantity'];
    $row['startDate'] = $row['startDate'] ?? '';
    $row['dueDate'] = $row['dueDate'] ?? '';
    $row['projectName'] = $project ? $project['name'] : 'ไม่พบโครงการ';
    $row['projectHealth'] = $project ? $project['health'] : 'GREEN';
    return $row;
}

function getVisibleProjects(PDO $pdo, array $user): array
{
    $allProjects = $pdo->query('SELECT * FROM drd_projects WHERE isArchived = 0 ORDER BY createdAt DESC')->fetchAll();
    $allTasks = $pdo->query('SELECT * FROM drd_tasks')->fetchAll();

    $tasksByProject = [];
    foreach ($allTasks as $t) {
        $tasksByProject[$t['projectId']][] = $t;
    }

    $result = [];
    foreach ($allProjects as $p) {
        $pTasks = $tasksByProject[$p['id']] ?? [];
        $userEmail = strtolower((string)($user['email'] ?? ''));
        $isStakeholder = ($userEmail !== '' && (
            strtolower((string)($p['projectManagerEmail'] ?? '')) === $userEmail
            || strtolower((string)($p['assigneeUserEmail'] ?? '')) === $userEmail
            || ((bool)($p['isHandedOver'] ?? false) && strtolower((string)($p['handoverToEmail'] ?? '')) === $userEmail)
        ));
        if (!in_array($user['role'], ['ADMIN', 'PROGRAMMER', 'PROJECT_MANAGER', 'TEAM_LEADER'], true) && !$isStakeholder) {
            $hasAssigned = false;
            foreach ($pTasks as $t) {
                if (strtolower((string)($t['assigneeEmail'] ?? '')) === $userEmail) {
                    $hasAssigned = true;
                    break;
                }
            }
            if (!$hasAssigned) {
                continue;
            }
        }
        $result[] = normalizeProjectRow($p, $pTasks, $user['role']);
    }
    return $result;
}

function getVisibleTasks(PDO $pdo, array $user, array $visibleProjects): array
{
    $projectMap = [];
    foreach ($visibleProjects as $p) {
        $projectMap[$p['id']] = $p;
    }

    $allTasks = $pdo->query('SELECT * FROM drd_tasks')->fetchAll();
    $visible = [];
    foreach ($allTasks as $t) {
        if (!isset($projectMap[$t['projectId']])) {
            continue;
        }
        if (!in_array($user['role'], ['ADMIN', 'PROGRAMMER', 'PROJECT_MANAGER', 'TEAM_LEADER'], true) && ($t['assigneeEmail'] ?? '') !== ($user['email'] ?? '') && ($t['assigneeId'] ?? '') !== ($user['id'] ?? '')) {
            continue;
        }
        $visible[] = normalizeTaskRow($t, $projectMap[$t['projectId']]);
    }

    usort($visible, function (array $a, array $b): int {
        $aCompleted = in_array($a['status'], ['COMPLETED', 'CANCELLED'], true);
        $bCompleted = in_array($b['status'], ['COMPLETED', 'CANCELLED'], true);
        if ($aCompleted !== $bCompleted) {
            return $aCompleted ? 1 : -1;
        }
        return strcmp($a['dueDate'] ?: '9999-12-31', $b['dueDate'] ?: '9999-12-31');
    });
    return $visible;
}

function getWorkloadSummary(PDO $pdo, array $tasks): array
{
    $users = $pdo->query('SELECT * FROM drd_users')->fetchAll();
    $employees = [];
    foreach ($users as $u) {
        $employees[$u['id']] = $u;
    }

    $groups = [];
    foreach ($tasks as $task) {
        if (in_array($task['status'], ['COMPLETED', 'CANCELLED'], true)) {
            continue;
        }
        $key = $task['assigneeId'] ?: ('legacy:' . ($task['assigneeEmail'] ?: $task['assigneeName'] ?: 'unassigned'));
        $emp = $employees[$task['assigneeId']] ?? [];
        if (!isset($groups[$key])) {
            $groups[$key] = [
                'employeeId'        => $task['assigneeId'] ?: '',
                'fullName'          => $task['assigneeName'] ?: ($emp['fullName'] ?? ($task['assigneeEmail'] ?: 'ยังไม่ระบุผู้ปฏิบัติงาน')),
                'position'          => $emp['position'] ?? '-',
                'activeTasks'       => 0,
                'runningTasks'      => 0,
                'targetQuantity'    => 0.0,
                'completedQuantity' => 0.0,
                'tasks'             => [],
            ];
        }
        $groups[$key]['activeTasks'] += 1;
        if ($task['status'] === 'IN_PROGRESS') {
            $groups[$key]['runningTasks'] += 1;
        }
        $groups[$key]['targetQuantity'] += (float)$task['targetQuantity'];
        $groups[$key]['completedQuantity'] += (float)$task['completedQuantity'];
        if (count($groups[$key]['tasks']) < 3) {
            $groups[$key]['tasks'][] = [
                'id'                => $task['id'],
                'title'             => $task['title'],
                'projectName'       => $task['projectName'] ?? '',
                'status'            => $task['status'],
                'progress'          => (int)$task['progress'],
                'targetQuantity'    => (float)$task['targetQuantity'],
                'completedQuantity' => (float)$task['completedQuantity'],
                'unit'              => $task['unit'] ?: 'ชิ้น',
            ];
        }
    }

    $rows = array_values($groups);
    usort($rows, function ($a, $b) { return ($b['activeTasks'] <=> $a['activeTasks']) ?: strcmp($a['fullName'], $b['fullName']); });
    return $rows;
}

function getVisibleStockItems(PDO $pdo, array $user): array
{
    if (!in_array($user['role'], ['ADMIN', 'PROGRAMMER', 'PROJECT_MANAGER', 'STORE'], true)) {
        return [];
    }
    $rows = $pdo->query('SELECT * FROM drd_stock_items WHERE isActive = 1 ORDER BY name ASC')->fetchAll();
    return array_map(function (array $row): array {
        $row['isActive'] = (bool)$row['isActive'];
        $row['quantityOnHand'] = (float)$row['quantityOnHand'];
        $row['reservedQuantity'] = (float)($row['reservedQuantity'] ?? 0);
        $row['availableQuantity'] = max(0.0, $row['quantityOnHand'] - $row['reservedQuantity']);
        $row['minimumStock'] = (float)$row['minimumStock'];
        $row['reorderQty'] = (float)($row['reorderQty'] ?? 0);
        $row['defaultSupplier'] = (string)($row['defaultSupplier'] ?? '');
        $row['unitCost'] = (float)($row['unitCost'] ?? 0);
        $row['itemGroup'] = !empty($row['itemGroup']) ? (string)$row['itemGroup'] : 'SPARE_PART';
        $row['webProductId'] = isset($row['webProductId']) && $row['webProductId'] !== null ? (int)$row['webProductId'] : null;
        $row['webSolutionId'] = isset($row['webSolutionId']) && $row['webSolutionId'] !== null ? (int)$row['webSolutionId'] : null;
        return $row;
    }, $rows);
}

/**
 * ตรวจสอบและเพิ่มคอลัมน์เสริมของระบบ ERP (ผู้รับมอบหมาย, การส่งมอบงานต่อ/handover KPI split,
 * group/link กับสินค้าหน้าเว็บ) ทั้งบน MySQL และ SQLite แล้วเรียก `ensureBomAndProcurementSchema()`
 */
function ensureErpSchema(PDO $pdo): void
{
    static $checkedPdos = [];
    $pdoKey = function_exists('spl_object_id') ? spl_object_id($pdo) : 1;
    if (isset($checkedPdos[$pdoKey])) {
        return;
    }
    $checkedPdos[$pdoKey] = true;
    $projectExtraCols = [
        'assigneeUserId'    => "VARCHAR(36) NOT NULL DEFAULT ''",
        'assigneeUserName'  => "VARCHAR(191) NOT NULL DEFAULT ''",
        'assigneeUserEmail' => "VARCHAR(191) NOT NULL DEFAULT ''",
        'isHandedOver'      => 'TINYINT(1) NOT NULL DEFAULT 0',
        'handoverToUserId'  => "VARCHAR(36) NOT NULL DEFAULT ''",
        'handoverToName'    => "VARCHAR(191) NOT NULL DEFAULT ''",
        'handoverToEmail'   => "VARCHAR(191) NOT NULL DEFAULT ''",
        'handoverNote'      => 'TEXT NULL',
        'handedOverAt'      => 'DATETIME NULL',
        'handoverKpiSplit'  => 'INT NOT NULL DEFAULT 70',
    ];
    if (isMysqlDriver($pdo)) {
        try {
            $stockCols = $pdo->query('SHOW COLUMNS FROM drd_stock_items')->fetchAll(PDO::FETCH_COLUMN);
            if (!in_array('itemGroup', $stockCols, true)) {
                $pdo->exec("ALTER TABLE drd_stock_items ADD COLUMN itemGroup VARCHAR(32) NOT NULL DEFAULT 'SPARE_PART' AFTER itemCode");
            }
            if (!in_array('webProductId', $stockCols, true)) {
                $pdo->exec('ALTER TABLE drd_stock_items ADD COLUMN webProductId INT NULL AFTER itemGroup');
            }
            if (!in_array('webSolutionId', $stockCols, true)) {
                $pdo->exec('ALTER TABLE drd_stock_items ADD COLUMN webSolutionId INT NULL AFTER webProductId');
            }
            $projCols = $pdo->query('SHOW COLUMNS FROM drd_projects')->fetchAll(PDO::FETCH_COLUMN);
            if (!in_array('sourceType', $projCols, true)) {
                $pdo->exec('ALTER TABLE drd_projects ADD COLUMN sourceType VARCHAR(32) NULL AFTER source');
            }
            if (!in_array('sourceRefId', $projCols, true)) {
                $pdo->exec('ALTER TABLE drd_projects ADD COLUMN sourceRefId INT NULL AFTER sourceType');
            }
            foreach ($projectExtraCols as $col => $def) {
                if (!in_array($col, $projCols, true)) {
                    $pdo->exec("ALTER TABLE drd_projects ADD COLUMN {$col} {$def}");
                }
            }
        } catch (Throwable $e) {
            // Non-fatal if user lacks DDL privilege; migration handles it in production.
        }
    } else {
        try {
            $sqliteCols = $pdo->query('PRAGMA table_info(drd_projects)')->fetchAll();
            $existingCols = array_map(function ($r) { return $r['name'] ?? ''; }, $sqliteCols);
            if (!empty($existingCols)) {
                foreach ($projectExtraCols as $col => $def) {
                    if (!in_array($col, $existingCols, true)) {
                        $pdo->exec("ALTER TABLE drd_projects ADD COLUMN {$col} {$def}");
                    }
                }
            }
        } catch (Throwable $e) {
            // Non-fatal
        }
    }
    ensureBomAndProcurementSchema($pdo);
    ensureSchedulePlanSchema($pdo);
}

function resolveProjectOwnershipAndHandover(PDO $pdo, array $payload, array $fallbackOwner, ?array $existing = null): array
{
    $pmId = array_key_exists('projectManagerId', $payload) && trim((string)$payload['projectManagerId']) !== ''
        ? trim((string)$payload['projectManagerId'])
        : (string)($existing['projectManagerId'] ?? $fallbackOwner['id']);
    $pm = findEmployee($pdo, $pmId) ?: ($pmId === ($fallbackOwner['id'] ?? '') ? $fallbackOwner : null);
    if (!$pm) {
        throw new RuntimeException('ไม่พบผู้ดูแลโครงการที่เลือก');
    }

    if (array_key_exists('assigneeUserId', $payload)) {
        $reqAssigneeId = trim((string)$payload['assigneeUserId']);
        if ($reqAssigneeId === '') {
            $receiver = $pm;
        } else {
            $receiver = findEmployee($pdo, $reqAssigneeId);
            if (!$receiver) {
                throw new RuntimeException('ไม่พบผู้รับโครงการที่เลือก');
            }
        }
    } elseif ($existing && !empty($existing['assigneeUserId'])) {
        $receiver = findEmployee($pdo, (string)$existing['assigneeUserId']) ?: [
            'id'       => (string)$existing['assigneeUserId'],
            'fullName' => (string)($existing['assigneeUserName'] ?? $pm['fullName']),
            'email'    => (string)($existing['assigneeUserEmail'] ?? $pm['email']),
        ];
    } else {
        $receiver = $pm;
    }

    if (array_key_exists('isHandedOver', $payload)) {
        $rawHo = $payload['isHandedOver'];
        $isHandedOver = ($rawHo === true || $rawHo === 1 || $rawHo === '1' || $rawHo === 'true' || $rawHo === 'YES') ? 1 : 0;
    } else {
        $isHandedOver = (int)($existing['isHandedOver'] ?? 0);
    }

    $handoverToUserId = '';
    $handoverToName = '';
    $handoverToEmail = '';
    $handoverNote = '';
    $handedOverAt = null;
    $handoverKpiSplit = isset($existing['handoverKpiSplit']) ? max(0, min(100, (int)$existing['handoverKpiSplit'])) : 70;

    if (array_key_exists('handoverKpiSplit', $payload) && $payload['handoverKpiSplit'] !== '' && $payload['handoverKpiSplit'] !== null) {
        $handoverKpiSplit = max(0, min(100, (int)$payload['handoverKpiSplit']));
    }

    $handoverChanged = false;
    if ($isHandedOver === 1) {
        $reqSuccId = array_key_exists('handoverToUserId', $payload)
            ? trim((string)$payload['handoverToUserId'])
            : trim((string)($existing['handoverToUserId'] ?? ''));
        if ($reqSuccId === '') {
            throw new RuntimeException('กรุณาระบุผู้รับช่วงต่อโครงการ');
        }
        $successor = findEmployee($pdo, $reqSuccId);
        if (!$successor) {
            throw new RuntimeException('ไม่พบผู้รับช่วงต่อโครงการที่เลือก');
        }
        $handoverToUserId = (string)$successor['id'];
        $handoverToName = (string)$successor['fullName'];
        $handoverToEmail = (string)($successor['email'] ?? '');
        $handoverNote = array_key_exists('handoverNote', $payload)
            ? cleanText($payload['handoverNote'])
            : (string)($existing['handoverNote'] ?? '');
        $prevHanded = (int)($existing['isHandedOver'] ?? 0) === 1;
        $prevTarget = (string)($existing['handoverToUserId'] ?? '');
        $handoverChanged = !$prevHanded || $prevTarget !== $handoverToUserId;
        $handedOverAt = $handoverChanged
            ? nowTimestamp()
            : (!empty($existing['handedOverAt']) ? (string)$existing['handedOverAt'] : nowTimestamp());
    }

    return [
        'projectManagerId'    => (string)$pm['id'],
        'projectManagerName'  => (string)$pm['fullName'],
        'projectManagerEmail' => (string)($pm['email'] ?? ''),
        'assigneeUserId'      => (string)$receiver['id'],
        'assigneeUserName'    => (string)$receiver['fullName'],
        'assigneeUserEmail'   => (string)($receiver['email'] ?? ''),
        'isHandedOver'        => $isHandedOver,
        'handoverToUserId'    => $handoverToUserId,
        'handoverToName'      => $handoverToName,
        'handoverToEmail'     => $handoverToEmail,
        'handoverNote'        => $handoverNote,
        'handedOverAt'        => $handedOverAt,
        'handoverKpiSplit'    => $handoverKpiSplit,
        'handoverChanged'     => $handoverChanged,
    ];
}

function getWebCatalog(PDO $pdo): array
{
    $products = [];
    $solutions = [];
    try {
        $sql = "SELECT p.id, p.name, p.model_name, p.amount_units, p.original_price, p.sale_price, p.about, p.status,
                       COALESCE(pc.name, '') AS categoryName,
                       COALESCE(pt.name, '') AS typeName,
                       COALESCE(pb.name, '') AS brandName
                FROM product p
                LEFT JOIN product_category pc ON pc.id = p.product_category_id
                LEFT JOIN product_type pt ON pt.id = p.product_type_id
                LEFT JOIN product_brand pb ON pb.id = p.product_brand_id
                WHERE p.status = 1
                ORDER BY p.id DESC";
        $products = array_map(function (array $r): array {
            $r['id'] = (int)$r['id'];
            $r['amount_units'] = (int)$r['amount_units'];
            $r['sale_price'] = (float)$r['sale_price'];
            $r['original_price'] = (float)$r['original_price'];
            return $r;
        }, $pdo->query($sql)->fetchAll());
    } catch (Throwable $e) {
        $products = [];
    }

    try {
        $solutions = array_map(function (array $r): array {
            $r['id'] = (int)$r['id'];
            return $r;
        }, $pdo->query('SELECT id, name, price, about, status FROM solution WHERE status = 1 ORDER BY id DESC')->fetchAll());
    } catch (Throwable $e) {
        $solutions = [];
    }

    return ['products' => $products, 'solutions' => $solutions];
}

function getWebQuotations(PDO $pdo, array $projects): array
{
    $projectByRef = [];
    foreach ($projects as $p) {
        if (($p['sourceType'] ?? '') === 'QUOTATION' && !empty($p['sourceRefId'])) {
            $projectByRef[(int)$p['sourceRefId']] = $p;
        }
    }
    try {
        $sql = "SELECT q.*, COALESCE(s.name, '') AS solutionName
                FROM quatation q
                LEFT JOIN solution s ON s.id = q.solution_id
                ORDER BY q.created_at DESC
                LIMIT 60";
        $rows = $pdo->query($sql)->fetchAll();
        return array_map(function (array $r) use ($projectByRef): array {
            $id = (int)$r['id'];
            $r['id'] = $id;
            $r['quote_number'] = trim((string)($r['quote_number'] ?? '')) !== ''
                ? trim((string)$r['quote_number'])
                : ('QT-' . str_pad((string)$id, 5, '0', STR_PAD_LEFT));
            $r['admin_note'] = (string)($r['admin_note'] ?? '');
            $r['status'] = (int)$r['status'];
            $r['solution_id'] = (int)$r['solution_id'];
            $r['items'] = !empty($r['items_json']) ? (json_decode((string)$r['items_json'], true) ?: []) : [];
            $linked = $projectByRef[$id] ?? null;
            $r['linkedProjectId'] = $linked ? $linked['id'] : null;
            $r['linkedProjectName'] = $linked ? $linked['name'] : null;
            return $r;
        }, $rows);
    } catch (Throwable $e) {
        return [];
    }
}

function getWebPurchaseOrders(PDO $pdo, array $projects): array
{
    $projectByRef = [];
    foreach ($projects as $p) {
        if (($p['sourceType'] ?? '') === 'PURCHASE_ORDER' && !empty($p['sourceRefId'])) {
            $projectByRef[(int)$p['sourceRefId']] = $p;
        }
    }
    try {
        $orders = $pdo->query('SELECT * FROM purchase_order ORDER BY created_at DESC LIMIT 60')->fetchAll();
        if (!$orders) {
            return [];
        }
        $ids = array_map(function ($o) { return (int)$o['id']; }, $orders);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $itemSql = "SELECT rop.*, COALESCE(p.name, CONCAT('Product #', rop.product_id)) AS productName, COALESCE(p.model_name, '') AS modelName
                    FROM relate_order_product rop
                    LEFT JOIN product p ON p.id = rop.product_id
                    WHERE rop.purchase_order_id IN ($placeholders)";
        $iStmt = $pdo->prepare($itemSql);
        $iStmt->execute($ids);
        $itemsByOrder = [];
        foreach ($iStmt->fetchAll() as $item) {
            $itemsByOrder[(int)$item['purchase_order_id']][] = [
                'productId'   => (int)$item['product_id'],
                'productName' => $item['productName'],
                'modelName'   => $item['modelName'],
                'amount'      => (int)$item['amount'],
                'price'       => (float)$item['price'],
            ];
        }
        return array_map(function (array $o) use ($itemsByOrder, $projectByRef): array {
            $id = (int)$o['id'];
            $o['id'] = $id;
            $o['order_number'] = trim((string)($o['order_number'] ?? '')) !== ''
                ? trim((string)$o['order_number'])
                : ('PO-' . str_pad((string)$id, 5, '0', STR_PAD_LEFT));
            $o['tracking_number'] = (string)($o['tracking_number'] ?? '');
            $o['admin_note'] = (string)($o['admin_note'] ?? '');
            $o['status'] = (int)$o['status'];
            $o['sub_total'] = (float)$o['sub_total'];
            $o['vat'] = (float)$o['vat'];
            $o['total_cost'] = (float)$o['total_cost'];
            $o['items'] = $itemsByOrder[$id] ?? [];
            $linked = $projectByRef[$id] ?? null;
            $o['linkedProjectId'] = $linked ? $linked['id'] : null;
            $o['linkedProjectName'] = $linked ? $linked['name'] : null;
            return $o;
        }, $orders);
    } catch (Throwable $e) {
        return [];
    }
}

function getVisibleStockTransactions(PDO $pdo, array $user, ?string $stockItemId = null): array
{
    if (!in_array($user['role'], ['ADMIN', 'PROGRAMMER', 'PROJECT_MANAGER', 'STORE'], true)) {
        return [];
    }
    $sql = "SELECT st.*, COALESCE(si.itemCode, '-') AS itemCode, COALESCE(si.name, 'ไม่พบรายการชิ้นงาน/Product') AS itemName, COALESCE(si.unit, '') AS unit
            FROM drd_stock_transactions st
            LEFT JOIN drd_stock_items si ON si.id = st.stockItemId";
    $params = [];
    if ($stockItemId !== null && $stockItemId !== '') {
        $sql .= ' WHERE st.stockItemId = ?';
        $params[] = $stockItemId;
    }
    $sql .= ' ORDER BY st.createdAt DESC LIMIT 100';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return array_map(function (array $row): array {
        $row['quantity'] = (float)$row['quantity'];
        return $row;
    }, $stmt->fetchAll());
}

/**
 * รวบรวมข้อมูลสรุปหน้า Dashboard ตามสิทธิ์ของผู้ใช้ (โครงการ, งานเกินกำหนด/ติดปัญหา,
 * สต๊อกใกล้หมดแยกกลุ่ม, ใบเสนอราคา/ออเดอร์รอจัดการ และใบสั่งซื้ออะไหล่ที่ยังไม่ปิด)
 */
function getDashboardData(PDO $pdo, array $user, ?array $projects = null, ?array $tasks = null, ?array $stockItems = null, ?array $quotations = null, ?array $purchaseOrders = null): array
{
    $projects = $projects ?? getVisibleProjects($pdo, $user);
    $tasks = $tasks ?? getVisibleTasks($pdo, $user, $projects);
    $stockItems = $stockItems ?? getVisibleStockItems($pdo, $user);
    $quotations = $quotations ?? (in_array($user['role'], ['ADMIN', 'PROGRAMMER', 'PROJECT_MANAGER'], true) ? getWebQuotations($pdo, $projects) : []);
    $purchaseOrders = $purchaseOrders ?? (in_array($user['role'], ['ADMIN', 'PROGRAMMER', 'PROJECT_MANAGER', 'STORE'], true) ? getWebPurchaseOrders($pdo, $projects) : []);

    $today = date('Y-m-d');
    $notifications = [];
    if (isDrdAdminRole((string) ($user['role'] ?? ''))) {
        $nStmt = $pdo->prepare('SELECT * FROM drd_notifications WHERE recipientEmail = ? AND isRead = 0 ORDER BY createdAt DESC LIMIT 12');
        $nStmt->execute([$user['email']]);
        $notifications = array_map(function (array $n): array {
            $n['isRead'] = (bool)$n['isRead'];
            return $n;
        }, $nStmt->fetchAll());
    }

    $lowStock = !in_array($user['role'], ['ADMIN', 'PROGRAMMER', 'PROJECT_MANAGER', 'STORE'], true)
        ? []
        : array_values(array_filter($stockItems, function ($i) { return $i['isActive'] && $i['quantityOnHand'] <= $i['minimumStock']; }));
    $overdueTasks = array_values(array_filter($tasks, function ($t) use ($today) { return !in_array($t['status'], ['COMPLETED', 'CANCELLED'], true) && $t['dueDate'] !== '' && $t['dueDate'] < $today; }));
    $blockedTasks = array_values(array_filter($tasks, function ($t) { return $t['isBlocked'] || $t['status'] === 'BLOCKED'; }));
    $openTasks = array_values(array_filter($tasks, function ($t) { return !in_array($t['status'], ['COMPLETED', 'CANCELLED'], true); }));
    $runningTasks = array_values(array_filter($openTasks, function ($t) { return in_array($t['status'], ['IN_PROGRESS', 'UNDER_REVIEW', 'REWORK'], true); }));
    $activeProjects = array_values(array_filter($projects, function ($p) { return $p['status'] === 'ACTIVE'; }));
    $delayedProjects = array_values(array_filter($projects, function ($p) { return $p['health'] === 'RED'; }));

    $stockByGroup = [];
    foreach (DRD_CONFIG['STOCK_GROUPS'] as $grp) {
        $stockByGroup[$grp] = ['total' => 0, 'low' => 0, 'qty' => 0.0];
    }
    foreach ($stockItems as $item) {
        $grp = $item['itemGroup'] ?? 'SPARE_PART';
        if (!isset($stockByGroup[$grp])) {
            $stockByGroup[$grp] = ['total' => 0, 'low' => 0, 'qty' => 0.0];
        }
        $stockByGroup[$grp]['total']++;
        $stockByGroup[$grp]['qty'] += (float)$item['quantityOnHand'];
        if ($item['quantityOnHand'] <= $item['minimumStock']) {
            $stockByGroup[$grp]['low']++;
        }
    }

    $pendingQuotations = array_values(array_filter($quotations, function ($q) { return (int)$q['status'] === 0; }));
    $pendingOrders = array_values(array_filter($purchaseOrders, function ($o) { return in_array((int)$o['status'], [0, 1, 2], true); }));

    $projectAssignments = array_values(array_filter($projects, function ($p) { return !in_array($p['status'], ['COMPLETED', 'CANCELLED', 'DELIVERED'], true); }));
    $priorityOrder = ['CRITICAL' => 0, 'HIGH' => 1, 'MEDIUM' => 2, 'LOW' => 3];
    usort($projectAssignments, function (array $a, array $b) use ($priorityOrder): int {
        $ao = $priorityOrder[$a['priority']] ?? 9;
        $bo = $priorityOrder[$b['priority']] ?? 9;
        return ($ao <=> $bo) ?: strcmp($a['dueDate'] ?: '9999', $b['dueDate'] ?: '9999');
    });

    $openSparePartOrders = [];
    if (in_array($user['role'], ['ADMIN', 'PROGRAMMER', 'PROJECT_MANAGER', 'STORE'], true)) {
        $allSpo = getSparePartOrders($pdo, $user);
        $openSparePartOrders = array_values(array_filter($allSpo, function (array $o): bool {
            return !in_array($o['status'], ['RECEIVED', 'CANCELLED'], true);
        }));
    }

    return [
        'summary' => [
            'projectsTotal'       => count($projects),
            'projectsActive'      => count($activeProjects),
            'projectsDelayed'     => count($delayedProjects),
            'myTasksOpen'         => count($openTasks),
            'runningTasks'        => count($runningTasks),
            'overdueTasks'        => count($overdueTasks),
            'blockedTasks'        => count($blockedTasks),
            'lowStock'            => count($lowStock),
            'pendingQuotations'   => count($pendingQuotations),
            'pendingOrders'       => count($pendingOrders),
            'openSparePartOrders' => count($openSparePartOrders),
            'stockByGroup'        => $stockByGroup,
        ],
        'overdueTasks'          => array_slice($overdueTasks, 0, 6),
        'blockedTasks'          => array_slice($blockedTasks, 0, 6),
        'assignedTasks'         => array_slice($tasks, 0, 6),
        'activeTasks'           => array_slice($runningTasks ?: $openTasks, 0, 6),
        'openTasks'             => array_slice($openTasks, 0, 8),
        'workload'              => array_slice(getWorkloadSummary($pdo, $tasks), 0, 6),
        'projectAssignments'    => array_slice($projectAssignments, 0, 6),
        'notifications'         => $notifications,
        'lowStock'              => array_slice($lowStock, 0, 6),
        'projectHealth'         => array_slice($activeProjects, 0, 6),
        'recentQuotations'      => array_slice($pendingQuotations, 0, 5),
        'recentOrders'          => array_slice($pendingOrders, 0, 5),
        'recentSparePartOrders' => array_slice($openSparePartOrders, 0, 5),
    ];
}

/**
 * คำนวณค่า progress เฉลี่ยของโครงการใหม่จากงานทั้งหมดใน `drd_tasks` แล้วอัปเดตกลับลง `drd_projects`
 */
function refreshProjectProgress(PDO $pdo, string $projectId): void
{
    $tStmt = $pdo->prepare('SELECT * FROM drd_tasks WHERE projectId = ?');
    $tStmt->execute([$projectId]);
    $tasks = $tStmt->fetchAll();
    if (!$tasks) {
        return;
    }
    $progress = (int)round(array_sum(array_map(function ($t) { return (int)$t['progress']; }, $tasks)) / count($tasks));

    $pStmt = $pdo->prepare('SELECT * FROM drd_projects WHERE id = ?');
    $pStmt->execute([$projectId]);
    $project = $pStmt->fetch();
    if (!$project) {
        return;
    }
    $project['progress'] = $progress;
    $health = projectHealth($project, $tasks);

    $pdo->prepare('UPDATE drd_projects SET progress = ?, health = ? WHERE id = ?')
        ->execute([$progress, $health, $projectId]);
}

/**
 * คำนวณเปอร์เซ็นต์ KPI อย่างปลอดภัย (คืน 0 หากตัวหารเป็น 0 เพื่อกัน division by zero)
 */
function kpiPercentage(int $value, int $total): int
{
    return $total > 0 ? (int)round(($value / $total) * 100) : 0;
}
}

try {
    $pdo = getDb();
    ensureErpSchema($pdo);
    $action = $GLOBALS['drd_action'] ?? ($_GET['action'] ?? '');
    $raw = $GLOBALS['drd_raw_input'] ?? file_get_contents('php://input');
    $payload = $raw ? (json_decode($raw, true) ?? []) : [];

    // ตัวกระจายคำสั่งหลัก (API Action Router) รองรับทั้งคำสั่งอ่านข้อมูล CRUD และ action ด้าน BOM/จัดซื้อ/KPI
    switch ($action) {
        case 'getBootstrapData':
            $user = getCurrentUser($pdo);
            $projects = getVisibleProjects($pdo, $user);
            $tasks = getVisibleTasks($pdo, $user, $projects);
            $stockItems = getVisibleStockItems($pdo, $user);
            $stockTx = getVisibleStockTransactions($pdo, $user);
            $canSeeSales = in_array($user['role'], ['ADMIN', 'PROGRAMMER', 'PROJECT_MANAGER', 'STORE'], true);
            $catalog = $canSeeSales ? getWebCatalog($pdo) : ['products' => [], 'solutions' => []];
            $quotations = in_array($user['role'], ['ADMIN', 'PROGRAMMER', 'PROJECT_MANAGER'], true) ? getWebQuotations($pdo, $projects) : [];
            $purchaseOrders = $canSeeSales ? getWebPurchaseOrders($pdo, $projects) : [];

            if (isDrdAdminRole((string) ($user['role'] ?? ''))) {
                $usersRows = $pdo->query('SELECT * FROM drd_users ORDER BY isActive DESC, fullName ASC')->fetchAll();
            } elseif (in_array($user['role'], ['PROJECT_MANAGER', 'TEAM_LEADER', 'STORE'], true)) {
                $usersRows = $pdo->query('SELECT * FROM drd_users WHERE isActive = 1 ORDER BY fullName ASC')->fetchAll();
            } else {
                $uStmt = $pdo->prepare('SELECT * FROM drd_users WHERE id = ? OR (email <> \'\' AND LOWER(email) = LOWER(?))');
                $uStmt->execute([$user['id'], $user['email']]);
                $usersRows = $uStmt->fetchAll();
            }
            $loginUsernames = [];
            try {
                $lRows = $pdo->query("SELECT LOWER(email) AS email_key, username FROM users WHERE user_type IN (4, 8) AND email <> ''")->fetchAll();
                foreach ($lRows as $lr) {
                    $loginUsernames[(string) $lr['email_key']] = (string) ($lr['username'] ?? '');
                }
            } catch (Throwable $e) {
                // Safe fallback
            }
            $users = array_map(function (array $r) use ($loginUsernames): array {
                $r['isActive'] = (bool)$r['isActive'];
                $emailKey = strtolower(trim((string) ($r['email'] ?? '')));
                $r['username'] = $loginUsernames[$emailKey] ?? '';
                return $r;
            }, $usersRows);

            $departments = $user['role'] === 'STAFF'
                ? []
                : array_map(function (array $r): array {
                    $r['isActive'] = (bool)$r['isActive'];
                    return $r;
                }, $pdo->query('SELECT * FROM drd_departments WHERE isActive = 1 ORDER BY name ASC')->fetchAll());

            echo json_encode([
                'app'                   => ['name' => DRD_CONFIG['APP_NAME'], 'version' => DRD_CONFIG['VERSION']],
                'user'                  => sanitizeUser($user),
                'labels'                => DRD_LABELS,
                'roles'                 => DRD_CONFIG['ROLES'],
                'projectStatus'         => DRD_CONFIG['PROJECT_STATUS'],
                'taskStatus'            => DRD_CONFIG['TASK_STATUS'],
                'priorities'            => DRD_CONFIG['PRIORITIES'],
                'positions'             => DRD_CONFIG['POSITIONS'],
                'stockTransactionTypes' => DRD_CONFIG['STOCK_TRANSACTION_TYPES'],
                'stockGroups'           => DRD_CONFIG['STOCK_GROUPS'],
                'stockCategories'       => DRD_CONFIG['STOCK_CATEGORIES'],
                'sparePartOrderStatus'  => DRD_CONFIG['SPARE_PART_ORDER_STATUS'],
                'sparePartOrderTypes'   => DRD_CONFIG['SPARE_PART_ORDER_TYPES'],
                'dashboard'             => getDashboardData($pdo, $user, $projects, $tasks, $stockItems, $quotations, $purchaseOrders),
                'projects'              => $projects,
                'myTasks'               => $tasks,
                'stockItems'            => $stockItems,
                'stockTransactions'     => $stockTx,
                'bomItems'              => getBomItems($pdo, $user),
                'projectReservations'   => getProjectReservations($pdo, $user),
                'sparePartOrders'       => getSparePartOrders($pdo, $user),
                'webProducts'           => $catalog['products'],
                'webSolutions'          => $catalog['solutions'],
                'quotations'            => $quotations,
                'purchaseOrders'        => $purchaseOrders,
                'users'                 => $users,
                'departments'           => $departments,
                'canViewBudget'         => canViewProjectBudget((string)$user['role']),
                'jobRollups'            => getJobRollupSummary($projects, canViewProjectBudget((string)$user['role'])),
                'customers'             => $user['role'] === 'STAFF' ? [] : getScheduleCustomers($pdo),
                'holidays'              => getCompanyHolidays($pdo),
                'machineSerials'        => in_array($user['role'], ['ADMIN', 'PROGRAMMER', 'PROJECT_MANAGER', 'TEAM_LEADER', 'STORE'], true) ? getMachineSerials($pdo) : [],
                'suppliers'             => in_array($user['role'], ['ADMIN', 'PROGRAMMER', 'PROJECT_MANAGER', 'STORE'], true) ? getSuppliers($pdo) : [],
                'deliveryOrders'        => in_array($user['role'], ['ADMIN', 'PROGRAMMER', 'PROJECT_MANAGER', 'TEAM_LEADER', 'STORE'], true) ? getDeliveryOrders($pdo) : [],
                'serviceReports'        => in_array($user['role'], ['ADMIN', 'PROGRAMMER', 'PROJECT_MANAGER', 'TEAM_LEADER', 'STORE'], true) ? getServiceReports($pdo) : [],
                'addressLabels'         => in_array($user['role'], ['ADMIN', 'PROGRAMMER', 'PROJECT_MANAGER', 'TEAM_LEADER', 'STORE'], true) ? getAddressLabels($pdo) : [],
                'barcodeTemplates'      => drdBarcodeTemplates(),
            ], JSON_UNESCAPED_UNICODE);
            break;

        case 'getDashboard':
            $user = getCurrentUser($pdo);
            echo json_encode(getDashboardData($pdo, $user), JSON_UNESCAPED_UNICODE);
            break;

        case 'markNotificationRead':
            $user = requireRole($pdo, ['ADMIN']);
            $id = (string)($payload['notificationId'] ?? $payload['id'] ?? '');
            $s = $pdo->prepare('SELECT * FROM drd_notifications WHERE id = ?');
            $s->execute([$id]);
            $notif = $s->fetch();
            if (!$notif || $notif['recipientEmail'] !== $user['email']) {
                throw new RuntimeException('ไม่พบการแจ้งเตือน');
            }
            $pdo->prepare('UPDATE drd_notifications SET isRead = 1, readAt = ? WHERE id = ?')->execute([nowTimestamp(), $id]);
            $s->execute([$id]);
            $updated = $s->fetch();
            $updated['isRead'] = (bool)$updated['isRead'];
            echo json_encode($updated, JSON_UNESCAPED_UNICODE);
            break;

        case 'createProject':
            $actor = requireRole($pdo, ['ADMIN', 'PROJECT_MANAGER']);
            validateRequired($payload, ['name', 'customerName', 'dueDate']);
            if (($payload['status'] ?? '') === 'DELIVERED') {
                throw new RuntimeException('โครงการใหม่ยังตั้งเป็นส่งงานให้ลูกค้าไม่ได้');
            }
            $own = resolveProjectOwnershipAndHandover($pdo, $payload, $actor, null);

            $id = uuid4();
            $status = in_array($payload['status'] ?? '', DRD_CONFIG['PROJECT_STATUS'], true) ? $payload['status'] : 'PLANNING';
            $priority = in_array($payload['priority'] ?? '', DRD_CONFIG['PRIORITIES'], true) ? $payload['priority'] : 'MEDIUM';
            $budget = (!isset($payload['budget']) || $payload['budget'] === '') ? null : (float)$payload['budget'];
            [$bomTargetType, $bomTargetId] = parseBomTargetFromPayload($payload);
            $bomAutoDeduct = (!isset($payload['bomAutoDeduct']) || ($payload['bomAutoDeduct'] !== false && $payload['bomAutoDeduct'] !== 'false' && $payload['bomAutoDeduct'] !== 0 && $payload['bomAutoDeduct'] !== '0')) ? 1 : 0;
            $bomMode = strtoupper(trim((string)($payload['bomMode'] ?? '')));

            $sourceType = !empty($payload['sourceType']) ? strtoupper(cleanText($payload['sourceType'])) : null;
            $sourceRefId = !empty($payload['sourceRefId']) ? (int)$payload['sourceRefId'] : null;
            $jobCategory = normalizeJobCategory((string)($payload['jobCategory'] ?? 'PROJECT'));
            $poDate = cleanDate($payload['poDate'] ?? '');
            $actualDeliveryDate = cleanDate($payload['actualDeliveryDate'] ?? '');
            $poNumber = cleanText($payload['poNumber'] ?? '');
            $foremanUserId = cleanText($payload['foremanUserId'] ?? '');
            $foremanName = cleanText($payload['foremanName'] ?? '');
            if ($foremanUserId !== '' && $foremanName === '') {
                $fmUser = findEmployee($pdo, $foremanUserId);
                if ($fmUser) {
                    $foremanName = (string)$fmUser['fullName'];
                }
            }
            $excelStatusNote = cleanText($payload['excelStatusNote'] ?? '');

            $pdo->beginTransaction();
            $jobCode = strtoupper(cleanText($payload['jobCode'] ?? ''));
            if ($jobCode === '') {
                $jobCode = generateDrdSequenceCode($pdo, $jobCategory, $poDate ?: date('Y-m-d'));
            } elseif (preg_match('/^([PMT])(\d{4})(\d{3,})$/', $jobCode, $jm)) {
                syncDrdSequenceHighWaterMark($pdo, 'JOB_' . $jm[1] . '_' . $jm[2], (int)$jm[3]);
            }
            $stmt = $pdo->prepare(
                "INSERT INTO drd_projects (id, jobCode, jobCategory, name, drawingNo, customerId, customerName, projectType, source, sourceType, sourceRefId, poNumber, poDate, actualDeliveryDate, foremanUserId, foremanName, excelStatusNote, bomTargetType, bomTargetId, bomAutoDeduct, bomStatus, status, priority, health, projectManagerEmail, startDate, dueDate, deliveryDate, quantity, unit, budget, currency, estimatedHours, progress, description, driveFolderUrl, isArchived, projectManagerId, projectManagerName, assigneeUserId, assigneeUserName, assigneeUserEmail, isHandedOver, handoverToUserId, handoverToName, handoverToEmail, handoverNote, handedOverAt, handoverKpiSplit)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'NONE', ?, ?, 'GREEN', ?, ?, ?, ?, ?, ?, ?, ?, ?, 0, ?, ?, 0, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );
            $stmt->execute([
                $id,
                $jobCode,
                $jobCategory,
                cleanText($payload['name']),
                cleanText($payload['drawingNo'] ?? ''),
                cleanText($payload['customerId'] ?? ''),
                cleanText($payload['customerName']),
                cleanText($payload['projectType'] ?? '') ?: $jobCategory,
                cleanText($payload['source'] ?? ''),
                $sourceType,
                $sourceRefId,
                $poNumber,
                $poDate,
                $actualDeliveryDate,
                $foremanUserId,
                $foremanName,
                $excelStatusNote,
                $bomTargetType,
                $bomTargetId,
                $bomAutoDeduct,
                $status,
                $priority,
                $own['projectManagerEmail'],
                cleanDate($payload['startDate'] ?? ''),
                cleanDate($payload['dueDate']),
                cleanDate($payload['deliveryDate'] ?? ''),
                (float)($payload['quantity'] ?? 0),
                cleanText($payload['unit'] ?? '') ?: 'ชิ้น',
                $budget,
                cleanText($payload['currency'] ?? '') ?: 'THB',
                (float)($payload['estimatedHours'] ?? 0),
                cleanText($payload['description'] ?? ''),
                cleanText($payload['driveFolderUrl'] ?? ''),
                $own['projectManagerId'],
                $own['projectManagerName'],
                $own['assigneeUserId'],
                $own['assigneeUserName'],
                $own['assigneeUserEmail'],
                $own['isHandedOver'],
                $own['handoverToUserId'],
                $own['handoverToName'],
                $own['handoverToEmail'],
                $own['handoverNote'],
                $own['handedOverAt'],
                $own['handoverKpiSplit'],
            ]);

            $pStmt = $pdo->prepare('SELECT * FROM drd_projects WHERE id = ?');
            $pStmt->execute([$id]);
            $created = $pStmt->fetch();

            $bomAllocation = null;
            if ($bomTargetType && $bomTargetId && $bomAutoDeduct === 1 && $bomMode !== 'NONE') {
                $allocMode = ($bomMode === 'ISSUE' || ($bomMode === '' && $status === 'ACTIVE')) ? 'ISSUE' : 'RESERVE';
                $bomAllocation = syncProjectBomAllocation($pdo, $actor, $created, $allocMode, [], true);
                $pStmt->execute([$id]);
                $created = $pStmt->fetch();
            }

            logActivity($pdo, $actor['email'], 'PROJECT', $id, 'CREATE', 'สร้างโครงการ ' . $created['name'], null, $created);
            if ($own['isHandedOver'] === 1 && $own['handoverToEmail'] !== '') {
                logActivity($pdo, $actor['email'], 'PROJECT', $id, 'HANDOVER', 'ส่งต่อโครงการให้ ' . $own['handoverToName'] . ' (สัดส่วน KPI ' . $own['handoverKpiSplit'] . '%)');
                notifyUser($pdo, $own['handoverToEmail'], 'PROJECT_HANDOVER', 'ได้รับส่งต่อโครงการ', $created['name'] . ($own['handoverNote'] !== '' ? (' — ' . $own['handoverNote']) : ''), 'PROJECT', $id);
            }
            $pdo->commit();
            if ($bomAllocation !== null) {
                $created['bomAllocation'] = $bomAllocation;
            }
            echo json_encode(normalizeProjectRow($created, [], $actor['role']), JSON_UNESCAPED_UNICODE);
            break;

        case 'updateProject':
            $actor = requireRole($pdo, ['ADMIN', 'PROJECT_MANAGER']);
            validateRequired($payload, ['id', 'name', 'customerName', 'dueDate', 'status']);
            $id = (string)$payload['id'];
            $pStmt = $pdo->prepare('SELECT * FROM drd_projects WHERE id = ?');
            $pStmt->execute([$id]);
            $project = $pStmt->fetch();
            if (!$project) {
                throw new RuntimeException('ไม่พบโครงการ');
            }

            $requestedStatus = (($payload['markDelivered'] ?? '') === 'true') ? 'DELIVERED' : (string)$payload['status'];
            if (!in_array($requestedStatus, DRD_CONFIG['PROJECT_STATUS'], true)) {
                throw new RuntimeException('สถานะโครงการไม่ถูกต้อง');
            }

            $own = resolveProjectOwnershipAndHandover($pdo, $payload, $actor, $project);

            $deliveryDate = cleanDate($payload['deliveryDate'] ?? '');
            $tStmt = $pdo->prepare('SELECT * FROM drd_tasks WHERE projectId = ?');
            $tStmt->execute([$id]);
            $taskRows = $tStmt->fetchAll();
            $manualProgress = array_key_exists('progress', $payload) && $payload['progress'] !== '' && $payload['progress'] !== null
                ? max(0, min(100, (int)$payload['progress']))
                : (int)($project['progress'] ?? 0);
            $calcProgress = $taskRows
                ? (int)round(array_sum(array_map(function ($t) { return (int)$t['progress']; }, $taskRows)) / count($taskRows))
                : $manualProgress;

            if ($requestedStatus === 'DELIVERED' && $calcProgress < 100) {
                throw new RuntimeException('ยังส่งงานให้ลูกค้าไม่ได้ เพราะความคืบหน้าของโครงการยังไม่ครบ 100%');
            }
            if ($requestedStatus === 'DELIVERED' && !$deliveryDate) {
                throw new RuntimeException('กรุณาระบุวันที่ส่งให้ลูกค้า');
            }

            $priority = in_array($payload['priority'] ?? '', DRD_CONFIG['PRIORITIES'], true) ? $payload['priority'] : $project['priority'];
            $budget = (!isset($payload['budget']) || $payload['budget'] === '') ? null : (float)$payload['budget'];
            $closedAt = in_array($requestedStatus, ['COMPLETED', 'DELIVERED', 'CANCELLED'], true) ? ($project['closedAt'] ?: date('Y-m-d H:i:s')) : null;

            $hasBomField = array_key_exists('bomTarget', $payload) || array_key_exists('bomTargetType', $payload);
            if ($hasBomField) {
                [$bomTargetType, $bomTargetId] = parseBomTargetFromPayload($payload);
            } else {
                $bomTargetType = $project['bomTargetType'] ?? null;
                $bomTargetId = !empty($project['bomTargetId']) ? (int)$project['bomTargetId'] : null;
            }
            $bomAutoDeduct = array_key_exists('bomAutoDeduct', $payload)
                ? (($payload['bomAutoDeduct'] !== false && $payload['bomAutoDeduct'] !== 'false' && $payload['bomAutoDeduct'] !== 0 && $payload['bomAutoDeduct'] !== '0') ? 1 : 0)
                : (int)($project['bomAutoDeduct'] ?? 1);

            $nextHealth = projectHealth([
                'status'  => $requestedStatus,
                'dueDate' => cleanDate($payload['dueDate']),
            ], $taskRows);

            $pdo->beginTransaction();
            $pdo->prepare(
                'UPDATE drd_projects
                 SET name = ?, drawingNo = ?, customerId = ?, customerName = ?, projectType = ?, source = ?,
                     jobCategory = ?, poNumber = ?, poDate = ?, actualDeliveryDate = ?, foremanUserId = ?, foremanName = ?, excelStatusNote = ?,
                     bomTargetType = ?, bomTargetId = ?, bomAutoDeduct = ?, status = ?, priority = ?, health = ?, progress = ?,
                     projectManagerEmail = ?, projectManagerId = ?, projectManagerName = ?,
                     assigneeUserId = ?, assigneeUserName = ?, assigneeUserEmail = ?,
                     isHandedOver = ?, handoverToUserId = ?, handoverToName = ?, handoverToEmail = ?, handoverNote = ?, handedOverAt = ?, handoverKpiSplit = ?,
                     startDate = ?, dueDate = ?, deliveryDate = ?,
                     quantity = ?, unit = ?, budget = ?, currency = ?, estimatedHours = ?, description = ?, driveFolderUrl = ?, closedAt = ?
                 WHERE id = ?'
            )->execute([
                cleanText($payload['name']),
                cleanText($payload['drawingNo'] ?? ''),
                cleanText($payload['customerId'] ?? ''),
                cleanText($payload['customerName']),
                cleanText($payload['projectType'] ?? ''),
                cleanText($payload['source'] ?? ''),
                array_key_exists('jobCategory', $payload) ? normalizeJobCategory((string)$payload['jobCategory']) : normalizeJobCategory((string)($project['jobCategory'] ?? 'PROJECT')),
                array_key_exists('poNumber', $payload) ? cleanText($payload['poNumber']) : (string)($project['poNumber'] ?? ''),
                array_key_exists('poDate', $payload) ? cleanDate($payload['poDate']) : ($project['poDate'] ?? null),
                array_key_exists('actualDeliveryDate', $payload) ? cleanDate($payload['actualDeliveryDate']) : ($project['actualDeliveryDate'] ?? null),
                array_key_exists('foremanUserId', $payload) ? cleanText($payload['foremanUserId']) : (string)($project['foremanUserId'] ?? ''),
                array_key_exists('foremanName', $payload) ? cleanText($payload['foremanName']) : (string)($project['foremanName'] ?? ''),
                array_key_exists('excelStatusNote', $payload) ? cleanText($payload['excelStatusNote']) : (string)($project['excelStatusNote'] ?? ''),
                $bomTargetType,
                $bomTargetId,
                $bomAutoDeduct,
                $requestedStatus,
                $priority,
                $nextHealth,
                $calcProgress,
                $own['projectManagerEmail'],
                $own['projectManagerId'],
                $own['projectManagerName'],
                $own['assigneeUserId'],
                $own['assigneeUserName'],
                $own['assigneeUserEmail'],
                $own['isHandedOver'],
                $own['handoverToUserId'],
                $own['handoverToName'],
                $own['handoverToEmail'],
                $own['handoverNote'],
                $own['handedOverAt'],
                $own['handoverKpiSplit'],
                cleanDate($payload['startDate'] ?? ''),
                cleanDate($payload['dueDate']),
                $deliveryDate,
                (float)($payload['quantity'] ?? 0),
                cleanText($payload['unit'] ?? '') ?: 'ชิ้น',
                $budget,
                cleanText($payload['currency'] ?? '') ?: ($project['currency'] ?: 'THB'),
                (float)($payload['estimatedHours'] ?? 0),
                cleanText($payload['description'] ?? ''),
                cleanText($payload['driveFolderUrl'] ?? ''),
                $closedAt,
                $id,
            ]);

            refreshProjectProgress($pdo, $id);
            $pStmt->execute([$id]);
            $refreshed = $pStmt->fetch();

            $bomAllocation = null;
            if ($requestedStatus === 'CANCELLED') {
                $bomAllocation = syncProjectBomAllocation($pdo, $actor, $refreshed, 'RELEASE');
            } elseif ($bomAutoDeduct === 1 && ($requestedStatus === 'ACTIVE' || (!empty($bomTargetType) && !empty($bomTargetId)))) {
                $allocMode = ($requestedStatus === 'ACTIVE') ? 'ISSUE' : 'RESERVE';
                $bomAllocation = syncProjectBomAllocation($pdo, $actor, $refreshed, $allocMode, [], true);
            }
            $pStmt->execute([$id]);
            $refreshed = $pStmt->fetch();

            logActivity(
                $pdo,
                $actor['email'],
                'PROJECT',
                $id,
                'UPDATE',
                'อัปเดตโครงการ ' . cleanText($payload['name']) . ' เป็นสถานะ ' . DRD_LABELS['PROJECT_STATUS'][$requestedStatus],
                $project,
                $refreshed
            );
            if ($own['handoverChanged'] && $own['isHandedOver'] === 1) {
                logActivity($pdo, $actor['email'], 'PROJECT', $id, 'HANDOVER', 'ส่งต่อโครงการให้ ' . $own['handoverToName'] . ' (สัดส่วน KPI ' . $own['handoverKpiSplit'] . '%)' . ($own['handoverNote'] !== '' ? (' — ' . $own['handoverNote']) : ''));
                if ($own['handoverToEmail'] !== '') {
                    notifyUser($pdo, $own['handoverToEmail'], 'PROJECT_HANDOVER', 'ได้รับส่งต่อโครงการ', $refreshed['name'] . ($own['handoverNote'] !== '' ? (' — ' . $own['handoverNote']) : ''), 'PROJECT', $id);
                }
            }
            $pdo->commit();
            $out = normalizeProjectRow($refreshed, $taskRows, $actor['role']);
            if ($bomAllocation !== null) {
                $out['bomAllocation'] = $bomAllocation;
            }
            echo json_encode($out, JSON_UNESCAPED_UNICODE);
            break;

        case 'createTask':
            $actor = requireRole($pdo, ['ADMIN', 'PROJECT_MANAGER', 'TEAM_LEADER']);
            validateRequired($payload, ['projectId', 'title', 'assigneeId', 'dueDate']);
            $assignee = findEmployee($pdo, (string)$payload['assigneeId']);
            if (!$assignee) {
                throw new RuntimeException('ไม่พบผู้ปฏิบัติงานที่เลือก');
            }
            $pStmt = $pdo->prepare('SELECT * FROM drd_projects WHERE id = ?');
            $pStmt->execute([$payload['projectId']]);
            $project = $pStmt->fetch();
            if (!$project) {
                throw new RuntimeException('ไม่พบโครงการ');
            }
            if (!canManageProject($actor, $project)) {
                throw new RuntimeException('คุณไม่มีสิทธิ์เพิ่มงานในโครงการนี้');
            }

            $id = uuid4();
            $status = in_array($payload['status'] ?? '', DRD_CONFIG['TASK_STATUS'], true) ? $payload['status'] : 'NOT_STARTED';
            $priority = in_array($payload['priority'] ?? '', DRD_CONFIG['PRIORITIES'], true) ? $payload['priority'] : 'MEDIUM';

            $pdo->prepare(
                "INSERT INTO drd_tasks (id, projectId, title, phase, description, status, priority, assigneeEmail, reviewerEmail, startDate, dueDate, estimatedHours, actualHours, progress, isBlocked, blockerSummary, dependencyTaskId, targetQuantity, completedQuantity, unit, assigneeId, assigneeName)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0, 0, 0, '', ?, ?, 0, ?, ?, ?)"
            )->execute([
                $id,
                $project['id'],
                cleanText($payload['title']),
                cleanText($payload['phase'] ?? ''),
                cleanText($payload['description'] ?? ''),
                $status,
                $priority,
                $assignee['email'] ?? '',
                cleanEmail($payload['reviewerEmail'] ?? ''),
                cleanDate($payload['startDate'] ?? ''),
                cleanDate($payload['dueDate']),
                (float)($payload['estimatedHours'] ?? 0),
                cleanText($payload['dependencyTaskId'] ?? ''),
                max(0, (float)($payload['targetQuantity'] ?? 0)),
                cleanText($payload['unit'] ?? '') ?: 'ชิ้น',
                $assignee['id'],
                $assignee['fullName'],
            ]);

            refreshProjectProgress($pdo, $project['id']);
            $tStmt = $pdo->prepare('SELECT * FROM drd_tasks WHERE id = ?');
            $tStmt->execute([$id]);
            $created = $tStmt->fetch();
            logActivity($pdo, $actor['email'], 'TASK', $id, 'CREATE', 'สร้างงาน ' . $created['title'], null, $created);
            echo json_encode($created, JSON_UNESCAPED_UNICODE);
            break;

        case 'updateTaskByAdmin':
            $actor = requireRole($pdo, ['ADMIN', 'PROJECT_MANAGER', 'TEAM_LEADER', 'STAFF']);
            validateRequired($payload, ['id', 'status']);
            $pdo->beginTransaction();

            $tStmt = $pdo->prepare('SELECT * FROM drd_tasks WHERE id = ?' . forUpdateClause($pdo));
            $tStmt->execute([$payload['id']]);
            $task = $tStmt->fetch();
            if (!$task) {
                throw new RuntimeException('ไม่พบงาน');
            }
            if ($actor['role'] === 'STAFF' && ($task['assigneeId'] ?? '') !== ($actor['id'] ?? '') && strtolower((string)($task['assigneeEmail'] ?? '')) !== strtolower((string)($actor['email'] ?? ''))) {
                throw new RuntimeException('คุณสามารถอัปเดตได้เฉพาะงานที่ได้รับมอบหมายเท่านั้น');
            }
            $pStmt = $pdo->prepare('SELECT * FROM drd_projects WHERE id = ?');
            $pStmt->execute([$task['projectId']]);
            $project = $pStmt->fetch();
            if (!$project) {
                throw new RuntimeException('ไม่พบโครงการของงานนี้');
            }
            if (!in_array($payload['status'], DRD_CONFIG['TASK_STATUS'], true)) {
                throw new RuntimeException('สถานะงานไม่ถูกต้อง');
            }

            $qtyAdded = (float)($payload['quantityCompletedAdded'] ?? 0);
            if (!is_finite($qtyAdded) || $qtyAdded < 0) {
                throw new RuntimeException('จำนวนผลงานที่ทำเพิ่มต้องเป็น 0 หรือมากกว่า');
            }

            $completedQty = max(0.0, (float)$task['completedQuantity'] + $qtyAdded);
            $targetQty = max(0.0, (float)$task['targetQuantity']);
            $progress = $targetQty > 0
                ? min(100, (int)round(($completedQty / $targetQty) * 100))
                : max(0, min(100, (int)($payload['progress'] ?? $task['progress'])));

            $isBlocked = $payload['status'] === 'BLOCKED' ? 1 : 0;
            $blockerSummary = $payload['status'] === 'BLOCKED' ? cleanText($payload['blockerSummary'] ?? '') : '';
            $completedAt = $payload['status'] === 'COMPLETED' ? date('Y-m-d H:i:s') : $task['completedAt'];
            $actualHoursAdded = (float)($payload['actualHoursAdded'] ?? 0);
            $actualHours = max(0.0, (float)$task['actualHours'] + $actualHoursAdded);

            $pdo->prepare(
                'UPDATE drd_tasks SET status = ?, progress = ?, actualHours = ?, isBlocked = ?, blockerSummary = ?, completedAt = ?, completedQuantity = ? WHERE id = ?'
            )->execute([
                $payload['status'],
                $progress,
                $actualHours,
                $isBlocked,
                $blockerSummary,
                $completedAt,
                $completedQty,
                $task['id'],
            ]);

            $reporterId = (string)($payload['reportedByUserId'] ?? $task['assigneeId']);
            $reporter = findEmployee($pdo, $reporterId);
            $reporterName = $reporter ? $reporter['fullName'] : $task['assigneeName'];

            $pdo->prepare(
                "INSERT INTO drd_task_updates (id, taskId, authorEmail, progress, status, actualHoursAdded, note, quantityCompletedAdded, completedQuantity, reportedByEmail, reportedByUserId, reportedByName)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, '', ?, ?)"
            )->execute([
                uuid4(),
                $task['id'],
                $actor['email'],
                $progress,
                $payload['status'],
                $actualHoursAdded,
                cleanText($payload['note'] ?? ''),
                $qtyAdded,
                $completedQty,
                $reporterId,
                $reporterName,
            ]);

            refreshProjectProgress($pdo, $task['projectId']);
            $tStmt->execute([$task['id']]);
            $after = $tStmt->fetch();
            logActivity($pdo, $actor['email'], 'TASK', $task['id'], 'UPDATE', 'อัปเดตงาน ' . $task['title'], $task, $after);

            if ($payload['status'] === 'BLOCKED') {
                notifyUser($pdo, $actor['email'], 'TASK_BLOCKED', 'มีงานติดปัญหา', $task['title'] . ': ' . $blockerSummary, 'TASK', $task['id']);
            }
            $pdo->commit();
            echo json_encode(normalizeTaskRow($after, $project), JSON_UNESCAPED_UNICODE);
            break;

        case 'createIssue':
            $actor = requireRole($pdo, ['ADMIN']);
            validateRequired($payload, ['projectId', 'title', 'ownerEmail']);
            $ownerEmail = cleanEmail($payload['ownerEmail']);
            if ($ownerEmail === '') {
                throw new RuntimeException('Gmail ของผู้รับผิดชอบปัญหาไม่ถูกต้อง');
            }
            $id = uuid4();
            $pdo->prepare(
                "INSERT INTO drd_issues (id, projectId, taskId, title, description, issueType, severity, status, reporterEmail, ownerEmail, reportedAt, responseDueAt, resolutionDueAt)
                 VALUES (?, ?, ?, ?, ?, ?, ?, 'OPEN', ?, ?, NOW(), ?, ?)"
            )->execute([
                $id,
                $payload['projectId'],
                cleanText($payload['taskId'] ?? ''),
                cleanText($payload['title']),
                cleanText($payload['description'] ?? ''),
                cleanText($payload['issueType'] ?? '') ?: 'OTHER',
                cleanText($payload['severity'] ?? '') ?: 'MEDIUM',
                $actor['email'],
                $ownerEmail,
                cleanDate($payload['responseDueAt'] ?? ''),
                cleanDate($payload['resolutionDueAt'] ?? ''),
            ]);
            $s = $pdo->prepare('SELECT * FROM drd_issues WHERE id = ?');
            $s->execute([$id]);
            $created = $s->fetch();
            logActivity($pdo, $actor['email'], 'ISSUE', $id, 'CREATE', 'แจ้งปัญหา ' . $created['title'], null, $created);
            echo json_encode($created, JSON_UNESCAPED_UNICODE);
            break;

        case 'createStockItem':
            $actor = requireRole($pdo, ['ADMIN', 'PROJECT_MANAGER', 'STORE']);
            validateRequired($payload, ['itemCode', 'name', 'unit']);
            $code = strtoupper(cleanText($payload['itemCode']));
            $chk = $pdo->prepare('SELECT COUNT(*) FROM drd_stock_items WHERE UPPER(itemCode) = ?');
            $chk->execute([$code]);
            if ((int)$chk->fetchColumn() > 0) {
                throw new RuntimeException('รหัสชิ้นงาน/Product นี้มีอยู่แล้ว');
            }

            $pdo->beginTransaction();
            $id = uuid4();
            $openQty = (float)($payload['openingQuantity'] ?? 0);
            $minStock = max(0.0, (float)($payload['minimumStock'] ?? 0));
            $reorderQty = max(0.0, (float)($payload['reorderQty'] ?? 0));
            $defaultSupplier = cleanText($payload['defaultSupplier'] ?? '');
            $unitCost = max(0.0, (float)($payload['unitCost'] ?? 0));
            $itemGroup = (string)($payload['itemGroup'] ?? 'SPARE_PART');
            if (!in_array($itemGroup, DRD_CONFIG['STOCK_GROUPS'], true)) {
                $itemGroup = 'SPARE_PART';
            }
            $webProductId = !empty($payload['webProductId']) ? (int)$payload['webProductId'] : null;
            $webSolutionId = !empty($payload['webSolutionId']) ? (int)$payload['webSolutionId'] : null;

            $pdo->prepare(
                'INSERT INTO drd_stock_items (id, itemCode, itemGroup, webProductId, webSolutionId, name, category, brand, model, specification, unit, location, defaultSupplier, unitCost, quantityOnHand, reservedQuantity, minimumStock, reorderQty, isActive, note)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0, ?, ?, 1, ?)'
            )->execute([
                $id,
                $code,
                $itemGroup,
                $webProductId,
                $webSolutionId,
                cleanText($payload['name']),
                cleanText($payload['category'] ?? ''),
                cleanText($payload['brand'] ?? ''),
                cleanText($payload['model'] ?? ''),
                cleanText($payload['specification'] ?? ''),
                cleanText($payload['unit']),
                cleanText($payload['location'] ?? ''),
                $defaultSupplier,
                $unitCost,
                $openQty,
                $minStock,
                $reorderQty,
                cleanText($payload['note'] ?? ''),
            ]);

            if ($openQty !== 0.0) {
                $pdo->prepare(
                    "INSERT INTO drd_stock_transactions (id, stockItemId, transactionType, quantity, purpose, requestedByEmail, issuedByEmail, note, requestedByName, issuedByName, createdAt)
                     VALUES (?, ?, 'ADJUSTMENT', ?, 'ยอดตั้งต้น', '', ?, 'สร้างรายการชิ้นงาน/Product', '', ?, ?)"
                )->execute([uuid4(), $id, $openQty, $actor['email'], $actor['fullName'] ?: $actor['email'], nowTimestamp()]);
            }

            $s = $pdo->prepare('SELECT * FROM drd_stock_items WHERE id = ?');
            $s->execute([$id]);
            $created = $s->fetch();
            logActivity($pdo, $actor['email'], 'STOCK_ITEM', $id, 'CREATE', 'เพิ่มชิ้นงาน/Product ' . $created['name'], null, $created);
            $pdo->commit();
            echo json_encode($created, JSON_UNESCAPED_UNICODE);
            break;

        case 'recordStockTransaction':
            $actor = requireRole($pdo, ['ADMIN', 'PROJECT_MANAGER', 'STORE']);
            validateRequired($payload, ['stockItemId', 'transactionType', 'quantity']);
            $type = (string)$payload['transactionType'];
            if (!in_array($type, DRD_CONFIG['STOCK_TRANSACTION_TYPES'], true)) {
                throw new RuntimeException('ประเภทรายการสต็อกไม่ถูกต้อง');
            }

            $pdo->beginTransaction();
            $forUpdate = forUpdateClause($pdo);
            $s = $pdo->prepare('SELECT * FROM drd_stock_items WHERE id = ? AND isActive = 1' . $forUpdate);
            $s->execute([$payload['stockItemId']]);
            $item = $s->fetch();
            if (!$item) {
                throw new RuntimeException('ไม่พบรายการชิ้นงาน/Product');
            }

            $qty = (float)$payload['quantity'];
            $isAdj = $type === 'ADJUSTMENT';
            if (!is_finite($qty) || ($isAdj ? $qty === 0.0 : $qty <= 0.0)) {
                throw new RuntimeException($isAdj ? 'การปรับยอดต้องไม่เป็นศูนย์' : 'จำนวนต้องมากกว่า 0');
            }

            $isOutbound = in_array($type, ['ISSUE_PROJECT', 'ISSUE_INTERNAL', 'ISSUE_CUSTOMER', 'SALE'], true);
            if ($type === 'ISSUE_PROJECT' && empty($payload['projectId'])) {
                throw new RuntimeException('กรุณาเลือกโครงการที่เบิกชิ้นงาน/Product ไปใช้');
            }
            if ($isOutbound && (float)$item['quantityOnHand'] < $qty) {
                throw new RuntimeException('จำนวนชิ้นงาน/Product คงเหลือไม่เพียงพอ');
            }

            $delta = $isAdj ? $qty : ($isOutbound ? -$qty : $qty);
            $nextQty = (float)$item['quantityOnHand'] + $delta;
            if ($nextQty < 0.0) {
                throw new RuntimeException('ยอดสต็อกหลังปรับต้องไม่ต่ำกว่า 0');
            }

            $project = null;
            if (!empty($payload['projectId'])) {
                $pStmt = $pdo->prepare('SELECT id, name FROM drd_projects WHERE id = ?');
                $pStmt->execute([$payload['projectId']]);
                $project = $pStmt->fetch() ?: null;
            }
            $requestedBy = !empty($payload['requestedByUserId']) ? findEmployee($pdo, (string)$payload['requestedByUserId']) : null;

            $txId = uuid4();
            $now = nowTimestamp();
            $pdo->prepare(
                "INSERT INTO drd_stock_transactions (id, stockItemId, transactionType, quantity, projectId, projectName, purpose, requestedByEmail, issuedByEmail, note, requestedByUserId, requestedByName, issuedByName, createdAt)
                 VALUES (?, ?, ?, ?, ?, ?, ?, '', ?, ?, ?, ?, ?, ?)"
            )->execute([
                $txId,
                $item['id'],
                $type,
                $qty,
                $project ? $project['id'] : '',
                $project ? $project['name'] : '',
                cleanText($payload['purpose'] ?? ''),
                $actor['email'],
                cleanText($payload['note'] ?? ''),
                $requestedBy ? $requestedBy['id'] : '',
                $requestedBy ? $requestedBy['fullName'] : cleanText($payload['requestedByName'] ?? ''),
                $actor['fullName'] ?: $actor['email'],
                $now,
            ]);

            $nextReservedTotal = (float)($item['reservedQuantity'] ?? 0);
            if ($type === 'ISSUE_PROJECT' && $project) {
                $resStmt = $pdo->prepare('SELECT * FROM drd_stock_reservations WHERE projectId = ? AND stockItemId = ?' . $forUpdate);
                $resStmt->execute([$project['id'], $item['id']]);
                if ($resRow = $resStmt->fetch()) {
                    $usedRes = min($qty, (float)$resRow['reservedQty']);
                    $nextReservedTotal = max(0.0, $nextReservedTotal - $usedRes);
                    $nextRowRes = max(0.0, (float)$resRow['reservedQty'] - $usedRes);
                    $nextRowIss = (float)$resRow['issuedQty'] + $qty;
                    $nextRowStatus = ($nextRowIss + 0.0001 >= (float)$resRow['requiredQty']) ? 'ISSUED' : (($nextRowRes > 0 || $nextRowIss > 0) ? 'PARTIAL' : 'PENDING');
                    $pdo->prepare('UPDATE drd_stock_reservations SET reservedQty = ?, issuedQty = ?, status = ?, updatedAt = ? WHERE id = ?')
                        ->execute([$nextRowRes, $nextRowIss, $nextRowStatus, $now, $resRow['id']]);

                    $allProjRes = $pdo->prepare('SELECT * FROM drd_stock_reservations WHERE projectId = ?');
                    $allProjRes->execute([$project['id']]);
                    $pdo->prepare('UPDATE drd_projects SET bomStatus = ? WHERE id = ?')
                        ->execute([calculateProjectBomStatus($allProjRes->fetchAll()), $project['id']]);
                }
            }
            $nextReservedTotal = min($nextQty, $nextReservedTotal);

            $pdo->prepare('UPDATE drd_stock_items SET quantityOnHand = ?, reservedQuantity = ? WHERE id = ?')
                ->execute([$nextQty, $nextReservedTotal, $item['id']]);

            if ($type === 'RECEIVE' || ($isAdj && $qty > 0.0)) {
                topUpWaitingReservationsForStockItem($pdo, (string)$item['id']);
            }

            $s->execute([$item['id']]);
            $afterItem = $s->fetch();

            logActivity(
                $pdo,
                $actor['email'],
                'STOCK_TRANSACTION',
                $txId,
                'CREATE',
                DRD_LABELS['STOCK_TRANSACTION_TYPES'][$type] . ' ' . $item['name'],
                $item,
                $afterItem
            );

            $autoCreatedOrder = null;
            if ($nextQty <= (float)$item['minimumStock']) {
                notifyLowStockAndReplenishment(
                    $pdo,
                    'LOW_STOCK',
                    'ชิ้นงาน/Product คงเหลือต่ำกว่าขั้นต่ำ',
                    $item['name'] . ' คงเหลือ ' . $nextQty . ' ' . $item['unit'],
                    'STOCK_ITEM',
                    $item['id']
                );
                if ((float)$item['minimumStock'] > 0.0 && !($payload['skipAutoPo'] ?? false)) {
                    $autoCreatedOrder = checkAndAutoCreateReplenishmentOrder($pdo, $afterItem, $actor, 'AUTO_LOW_STOCK', $project ? $project['id'] : '');
                }
            }

            $txStmt = $pdo->prepare('SELECT * FROM drd_stock_transactions WHERE id = ?');
            $txStmt->execute([$txId]);
            $txRow = $txStmt->fetch();
            $pdo->commit();
            echo json_encode(['transaction' => $txRow, 'stockItem' => $afterItem, 'autoCreatedOrder' => $autoCreatedOrder], JSON_UNESCAPED_UNICODE);
            break;

        case 'getStockTransactions':
            $user = requireRole($pdo, ['ADMIN', 'PROJECT_MANAGER', 'STORE']);
            $stockItemId = isset($payload['stockItemId']) ? (string)$payload['stockItemId'] : null;
            echo json_encode(getVisibleStockTransactions($pdo, $user, $stockItemId), JSON_UNESCAPED_UNICODE);
            break;

        case 'saveUser':
            $actor = requireRole($pdo, ['ADMIN']);
            validateRequired($payload, ['fullName', 'position', 'role', 'email']);
            $existing = null;
            if (!empty($payload['id'])) {
                $uStmt = $pdo->prepare('SELECT * FROM drd_users WHERE id = ?');
                $uStmt->execute([$payload['id']]);
                $existing = $uStmt->fetch() ?: null;
            }
            $position = cleanText($payload['position'] ?? '') ?: 'อื่น ๆ';
            $role = in_array($payload['role'], DRD_CONFIG['ROLES'], true) ? $payload['role'] : 'STAFF';
            $isActive = (!isset($payload['isActive']) || ($payload['isActive'] !== false && $payload['isActive'] !== 'false' && $payload['isActive'] !== 0 && $payload['isActive'] !== '0')) ? 1 : 0;

            $email = cleanEmail($payload['email'] ?? '');
            if ($email === '') {
                throw new RuntimeException('รูปแบบอีเมลสำหรับเข้าสู่ระบบไม่ถูกต้อง');
            }
            $rawPassword = (string)($payload['password'] ?? '');
            if (!$existing && strlen($rawPassword) < 8) {
                throw new RuntimeException('กรุณากำหนดรหัสผ่านอย่างน้อย 8 ตัวอักษร');
            }
            if ($existing && $rawPassword !== '' && strlen($rawPassword) < 8) {
                throw new RuntimeException('รหัสผ่านใหม่ต้องมีอย่างน้อย 8 ตัวอักษร');
            }

            $dupDrd = $pdo->prepare('SELECT id FROM drd_users WHERE LOWER(email) = ? AND id <> ? LIMIT 1');
            $dupDrd->execute([$email, $existing ? $existing['id'] : '']);
            if ($dupDrd->fetch()) {
                throw new RuntimeException('อีเมลนี้ถูกใช้งานในรายชื่อผู้ปฏิบัติงานแล้ว');
            }

            $oldEmail = $existing ? strtolower(trim((string)$existing['email'])) : '';
            $loginRow = null;
            if ($oldEmail !== '') {
                $lStmt = $pdo->prepare('SELECT * FROM users WHERE LOWER(email) = ? LIMIT 1');
                $lStmt->execute([$oldEmail]);
                $loginRow = $lStmt->fetch() ?: null;
            }
            if (!$loginRow) {
                $lStmt = $pdo->prepare('SELECT * FROM users WHERE LOWER(email) = ? LIMIT 1');
                $lStmt->execute([$email]);
                $loginRow = $lStmt->fetch() ?: null;
            } elseif ($oldEmail !== $email) {
                $dupLogin = $pdo->prepare('SELECT id FROM users WHERE LOWER(email) = ? AND id <> ? LIMIT 1');
                $dupLogin->execute([$email, $loginRow['id']]);
                if ($dupLogin->fetch()) {
                    throw new RuntimeException('อีเมลนี้ถูกใช้งานในระบบเข้าสู่ระบบแล้ว');
                }
            }
            if (!$loginRow && $rawPassword === '') {
                throw new RuntimeException('กรุณากำหนดรหัสผ่านสำหรับบัญชีเข้าสู่ระบบใหม่ (อย่างน้อย 8 ตัวอักษร)');
            }

            $fullName = cleanText($payload['fullName']);
            $nameParts = preg_split('/\s+/', $fullName, 2);
            $firstname = $nameParts[0] ?? $fullName;
            $surname = $nameParts[1] ?? '';
            $departmentName = cleanText($payload['departmentName'] ?? '');
            $requestedUsername = trim((string)($payload['username'] ?? ''));
            if ($requestedUsername !== '') {
                if (preg_match('/^[a-zA-Z0-9._-]{3,50}$/', $requestedUsername) !== 1) {
                    throw new RuntimeException('Username ต้องยาว 3-50 ตัวอักษร (a-z, 0-9, ., _, -)');
                }
                $dupUserStmt = $pdo->prepare("SELECT id FROM users WHERE username <> '' AND LOWER(username) = ? AND id <> ? LIMIT 1");
                $dupUserStmt->execute([strtolower($requestedUsername), $loginRow ? (int)$loginRow['id'] : 0]);
                if ($dupUserStmt->fetch()) {
                    throw new RuntimeException('Username นี้ถูกใช้งานแล้ว');
                }
                $loginUsername = $requestedUsername;
            } elseif ($loginRow && !empty($loginRow['username'])) {
                $loginUsername = (string)$loginRow['username'];
            } else {
                $baseLocal = strtolower(preg_replace('/[^a-zA-Z0-9._-]/', '', explode('@', $email)[0] ?? 'staff') ?: 'staff');
                $loginUsername = substr($baseLocal, 0, 40);
                if (strlen($loginUsername) < 3) {
                    $loginUsername = 'staff_' . substr(md5($email), 0, 6);
                }
            }

            $userType = ($role === 'PROGRAMMER') ? 8 : 4;
            $nowTs = nowTimestamp();
            $hasBackendRoleCol = class_exists(\Illuminate\Support\Facades\Schema::class) && \Illuminate\Support\Facades\Schema::hasColumn('users', 'backend_role');
            $hasPositionCol = class_exists(\Illuminate\Support\Facades\Schema::class) && \Illuminate\Support\Facades\Schema::hasColumn('users', 'position');
            $hasDeptCol = class_exists(\Illuminate\Support\Facades\Schema::class) && \Illuminate\Support\Facades\Schema::hasColumn('users', 'department_name');

            $pdo->beginTransaction();
            if ($loginRow) {
                $setParts = ['username = ?', 'email = ?', 'firstname = ?', 'surname = ?', 'user_type = ?', 'status = ?', 'updated_at = ?'];
                $params = [$loginUsername, $email, $firstname, $surname, $userType, $isActive, $nowTs];
                if ($hasBackendRoleCol) {
                    $setParts[] = 'backend_role = ?';
                    $params[] = $role;
                }
                if ($hasPositionCol) {
                    $setParts[] = 'position = ?';
                    $params[] = $position;
                }
                if ($hasDeptCol) {
                    $setParts[] = 'department_name = ?';
                    $params[] = $departmentName;
                }
                if ($rawPassword !== '') {
                    $setParts[] = 'password = ?';
                    $params[] = password_hash($rawPassword, PASSWORD_BCRYPT);
                }
                $params[] = $loginRow['id'];
                $pdo->prepare('UPDATE users SET ' . implode(', ', $setParts) . ' WHERE id = ?')->execute($params);
            } else {
                $cols = ['username', 'email', 'password', 'firstname', 'surname', 'phone', 'level', 'user_type', 'status', 'email_verify', 'created_at', 'updated_at'];
                $vals = [$loginUsername, $email, password_hash($rawPassword, PASSWORD_BCRYPT), $firstname, $surname, '', 1, $userType, $isActive, 1, $nowTs, $nowTs];
                if ($hasBackendRoleCol) {
                    $cols[] = 'backend_role';
                    $vals[] = $role;
                }
                if ($hasPositionCol) {
                    $cols[] = 'position';
                    $vals[] = $position;
                }
                if ($hasDeptCol) {
                    $cols[] = 'department_name';
                    $vals[] = $departmentName;
                }
                $placeholders = implode(', ', array_fill(0, count($cols), '?'));
                $pdo->prepare('INSERT INTO users (' . implode(', ', $cols) . ') VALUES (' . $placeholders . ')')->execute($vals);
            }

            if ($existing) {
                $pdo->prepare('UPDATE drd_users SET email = ?, fullName = ?, departmentId = ?, departmentName = ?, role = ?, isActive = ?, position = ? WHERE id = ?')
                    ->execute([
                        $email,
                        $fullName,
                        cleanText($payload['departmentId'] ?? ''),
                        $departmentName,
                        $role,
                        $isActive,
                        $position,
                        $existing['id'],
                    ]);
                $uStmt->execute([$existing['id']]);
                $after = $uStmt->fetch();
                $after['username'] = $loginUsername;
                logActivity($pdo, $actor['email'], 'USER', $existing['id'], 'UPDATE', 'แก้ไขผู้ใช้ ' . $after['fullName'] . ' (' . $role . ')', $existing, $after);
                $pdo->commit();
                echo json_encode($after, JSON_UNESCAPED_UNICODE);
            } else {
                $id = uuid4();
                $pdo->prepare('INSERT INTO drd_users (id, email, fullName, departmentId, departmentName, role, isActive, position) VALUES (?, ?, ?, ?, ?, ?, ?, ?)')
                    ->execute([
                        $id,
                        $email,
                        $fullName,
                        cleanText($payload['departmentId'] ?? ''),
                        $departmentName,
                        $role,
                        $isActive,
                        $position,
                    ]);
                $uStmt = $pdo->prepare('SELECT * FROM drd_users WHERE id = ?');
                $uStmt->execute([$id]);
                $created = $uStmt->fetch();
                $created['username'] = $loginUsername;
                logActivity($pdo, $actor['email'], 'USER', $id, 'CREATE', 'เพิ่มผู้ใช้ ' . $created['fullName'] . ' (' . $role . ')', null, $created);
                $pdo->commit();
                echo json_encode($created, JSON_UNESCAPED_UNICODE);
            }
            break;

        case 'deactivateUser':
            $actor = requireRole($pdo, ['ADMIN']);
            $userId = (string)($payload['userId'] ?? $payload['id'] ?? '');
            $uStmt = $pdo->prepare('SELECT * FROM drd_users WHERE id = ?');
            $uStmt->execute([$userId]);
            $existing = $uStmt->fetch();
            if (!$existing) {
                throw new RuntimeException('ไม่พบผู้ใช้');
            }
            if ($existing['email'] !== '' && strtolower($existing['email']) === strtolower((string)$actor['email'])) {
                throw new RuntimeException('ไม่สามารถปิดใช้งานบัญชีของตนเอง');
            }
            $pdo->prepare('UPDATE drd_users SET isActive = 0 WHERE id = ?')->execute([$userId]);
            if (!empty($existing['email'])) {
                $pdo->prepare('UPDATE users SET status = 0, updated_at = ? WHERE LOWER(email) = ? AND user_type IN (4, 8)')
                    ->execute([nowTimestamp(), strtolower(trim((string)$existing['email']))]);
            }
            $uStmt->execute([$userId]);
            $after = $uStmt->fetch();
            logActivity($pdo, $actor['email'], 'USER', $userId, 'DEACTIVATE', 'ปิดใช้งานผู้ใช้ ' . $existing['fullName'], $existing, $after);
            echo json_encode($after, JSON_UNESCAPED_UNICODE);
            break;

        case 'saveDepartment':
            $actor = requireRole($pdo, ['ADMIN']);
            validateRequired($payload, ['name']);
            $existing = null;
            if (!empty($payload['id'])) {
                $dStmt = $pdo->prepare('SELECT * FROM drd_departments WHERE id = ?');
                $dStmt->execute([$payload['id']]);
                $existing = $dStmt->fetch() ?: null;
            }
            $isActive = (!isset($payload['isActive']) || ($payload['isActive'] !== false && $payload['isActive'] !== 'false' && $payload['isActive'] !== 0)) ? 1 : 0;

            if ($existing) {
                $pdo->prepare('UPDATE drd_departments SET name = ?, managerEmail = ?, isActive = ? WHERE id = ?')
                    ->execute([cleanText($payload['name']), cleanEmail($payload['managerEmail'] ?? ''), $isActive, $existing['id']]);
                $dStmt->execute([$existing['id']]);
                $after = $dStmt->fetch();
                logActivity($pdo, $actor['email'], 'DEPARTMENT', $existing['id'], 'UPDATE', 'แก้ไขแผนก ' . $after['name'], $existing, $after);
                echo json_encode($after, JSON_UNESCAPED_UNICODE);
            } else {
                $id = uuid4();
                $pdo->prepare('INSERT INTO drd_departments (id, name, managerEmail, isActive) VALUES (?, ?, ?, ?)')
                    ->execute([$id, cleanText($payload['name']), cleanEmail($payload['managerEmail'] ?? ''), $isActive]);
                $dStmt = $pdo->prepare('SELECT * FROM drd_departments WHERE id = ?');
                $dStmt->execute([$id]);
                $created = $dStmt->fetch();
                logActivity($pdo, $actor['email'], 'DEPARTMENT', $id, 'CREATE', 'เพิ่มแผนก ' . $created['name'], null, $created);
                echo json_encode($created, JSON_UNESCAPED_UNICODE);
            }
            break;

        case 'getKpiReport':
            $actor = requireRole($pdo, ['ADMIN', 'PROJECT_MANAGER', 'TEAM_LEADER']);
            $start = cleanDate($payload['periodStart'] ?? '') ?: date('Y-m-01');
            $end = cleanDate($payload['periodEnd'] ?? '') ?: date('Y-m-d');

            $users = $pdo->query('SELECT * FROM drd_users WHERE isActive = 1')->fetchAll();
            $tasks = $pdo->query('SELECT * FROM drd_tasks')->fetchAll();
            $projects = $pdo->query("SELECT * FROM drd_projects WHERE isArchived = 0 AND status <> 'CANCELLED'")->fetchAll();
            $issues = $pdo->query("SELECT ownerEmail, COUNT(*) AS cnt FROM drd_issues WHERE status NOT IN ('RESOLVED', 'CLOSED') GROUP BY ownerEmail")->fetchAll(PDO::FETCH_KEY_PAIR);

            $updStmt = $pdo->prepare('SELECT reportedByUserId, COUNT(*) AS cnt FROM drd_task_updates WHERE DATE(createdAt) BETWEEN ? AND ? GROUP BY reportedByUserId');
            $updStmt->execute([$start, $end]);
            $updMap = $updStmt->fetchAll(PDO::FETCH_KEY_PAIR);

            $projUpdMap = [];
            try {
                $puStmt = $pdo->prepare("SELECT LOWER(actorEmail) AS email, COUNT(*) AS cnt FROM drd_activity_log WHERE entityType = 'PROJECT' AND action IN ('PROGRESS', 'HANDOVER', 'UPDATE') AND DATE(createdAt) BETWEEN ? AND ? GROUP BY LOWER(actorEmail)");
                $puStmt->execute([$start, $end]);
                $projUpdMap = $puStmt->fetchAll(PDO::FETCH_KEY_PAIR);
            } catch (Throwable $e) {
                $projUpdMap = [];
            }

            $tasksByAssignee = [];
            $tasksByProject = [];
            foreach ($tasks as $t) {
                $tasksByAssignee[$t['assigneeId']][] = $t;
                $tasksByProject[$t['projectId']][] = $t;
            }

            $todayStr = date('Y-m-d');
            $projStatsByUser = [];
            $handoverOutCounts = [];
            $handoverInCounts = [];

            foreach ($projects as $rawProj) {
                $pTasks = $tasksByProject[$rawProj['id']] ?? [];
                $proj = normalizeProjectRow($rawProj, $pTasks, 'ADMIN');

                $isDone = in_array($proj['status'], ['COMPLETED', 'DELIVERED'], true);
                $completionPts = $isDone ? 100.0 : (float)max(0, min(100, (int)$proj['progress']));
                $dueStr = substr((string)($proj['dueDate'] ?? ''), 0, 10);
                if ($isDone) {
                    $finishStr = substr((string)($proj['deliveryDate'] ?: ($proj['closedAt'] ?: $todayStr)), 0, 10);
                    $onTimePts = ($dueStr === '' || $finishStr <= $dueStr) ? 100.0 : 55.0;
                } elseif ($dueStr !== '' && $dueStr < $todayStr) {
                    $onTimePts = 30.0;
                } else {
                    $onTimePts = $proj['health'] === 'GREEN' ? 95.0 : ($proj['health'] === 'AMBER' ? 75.0 : 50.0);
                }
                $healthPts = $proj['health'] === 'GREEN' ? 100.0 : ($proj['health'] === 'AMBER' ? 70.0 : 40.0);
                $projScoreVal = ($onTimePts * 0.40) + ($completionPts * 0.35) + ($healthPts * 0.25);

                $pmId = (string)($proj['projectManagerId'] ?? '');
                $recId = (string)($proj['assigneeUserId'] ?: $pmId);
                $isHo = (bool)($proj['isHandedOver'] ?? false) && !empty($proj['handoverToUserId']);
                $succId = $isHo ? (string)$proj['handoverToUserId'] : '';
                $splitPct = $isHo ? max(0, min(100, (int)($proj['handoverKpiSplit'] ?? 70))) : 0;

                $shares = [];
                $addShare = static function (string $uid, float $weight, string $roleLabel) use (&$shares): void {
                    if ($uid === '') {
                        return;
                    }
                    if (!isset($shares[$uid])) {
                        $shares[$uid] = ['weight' => 0.0, 'roles' => []];
                    }
                    $shares[$uid]['weight'] += $weight;
                    if (!in_array($roleLabel, $shares[$uid]['roles'], true)) {
                        $shares[$uid]['roles'][] = $roleLabel;
                    }
                };

                if (!$isHo) {
                    if ($pmId !== '' && $recId !== '' && $pmId !== $recId) {
                        $addShare($pmId, 0.40, 'ผู้ดูแลโครงการ');
                        $addShare($recId, 0.60, 'ผู้รับโครงการ');
                    } else {
                        $addShare($recId ?: $pmId, 1.00, 'ผู้ดูแล/ผู้รับโครงการ');
                    }
                } else {
                    $succShare = $splitPct / 100.0;
                    $origPool = (100 - $splitPct) / 100.0;
                    $addShare($succId, $succShare, 'ผู้รับช่วงต่อโครงการ');
                    $handoverInCounts[$succId] = ($handoverInCounts[$succId] ?? 0) + 1;

                    $origOwners = [];
                    if ($pmId !== '' && $pmId !== $succId) {
                        $origOwners[] = $pmId;
                    }
                    if ($recId !== '' && $recId !== $succId && $recId !== $pmId) {
                        $origOwners[] = $recId;
                    }
                    foreach ($origOwners as $oid) {
                        $handoverOutCounts[$oid] = ($handoverOutCounts[$oid] ?? 0) + 1;
                    }
                    if (count($origOwners) === 2) {
                        $addShare($origOwners[0], $origPool * 0.40, 'ผู้ดูแล (ส่งต่อให้ ' . $proj['handoverToName'] . ')');
                        $addShare($origOwners[1], $origPool * 0.60, 'ผู้รับเดิม (ส่งต่อให้ ' . $proj['handoverToName'] . ')');
                    } elseif (count($origOwners) === 1) {
                        $addShare($origOwners[0], $origPool, 'ผู้ดูแล/ผู้รับเดิม (ส่งต่อให้ ' . $proj['handoverToName'] . ')');
                    }
                }

                foreach ($shares as $uid => $info) {
                    if (!isset($projStatsByUser[$uid])) {
                        $projStatsByUser[$uid] = [
                            'count'          => 0,
                            'completedCount' => 0,
                            'weightSum'      => 0.0,
                            'scoreSum'       => 0.0,
                            'onTimeSum'      => 0.0,
                            'completionSum'  => 0.0,
                            'items'          => [],
                        ];
                    }
                    $w = (float)$info['weight'];
                    $projStatsByUser[$uid]['count'] += 1;
                    if ($isDone) {
                        $projStatsByUser[$uid]['completedCount'] += 1;
                    }
                    $projStatsByUser[$uid]['weightSum'] += $w;
                    $projStatsByUser[$uid]['scoreSum'] += ($projScoreVal * $w);
                    $projStatsByUser[$uid]['onTimeSum'] += ($onTimePts * $w);
                    $projStatsByUser[$uid]['completionSum'] += ($completionPts * $w);
                    $projStatsByUser[$uid]['items'][] = [
                        'id'               => $proj['id'],
                        'name'             => $proj['name'],
                        'status'           => $proj['status'],
                        'progress'         => (int)$proj['progress'],
                        'dueDate'          => $proj['dueDate'],
                        'roleLabel'        => implode(', ', $info['roles']),
                        'kpiWeightPct'     => (int)round($w * 100),
                        'isHandedOver'     => $isHo,
                        'handoverToName'   => $proj['handoverToName'],
                        'handoverKpiSplit' => $proj['handoverKpiSplit'],
                    ];
                }
            }

            $rows = [];
            foreach ($users as $person) {
                $assigned = $tasksByAssignee[$person['id']] ?? [];
                $completed = array_filter($assigned, function ($t) { return $t['status'] === 'COMPLETED'; });
                $onTime = array_filter($completed, function ($t) { return empty($t['completedAt']) || empty($t['dueDate']) || substr((string)$t['completedAt'], 0, 10) <= substr((string)$t['dueDate'], 0, 10); });
                $rework = array_filter($assigned, function ($t) { return $t['status'] === 'REWORK'; });

                $assignedCnt = count($assigned);
                $completedCnt = count($completed);
                $completionRate = kpiPercentage($completedCnt, $assignedCnt);
                $onTimeRate = kpiPercentage(count($onTime), $completedCnt);
                $qualityRate = $assignedCnt > 0 ? max(0, 100 - kpiPercentage(count($rework), $assignedCnt)) : 0;

                $emailKey = strtolower((string)($person['email'] ?? ''));
                $totalUpdateCount = (int)($updMap[$person['id']] ?? 0) + (int)($projUpdMap[$emailKey] ?? 0);
                $updateScore = min(100, $totalUpdateCount * 20);
                $taskScore = (int)round(($onTimeRate * 0.35) + ($completionRate * 0.25) + ($qualityRate * 0.25) + ($updateScore * 0.15));

                $pStat = $projStatsByUser[$person['id']] ?? null;
                $projWeightSum = $pStat ? (float)$pStat['weightSum'] : 0.0;
                $projectScore = ($pStat && $projWeightSum > 0.0001)
                    ? (int)round($pStat['scoreSum'] / $projWeightSum)
                    : 0;
                $projOnTimeRate = ($pStat && $projWeightSum > 0.0001)
                    ? (int)round($pStat['onTimeSum'] / $projWeightSum)
                    : $onTimeRate;

                if ($assignedCnt > 0 && $projWeightSum > 0.0001) {
                    $score = (int)round(($taskScore * 0.60) + ($projectScore * 0.40));
                } elseif ($projWeightSum > 0.0001) {
                    $score = (int)round(($projectScore * 0.85) + ($updateScore * 0.15));
                    $onTimeRate = $projOnTimeRate;
                } else {
                    $score = $taskScore;
                }

                $rows[] = [
                    'user'              => sanitizeUser($person),
                    'assignedTasks'     => $assignedCnt,
                    'completedTasks'    => $completedCnt,
                    'onTimeRate'        => $onTimeRate,
                    'qualityRate'       => $qualityRate,
                    'updateScore'       => $updateScore,
                    'openIssues'        => (int)($issues[$person['email']] ?? 0),
                    'taskScore'         => $taskScore,
                    'projectScore'      => $projectScore,
                    'managedProjects'   => $pStat ? (int)$pStat['count'] : 0,
                    'completedProjects' => $pStat ? (int)$pStat['completedCount'] : 0,
                    'projectWeight'     => round($projWeightSum, 2),
                    'handoverOutCount'  => (int)($handoverOutCounts[$person['id']] ?? 0),
                    'handoverInCount'   => (int)($handoverInCounts[$person['id']] ?? 0),
                    'projectItems'      => $pStat ? $pStat['items'] : [],
                    'score'             => $score,
                ];
            }
            usort($rows, function ($a, $b) { return ($b['score'] <=> $a['score']) ?: ($b['managedProjects'] <=> $a['managedProjects']); });

            echo json_encode([
                'periodStart' => $start,
                'periodEnd'   => $end,
                'generatedBy' => $actor['email'],
                'rows'        => $rows,
            ], JSON_UNESCAPED_UNICODE);
            break;

        case 'updateStockItem':
            $actor = requireRole($pdo, ['ADMIN', 'PROJECT_MANAGER', 'STORE']);
            validateRequired($payload, ['id', 'name', 'unit']);
            $sStmt = $pdo->prepare('SELECT * FROM drd_stock_items WHERE id = ? AND isActive = 1');
            $sStmt->execute([(string)$payload['id']]);
            $before = $sStmt->fetch();
            if (!$before) {
                throw new RuntimeException('ไม่พบรายการชิ้นงาน/Product');
            }
            $itemGroup = (string)($payload['itemGroup'] ?? ($before['itemGroup'] ?? 'SPARE_PART'));
            if (!in_array($itemGroup, DRD_CONFIG['STOCK_GROUPS'], true)) {
                $itemGroup = 'SPARE_PART';
            }
            $minStock = max(0.0, (float)($payload['minimumStock'] ?? $before['minimumStock']));
            $reorderQty = array_key_exists('reorderQty', $payload) ? max(0.0, (float)$payload['reorderQty']) : (float)($before['reorderQty'] ?? 0);
            $defaultSupplier = array_key_exists('defaultSupplier', $payload) ? cleanText($payload['defaultSupplier']) : (string)($before['defaultSupplier'] ?? '');
            $unitCost = array_key_exists('unitCost', $payload) ? max(0.0, (float)$payload['unitCost']) : (float)($before['unitCost'] ?? 0);
            $pdo->prepare(
                'UPDATE drd_stock_items
                 SET itemGroup = ?, name = ?, category = ?, brand = ?, model = ?, specification = ?, unit = ?, location = ?, defaultSupplier = ?, unitCost = ?, minimumStock = ?, reorderQty = ?, note = ?
                 WHERE id = ?'
            )->execute([
                $itemGroup,
                cleanText($payload['name']),
                cleanText($payload['category'] ?? ''),
                cleanText($payload['brand'] ?? ''),
                cleanText($payload['model'] ?? ''),
                cleanText($payload['specification'] ?? ''),
                cleanText($payload['unit']),
                cleanText($payload['location'] ?? ''),
                $defaultSupplier,
                $unitCost,
                $minStock,
                $reorderQty,
                cleanText($payload['note'] ?? ''),
                $before['id'],
            ]);
            $sStmt->execute([$before['id']]);
            $after = $sStmt->fetch();
            logActivity($pdo, $actor['email'], 'STOCK_ITEM', $before['id'], 'UPDATE', 'แก้ไขรายการคลัง ' . $after['name'], $before, $after);
            echo json_encode($after, JSON_UNESCAPED_UNICODE);
            break;

        case 'syncWebCatalogToStock':
            $actor = requireRole($pdo, ['ADMIN', 'PROJECT_MANAGER', 'STORE']);
            validateRequired($payload, ['catalogType', 'webId']);
            $catalogType = strtoupper((string)$payload['catalogType']);
            $webId = (int)$payload['webId'];

            if ($catalogType === 'PRODUCT') {
                $chk = $pdo->prepare('SELECT * FROM drd_stock_items WHERE webProductId = ? AND isActive = 1 LIMIT 1');
                $chk->execute([$webId]);
                if ($existing = $chk->fetch()) {
                    echo json_encode($existing, JSON_UNESCAPED_UNICODE);
                    break;
                }
                $pStmt = $pdo->prepare("SELECT p.*, COALESCE(pc.name, 'สินค้าพร้อมขาย (Products)') AS categoryName, COALESCE(pb.name, '') AS brandName
                                        FROM product p
                                        LEFT JOIN product_category pc ON pc.id = p.product_category_id
                                        LEFT JOIN product_brand pb ON pb.id = p.product_brand_id
                                        WHERE p.id = ? LIMIT 1");
                $pStmt->execute([$webId]);
                $prod = $pStmt->fetch();
                if (!$prod) {
                    throw new RuntimeException('ไม่พบสินค้าหน้าเว็บ ID: ' . $webId);
                }
                $id = uuid4();
                $code = 'WEB-P-' . $webId;
                $qty = max(0, (float)$prod['amount_units']);
                $pdo->prepare(
                    'INSERT INTO drd_stock_items (id, itemCode, itemGroup, webProductId, name, category, brand, model, specification, unit, location, quantityOnHand, minimumStock, isActive, note)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1, ?)'
                )->execute([
                    $id, $code, 'FINISHED_PRODUCT', $webId,
                    cleanText($prod['name']), cleanText($prod['categoryName']), cleanText($prod['brandName']),
                    cleanText($prod['model_name'] ?? ''), cleanText($prod['about'] ?? ''),
                    'ชิ้น', 'คลังสินค้าหน้าเว็บ', $qty, 1, 'เชื่อมจากสินค้าหน้าเว็บหลัก #' . $webId
                ]);
            } elseif ($catalogType === 'SOLUTION') {
                $chk = $pdo->prepare('SELECT * FROM drd_stock_items WHERE webSolutionId = ? AND isActive = 1 LIMIT 1');
                $chk->execute([$webId]);
                if ($existing = $chk->fetch()) {
                    echo json_encode($existing, JSON_UNESCAPED_UNICODE);
                    break;
                }
                $sStmt = $pdo->prepare('SELECT * FROM solution WHERE id = ? LIMIT 1');
                $sStmt->execute([$webId]);
                $sol = $sStmt->fetch();
                if (!$sol) {
                    throw new RuntimeException('ไม่พบเครื่องจักร/โซลูชันหน้าเว็บ ID: ' . $webId);
                }
                $id = uuid4();
                $code = 'WEB-S-' . $webId;
                $pdo->prepare(
                    'INSERT INTO drd_stock_items (id, itemCode, itemGroup, webSolutionId, name, category, brand, model, specification, unit, location, quantityOnHand, minimumStock, isActive, note)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1, ?)'
                )->execute([
                    $id, $code, 'FINISHED_PRODUCT', $webId,
                    cleanText($sol['name']), 'เครื่องจักร/โซลูชัน (Solutions)', 'DuckRiders',
                    '', cleanText($sol['about'] ?? ''),
                    'เครื่อง', 'ฝ่ายผลิต/โชว์รูม', 0, 0, 'เชื่อมจากโซลูชันหน้าเว็บหลัก #' . $webId
                ]);
            } else {
                throw new RuntimeException('ประเภท Catalog ไม่ถูกต้อง');
            }

            $out = $pdo->prepare('SELECT * FROM drd_stock_items WHERE id = ?');
            $out->execute([$id]);
            $created = $out->fetch();
            logActivity($pdo, $actor['email'], 'STOCK_ITEM', $id, 'SYNC', 'เชื่อมสินค้าหน้าเว็บเข้า Stock: ' . $created['name'], null, $created);
            echo json_encode($created, JSON_UNESCAPED_UNICODE);
            break;

        case 'updateQuotationStatus':
            $actor = requireRole($pdo, ['ADMIN', 'PROJECT_MANAGER']);
            validateRequired($payload, ['id']);
            $id = (int)$payload['id'];
            $status = (int)($payload['status'] ?? 0);
            if (!in_array($status, [0, 1, 2], true)) {
                throw new RuntimeException('สถานะใบเสนอราคาไม่ถูกต้อง');
            }
            $quoteNumber = cleanText($payload['quote_number'] ?? '');
            if ($quoteNumber === '') {
                $quoteNumber = 'QT-' . str_pad((string)$id, 5, '0', STR_PAD_LEFT);
            }
            $adminNote = cleanText($payload['admin_note'] ?? '');
            $pdo->prepare('UPDATE quatation SET status = ?, quote_number = ?, admin_note = ?, updated_at = ? WHERE id = ?')
                ->execute([$status, substr($quoteNumber, 0, 32), $adminNote, nowTimestamp(), $id]);
            logActivity($pdo, $actor['email'], 'QUOTATION', (string)$id, 'UPDATE', 'อัปเดตสถานะใบเสนอราคา ' . $quoteNumber . ' -> ' . (DRD_LABELS['QUOTATION_STATUS'][$status] ?? $status));
            echo json_encode(['id' => $id, 'quote_number' => $quoteNumber, 'status' => $status, 'admin_note' => $adminNote], JSON_UNESCAPED_UNICODE);
            break;

        case 'updatePurchaseOrderStatus':
            $actor = requireRole($pdo, ['ADMIN', 'PROJECT_MANAGER', 'STORE']);
            validateRequired($payload, ['id']);
            $id = (int)$payload['id'];
            $status = (int)($payload['status'] ?? 0);
            if (!in_array($status, [0, 1, 2, 3, 4], true)) {
                throw new RuntimeException('สถานะใบสั่งซื้อไม่ถูกต้อง');
            }
            $tracking = cleanText($payload['tracking_number'] ?? '');
            $adminNote = cleanText($payload['admin_note'] ?? '');
            $orderNumber = cleanText($payload['order_number'] ?? '');
            if ($orderNumber !== '') {
                $pdo->prepare('UPDATE purchase_order SET status = ?, order_number = ?, tracking_number = ?, admin_note = ?, updated_at = ? WHERE id = ?')
                    ->execute([$status, substr($orderNumber, 0, 16), $tracking, $adminNote, nowTimestamp(), $id]);
            } else {
                $pdo->prepare('UPDATE purchase_order SET status = ?, tracking_number = ?, admin_note = ?, updated_at = ? WHERE id = ?')
                    ->execute([$status, $tracking, $adminNote, nowTimestamp(), $id]);
            }
            logActivity($pdo, $actor['email'], 'PURCHASE_ORDER', (string)$id, 'UPDATE', 'อัปเดตสถานะคำสั่งซื้อ #' . $id . ' -> ' . (DRD_LABELS['ORDER_STATUS'][$status] ?? $status));
            echo json_encode(['id' => $id, 'status' => $status, 'tracking_number' => $tracking, 'admin_note' => $adminNote], JSON_UNESCAPED_UNICODE);
            break;

        case 'convertToProject':
            $actor = requireRole($pdo, ['ADMIN', 'PROJECT_MANAGER']);
            validateRequired($payload, ['sourceType', 'sourceRefId']);
            $sourceType = strtoupper((string)$payload['sourceType']);
            $sourceRefId = (int)$payload['sourceRefId'];

            $dup = $pdo->prepare('SELECT * FROM drd_projects WHERE sourceType = ? AND sourceRefId = ? AND isArchived = 0 LIMIT 1');
            $dup->execute([$sourceType, $sourceRefId]);
            if ($existing = $dup->fetch()) {
                echo json_encode($existing, JSON_UNESCAPED_UNICODE);
                break;
            }

            $projName = '';
            $customerName = '';
            $desc = '';
            $budget = null;
            $qty = 1;
            $sourceLabel = '';
            $bomTargetType = null;
            $bomTargetId = null;
            $extraBomTargets = [];

            if ($sourceType === 'QUOTATION') {
                $qStmt = $pdo->prepare('SELECT q.*, COALESCE(s.name, "") AS solutionName FROM quatation q LEFT JOIN solution s ON s.id = q.solution_id WHERE q.id = ? LIMIT 1');
                $qStmt->execute([$sourceRefId]);
                $q = $qStmt->fetch();
                if (!$q) {
                    throw new RuntimeException('ไม่พบใบเสนอราคา #' . $sourceRefId);
                }
                $customerName = cleanText($q['company'] ?: $q['name']);
                $projName = 'QT-' . $sourceRefId . ': ' . ($q['solutionName'] ?: 'งานตามใบเสนอราคา (' . $customerName . ')');
                $desc = cleanText($q['detail'] ?? '');
                $sourceLabel = 'ใบเสนอราคาเว็บ #' . $sourceRefId;
                if (!empty($q['solution_id']) && (int)$q['solution_id'] > 0) {
                    $bomTargetType = 'SOLUTION';
                    $bomTargetId = (int)$q['solution_id'];
                    $extraBomTargets[] = ['targetType' => 'SOLUTION', 'targetId' => $bomTargetId, 'quantity' => 1];
                } elseif (!empty($q['items_json'])) {
                    $qItems = json_decode((string)$q['items_json'], true) ?: [];
                    foreach ($qItems as $qi) {
                        $pid = (int)($qi['id'] ?? $qi['product_id'] ?? 0);
                        $pQty = max(1, (float)($qi['amount'] ?? 1));
                        if ($pid > 0) {
                            if ($bomTargetId === null) {
                                $bomTargetType = 'PRODUCT';
                                $bomTargetId = $pid;
                                $qty = $pQty;
                            }
                            $extraBomTargets[] = ['targetType' => 'PRODUCT', 'targetId' => $pid, 'quantity' => $pQty];
                        }
                    }
                }
            } elseif ($sourceType === 'PURCHASE_ORDER') {
                $oStmt = $pdo->prepare('SELECT * FROM purchase_order WHERE id = ? LIMIT 1');
                $oStmt->execute([$sourceRefId]);
                $o = $oStmt->fetch();
                if (!$o) {
                    throw new RuntimeException('ไม่พบใบสั่งซื้อ #' . $sourceRefId);
                }
                $customerName = cleanText(trim($o['first_name'] . ' ' . $o['last_name']));
                $projName = 'PO-' . ($o['order_number'] ?: $sourceRefId) . ' (' . $customerName . ')';
                $budget = (float)$o['total_cost'];
                $desc = 'สร้างจากใบสั่งซื้อหน้าเว็บ #' . ($o['order_number'] ?: $sourceRefId) . ' โทร: ' . $o['phone'];
                $sourceLabel = 'ใบสั่งซื้อเว็บ #' . ($o['order_number'] ?: $sourceRefId);

                $opStmt = $pdo->prepare('SELECT product_id, amount FROM relate_order_product WHERE purchase_order_id = ?');
                $opStmt->execute([$sourceRefId]);
                foreach ($opStmt->fetchAll() as $op) {
                    $pid = (int)$op['product_id'];
                    $pQty = max(1, (float)$op['amount']);
                    if ($pid > 0) {
                        if ($bomTargetId === null) {
                            $bomTargetType = 'PRODUCT';
                            $bomTargetId = $pid;
                            $qty = $pQty;
                        }
                        $extraBomTargets[] = ['targetType' => 'PRODUCT', 'targetId' => $pid, 'quantity' => $pQty];
                    }
                }
            } else {
                throw new RuntimeException('sourceType ไม่ถูกต้อง');
            }

            $requestedStatus = strtoupper((string)($payload['status'] ?? 'PLANNING'));
            if (!in_array($requestedStatus, ['PLANNING', 'ACTIVE'], true)) {
                $requestedStatus = 'PLANNING';
            }
            $bomMode = strtoupper((string)($payload['bomMode'] ?? ''));
            $allocMode = ($bomMode === 'ISSUE' || ($bomMode === '' && $requestedStatus === 'ACTIVE')) ? 'ISSUE' : 'RESERVE';

            $pdo->beginTransaction();
            $projId = uuid4();
            $startDate = date('Y-m-d');
            $dueDate = date('Y-m-d', strtotime('+14 days'));
            $pdo->prepare(
                "INSERT INTO drd_projects (id, name, drawingNo, customerId, customerName, projectType, source, sourceType, sourceRefId, bomTargetType, bomTargetId, bomAutoDeduct, bomStatus, status, priority, health, projectManagerEmail, startDate, dueDate, deliveryDate, quantity, unit, budget, currency, estimatedHours, progress, description, driveFolderUrl, isArchived, projectManagerId, projectManagerName)
                 VALUES (?, ?, '', '', ?, 'งานผลิต/ส่งมอบ', ?, ?, ?, ?, ?, 1, 'NONE', ?, 'HIGH', 'GREEN', ?, ?, ?, NULL, ?, 'ชุด', ?, 'THB', 0, 0, ?, '', 0, ?, ?)"
            )->execute([
                $projId, $projName, $customerName, $sourceLabel, $sourceType, $sourceRefId,
                $bomTargetType, $bomTargetId, $requestedStatus,
                $actor['email'], $startDate, $dueDate, $qty, $budget, $desc,
                $actor['id'], $actor['fullName'] ?: $actor['email']
            ]);

            $taskId = uuid4();
            $pdo->prepare(
                "INSERT INTO drd_tasks (id, projectId, title, phase, description, status, priority, assigneeEmail, reviewerEmail, startDate, dueDate, estimatedHours, actualHours, progress, isBlocked, blockerSummary, dependencyTaskId, targetQuantity, completedQuantity, unit, assigneeId, assigneeName)
                 VALUES (?, ?, 'ตรวจสอบสเปคและเตรียมชิ้นงาน/อะไหล่', 'Phase 1: เตรียมการ', ?, 'NOT_STARTED', 'HIGH', ?, ?, ?, ?, 8, 0, 0, 0, '', '', 1, 0, 'ชุด', ?, ?)"
            )->execute([
                $taskId, $projId, $desc, $actor['email'], $actor['email'], $startDate, $dueDate,
                $actor['id'], $actor['fullName'] ?: $actor['email']
            ]);

            if ($sourceType === 'QUOTATION') {
                $pdo->prepare('UPDATE quatation SET status = 1, updated_at = ? WHERE id = ? AND status = 0')->execute([nowTimestamp(), $sourceRefId]);
            }

            $pOut = $pdo->prepare('SELECT * FROM drd_projects WHERE id = ?');
            $pOut->execute([$projId]);
            $createdProj = $pOut->fetch();

            $bomAllocation = null;
            if ($extraBomTargets && $bomMode !== 'NONE') {
                $bomAllocation = syncProjectBomAllocation($pdo, $actor, $createdProj, $allocMode, $extraBomTargets, true);
                $pOut->execute([$projId]);
                $createdProj = $pOut->fetch();
            }

            logActivity($pdo, $actor['email'], 'PROJECT', $projId, 'CONVERT', 'แปลง ' . $sourceLabel . ' เป็นโครงการ ' . $projName, null, $createdProj);
            $pdo->commit();

            if ($bomAllocation !== null) {
                $createdProj['bomAllocation'] = $bomAllocation;
            }
            echo json_encode($createdProj, JSON_UNESCAPED_UNICODE);
            break;

        case 'saveBomItem':
            $actor = requireRole($pdo, ['ADMIN', 'PROJECT_MANAGER', 'STORE']);
            $saved = saveBomItemRecord($pdo, $actor, $payload);
            echo json_encode($saved, JSON_UNESCAPED_UNICODE);
            break;

        case 'deleteBomItem':
            $actor = requireRole($pdo, ['ADMIN', 'PROJECT_MANAGER', 'STORE']);
            validateRequired($payload, ['id']);
            deleteBomItemRecord($pdo, $actor, (string)$payload['id']);
            echo json_encode(['ok' => true], JSON_UNESCAPED_UNICODE);
            break;

        case 'reserveProjectBom':
            $actor = requireRole($pdo, ['ADMIN', 'PROJECT_MANAGER', 'STORE']);
            validateRequired($payload, ['projectId']);
            $pdo->beginTransaction();
            $pStmt = $pdo->prepare('SELECT * FROM drd_projects WHERE id = ?');
            $pStmt->execute([(string)$payload['projectId']]);
            $project = $pStmt->fetch();
            if (!$project) {
                throw new RuntimeException('ไม่พบโครงการ');
            }
            $result = syncProjectBomAllocation($pdo, $actor, $project, 'RESERVE', [], true);
            $pStmt->execute([$project['id']]);
            $updatedProject = $pStmt->fetch();
            $pdo->commit();
            echo json_encode(['project' => $updatedProject, 'allocation' => $result], JSON_UNESCAPED_UNICODE);
            break;

        case 'issueProjectBom':
            $actor = requireRole($pdo, ['ADMIN', 'PROJECT_MANAGER', 'STORE']);
            validateRequired($payload, ['projectId']);
            $allowPartial = (bool)($payload['allowPartial'] ?? false);
            $pdo->beginTransaction();
            $pStmt = $pdo->prepare('SELECT * FROM drd_projects WHERE id = ?');
            $pStmt->execute([(string)$payload['projectId']]);
            $project = $pStmt->fetch();
            if (!$project) {
                throw new RuntimeException('ไม่พบโครงการ');
            }
            $result = syncProjectBomAllocation($pdo, $actor, $project, 'ISSUE', [], $allowPartial);
            $pStmt->execute([$project['id']]);
            $updatedProject = $pStmt->fetch();
            $pdo->commit();
            echo json_encode(['project' => $updatedProject, 'allocation' => $result], JSON_UNESCAPED_UNICODE);
            break;

        case 'saveSparePartOrder':
            $actor = requireRole($pdo, ['ADMIN', 'PROJECT_MANAGER', 'STORE']);
            $pdo->beginTransaction();
            $createdOrder = saveManualSparePartOrder($pdo, $actor, $payload);
            $pdo->commit();
            echo json_encode($createdOrder, JSON_UNESCAPED_UNICODE);
            break;

        case 'updateSparePartOrderStatus':
            $actor = requireRole($pdo, ['ADMIN', 'PROJECT_MANAGER', 'STORE']);
            $pdo->beginTransaction();
            $updatedOrder = updateSparePartOrderStatusRecord($pdo, $actor, $payload);
            $pdo->commit();
            echo json_encode($updatedOrder, JSON_UNESCAPED_UNICODE);
            break;

        case 'receiveSparePartOrder':
            $actor = requireRole($pdo, ['ADMIN', 'PROJECT_MANAGER', 'STORE']);
            $pdo->beginTransaction();
            $receivedOrder = receiveSparePartOrderRecord($pdo, $actor, $payload);
            $pdo->commit();
            echo json_encode($receivedOrder, JSON_UNESCAPED_UNICODE);
            break;

        case 'generateLowStockPurchaseOrders':
            $actor = requireRole($pdo, ['ADMIN', 'PROJECT_MANAGER', 'STORE']);
            $pdo->beginTransaction();
            $orders = generateLowStockPurchaseOrders($pdo, $actor);
            $pdo->commit();
            echo json_encode(['createdCount' => count($orders), 'orders' => $orders], JSON_UNESCAPED_UNICODE);
            break;

        case 'quickUpdateProjectProgress':
            $actor = requireRole($pdo, ['ADMIN', 'PROJECT_MANAGER', 'TEAM_LEADER']);
            validateRequired($payload, ['id']);
            $id = (string)$payload['id'];
            $pStmt = $pdo->prepare('SELECT * FROM drd_projects WHERE id = ?');
            $pStmt->execute([$id]);
            $project = $pStmt->fetch();
            if (!$project) {
                throw new RuntimeException('ไม่พบโครงการ');
            }
            if (!canManageProject($actor, $project)) {
                throw new RuntimeException('คุณไม่มีสิทธิ์อัปเดตโครงการนี้');
            }

            $requestedStatus = !empty($payload['status']) ? (string)$payload['status'] : (string)$project['status'];
            if (!in_array($requestedStatus, DRD_CONFIG['PROJECT_STATUS'], true)) {
                throw new RuntimeException('สถานะโครงการไม่ถูกต้อง');
            }

            $priority = (!empty($payload['priority']) && in_array($payload['priority'], DRD_CONFIG['PRIORITIES'], true))
                ? (string)$payload['priority']
                : (string)$project['priority'];
            $dueDate = array_key_exists('dueDate', $payload) && trim((string)$payload['dueDate']) !== ''
                ? cleanDate($payload['dueDate'])
                : ($project['dueDate'] ?? null);
            if (!$dueDate) {
                throw new RuntimeException('รูปแบบกำหนดส่งไม่ถูกต้อง');
            }
            $deliveryDate = array_key_exists('deliveryDate', $payload)
                ? cleanDate($payload['deliveryDate'])
                : ($project['deliveryDate'] ?? null);
            if ($requestedStatus === 'DELIVERED' && !$deliveryDate) {
                $deliveryDate = date('Y-m-d');
            }

            $tStmt = $pdo->prepare('SELECT * FROM drd_tasks WHERE projectId = ?');
            $tStmt->execute([$id]);
            $taskRows = $tStmt->fetchAll();

            $requestedProgress = array_key_exists('progress', $payload) && $payload['progress'] !== '' && $payload['progress'] !== null
                ? max(0, min(100, (int)$payload['progress']))
                : (int)($project['progress'] ?? 0);
            $calcProgress = $taskRows
                ? (int)round(array_sum(array_map(function ($t) { return (int)$t['progress']; }, $taskRows)) / count($taskRows))
                : $requestedProgress;

            if ($requestedStatus === 'DELIVERED' && $calcProgress < 100) {
                throw new RuntimeException('ยังตั้งเป็นส่งงานให้ลูกค้าแล้วไม่ได้ เพราะความคืบหน้ายังไม่ครบ 100%');
            }

            $description = array_key_exists('description', $payload)
                ? cleanText($payload['description'])
                : (string)($project['description'] ?? '');
            $progressNote = cleanText($payload['progressNote'] ?? '');
            $estimatedHours = array_key_exists('estimatedHours', $payload) && $payload['estimatedHours'] !== ''
                ? max(0.0, (float)$payload['estimatedHours'])
                : (float)($project['estimatedHours'] ?? 0);

            $own = resolveProjectOwnershipAndHandover($pdo, $payload, $actor, $project);

            $nextHealth = projectHealth([
                'status'  => $requestedStatus,
                'dueDate' => $dueDate,
            ], $taskRows);
            $closedAt = in_array($requestedStatus, ['COMPLETED', 'DELIVERED', 'CANCELLED'], true)
                ? ($project['closedAt'] ?: date('Y-m-d H:i:s'))
                : null;

            $pdo->beginTransaction();
            $pdo->prepare(
                'UPDATE drd_projects
                 SET status = ?, priority = ?, health = ?, progress = ?, dueDate = ?, deliveryDate = ?, estimatedHours = ?, description = ?, closedAt = ?,
                     projectManagerId = ?, projectManagerName = ?, projectManagerEmail = ?,
                     assigneeUserId = ?, assigneeUserName = ?, assigneeUserEmail = ?,
                     isHandedOver = ?, handoverToUserId = ?, handoverToName = ?, handoverToEmail = ?, handoverNote = ?, handedOverAt = ?, handoverKpiSplit = ?
                 WHERE id = ?'
            )->execute([
                $requestedStatus,
                $priority,
                $nextHealth,
                $calcProgress,
                $dueDate,
                $deliveryDate,
                $estimatedHours,
                $description,
                $closedAt,
                $own['projectManagerId'],
                $own['projectManagerName'],
                $own['projectManagerEmail'],
                $own['assigneeUserId'],
                $own['assigneeUserName'],
                $own['assigneeUserEmail'],
                $own['isHandedOver'],
                $own['handoverToUserId'],
                $own['handoverToName'],
                $own['handoverToEmail'],
                $own['handoverNote'],
                $own['handedOverAt'],
                $own['handoverKpiSplit'],
                $id,
            ]);

            $pStmt->execute([$id]);
            $refreshed = $pStmt->fetch();

            $bomAllocation = null;
            $bomAutoDeduct = (int)($refreshed['bomAutoDeduct'] ?? 1);
            if ($requestedStatus === 'CANCELLED') {
                $bomAllocation = syncProjectBomAllocation($pdo, $actor, $refreshed, 'RELEASE');
            } elseif ($bomAutoDeduct === 1 && $requestedStatus === 'ACTIVE' && !empty($refreshed['bomTargetType']) && !empty($refreshed['bomTargetId'])) {
                $bomAllocation = syncProjectBomAllocation($pdo, $actor, $refreshed, 'ISSUE', [], true);
            }
            $pStmt->execute([$id]);
            $refreshed = $pStmt->fetch();

            $statusLabel = DRD_LABELS['PROJECT_STATUS'][$requestedStatus] ?? $requestedStatus;
            $logSummary = 'อัปเดตความคืบหน้า ' . $calcProgress . '% (' . $statusLabel . ')';
            if ($own['isHandedOver'] === 1) {
                $logSummary .= ' · ส่งต่อให้ ' . $own['handoverToName'] . ' (KPI ' . $own['handoverKpiSplit'] . '%)';
            }
            if ($progressNote !== '') {
                $logSummary .= ' — ' . $progressNote;
            }
            logActivity($pdo, $actor['email'], 'PROJECT', $id, 'PROGRESS', $logSummary, $project, $refreshed);
            if ($own['handoverChanged'] && $own['isHandedOver'] === 1) {
                logActivity($pdo, $actor['email'], 'PROJECT', $id, 'HANDOVER', 'ส่งต่อโครงการให้ ' . $own['handoverToName'] . ' (สัดส่วน KPI ' . $own['handoverKpiSplit'] . '%)' . ($own['handoverNote'] !== '' ? (' — ' . $own['handoverNote']) : ''));
                if ($own['handoverToEmail'] !== '') {
                    notifyUser($pdo, $own['handoverToEmail'], 'PROJECT_HANDOVER', 'ได้รับส่งต่อโครงการ', $refreshed['name'] . ($own['handoverNote'] !== '' ? (' — ' . $own['handoverNote']) : ''), 'PROJECT', $id);
                }
            }
            $pdo->commit();

            $out = normalizeProjectRow($refreshed, $taskRows, $actor['role']);
            if ($bomAllocation !== null) {
                $out['bomAllocation'] = $bomAllocation;
            }
            echo json_encode($out, JSON_UNESCAPED_UNICODE);
            break;

        case 'batchCreateTasks':
            $actor = requireRole($pdo, ['ADMIN', 'PROJECT_MANAGER', 'TEAM_LEADER']);
            validateRequired($payload, ['projectId']);
            $projectId = (string)$payload['projectId'];
            $pStmt = $pdo->prepare('SELECT * FROM drd_projects WHERE id = ?');
            $pStmt->execute([$projectId]);
            $project = $pStmt->fetch();
            if (!$project) {
                throw new RuntimeException('ไม่พบโครงการ');
            }
            if (!canManageProject($actor, $project)) {
                throw new RuntimeException('คุณไม่มีสิทธิ์เพิ่มงานในโครงการนี้');
            }

            $items = is_array($payload['tasks'] ?? null) ? array_slice($payload['tasks'], 0, 20) : [];
            if (!$items) {
                throw new RuntimeException('กรุณาระบุรายการงานอย่างน้อย 1 รายการ');
            }

            $pdo->beginTransaction();
            $createdTasks = [];
            $insertStmt = $pdo->prepare(
                "INSERT INTO drd_tasks (id, projectId, title, phase, description, status, priority, assigneeEmail, reviewerEmail, startDate, dueDate, estimatedHours, actualHours, progress, isBlocked, blockerSummary, dependencyTaskId, targetQuantity, completedQuantity, unit, assigneeId, assigneeName)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0, 0, 0, '', '', ?, 0, ?, ?, ?)"
            );
            $tFetch = $pdo->prepare('SELECT * FROM drd_tasks WHERE id = ?');

            foreach ($items as $item) {
                if (!is_array($item)) {
                    continue;
                }
                $title = cleanText($item['title'] ?? '');
                if ($title === '') {
                    continue;
                }
                $assigneeId = trim((string)($item['assigneeId'] ?? ''));
                $assignee = $assigneeId !== '' ? findEmployee($pdo, $assigneeId) : null;
                if (!$assignee) {
                    $assignee = findEmployee($pdo, (string)($project['projectManagerId'] ?? '')) ?: $actor;
                }
                $dueDate = cleanDate($item['dueDate'] ?? '') ?: ($project['dueDate'] ?: date('Y-m-d', strtotime('+7 days')));
                $startDate = cleanDate($item['startDate'] ?? '') ?: ($project['startDate'] ?: date('Y-m-d'));
                $priority = in_array($item['priority'] ?? '', DRD_CONFIG['PRIORITIES'], true) ? $item['priority'] : 'MEDIUM';
                $status = in_array($item['status'] ?? '', DRD_CONFIG['TASK_STATUS'], true) ? $item['status'] : 'NOT_STARTED';
                $taskId = uuid4();

                $insertStmt->execute([
                    $taskId,
                    $projectId,
                    $title,
                    cleanText($item['phase'] ?? ''),
                    cleanText($item['description'] ?? ''),
                    $status,
                    $priority,
                    $assignee['email'] ?? '',
                    $actor['email'] ?? '',
                    $startDate,
                    $dueDate,
                    max(0.0, (float)($item['estimatedHours'] ?? 0)),
                    max(0.0, (float)($item['targetQuantity'] ?? 0)),
                    cleanText($item['unit'] ?? '') ?: ($project['unit'] ?: 'ชิ้น'),
                    $assignee['id'],
                    $assignee['fullName'] ?: ($assignee['email'] ?? ''),
                ]);
                $tFetch->execute([$taskId]);
                $createdTasks[] = normalizeTaskRow($tFetch->fetch(), $project);
            }

            if (!$createdTasks) {
                throw new RuntimeException('ไม่มีรายการงานที่ถูกต้องสำหรับบันทึก');
            }

            refreshProjectProgress($pdo, $projectId);
            $pStmt->execute([$projectId]);
            $updatedProject = $pStmt->fetch();
            $allTaskStmt = $pdo->prepare('SELECT * FROM drd_tasks WHERE projectId = ?');
            $allTaskStmt->execute([$projectId]);
            $allProjectTasks = $allTaskStmt->fetchAll();

            logActivity(
                $pdo,
                $actor['email'],
                'PROJECT',
                $projectId,
                'BATCH_CREATE_TASKS',
                'เพิ่ม ' . count($createdTasks) . ' Task เข้าโครงการ ' . $project['name'],
                null,
                ['count' => count($createdTasks)]
            );
            $pdo->commit();

            echo json_encode([
                'tasks'   => $createdTasks,
                'project' => normalizeProjectRow($updatedProject, $allProjectTasks, $actor['role']),
            ], JSON_UNESCAPED_UNICODE);
            break;

        case 'getProjectUpdates':
            $user = getCurrentUser($pdo);
            validateRequired($payload, ['projectId']);
            $projectId = (string)$payload['projectId'];
            $visible = getVisibleProjects($pdo, $user);
            $found = false;
            foreach ($visible as $vp) {
                if ($vp['id'] === $projectId) {
                    $found = true;
                    break;
                }
            }
            if (!$found) {
                throw new RuntimeException('ไม่พบโครงการหรือไม่มีสิทธิ์เข้าถึง');
            }

            $logStmt = $pdo->prepare(
                "SELECT id, actorEmail, action, summary, createdAt
                 FROM drd_activity_log
                 WHERE entityType = 'PROJECT' AND entityId = ?
                 ORDER BY createdAt DESC
                 LIMIT 20"
            );
            $logStmt->execute([$projectId]);
            $logs = $logStmt->fetchAll();

            $taskUpdates = [];
            try {
                $tuStmt = $pdo->prepare(
                    "SELECT tu.id, tu.taskId, t.title AS taskTitle, tu.progress, tu.status, tu.actualHoursAdded, tu.note, tu.quantityCompletedAdded, tu.completedQuantity, tu.reportedByName, tu.authorEmail, tu.createdAt
                     FROM drd_task_updates tu
                     INNER JOIN drd_tasks t ON t.id = tu.taskId
                     WHERE t.projectId = ?
                     ORDER BY tu.createdAt DESC
                     LIMIT 20"
                );
                $tuStmt->execute([$projectId]);
                $taskUpdates = $tuStmt->fetchAll();
            } catch (Throwable $e) {
                $taskUpdates = [];
            }

            echo json_encode([
                'logs'        => $logs,
                'taskUpdates' => $taskUpdates,
            ], JSON_UNESCAPED_UNICODE);
            break;

        // ============================================================
        // SCHEDULE PLAN, SERIAL, SUPPLIER, DO, SERVICE REPORT, LABELS
        // ============================================================
        case 'previewNextCode':
            $user = requireRole($pdo, ['ADMIN', 'PROJECT_MANAGER', 'TEAM_LEADER', 'STORE']);
            $kind = (string)($payload['kind'] ?? 'PROJECT');
            $refDate = cleanDate($payload['refDate'] ?? '') ?: date('Y-m-d');
            echo json_encode(drdNextSequenceNumber($pdo, $kind, $refDate, false), JSON_UNESCAPED_UNICODE);
            break;

        case 'inlineUpdateJob':
            $actor = requireRole($pdo, ['ADMIN', 'PROJECT_MANAGER', 'TEAM_LEADER', 'STORE']);
            validateRequired($payload, ['id']);
            $id = (string)$payload['id'];
            $pStmt = $pdo->prepare('SELECT * FROM drd_projects WHERE id = ?');
            $pStmt->execute([$id]);
            $project = $pStmt->fetch();
            if (!$project) {
                throw new RuntimeException('ไม่พบโครงการ/งานที่ต้องการแก้ไข');
            }
            $updates = [];
            $params = [];
            if (array_key_exists('status', $payload)) {
                $st = strtoupper(trim((string)$payload['status']));
                if (!in_array($st, DRD_CONFIG['PROJECT_STATUS'], true)) {
                    throw new RuntimeException('สถานะไม่ถูกต้อง');
                }
                $updates[] = 'status = ?';
                $params[] = $st;
                if (in_array($st, ['COMPLETED', 'DELIVERED'], true)) {
                    $updates[] = 'progress = 100';
                    $updates[] = 'closedAt = ?';
                    $params[] = $project['closedAt'] ?: nowTimestamp();
                } else {
                    $updates[] = 'closedAt = NULL';
                }
            }
            if (array_key_exists('jobCategory', $payload)) {
                $updates[] = 'jobCategory = ?';
                $params[] = normalizeJobCategory((string)$payload['jobCategory']);
            }
            if (array_key_exists('poNumber', $payload)) {
                $updates[] = 'poNumber = ?';
                $params[] = cleanText($payload['poNumber']);
            }
            if (array_key_exists('foremanName', $payload)) {
                $updates[] = 'foremanName = ?';
                $params[] = cleanText($payload['foremanName']);
            }
            if (array_key_exists('foremanUserId', $payload)) {
                $updates[] = 'foremanUserId = ?';
                $params[] = cleanText($payload['foremanUserId']);
            }
            if (array_key_exists('poDate', $payload)) {
                $updates[] = 'poDate = ?';
                $params[] = cleanDate($payload['poDate']);
            }
            if (array_key_exists('dueDate', $payload)) {
                $dd = cleanDate($payload['dueDate']);
                if ($dd) {
                    $updates[] = 'dueDate = ?';
                    $params[] = $dd;
                    $updates[] = 'deliveryDate = ?';
                    $params[] = $dd;
                }
            }
            if (array_key_exists('actualDeliveryDate', $payload)) {
                $updates[] = 'actualDeliveryDate = ?';
                $params[] = cleanDate($payload['actualDeliveryDate']);
            }
            if (array_key_exists('budget', $payload) && canViewProjectBudget((string)$actor['role'])) {
                $rawB = str_replace([',', ' '], '', trim((string)$payload['budget']));
                $updates[] = 'budget = ?';
                $params[] = ($rawB === '' ? null : (float)$rawB);
            }
            if (array_key_exists('excelStatusNote', $payload)) {
                $updates[] = 'excelStatusNote = ?';
                $params[] = cleanText($payload['excelStatusNote']);
            }
            if (array_key_exists('name', $payload) && trim((string)$payload['name']) !== '') {
                $updates[] = 'name = ?';
                $params[] = cleanText($payload['name']);
            }
            if (!$updates) {
                throw new RuntimeException('ไม่มีฟิลด์ที่ต้องการอัปเดต');
            }
            $updates[] = 'updatedAt = ?';
            $params[] = nowTimestamp();
            $params[] = $id;
            $pdo->prepare('UPDATE drd_projects SET ' . implode(', ', $updates) . ' WHERE id = ?')->execute($params);
            $pStmt->execute([$id]);
            $after = $pStmt->fetch();
            $tStmt = $pdo->prepare('SELECT * FROM drd_tasks WHERE projectId = ?');
            $tStmt->execute([$id]);
            $taskRows = $tStmt->fetchAll();
            logActivity($pdo, $actor['email'], 'PROJECT', $id, 'INLINE_UPDATE', 'แก้ไขด่วนในตาราง ' . ($after['jobCode'] ?: $after['name']), $project, $after);
            echo json_encode(normalizeProjectRow($after, $taskRows, $actor['role']), JSON_UNESCAPED_UNICODE);
            break;

        case 'saveCompanyHoliday':
            $actor = requireRole($pdo, ['ADMIN', 'PROJECT_MANAGER']);
            validateRequired($payload, ['holidayDate', 'title']);
            $hDate = cleanDate($payload['holidayDate']);
            if (!$hDate) {
                throw new RuntimeException('รูปแบบวันที่ไม่ถูกต้อง');
            }
            $title = cleanText($payload['title']);
            $st = $pdo->prepare('SELECT id FROM drd_company_holidays WHERE holidayDate = ? LIMIT 1');
            $st->execute([$hDate]);
            $ex = $st->fetch();
            if ($ex) {
                $pdo->prepare('UPDATE drd_company_holidays SET title = ?, isActive = 1 WHERE id = ?')->execute([$title, $ex['id']]);
            } else {
                $pdo->prepare('INSERT INTO drd_company_holidays (id, holidayDate, title, isActive, createdAt) VALUES (?, ?, ?, 1, ?)')->execute([uuid4(), $hDate, $title, nowTimestamp()]);
            }
            echo json_encode(['holidays' => getCompanyHolidays($pdo)], JSON_UNESCAPED_UNICODE);
            break;

        case 'deleteCompanyHoliday':
            $actor = requireRole($pdo, ['ADMIN', 'PROJECT_MANAGER']);
            validateRequired($payload, ['id']);
            $pdo->prepare('DELETE FROM drd_company_holidays WHERE id = ?')->execute([(string)$payload['id']]);
            echo json_encode(['holidays' => getCompanyHolidays($pdo)], JSON_UNESCAPED_UNICODE);
            break;

        case 'saveMachineSerial':
            $actor = requireRole($pdo, ['ADMIN', 'PROJECT_MANAGER', 'TEAM_LEADER', 'STORE']);
            $id = cleanText($payload['id'] ?? '');
            $pdo->beginTransaction();
            $serialNo = strtoupper(cleanText($payload['serialNo'] ?? ''));
            if ($serialNo === '') {
                $serialNo = generateDrdSequenceCode($pdo, 'SERIAL', cleanDate($payload['poDate'] ?? '') ?: date('Y-m-d'));
            } elseif (preg_match('/^(\d{3})\d{4}$/', $serialNo, $sm)) {
                syncDrdSequenceHighWaterMark($pdo, 'MC_SERIAL_GLOBAL', (int)$sm[1]);
            }
            $status = in_array(strtoupper((string)($payload['status'] ?? '')), ['RESERVED', 'IN_PRODUCTION', 'COMPLETED', 'DELIVERED'], true)
                ? strtoupper((string)$payload['status'])
                : 'IN_PRODUCTION';
            $fields = [
                $serialNo,
                cleanText($payload['machineName'] ?? ''),
                cleanText($payload['machineCode'] ?? ''),
                cleanText($payload['projectId'] ?? '') ?: null,
                cleanText($payload['customerId'] ?? '') ?: null,
                cleanText($payload['customerName'] ?? ''),
                cleanText($payload['poNumber'] ?? ''),
                cleanDate($payload['poDate'] ?? ''),
                cleanText($payload['deliveryLabel'] ?? ''),
                $status,
                cleanText($payload['note'] ?? ''),
            ];
            if ($id !== '') {
                $fields[] = nowTimestamp();
                $fields[] = $id;
                $pdo->prepare(
                    'UPDATE drd_machine_serials SET serialNo=?, machineName=?, machineCode=?, projectId=?, customerId=?, customerName=?, poNumber=?, poDate=?, deliveryLabel=?, status=?, note=?, updatedAt=? WHERE id=?'
                )->execute($fields);
            } else {
                $id = uuid4();
                array_unshift($fields, $id);
                $fields[] = nowTimestamp();
                $fields[] = nowTimestamp();
                $pdo->prepare(
                    'INSERT INTO drd_machine_serials (id, serialNo, machineName, machineCode, projectId, customerId, customerName, poNumber, poDate, deliveryLabel, status, note, createdAt, updatedAt) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)'
                )->execute($fields);
            }
            logActivity($pdo, $actor['email'], 'MACHINE_SERIAL', $id, 'SAVE', 'บันทึก Serial No. ' . $serialNo);
            $pdo->commit();
            echo json_encode(['machineSerials' => getMachineSerials($pdo)], JSON_UNESCAPED_UNICODE);
            break;

        case 'reserveMachineSerials':
            $actor = requireRole($pdo, ['ADMIN', 'PROJECT_MANAGER', 'TEAM_LEADER']);
            $count = max(1, min(20, (int)($payload['count'] ?? 1)));
            $refDate = cleanDate($payload['refDate'] ?? '') ?: date('Y-m-d');
            $created = [];
            $pdo->beginTransaction();
            for ($i = 0; $i < $count; $i++) {
                $sn = generateDrdSequenceCode($pdo, 'SERIAL', $refDate);
                $pdo->prepare(
                    "INSERT INTO drd_machine_serials (id, serialNo, machineName, machineCode, customerName, poNumber, deliveryLabel, status, note, createdAt, updatedAt)
                     VALUES (?, ?, '', '', '', '', '', 'RESERVED', ?, ?, ?)"
                )->execute([uuid4(), $sn, cleanText($payload['note'] ?? 'จองเลข Serial ล่วงหน้า'), nowTimestamp(), nowTimestamp()]);
                $created[] = $sn;
            }
            logActivity($pdo, $actor['email'], 'MACHINE_SERIAL', implode(',', $created), 'RESERVE', 'จองเลข Serial ' . count($created) . ' เลข');
            $pdo->commit();
            echo json_encode(['created' => $created, 'machineSerials' => getMachineSerials($pdo)], JSON_UNESCAPED_UNICODE);
            break;

        case 'deleteMachineSerial':
            $actor = requireRole($pdo, ['ADMIN', 'PROJECT_MANAGER']);
            validateRequired($payload, ['id']);
            $pdo->prepare('DELETE FROM drd_machine_serials WHERE id = ?')->execute([(string)$payload['id']]);
            echo json_encode(['machineSerials' => getMachineSerials($pdo)], JSON_UNESCAPED_UNICODE);
            break;

        case 'saveSupplier':
            $actor = requireRole($pdo, ['ADMIN', 'PROJECT_MANAGER', 'STORE']);
            validateRequired($payload, ['name']);
            $id = cleanText($payload['id'] ?? '');
            $creditStatus = strtoupper(trim((string)($payload['creditStatus'] ?? 'CASH_NO_CREDIT'))) === 'CREDIT' ? 'CREDIT' : 'CASH_NO_CREDIT';
            $creditDays = $creditStatus === 'CREDIT' ? max(0, (int)($payload['creditDays'] ?? 30)) : 0;
            if ($id !== '') {
                $pdo->prepare(
                    'UPDATE drd_suppliers SET name=?, specialty=?, creditStatus=?, creditDays=?, contactName=?, phone=?, address=?, taxId=?, note=?, updatedAt=? WHERE id=?'
                )->execute([
                    cleanText($payload['name']),
                    cleanText($payload['specialty'] ?? ''),
                    $creditStatus,
                    $creditDays,
                    cleanText($payload['contactName'] ?? ''),
                    cleanText($payload['phone'] ?? ''),
                    cleanText($payload['address'] ?? ''),
                    cleanText($payload['taxId'] ?? ''),
                    cleanText($payload['note'] ?? ''),
                    nowTimestamp(),
                    $id,
                ]);
            } else {
                $id = uuid4();
                $pdo->prepare(
                    'INSERT INTO drd_suppliers (id, name, specialty, creditStatus, creditDays, contactName, phone, address, taxId, note, isActive, createdAt, updatedAt) VALUES (?,?,?,?,?,?,?,?,?,?,1,?,?)'
                )->execute([
                    $id,
                    cleanText($payload['name']),
                    cleanText($payload['specialty'] ?? ''),
                    $creditStatus,
                    $creditDays,
                    cleanText($payload['contactName'] ?? ''),
                    cleanText($payload['phone'] ?? ''),
                    cleanText($payload['address'] ?? ''),
                    cleanText($payload['taxId'] ?? ''),
                    cleanText($payload['note'] ?? ''),
                    nowTimestamp(),
                    nowTimestamp(),
                ]);
            }
            logActivity($pdo, $actor['email'], 'SUPPLIER', $id, 'SAVE', 'บันทึกซัพพลายเออร์ ' . cleanText($payload['name']));
            echo json_encode(['suppliers' => getSuppliers($pdo)], JSON_UNESCAPED_UNICODE);
            break;

        case 'toggleSupplierStatus':
            $actor = requireRole($pdo, ['ADMIN', 'PROJECT_MANAGER', 'STORE']);
            validateRequired($payload, ['id']);
            $id = (string)$payload['id'];
            $st = $pdo->prepare('SELECT isActive FROM drd_suppliers WHERE id = ?');
            $st->execute([$id]);
            $cur = $st->fetch();
            if (!$cur) {
                throw new RuntimeException('ไม่พบซัพพลายเออร์');
            }
            $pdo->prepare('UPDATE drd_suppliers SET isActive = ?, updatedAt = ? WHERE id = ?')->execute([(int)$cur['isActive'] ? 0 : 1, nowTimestamp(), $id]);
            echo json_encode(['suppliers' => getSuppliers($pdo)], JSON_UNESCAPED_UNICODE);
            break;

        case 'saveCustomer':
            $actor = requireRole($pdo, ['ADMIN', 'PROJECT_MANAGER', 'STORE']);
            validateRequired($payload, ['name']);
            $id = cleanText($payload['id'] ?? '');
            $aliases = is_array($payload['aliases'] ?? null) ? array_values(array_filter(array_map('trim', $payload['aliases']))) : [];
            $labelTpl = strtoupper(trim((string)($payload['labelTemplate'] ?? 'STANDARD')));
            if (!array_key_exists($labelTpl, drdBarcodeTemplates())) {
                $labelTpl = 'STANDARD';
            }
            if ($id !== '') {
                $pdo->prepare(
                    'UPDATE drd_customers SET name=?, shortCode=?, aliasesJson=?, contactName=?, phone=?, fax=?, email=?, taxId=?, address=?, placeDelivery=?, labelTemplate=?, updatedAt=? WHERE id=?'
                )->execute([
                    cleanText($payload['name']),
                    cleanText($payload['shortCode'] ?? ''),
                    json_encode($aliases, JSON_UNESCAPED_UNICODE),
                    cleanText($payload['contactName'] ?? ''),
                    cleanText($payload['phone'] ?? ''),
                    cleanText($payload['fax'] ?? ''),
                    cleanEmail($payload['email'] ?? ''),
                    cleanText($payload['taxId'] ?? ''),
                    cleanText($payload['address'] ?? ''),
                    cleanText($payload['placeDelivery'] ?? ''),
                    $labelTpl,
                    nowTimestamp(),
                    $id,
                ]);
            } else {
                $id = uuid4();
                $pdo->prepare(
                    'INSERT INTO drd_customers (id, name, shortCode, aliasesJson, contactName, phone, fax, email, taxId, address, placeDelivery, labelTemplate, isActive, createdAt, updatedAt) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,1,?,?)'
                )->execute([
                    $id,
                    cleanText($payload['name']),
                    cleanText($payload['shortCode'] ?? ''),
                    json_encode($aliases, JSON_UNESCAPED_UNICODE),
                    cleanText($payload['contactName'] ?? ''),
                    cleanText($payload['phone'] ?? ''),
                    cleanText($payload['fax'] ?? ''),
                    cleanEmail($payload['email'] ?? ''),
                    cleanText($payload['taxId'] ?? ''),
                    cleanText($payload['address'] ?? ''),
                    cleanText($payload['placeDelivery'] ?? ''),
                    $labelTpl,
                    nowTimestamp(),
                    nowTimestamp(),
                ]);
            }
            echo json_encode(['customers' => getScheduleCustomers($pdo)], JSON_UNESCAPED_UNICODE);
            break;

        case 'mergeCustomers':
            $actor = requireRole($pdo, ['ADMIN', 'PROJECT_MANAGER']);
            validateRequired($payload, ['sourceId', 'targetId']);
            $srcId = (string)$payload['sourceId'];
            $tgtId = (string)$payload['targetId'];
            if ($srcId === $tgtId) {
                throw new RuntimeException('ไม่สามารถรวมลูกค้ารายเดียวกันได้');
            }
            $st = $pdo->prepare('SELECT * FROM drd_customers WHERE id = ?');
            $st->execute([$srcId]);
            $src = $st->fetch();
            $st->execute([$tgtId]);
            $tgt = $st->fetch();
            if (!$src || !$tgt) {
                throw new RuntimeException('ไม่พบข้อมูลลูกค้าที่ต้องการรวม');
            }
            $pdo->beginTransaction();
            $pdo->prepare('UPDATE drd_projects SET customerId = ?, customerName = ? WHERE customerId = ? OR UPPER(customerName) = UPPER(?)')
                ->execute([$tgtId, $tgt['name'], $srcId, $src['name']]);
            $pdo->prepare('UPDATE drd_machine_serials SET customerId = ?, customerName = ? WHERE customerId = ? OR UPPER(customerName) = UPPER(?)')
                ->execute([$tgtId, $tgt['name'], $srcId, $src['name']]);
            $pdo->prepare('UPDATE drd_delivery_orders SET customerId = ?, customerName = ? WHERE customerId = ? OR UPPER(customerName) = UPPER(?)')
                ->execute([$tgtId, $tgt['name'], $srcId, $src['name']]);
            $srcAliases = json_decode((string)($src['aliasesJson'] ?? '[]'), true) ?: [];
            $tgtAliases = json_decode((string)($tgt['aliasesJson'] ?? '[]'), true) ?: [];
            $mergedAliases = array_values(array_unique(array_merge($tgtAliases, $srcAliases, [$src['name']])));
            $pdo->prepare('UPDATE drd_customers SET aliasesJson = ?, updatedAt = ? WHERE id = ?')
                ->execute([json_encode($mergedAliases, JSON_UNESCAPED_UNICODE), nowTimestamp(), $tgtId]);
            $pdo->prepare('UPDATE drd_customers SET isActive = 0, updatedAt = ? WHERE id = ?')->execute([nowTimestamp(), $srcId]);
            logActivity($pdo, $actor['email'], 'CUSTOMER', $tgtId, 'MERGE', 'รวมลูกค้า ' . $src['name'] . ' → ' . $tgt['name']);
            $pdo->commit();
            echo json_encode(['customers' => getScheduleCustomers($pdo)], JSON_UNESCAPED_UNICODE);
            break;

        case 'saveDeliveryOrder':
            $actor = requireRole($pdo, ['ADMIN', 'PROJECT_MANAGER', 'TEAM_LEADER', 'STORE']);
            validateRequired($payload, ['customerName']);
            $id = cleanText($payload['id'] ?? '');
            $issueDate = cleanDate($payload['issueDate'] ?? '') ?: date('Y-m-d');
            $copyMode = in_array(strtoupper((string)($payload['copyMode'] ?? '')), ['ORIGINAL', 'CUSTOMER', 'BOTH'], true)
                ? strtoupper((string)$payload['copyMode'])
                : 'ORIGINAL';
            $status = in_array(strtoupper((string)($payload['status'] ?? '')), ['DRAFT', 'ISSUED', 'DELIVERED', 'CANCELLED'], true)
                ? strtoupper((string)$payload['status'])
                : 'ISSUED';
            $items = is_array($payload['items'] ?? null) ? $payload['items'] : [];
            $pdo->beginTransaction();
            if ($id !== '') {
                $doNumber = cleanText($payload['doNumber'] ?? '');
                $pdo->prepare(
                    'UPDATE drd_delivery_orders SET issueDate=?, projectId=?, customerId=?, customerName=?, customerAddress=?, customerTel=?, customerFax=?, placeDelivery=?, refPo=?, copyMode=?, status=?, note=?, updatedAt=? WHERE id=?'
                )->execute([
                    $issueDate,
                    cleanText($payload['projectId'] ?? '') ?: null,
                    cleanText($payload['customerId'] ?? '') ?: null,
                    cleanText($payload['customerName']),
                    cleanText($payload['customerAddress'] ?? ''),
                    cleanText($payload['customerTel'] ?? ''),
                    cleanText($payload['customerFax'] ?? ''),
                    cleanText($payload['placeDelivery'] ?? ''),
                    cleanText($payload['refPo'] ?? ''),
                    $copyMode,
                    $status,
                    cleanText($payload['note'] ?? ''),
                    nowTimestamp(),
                    $id,
                ]);
                $pdo->prepare('DELETE FROM drd_delivery_order_items WHERE deliveryOrderId = ?')->execute([$id]);
            } else {
                $id = uuid4();
                $doNumber = cleanText($payload['doNumber'] ?? '') ?: generateDrdSequenceCode($pdo, 'DO', $issueDate);
                $pdo->prepare(
                    'INSERT INTO drd_delivery_orders (id, doNumber, issueDate, projectId, customerId, customerName, customerAddress, customerTel, customerFax, placeDelivery, refPo, copyMode, status, note, createdByEmail, createdAt, updatedAt) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)'
                )->execute([
                    $id,
                    $doNumber,
                    $issueDate,
                    cleanText($payload['projectId'] ?? '') ?: null,
                    cleanText($payload['customerId'] ?? '') ?: null,
                    cleanText($payload['customerName']),
                    cleanText($payload['customerAddress'] ?? ''),
                    cleanText($payload['customerTel'] ?? ''),
                    cleanText($payload['customerFax'] ?? ''),
                    cleanText($payload['placeDelivery'] ?? ''),
                    cleanText($payload['refPo'] ?? ''),
                    $copyMode,
                    $status,
                    cleanText($payload['note'] ?? ''),
                    $actor['email'],
                    nowTimestamp(),
                    nowTimestamp(),
                ]);
            }
            $ord = 1;
            $insItem = $pdo->prepare(
                'INSERT INTO drd_delivery_order_items (id, deliveryOrderId, itemOrder, description, qty, unit, remark) VALUES (?,?,?,?,?,?,?)'
            );
            foreach ($items as $it) {
                $desc = cleanText($it['description'] ?? '');
                if ($desc === '') {
                    continue;
                }
                $insItem->execute([uuid4(), $id, $ord++, $desc, (float)($it['qty'] ?? 1), cleanText($it['unit'] ?? 'PCS') ?: 'PCS', cleanText($it['remark'] ?? '')]);
            }
            logActivity($pdo, $actor['email'], 'DELIVERY_ORDER', $id, 'SAVE', 'บันทึกใบส่งของ ' . $doNumber);
            $pdo->commit();
            echo json_encode(['id' => $id, 'doNumber' => $doNumber, 'deliveryOrders' => getDeliveryOrders($pdo)], JSON_UNESCAPED_UNICODE);
            break;

        case 'updateDeliveryOrderStatus':
            $actor = requireRole($pdo, ['ADMIN', 'PROJECT_MANAGER', 'TEAM_LEADER', 'STORE']);
            validateRequired($payload, ['id', 'status']);
            $st = strtoupper((string)$payload['status']);
            if (!in_array($st, ['DRAFT', 'ISSUED', 'DELIVERED', 'CANCELLED'], true)) {
                throw new RuntimeException('สถานะใบส่งของไม่ถูกต้อง');
            }
            $pdo->prepare('UPDATE drd_delivery_orders SET status = ?, updatedAt = ? WHERE id = ?')->execute([$st, nowTimestamp(), (string)$payload['id']]);
            echo json_encode(['deliveryOrders' => getDeliveryOrders($pdo)], JSON_UNESCAPED_UNICODE);
            break;

        case 'saveServiceReport':
            $actor = requireRole($pdo, ['ADMIN', 'PROJECT_MANAGER', 'TEAM_LEADER', 'STORE']);
            validateRequired($payload, ['customerName']);
            $id = cleanText($payload['id'] ?? '');
            $purposes = is_array($payload['purposes'] ?? null) ? array_values($payload['purposes']) : [];
            $partsUsed = is_array($payload['partsUsed'] ?? null) ? array_values($payload['partsUsed']) : [];
            $logs = is_array($payload['logs'] ?? null) ? array_values($payload['logs']) : [];
            $partFee = in_array(strtoupper((string)($payload['partFeeType'] ?? '')), ['CHARGE', 'FREE', 'NONE'], true) ? strtoupper((string)$payload['partFeeType']) : 'NONE';
            $svcFee = in_array(strtoupper((string)($payload['serviceFeeType'] ?? '')), ['CHARGE', 'FREE', 'NONE'], true) ? strtoupper((string)$payload['serviceFeeType']) : 'NONE';
            $status = in_array(strtoupper((string)($payload['status'] ?? '')), ['DRAFT', 'COMPLETED', 'SIGNED'], true) ? strtoupper((string)$payload['status']) : 'DRAFT';

            $pdo->beginTransaction();
            if ($id !== '') {
                $reportNo = cleanText($payload['reportNo'] ?? '');
                $pdo->prepare(
                    'UPDATE drd_service_reports SET projectId=?, machineSerialId=?, customerName=?, requestedBy=?, address=?, telephone=?, machineType=?, machineNo=?, machineDetail=?, purposesJson=?, partFeeType=?, serviceFeeType=?, partsUsedJson=?, serviceEngineerName=?, acceptedByName=?, status=?, updatedAt=? WHERE id=?'
                )->execute([
                    cleanText($payload['projectId'] ?? '') ?: null,
                    cleanText($payload['machineSerialId'] ?? '') ?: null,
                    cleanText($payload['customerName']),
                    cleanText($payload['requestedBy'] ?? ''),
                    cleanText($payload['address'] ?? ''),
                    cleanText($payload['telephone'] ?? ''),
                    cleanText($payload['machineType'] ?? ''),
                    cleanText($payload['machineNo'] ?? ''),
                    cleanText($payload['machineDetail'] ?? ''),
                    json_encode($purposes, JSON_UNESCAPED_UNICODE),
                    $partFee,
                    $svcFee,
                    json_encode($partsUsed, JSON_UNESCAPED_UNICODE),
                    cleanText($payload['serviceEngineerName'] ?? ''),
                    cleanText($payload['acceptedByName'] ?? ''),
                    $status,
                    nowTimestamp(),
                    $id,
                ]);
                $pdo->prepare('DELETE FROM drd_service_report_logs WHERE serviceReportId = ?')->execute([$id]);
            } else {
                $id = uuid4();
                $reportNo = cleanText($payload['reportNo'] ?? '') ?: generateDrdSequenceCode($pdo, 'SR', date('Y-m-d'));
                $pdo->prepare(
                    'INSERT INTO drd_service_reports (id, reportNo, projectId, machineSerialId, customerName, requestedBy, address, telephone, machineType, machineNo, machineDetail, purposesJson, partFeeType, serviceFeeType, partsUsedJson, serviceEngineerName, acceptedByName, status, createdByEmail, createdAt, updatedAt) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)'
                )->execute([
                    $id,
                    $reportNo,
                    cleanText($payload['projectId'] ?? '') ?: null,
                    cleanText($payload['machineSerialId'] ?? '') ?: null,
                    cleanText($payload['customerName']),
                    cleanText($payload['requestedBy'] ?? ''),
                    cleanText($payload['address'] ?? ''),
                    cleanText($payload['telephone'] ?? ''),
                    cleanText($payload['machineType'] ?? ''),
                    cleanText($payload['machineNo'] ?? ''),
                    cleanText($payload['machineDetail'] ?? ''),
                    json_encode($purposes, JSON_UNESCAPED_UNICODE),
                    $partFee,
                    $svcFee,
                    json_encode($partsUsed, JSON_UNESCAPED_UNICODE),
                    cleanText($payload['serviceEngineerName'] ?? ''),
                    cleanText($payload['acceptedByName'] ?? ''),
                    $status,
                    $actor['email'],
                    nowTimestamp(),
                    nowTimestamp(),
                ]);
            }
            $ord = 1;
            $insLog = $pdo->prepare(
                'INSERT INTO drd_service_report_logs (id, serviceReportId, workDate, startTime, finishTime, workingTimeLabel, description, isComplete, sortOrder) VALUES (?,?,?,?,?,?,?,?,?)'
            );
            foreach ($logs as $lg) {
                $desc = cleanText($lg['description'] ?? '');
                $wDate = cleanDate($lg['workDate'] ?? '');
                if ($desc === '' && !$wDate) {
                    continue;
                }
                $insLog->execute([
                    uuid4(),
                    $id,
                    $wDate,
                    cleanText($lg['startTime'] ?? ''),
                    cleanText($lg['finishTime'] ?? ''),
                    cleanText($lg['workingTimeLabel'] ?? ''),
                    $desc,
                    !empty($lg['isComplete']) ? 1 : 0,
                    $ord++,
                ]);
            }
            logActivity($pdo, $actor['email'], 'SERVICE_REPORT', $id, 'SAVE', 'บันทึก Service Report ' . $reportNo);
            $pdo->commit();
            echo json_encode(['id' => $id, 'reportNo' => $reportNo, 'serviceReports' => getServiceReports($pdo)], JSON_UNESCAPED_UNICODE);
            break;

        case 'updateServiceReportStatus':
            $actor = requireRole($pdo, ['ADMIN', 'PROJECT_MANAGER', 'TEAM_LEADER', 'STORE']);
            validateRequired($payload, ['id', 'status']);
            $st = strtoupper((string)$payload['status']);
            if (!in_array($st, ['DRAFT', 'COMPLETED', 'SIGNED'], true)) {
                throw new RuntimeException('สถานะ Service Report ไม่ถูกต้อง');
            }
            $pdo->prepare('UPDATE drd_service_reports SET status = ?, updatedAt = ? WHERE id = ?')->execute([$st, nowTimestamp(), (string)$payload['id']]);
            echo json_encode(['serviceReports' => getServiceReports($pdo)], JSON_UNESCAPED_UNICODE);
            break;

        case 'saveAddressLabel':
            $actor = requireRole($pdo, ['ADMIN', 'PROJECT_MANAGER', 'TEAM_LEADER', 'STORE']);
            validateRequired($payload, ['name']);
            $id = cleanText($payload['id'] ?? '');
            $type = in_array(strtoupper((string)($payload['labelType'] ?? '')), ['COMPANY_PROFILE', 'SENDER', 'RECIPIENT'], true)
                ? strtoupper((string)$payload['labelType'])
                : 'RECIPIENT';
            if ($id !== '') {
                $pdo->prepare('UPDATE drd_address_labels SET labelType=?, title=?, name=?, phone=?, addressLines=?, taxId=?, isDefault=?, updatedAt=? WHERE id=?')
                    ->execute([$type, cleanText($payload['title'] ?? ''), cleanText($payload['name']), cleanText($payload['phone'] ?? ''), trim((string)($payload['addressLines'] ?? '')), cleanText($payload['taxId'] ?? ''), !empty($payload['isDefault']) ? 1 : 0, nowTimestamp(), $id]);
            } else {
                $id = uuid4();
                $pdo->prepare('INSERT INTO drd_address_labels (id, labelType, title, name, phone, addressLines, taxId, isDefault, createdAt, updatedAt) VALUES (?,?,?,?,?,?,?,?,?,?)')
                    ->execute([$id, $type, cleanText($payload['title'] ?? ''), cleanText($payload['name']), cleanText($payload['phone'] ?? ''), trim((string)($payload['addressLines'] ?? '')), cleanText($payload['taxId'] ?? ''), !empty($payload['isDefault']) ? 1 : 0, nowTimestamp(), nowTimestamp()]);
            }
            echo json_encode(['addressLabels' => getAddressLabels($pdo)], JSON_UNESCAPED_UNICODE);
            break;

        case 'deleteAddressLabel':
            $actor = requireRole($pdo, ['ADMIN', 'PROJECT_MANAGER']);
            validateRequired($payload, ['id']);
            $pdo->prepare('DELETE FROM drd_address_labels WHERE id = ?')->execute([(string)$payload['id']]);
            echo json_encode(['addressLabels' => getAddressLabels($pdo)], JSON_UNESCAPED_UNICODE);
            break;

        default:
            throw new RuntimeException('Unknown action: ' . $action);
    }
} catch (Throwable $e) {
    // หากเกิด error ระหว่าง transaction ให้ rollback ทั้งก้อนเพื่อกันข้อมูลค้างครึ่งทาง
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $GLOBALS['drd_http_status'] = 400;
    if (!defined('DRD_LARAVEL_BRIDGE') && !headers_sent()) {
        http_response_code(400);
    }
    echo json_encode(['error' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}
