<?php
declare(strict_types=1);

if (!defined('DRD_LARAVEL_BRIDGE') && !headers_sent()) {
    header('Content-Type: application/json; charset=utf-8');
}
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/bom_procurement.php';

if (!function_exists('sanitizeUser')) {
function sanitizeUser(array $user): array
{
    return [
        'id'             => $user['id'],
        'email'          => $user['email'] ?? '',
        'fullName'       => $user['fullName'] ?? '',
        'role'           => $user['role'] ?? 'STAFF',
        'departmentName' => $user['departmentName'] ?? '',
        'isActive'       => (bool)$user['isActive'],
    ];
}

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
    $row['budget'] = ($userRole === 'STAFF' || $row['budget'] === null) ? '' : (float)$row['budget'];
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
        if (!in_array($user['role'], ['ADMIN', 'PROJECT_MANAGER', 'TEAM_LEADER'], true) && ($p['projectManagerEmail'] ?? '') !== ($user['email'] ?? '')) {
            $hasAssigned = false;
            foreach ($pTasks as $t) {
                if (($t['assigneeEmail'] ?? '') === ($user['email'] ?? '')) {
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
        if (!in_array($user['role'], ['ADMIN', 'PROJECT_MANAGER', 'TEAM_LEADER'], true) && ($t['assigneeEmail'] ?? '') !== ($user['email'] ?? '') && ($t['assigneeId'] ?? '') !== ($user['id'] ?? '')) {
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
    if (!in_array($user['role'], ['ADMIN', 'PROJECT_MANAGER', 'STORE'], true)) {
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

function ensureErpSchema(PDO $pdo): void
{
    static $checked = false;
    if ($checked) {
        return;
    }
    $checked = true;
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
        } catch (Throwable $e) {
            // Non-fatal if user lacks DDL privilege; migration handles it in production.
        }
    }
    ensureBomAndProcurementSchema($pdo);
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
    if (!in_array($user['role'], ['ADMIN', 'PROJECT_MANAGER', 'STORE'], true)) {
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

function getDashboardData(PDO $pdo, array $user, ?array $projects = null, ?array $tasks = null, ?array $stockItems = null, ?array $quotations = null, ?array $purchaseOrders = null): array
{
    $projects = $projects ?? getVisibleProjects($pdo, $user);
    $tasks = $tasks ?? getVisibleTasks($pdo, $user, $projects);
    $stockItems = $stockItems ?? getVisibleStockItems($pdo, $user);
    $quotations = $quotations ?? (in_array($user['role'], ['ADMIN', 'PROJECT_MANAGER'], true) ? getWebQuotations($pdo, $projects) : []);
    $purchaseOrders = $purchaseOrders ?? (in_array($user['role'], ['ADMIN', 'PROJECT_MANAGER', 'STORE'], true) ? getWebPurchaseOrders($pdo, $projects) : []);

    $today = date('Y-m-d');
    $notifications = [];
    if ($user['role'] === 'ADMIN') {
        $nStmt = $pdo->prepare('SELECT * FROM drd_notifications WHERE recipientEmail = ? AND isRead = 0 ORDER BY createdAt DESC LIMIT 12');
        $nStmt->execute([$user['email']]);
        $notifications = array_map(function (array $n): array {
            $n['isRead'] = (bool)$n['isRead'];
            return $n;
        }, $nStmt->fetchAll());
    }

    $lowStock = !in_array($user['role'], ['ADMIN', 'PROJECT_MANAGER', 'STORE'], true)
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
    if (in_array($user['role'], ['ADMIN', 'PROJECT_MANAGER', 'STORE'], true)) {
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

    switch ($action) {
        case 'getBootstrapData':
            $user = getCurrentUser($pdo);
            $projects = getVisibleProjects($pdo, $user);
            $tasks = getVisibleTasks($pdo, $user, $projects);
            $stockItems = getVisibleStockItems($pdo, $user);
            $stockTx = getVisibleStockTransactions($pdo, $user);
            $canSeeSales = in_array($user['role'], ['ADMIN', 'PROJECT_MANAGER', 'STORE'], true);
            $catalog = $canSeeSales ? getWebCatalog($pdo) : ['products' => [], 'solutions' => []];
            $quotations = in_array($user['role'], ['ADMIN', 'PROJECT_MANAGER'], true) ? getWebQuotations($pdo, $projects) : [];
            $purchaseOrders = $canSeeSales ? getWebPurchaseOrders($pdo, $projects) : [];

            if (in_array($user['role'], ['ADMIN', 'PROJECT_MANAGER', 'TEAM_LEADER', 'STORE'], true)) {
                $usersRows = $pdo->query('SELECT * FROM drd_users WHERE isActive = 1 ORDER BY fullName ASC')->fetchAll();
            } else {
                $uStmt = $pdo->prepare('SELECT * FROM drd_users WHERE id = ? OR (email <> \'\' AND LOWER(email) = LOWER(?))');
                $uStmt->execute([$user['id'], $user['email']]);
                $usersRows = $uStmt->fetchAll();
            }
            $users = array_map(function (array $r): array {
                $r['isActive'] = (bool)$r['isActive'];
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
            $owner = !empty($payload['projectManagerId']) ? findEmployee($pdo, (string)$payload['projectManagerId']) : $actor;
            if (!$owner) {
                throw new RuntimeException('ไม่พบผู้ดูแลโครงการ');
            }

            $id = uuid4();
            $status = in_array($payload['status'] ?? '', DRD_CONFIG['PROJECT_STATUS'], true) ? $payload['status'] : 'PLANNING';
            $priority = in_array($payload['priority'] ?? '', DRD_CONFIG['PRIORITIES'], true) ? $payload['priority'] : 'MEDIUM';
            $budget = (!isset($payload['budget']) || $payload['budget'] === '') ? null : (float)$payload['budget'];
            [$bomTargetType, $bomTargetId] = parseBomTargetFromPayload($payload);
            $bomAutoDeduct = (!isset($payload['bomAutoDeduct']) || ($payload['bomAutoDeduct'] !== false && $payload['bomAutoDeduct'] !== 'false' && $payload['bomAutoDeduct'] !== 0 && $payload['bomAutoDeduct'] !== '0')) ? 1 : 0;
            $bomMode = strtoupper(trim((string)($payload['bomMode'] ?? '')));

            $sourceType = !empty($payload['sourceType']) ? strtoupper(cleanText($payload['sourceType'])) : null;
            $sourceRefId = !empty($payload['sourceRefId']) ? (int)$payload['sourceRefId'] : null;

            $pdo->beginTransaction();
            $stmt = $pdo->prepare(
                "INSERT INTO drd_projects (id, name, drawingNo, customerId, customerName, projectType, source, sourceType, sourceRefId, bomTargetType, bomTargetId, bomAutoDeduct, bomStatus, status, priority, health, projectManagerEmail, startDate, dueDate, deliveryDate, quantity, unit, budget, currency, estimatedHours, progress, description, driveFolderUrl, isArchived, projectManagerId, projectManagerName)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'NONE', ?, ?, 'GREEN', ?, ?, ?, ?, ?, ?, ?, ?, ?, 0, ?, ?, 0, ?, ?)"
            );
            $stmt->execute([
                $id,
                cleanText($payload['name']),
                cleanText($payload['drawingNo'] ?? ''),
                cleanText($payload['customerId'] ?? ''),
                cleanText($payload['customerName']),
                cleanText($payload['projectType'] ?? ''),
                cleanText($payload['source'] ?? ''),
                $sourceType,
                $sourceRefId,
                $bomTargetType,
                $bomTargetId,
                $bomAutoDeduct,
                $status,
                $priority,
                $owner['email'] ?? '',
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
                $owner['id'],
                $owner['fullName'],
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
            $pdo->commit();
            if ($bomAllocation !== null) {
                $created['bomAllocation'] = $bomAllocation;
            }
            echo json_encode($created, JSON_UNESCAPED_UNICODE);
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

            $managerId = (string)(!empty($payload['projectManagerId']) ? $payload['projectManagerId'] : $project['projectManagerId']);
            $owner = findEmployee($pdo, $managerId) ?: ($managerId === $actor['id'] ? $actor : null);
            if (!$owner) {
                throw new RuntimeException('ไม่พบผู้ดูแลโครงการที่เลือก');
            }

            $deliveryDate = cleanDate($payload['deliveryDate'] ?? '');
            $tStmt = $pdo->prepare('SELECT progress FROM drd_tasks WHERE projectId = ?');
            $tStmt->execute([$id]);
            $taskRows = $tStmt->fetchAll();
            $calcProgress = $taskRows
                ? (int)round(array_sum(array_map(function ($t) { return (int)$t['progress']; }, $taskRows)) / count($taskRows))
                : 0;

            if ($requestedStatus === 'DELIVERED' && $calcProgress < 100) {
                throw new RuntimeException('ยังส่งงานให้ลูกค้าไม่ได้ เพราะความคืบหน้า Task ของโครงการยังไม่ครบ 100%');
            }
            if ($requestedStatus === 'DELIVERED' && !$deliveryDate) {
                throw new RuntimeException('กรุณาระบุวันที่ส่งให้ลูกค้า');
            }

            $priority = in_array($payload['priority'] ?? '', DRD_CONFIG['PRIORITIES'], true) ? $payload['priority'] : $project['priority'];
            $budget = (!isset($payload['budget']) || $payload['budget'] === '') ? null : (float)$payload['budget'];
            $closedAt = in_array($requestedStatus, ['COMPLETED', 'CANCELLED'], true) ? date('Y-m-d H:i:s') : $project['closedAt'];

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

            $pdo->beginTransaction();
            $pdo->prepare(
                'UPDATE drd_projects
                 SET name = ?, drawingNo = ?, customerId = ?, customerName = ?, projectType = ?, source = ?,
                     bomTargetType = ?, bomTargetId = ?, bomAutoDeduct = ?, status = ?, priority = ?,
                     projectManagerEmail = ?, projectManagerId = ?, projectManagerName = ?, startDate = ?, dueDate = ?, deliveryDate = ?,
                     quantity = ?, unit = ?, budget = ?, currency = ?, estimatedHours = ?, description = ?, driveFolderUrl = ?, closedAt = ?
                 WHERE id = ?'
            )->execute([
                cleanText($payload['name']),
                cleanText($payload['drawingNo'] ?? ''),
                cleanText($payload['customerId'] ?? ''),
                cleanText($payload['customerName']),
                cleanText($payload['projectType'] ?? ''),
                cleanText($payload['source'] ?? ''),
                $bomTargetType,
                $bomTargetId,
                $bomAutoDeduct,
                $requestedStatus,
                $priority,
                $owner['email'] ?? '',
                $owner['id'],
                $owner['fullName'],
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
            $pdo->commit();
            if ($bomAllocation !== null) {
                $refreshed['bomAllocation'] = $bomAllocation;
            }
            echo json_encode($refreshed, JSON_UNESCAPED_UNICODE);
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
            echo json_encode($after, JSON_UNESCAPED_UNICODE);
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
            $position = in_array($payload['position'], DRD_CONFIG['POSITIONS'], true) ? $payload['position'] : 'อื่น ๆ';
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
            $pdo->beginTransaction();
            if ($loginRow) {
                if ($rawPassword !== '') {
                    $pdo->prepare('UPDATE users SET username = ?, email = ?, password = ?, status = ?, updated_at = NOW() WHERE id = ?')
                        ->execute([$fullName, $email, password_hash($rawPassword, PASSWORD_BCRYPT), $isActive, $loginRow['id']]);
                } else {
                    $pdo->prepare('UPDATE users SET username = ?, email = ?, status = ?, updated_at = NOW() WHERE id = ?')
                        ->execute([$fullName, $email, $isActive, $loginRow['id']]);
                }
            } else {
                $pdo->prepare("INSERT INTO users (username, email, password, phone, level, user_type, status, email_verify, created_at, updated_at) VALUES (?, ?, ?, '', 1, 4, ?, 1, NOW(), NOW())")
                    ->execute([$fullName, $email, password_hash($rawPassword, PASSWORD_BCRYPT), $isActive]);
            }

            if ($existing) {
                $pdo->prepare('UPDATE drd_users SET email = ?, fullName = ?, departmentId = ?, departmentName = ?, role = ?, isActive = ?, position = ? WHERE id = ?')
                    ->execute([
                        $email,
                        $fullName,
                        cleanText($payload['departmentId'] ?? ''),
                        cleanText($payload['departmentName'] ?? ''),
                        $role,
                        $isActive,
                        $position,
                        $existing['id'],
                    ]);
                $uStmt->execute([$existing['id']]);
                $after = $uStmt->fetch();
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
                        cleanText($payload['departmentName'] ?? ''),
                        $role,
                        $isActive,
                        $position,
                    ]);
                $uStmt = $pdo->prepare('SELECT * FROM drd_users WHERE id = ?');
                $uStmt->execute([$id]);
                $created = $uStmt->fetch();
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
            if ($existing['email'] !== '' && $existing['email'] === $actor['email']) {
                throw new RuntimeException('ไม่สามารถปิดใช้งานบัญชีของตนเอง');
            }
            $pdo->prepare('UPDATE drd_users SET isActive = 0 WHERE id = ?')->execute([$userId]);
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
            $issues = $pdo->query("SELECT ownerEmail, COUNT(*) AS cnt FROM drd_issues WHERE status NOT IN ('RESOLVED', 'CLOSED') GROUP BY ownerEmail")->fetchAll(PDO::FETCH_KEY_PAIR);

            $updStmt = $pdo->prepare('SELECT reportedByUserId, COUNT(*) AS cnt FROM drd_task_updates WHERE DATE(createdAt) BETWEEN ? AND ? GROUP BY reportedByUserId');
            $updStmt->execute([$start, $end]);
            $updMap = $updStmt->fetchAll(PDO::FETCH_KEY_PAIR);

            $tasksByAssignee = [];
            foreach ($tasks as $t) {
                $tasksByAssignee[$t['assigneeId']][] = $t;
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
                $updateScore = min(100, (int)($updMap[$person['id']] ?? 0) * 20);
                $score = (int)round(($onTimeRate * 0.35) + ($completionRate * 0.25) + ($qualityRate * 0.25) + ($updateScore * 0.15));

                $rows[] = [
                    'user'           => sanitizeUser($person),
                    'assignedTasks'  => $assignedCnt,
                    'completedTasks' => $completedCnt,
                    'onTimeRate'     => $onTimeRate,
                    'qualityRate'    => $qualityRate,
                    'updateScore'    => $updateScore,
                    'openIssues'     => (int)($issues[$person['email']] ?? 0),
                    'score'          => $score,
                ];
            }
            usort($rows, function ($a, $b) { return $b['score'] <=> $a['score']; });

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

        default:
            throw new RuntimeException('Unknown action: ' . $action);
    }
} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $GLOBALS['drd_http_status'] = 400;
    if (!defined('DRD_LARAVEL_BRIDGE') && !headers_sent()) {
        http_response_code(400);
    }
    echo json_encode(['error' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}
