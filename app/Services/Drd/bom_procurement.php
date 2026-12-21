<?php
declare(strict_types=1);

/**
 * DRD BOM & Procurement Service (`app/Services/Drd/bom_procurement.php`)
 * จัดการสูตรการใช้อะไหล่ (BOM), การจอง/เบิกหักสต๊อกตามโครงการ (`drd_stock_reservations`),
 * และการสร้าง/รับเข้าใบขอเบิก-สั่งซื้ออะไหล่ (`drd_spare_part_orders`, `drd_spare_part_order_items`)
 *
 * แก้ปัญหาอะไร:
 * - เชื่อมโครงการผลิตเครื่องจักร/สินค้าเข้ากับสต๊อกอะไหล่จริงใน `drd_stock_items`
 * - คำนวณยอดจอง (`reservedQuantity`) และยอดพร้อมใช้ (`quantityOnHand - reservedQuantity`) เพื่อกันจองซ้ำเกินของที่มี
 * - สร้างใบขอสั่งซื้อเติมสต๊อกอัตโนมัติ (auto replenishment) เมื่อสต๊อกต่ำกว่าขั้นต่ำหรืออะไหล่ไม่พอตาม BOM
 * - เมื่อรับอะไหล่เข้าคลัง จะเติมยอดจองให้โครงการที่รออยู่ตามลำดับก่อน-หลัง (FIFO) ให้อัตโนมัติ
 *
 * ข้อควรระวัง:
 * - ควรเรียกฟังก์ชันตัดสต๊อก/จอง/รับเข้าภายใต้ DB transaction เสมอ เพราะมีการใช้ `FOR UPDATE` ป้องกัน race condition
 * - ฟังก์ชัน `ensureBomAndProcurementSchema()` จะทำงานครั้งเดียวต่อ request และข้าม DDL ทันทีหากไม่ใช่ MySQL หรือไม่มีสิทธิ์
 */

/**
 * ตรวจสอบและสร้างตาราง/คอลัมน์เสริมของระบบ BOM และจัดซื้ออะไหล่อัตโนมัติบน MySQL (รันครั้งเดียวต่อ request)
 */
function ensureBomAndProcurementSchema(PDO $pdo): void
{
    static $checked = false;
    if ($checked) {
        return;
    }
    $checked = true;
    if (!isMysqlDriver($pdo)) {
        return;
    }
    try {
        $stockCols = $pdo->query('SHOW COLUMNS FROM drd_stock_items')->fetchAll(PDO::FETCH_COLUMN);
        if (!in_array('reservedQuantity', $stockCols, true)) {
            $pdo->exec('ALTER TABLE drd_stock_items ADD COLUMN reservedQuantity DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER quantityOnHand');
        }
        if (!in_array('reorderQty', $stockCols, true)) {
            $pdo->exec('ALTER TABLE drd_stock_items ADD COLUMN reorderQty DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER minimumStock');
        }
        if (!in_array('defaultSupplier', $stockCols, true)) {
            $pdo->exec("ALTER TABLE drd_stock_items ADD COLUMN defaultSupplier VARCHAR(191) NOT NULL DEFAULT '' AFTER location");
        }
        if (!in_array('unitCost', $stockCols, true)) {
            $pdo->exec('ALTER TABLE drd_stock_items ADD COLUMN unitCost DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER defaultSupplier');
        }

        $projCols = $pdo->query('SHOW COLUMNS FROM drd_projects')->fetchAll(PDO::FETCH_COLUMN);
        if (!in_array('bomTargetType', $projCols, true)) {
            $pdo->exec('ALTER TABLE drd_projects ADD COLUMN bomTargetType VARCHAR(32) NULL AFTER sourceRefId');
        }
        if (!in_array('bomTargetId', $projCols, true)) {
            $pdo->exec('ALTER TABLE drd_projects ADD COLUMN bomTargetId INT UNSIGNED NULL AFTER bomTargetType');
        }
        if (!in_array('bomAutoDeduct', $projCols, true)) {
            $pdo->exec('ALTER TABLE drd_projects ADD COLUMN bomAutoDeduct TINYINT(1) NOT NULL DEFAULT 1 AFTER bomTargetId');
        }
        if (!in_array('bomStatus', $projCols, true)) {
            $pdo->exec("ALTER TABLE drd_projects ADD COLUMN bomStatus VARCHAR(32) NOT NULL DEFAULT 'NONE' AFTER bomAutoDeduct");
        }

        $pdo->exec(
            "CREATE TABLE IF NOT EXISTS drd_bom_items (
                id CHAR(36) NOT NULL,
                targetType VARCHAR(32) NOT NULL,
                targetId INT UNSIGNED NOT NULL,
                stockItemId CHAR(36) NOT NULL,
                qtyPerUnit DECIMAL(12,2) NOT NULL DEFAULT 1.00,
                note VARCHAR(255) NULL DEFAULT '',
                createdAt DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                updatedAt DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (id),
                UNIQUE KEY uk_drd_bom_target_item (targetType, targetId, stockItemId),
                KEY idx_drd_bom_stock (stockItemId)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        $pdo->exec(
            "CREATE TABLE IF NOT EXISTS drd_stock_reservations (
                id CHAR(36) NOT NULL,
                projectId CHAR(36) NOT NULL,
                stockItemId CHAR(36) NOT NULL,
                requiredQty DECIMAL(12,2) NOT NULL DEFAULT 0.00,
                reservedQty DECIMAL(12,2) NOT NULL DEFAULT 0.00,
                issuedQty DECIMAL(12,2) NOT NULL DEFAULT 0.00,
                status VARCHAR(32) NOT NULL DEFAULT 'PENDING',
                note VARCHAR(255) NULL DEFAULT '',
                createdAt DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                updatedAt DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (id),
                UNIQUE KEY uk_drd_res_project_item (projectId, stockItemId),
                KEY idx_drd_res_stock (stockItemId)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        $pdo->exec(
            "CREATE TABLE IF NOT EXISTS drd_spare_part_orders (
                id CHAR(36) NOT NULL,
                poNumber VARCHAR(32) NOT NULL,
                orderType VARCHAR(24) NOT NULL DEFAULT 'SUPPLIER_PO',
                triggerSource VARCHAR(32) NOT NULL DEFAULT 'MANUAL',
                supplierName VARCHAR(191) NULL DEFAULT '',
                supplierContact VARCHAR(191) NULL DEFAULT '',
                projectId CHAR(36) NULL,
                status VARCHAR(32) NOT NULL DEFAULT 'REQUESTED',
                expectedDate DATE NULL,
                receivedAt DATETIME NULL,
                requestedByUserId CHAR(36) NULL DEFAULT '',
                requestedByName VARCHAR(191) NULL DEFAULT '',
                approvedByEmail VARCHAR(191) NULL DEFAULT '',
                totalAmount DECIMAL(14,2) NOT NULL DEFAULT 0.00,
                note TEXT NULL,
                createdAt DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                updatedAt DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (id),
                UNIQUE KEY uk_drd_spo_number (poNumber),
                KEY idx_drd_spo_status (status, createdAt)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        $pdo->exec(
            "CREATE TABLE IF NOT EXISTS drd_spare_part_order_items (
                id CHAR(36) NOT NULL,
                sparePartOrderId CHAR(36) NOT NULL,
                stockItemId CHAR(36) NOT NULL,
                orderedQty DECIMAL(12,2) NOT NULL DEFAULT 1.00,
                receivedQty DECIMAL(12,2) NOT NULL DEFAULT 0.00,
                unitCost DECIMAL(12,2) NOT NULL DEFAULT 0.00,
                lineTotal DECIMAL(14,2) NOT NULL DEFAULT 0.00,
                note VARCHAR(255) NULL DEFAULT '',
                createdAt DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                updatedAt DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (id),
                KEY idx_drd_spoi_order (sparePartOrderId),
                KEY idx_drd_spoi_stock (stockItemId)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );
    } catch (Throwable $e) {
        // Migration handles production schema when DDL privilege is restricted.
    }
}

/**
 * ดึงรายการสูตร BOM ทั้งหมดพร้อมยอดสต๊อกคงเหลือ ยอดจอง และยอดพร้อมใช้ (จำกัดเฉพาะ ADMIN, PM, TEAM_LEADER, STORE)
 */
function getBomItems(PDO $pdo, array $user): array
{
    if (!in_array($user['role'], ['ADMIN', 'PROJECT_MANAGER', 'TEAM_LEADER', 'STORE'], true)) {
        return [];
    }
    try {
        $sql = "SELECT b.*,
                       si.itemCode,
                       si.name AS stockItemName,
                       si.unit AS stockUnit,
                       si.quantityOnHand,
                       si.reservedQuantity,
                       si.minimumStock,
                       si.defaultSupplier,
                       si.unitCost
                FROM drd_bom_items b
                LEFT JOIN drd_stock_items si ON si.id = b.stockItemId
                ORDER BY b.targetType ASC, b.targetId ASC, si.name ASC";
        $rows = $pdo->query($sql)->fetchAll();
    } catch (Throwable $e) {
        return [];
    }

    return array_map(function (array $row): array {
        $row['targetId'] = (int)$row['targetId'];
        $row['qtyPerUnit'] = (float)$row['qtyPerUnit'];
        $row['quantityOnHand'] = (float)($row['quantityOnHand'] ?? 0);
        $row['reservedQuantity'] = (float)($row['reservedQuantity'] ?? 0);
        $row['availableQuantity'] = max(0.0, $row['quantityOnHand'] - $row['reservedQuantity']);
        $row['minimumStock'] = (float)($row['minimumStock'] ?? 0);
        $row['unitCost'] = (float)($row['unitCost'] ?? 0);
        return $row;
    }, $rows);
}

/**
 * ดึงรายการจองอะไหล่ของโครงการทั้งหมดสำหรับแสดงสถานะการจัดสรรอะไหล่ (จำกัดเฉพาะ ADMIN, PM, TEAM_LEADER, STORE)
 */
function getProjectReservations(PDO $pdo, array $user): array
{
    if (!in_array($user['role'], ['ADMIN', 'PROJECT_MANAGER', 'TEAM_LEADER', 'STORE'], true)) {
        return [];
    }
    try {
        $sql = "SELECT r.*,
                       si.itemCode,
                       si.name AS stockItemName,
                       si.unit AS stockUnit,
                       si.quantityOnHand,
                       si.reservedQuantity,
                       si.minimumStock,
                       si.defaultSupplier
                FROM drd_stock_reservations r
                LEFT JOIN drd_stock_items si ON si.id = r.stockItemId
                ORDER BY r.createdAt ASC";
        $rows = $pdo->query($sql)->fetchAll();
    } catch (Throwable $e) {
        return [];
    }

    return array_map(function (array $row): array {
        $row['requiredQty'] = (float)$row['requiredQty'];
        $row['reservedQty'] = (float)$row['reservedQty'];
        $row['issuedQty'] = (float)$row['issuedQty'];
        $row['quantityOnHand'] = (float)($row['quantityOnHand'] ?? 0);
        $row['reservedQuantity'] = (float)($row['reservedQuantity'] ?? 0);
        $row['availableQuantity'] = max(0.0, $row['quantityOnHand'] - $row['reservedQuantity']);
        $row['minimumStock'] = (float)($row['minimumStock'] ?? 0);
        return $row;
    }, $rows);
}

/**
 * ดึงใบขอเบิก/ใบสั่งซื้ออะไหล่ล่าสุด 100 รายการ พร้อมรายการอะไหล่ย่อยและชื่อโครงการ (จำกัดเฉพาะ ADMIN, PM, STORE)
 */
function getSparePartOrders(PDO $pdo, array $user): array
{
    if (!in_array($user['role'], ['ADMIN', 'PROJECT_MANAGER', 'STORE'], true)) {
        return [];
    }
    try {
        $orders = $pdo->query('SELECT * FROM drd_spare_part_orders ORDER BY createdAt DESC LIMIT 100')->fetchAll();
        if (!$orders) {
            return [];
        }
        $ids = array_map(function (array $o): string {
            return (string)$o['id'];
        }, $orders);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $iSql = "SELECT oi.*,
                        COALESCE(si.itemCode, '-') AS itemCode,
                        COALESCE(si.name, 'ไม่พบรายการอะไหล่') AS itemName,
                        COALESCE(si.unit, 'ชิ้น') AS unit,
                        COALESCE(si.quantityOnHand, 0) AS quantityOnHand,
                        COALESCE(si.minimumStock, 0) AS minimumStock
                 FROM drd_spare_part_order_items oi
                 LEFT JOIN drd_stock_items si ON si.id = oi.stockItemId
                 WHERE oi.sparePartOrderId IN ($placeholders)
                 ORDER BY oi.createdAt ASC";
        $iStmt = $pdo->prepare($iSql);
        $iStmt->execute($ids);
        $itemsByOrder = [];
        foreach ($iStmt->fetchAll() as $it) {
            $it['orderedQty'] = (float)$it['orderedQty'];
            $it['receivedQty'] = (float)$it['receivedQty'];
            $it['unitCost'] = (float)$it['unitCost'];
            $it['lineTotal'] = (float)$it['lineTotal'];
            $it['quantityOnHand'] = (float)$it['quantityOnHand'];
            $it['minimumStock'] = (float)$it['minimumStock'];
            $itemsByOrder[(string)$it['sparePartOrderId']][] = $it;
        }

        $projNames = [];
        $pRows = $pdo->query('SELECT id, name FROM drd_projects')->fetchAll();
        foreach ($pRows as $pr) {
            $projNames[(string)$pr['id']] = (string)$pr['name'];
        }

        return array_map(function (array $o) use ($itemsByOrder, $projNames): array {
            $o['totalAmount'] = (float)$o['totalAmount'];
            $o['items'] = $itemsByOrder[(string)$o['id']] ?? [];
            $o['projectName'] = !empty($o['projectId']) ? ($projNames[(string)$o['projectId']] ?? '') : '';
            return $o;
        }, $orders);
    } catch (Throwable $e) {
        return [];
    }
}

/**
 * เพิ่มหรืออัปเดตจำนวนอะไหล่ต่อหน่วยในสูตร BOM ของ `SOLUTION` หรือ `PRODUCT` (upsert ตาม targetType + targetId + stockItemId)
 */
function saveBomItemRecord(PDO $pdo, array $actor, array $payload): array
{
    validateRequired($payload, ['targetType', 'targetId', 'stockItemId', 'qtyPerUnit']);
    $targetType = strtoupper(trim((string)$payload['targetType']));
    if (!in_array($targetType, ['SOLUTION', 'PRODUCT'], true)) {
        throw new RuntimeException('ประเภทเป้าหมาย BOM ต้องเป็น SOLUTION หรือ PRODUCT');
    }
    $targetId = (int)$payload['targetId'];
    if ($targetId <= 0) {
        throw new RuntimeException('รหัสเครื่องจักร/สินค้าเป้าหมายไม่ถูกต้อง');
    }
    $stockItemId = trim((string)$payload['stockItemId']);
    $qtyPerUnit = (float)$payload['qtyPerUnit'];
    if (!is_finite($qtyPerUnit) || $qtyPerUnit <= 0.0) {
        throw new RuntimeException('จำนวนอะไหล่ต่อหน่วยต้องมากกว่า 0');
    }

    $sStmt = $pdo->prepare('SELECT * FROM drd_stock_items WHERE id = ? AND isActive = 1 LIMIT 1');
    $sStmt->execute([$stockItemId]);
    $stockItem = $sStmt->fetch();
    if (!$stockItem) {
        throw new RuntimeException('ไม่พบรายการอะไหล่ในคลัง');
    }

    $now = nowTimestamp();
    $note = cleanText($payload['note'] ?? '');
    $existingStmt = $pdo->prepare('SELECT * FROM drd_bom_items WHERE targetType = ? AND targetId = ? AND stockItemId = ? LIMIT 1');
    $existingStmt->execute([$targetType, $targetId, $stockItemId]);
    $existing = $existingStmt->fetch();

    if ($existing) {
        $pdo->prepare('UPDATE drd_bom_items SET qtyPerUnit = ?, note = ?, updatedAt = ? WHERE id = ?')
            ->execute([$qtyPerUnit, $note, $now, $existing['id']]);
        $id = $existing['id'];
    } else {
        $id = uuid4();
        $pdo->prepare(
            'INSERT INTO drd_bom_items (id, targetType, targetId, stockItemId, qtyPerUnit, note, createdAt, updatedAt)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        )->execute([$id, $targetType, $targetId, $stockItemId, $qtyPerUnit, $note, $now, $now]);
    }

    $outStmt = $pdo->prepare('SELECT * FROM drd_bom_items WHERE id = ?');
    $outStmt->execute([$id]);
    $saved = $outStmt->fetch();
    logActivity($pdo, $actor['email'], 'BOM_ITEM', $id, $existing ? 'UPDATE' : 'CREATE', 'กำหนดสูตร BOM: ' . $stockItem['name'] . ' x' . $qtyPerUnit, $existing ?: null, $saved);
    return $saved;
}

/**
 * ลบรายการอะไหล่ออกจากสูตร BOM และบันทึก Activity Log
 */
function deleteBomItemRecord(PDO $pdo, array $actor, string $id): void
{
    $stmt = $pdo->prepare('SELECT * FROM drd_bom_items WHERE id = ?');
    $stmt->execute([$id]);
    $existing = $stmt->fetch();
    if (!$existing) {
        throw new RuntimeException('ไม่พบรายการ BOM');
    }
    $pdo->prepare('DELETE FROM drd_bom_items WHERE id = ?')->execute([$id]);
    logActivity($pdo, $actor['email'], 'BOM_ITEM', $id, 'DELETE', 'ลบรายการออกจากสูตร BOM', $existing, null);
}

/**
 * แยกค่า `bomTargetType` และ `bomTargetId` จาก payload (รองรับทั้งรูปแบบแยกฟิลด์และรวมแบบ `SOLUTION:12`)
 */
function parseBomTargetFromPayload(array $payload): array
{
    $targetType = strtoupper(trim((string)($payload['bomTargetType'] ?? '')));
    $targetId = (int)($payload['bomTargetId'] ?? 0);
    if (!empty($payload['bomTarget'])) {
        $parts = explode(':', (string)$payload['bomTarget'], 2);
        if (count($parts) === 2) {
            $targetType = strtoupper(trim($parts[0]));
            $targetId = (int)$parts[1];
        }
    }
    if (!in_array($targetType, ['SOLUTION', 'PRODUCT'], true) || $targetId <= 0) {
        return [null, null];
    }
    return [$targetType, $targetId];
}

/**
 * สร้างเลขที่ใบสั่งซื้ออะไหล่ถัดไปรูปแบบ `SPR-YYYY-0001` โดยวนเช็กกันเลขซ้ำ
 */
function generateNextSparePartPoNumber(PDO $pdo): string
{
    $year = date('Y');
    $prefix = 'SPR-' . $year . '-';
    $stmt = $pdo->prepare('SELECT poNumber FROM drd_spare_part_orders WHERE poNumber LIKE ? ORDER BY poNumber DESC LIMIT 1');
    $stmt->execute([$prefix . '%']);
    $last = (string)$stmt->fetchColumn();
    $seq = 1;
    if ($last !== '' && preg_match('/(\d+)$/', $last, $m)) {
        $seq = ((int)$m[1]) + 1;
    }
    $candidate = $prefix . str_pad((string)$seq, 4, '0', STR_PAD_LEFT);
    $chk = $pdo->prepare('SELECT COUNT(*) FROM drd_spare_part_orders WHERE poNumber = ?');
    $chk->execute([$candidate]);
    while ((int)$chk->fetchColumn() > 0) {
        $seq++;
        $candidate = $prefix . str_pad((string)$seq, 4, '0', STR_PAD_LEFT);
        $chk->execute([$candidate]);
    }
    return $candidate;
}

/**
 * ส่งการแจ้งเตือนสต๊อกต่ำ/ใบขอซื้ออะไหล่ไปยังผู้ใช้ระดับ ADMIN และ STORE ทุกคนที่เปิดใช้งานอยู่
 */
function notifyLowStockAndReplenishment(PDO $pdo, string $type, string $title, string $message, string $entityType, string $entityId): void
{
    $admins = $pdo->query("SELECT email FROM drd_users WHERE isActive = 1 AND role IN ('ADMIN', 'STORE') AND email <> ''")->fetchAll();
    foreach ($admins as $adm) {
        notifyUser($pdo, $adm['email'], $type, $title, $message, $entityType, $entityId);
    }
}

/**
 * สร้างใบขอเบิก/สั่งซื้ออะไหล่พร้อมรายการย่อย (`drd_spare_part_orders` + `drd_spare_part_order_items`) และบันทึก Activity Log
 */
function createReplenishmentOrderForItems(
    PDO $pdo,
    array $actor,
    array $lines,
    string $triggerSource = 'AUTO_LOW_STOCK',
    string $supplierName = '',
    string $projectId = '',
    string $note = '',
    string $orderType = 'REQUISITION',
    string $status = 'REQUESTED'
): ?array {
    if (!$lines) {
        return null;
    }
    $now = nowTimestamp();
    $orderId = uuid4();
    $poNumber = generateNextSparePartPoNumber($pdo);
    $totalAmount = 0.0;
    foreach ($lines as $line) {
        $totalAmount += ((float)$line['orderedQty']) * ((float)$line['unitCost']);
    }

    $pdo->prepare(
        'INSERT INTO drd_spare_part_orders (id, poNumber, orderType, triggerSource, supplierName, supplierContact, projectId, status, expectedDate, receivedAt, requestedByUserId, requestedByName, approvedByEmail, totalAmount, note, createdAt, updatedAt)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NULL, ?, ?, ?, ?, ?, ?, ?)'
    )->execute([
        $orderId,
        $poNumber,
        $orderType,
        $triggerSource,
        cleanText($supplierName),
        '',
        $projectId !== '' ? $projectId : null,
        $status,
        date('Y-m-d', strtotime('+5 days')),
        $actor['id'] ?? '',
        $actor['fullName'] ?: ($actor['email'] ?? ''),
        '',
        $totalAmount,
        cleanText($note),
        $now,
        $now,
    ]);

    $itemIns = $pdo->prepare(
        'INSERT INTO drd_spare_part_order_items (id, sparePartOrderId, stockItemId, orderedQty, receivedQty, unitCost, lineTotal, note, createdAt, updatedAt)
         VALUES (?, ?, ?, ?, 0, ?, ?, ?, ?, ?)'
    );
    foreach ($lines as $line) {
        $qty = (float)$line['orderedQty'];
        $cost = (float)$line['unitCost'];
        $itemIns->execute([
            uuid4(),
            $orderId,
            $line['stockItemId'],
            $qty,
            $cost,
            $qty * $cost,
            cleanText($line['note'] ?? ''),
            $now,
            $now,
        ]);
    }

    $out = $pdo->prepare('SELECT * FROM drd_spare_part_orders WHERE id = ?');
    $out->execute([$orderId]);
    $created = $out->fetch();
    logActivity($pdo, $actor['email'] ?? '', 'SPARE_PART_ORDER', $orderId, 'CREATE', 'สร้างใบขอสั่งซื้ออะไหล่ ' . $poNumber . ' (' . $triggerSource . ')', null, $created);
    return $created;
}

/**
 * เช็กว่าอะไหล่ชิ้นนี้มีใบสั่งเติมสต๊อกที่ยังเปิดค้างและรับของยังไม่ครบอยู่หรือไม่ (กันระบบสร้างใบสั่งซื้อซ้ำซ้อน)
 */
function hasOpenReplenishmentForStockItem(PDO $pdo, string $stockItemId): bool
{
    $stmt = $pdo->prepare(
        "SELECT COUNT(*)
         FROM drd_spare_part_order_items oi
         INNER JOIN drd_spare_part_orders o ON o.id = oi.sparePartOrderId
         WHERE oi.stockItemId = ?
           AND o.status IN ('DRAFT', 'REQUESTED', 'ORDERED', 'PARTIAL_RECEIVED')
           AND oi.receivedQty < oi.orderedQty"
    );
    $stmt->execute([$stockItemId]);
    return (int)$stmt->fetchColumn() > 0;
}

/**
 * คำนวณจำนวนแนะนำสำหรับการสั่งเติมสต๊อก (ใช้ `reorderQty` ถ้ากำหนดไว้ มิฉะนั้นคำนวณจาก 2 เท่าของขั้นต่ำลบยอดพร้อมใช้)
 * และปัดขึ้นเป็นจำนวนเต็ม
 */
function computeReplenishmentQty(array $stockItem, float $shortageQty = 0.0): float
{
    $qtyOnHand = (float)($stockItem['quantityOnHand'] ?? 0);
    $minStock = (float)($stockItem['minimumStock'] ?? 0);
    $reorderQty = (float)($stockItem['reorderQty'] ?? 0);
    $reservedQty = (float)($stockItem['reservedQuantity'] ?? 0);

    $suggested = $reorderQty > 0.0
        ? $reorderQty
        : max(1.0, ($minStock * 2.0) - max(0.0, $qtyOnHand - $reservedQty));

    if ($shortageQty > 0.0) {
        $suggested = max($suggested, $shortageQty);
    }
    return ceil($suggested);
}

/**
 * ตรวจสอบว่าควรสร้างใบขอสั่งเติมอะไหล่อัตโนมัติหรือไม่ (สต๊อก <= ขั้นต่ำ หรือมีของขาดตาม BOM และยังไม่มีใบสั่งค้างอยู่)
 */
function checkAndAutoCreateReplenishmentOrder(
    PDO $pdo,
    array $stockItem,
    array $actor,
    string $triggerSource = 'AUTO_LOW_STOCK',
    string $projectId = '',
    float $shortageQty = 0.0
): ?array {
    $qtyOnHand = (float)($stockItem['quantityOnHand'] ?? 0);
    $minStock = (float)($stockItem['minimumStock'] ?? 0);

    $isLow = $minStock > 0.0 ? ($qtyOnHand <= $minStock) : false;
    if (!$isLow && $shortageQty <= 0.0) {
        return null;
    }
    if (hasOpenReplenishmentForStockItem($pdo, (string)$stockItem['id'])) {
        return null;
    }

    $orderQty = computeReplenishmentQty($stockItem, $shortageQty);
    $unitCost = (float)($stockItem['unitCost'] ?? 0);
    $supplier = (string)($stockItem['defaultSupplier'] ?? '');

    $note = $shortageQty > 0.0
        ? ('สร้างอัตโนมัติเนื่องจากอะไหล่ไม่พอตาม BOM โครงการ (ขาด ' . $shortageQty . ' ' . ($stockItem['unit'] ?? 'ชิ้น') . ')')
        : ('สร้างอัตโนมัติเมื่อสต๊อกคงเหลือ (' . $qtyOnHand . ') <= ขั้นต่ำ (' . $minStock . ')');

    $order = createReplenishmentOrderForItems(
        $pdo,
        $actor,
        [[
            'stockItemId' => $stockItem['id'],
            'orderedQty'  => $orderQty,
            'unitCost'    => $unitCost,
            'note'        => $note,
        ]],
        $triggerSource,
        $supplier,
        $projectId,
        $note,
        'REQUISITION',
        'REQUESTED'
    );

    if ($order) {
        notifyLowStockAndReplenishment(
            $pdo,
            'LOW_STOCK_PO',
            'สร้างใบขอสั่งซื้ออะไหล่อัตโนมัติ: ' . $order['poNumber'],
            $stockItem['name'] . ' จำนวนสั่งเติม ' . $orderQty . ' ' . ($stockItem['unit'] ?? 'ชิ้น'),
            'SPARE_PART_ORDER',
            $order['id']
        );
    }

    return $order;
}

/**
 * กวาดรายการอะไหล่ที่ต่ำกว่าเกณฑ์ขั้นต่ำทั้งหมด จัดกลุ่มตามซัพพลายเออร์ แล้วสร้างใบสั่งซื้อ (`SUPPLIER_PO`) อัตโนมัติ
 */
function generateLowStockPurchaseOrders(PDO $pdo, array $actor): array
{
    $rows = $pdo->query(
        'SELECT * FROM drd_stock_items WHERE isActive = 1 AND (quantityOnHand <= minimumStock OR (quantityOnHand - reservedQuantity) < minimumStock) ORDER BY defaultSupplier ASC, name ASC'
    )->fetchAll();

    $grouped = [];
    foreach ($rows as $item) {
        $qtyOnHand = (float)$item['quantityOnHand'];
        $minStock = (float)$item['minimumStock'];
        $avail = $qtyOnHand - (float)($item['reservedQuantity'] ?? 0);
        if ($minStock <= 0.0 && ($item['itemGroup'] ?? '') === 'FINISHED_PRODUCT') {
            continue;
        }
        if ($qtyOnHand > $minStock && $avail >= $minStock) {
            continue;
        }
        if (hasOpenReplenishmentForStockItem($pdo, (string)$item['id'])) {
            continue;
        }
        $supplier = trim((string)($item['defaultSupplier'] ?? ''));
        $groupKey = $supplier !== '' ? $supplier : 'ยังไม่ระบุซัพพลายเออร์';
        $grouped[$groupKey][] = [
            'stockItemId' => $item['id'],
            'orderedQty'  => computeReplenishmentQty($item),
            'unitCost'    => (float)($item['unitCost'] ?? 0),
            'note'        => 'คงเหลือ ' . $qtyOnHand . ' (พร้อมใช้ ' . max(0, $avail) . ') / ขั้นต่ำ ' . $minStock,
        ];
    }

    $createdOrders = [];
    foreach ($grouped as $supplier => $lines) {
        $supName = $supplier === 'ยังไม่ระบุซัพพลายเออร์' ? '' : $supplier;
        $order = createReplenishmentOrderForItems(
            $pdo,
            $actor,
            $lines,
            'AUTO_LOW_STOCK',
            $supName,
            '',
            'สร้างใบสั่งเติมสต๊อกอัตโนมัติสำหรับรายการต่ำกว่าเกณฑ์ขั้นต่ำ (' . count($lines) . ' รายการ)',
            'SUPPLIER_PO',
            'REQUESTED'
        );
        if ($order) {
            $createdOrders[] = $order;
        }
    }

    return $createdOrders;
}

/**
 * คำนวณสถานะภาพรวมของ BOM ในโครงการ (`NONE`, `PENDING`, `PARTIAL_RESERVED`, `RESERVED`, `PARTIAL_ISSUED`, `ISSUED`)
 * จากรายการจองทั้งหมดที่ไม่ถูกยกเลิก
 */
function calculateProjectBomStatus(array $reservations): string
{
    if (!$reservations) {
        return 'NONE';
    }
    $activeRows = array_filter($reservations, function (array $r): bool {
        return ($r['status'] ?? '') !== 'CANCELLED' && (float)$r['requiredQty'] > 0;
    });
    if (!$activeRows) {
        return 'NONE';
    }
    $allIssued = true;
    $anyIssued = false;
    $allCovered = true;
    $anyReserved = false;

    foreach ($activeRows as $r) {
        $req = (float)$r['requiredQty'];
        $res = (float)$r['reservedQty'];
        $iss = (float)$r['issuedQty'];
        if ($iss > 0.0) {
            $anyIssued = true;
        }
        if ($iss + 0.0001 < $req) {
            $allIssued = false;
        }
        if ($res > 0.0) {
            $anyReserved = true;
        }
        if ($iss + $res + 0.0001 < $req) {
            $allCovered = false;
        }
    }

    if ($allIssued) {
        return 'ISSUED';
    }
    if ($anyIssued) {
        return 'PARTIAL_ISSUED';
    }
    if ($allCovered) {
        return 'RESERVED';
    }
    if ($anyReserved) {
        return 'PARTIAL_RESERVED';
    }
    return 'PENDING';
}

/**
 * จัดสรรอะไหล่ตาม BOM ให้กับโครงการ รองรับ 3 โหมด:
 * - `RESERVE`: จองอะไหล่จากยอดว่าง (free stock) และสร้างใบขอซื้ออัตโนมัติสำหรับส่วนที่ขาด
 * - `ISSUE`: ตัดสต๊อกจริง (`quantityOnHand`) และปลดยอดจองที่ใช้ไป (ถ้า `$allowPartial = false` จะ throw ทันทีเมื่อของไม่พอครบชุด)
 * - `RELEASE`: คืนยอดจองทั้งหมด (เช่น กรณียกเลิกโครงการ)
 */
function syncProjectBomAllocation(
    PDO $pdo,
    array $actor,
    array $project,
    string $mode = 'RESERVE',
    array $extraBomTargets = [],
    bool $allowPartial = true
): array {
    $projectId = (string)$project['id'];
    $now = nowTimestamp();
    $forUpdate = forUpdateClause($pdo);

    // 1. Gather BOM requirements (from extraBomTargets or project bomTargetType/bomTargetId)
    $requiredByStockId = [];
    if ($extraBomTargets) {
        foreach ($extraBomTargets as $t) {
            $tType = strtoupper((string)($t['targetType'] ?? ''));
            $tId = (int)($t['targetId'] ?? 0);
            $tQty = max(1.0, (float)($t['quantity'] ?? 1));
            if (!in_array($tType, ['SOLUTION', 'PRODUCT'], true) || $tId <= 0) {
                continue;
            }
            $bStmt = $pdo->prepare('SELECT * FROM drd_bom_items WHERE targetType = ? AND targetId = ?');
            $bStmt->execute([$tType, $tId]);
            foreach ($bStmt->fetchAll() as $b) {
                $sid = (string)$b['stockItemId'];
                $requiredByStockId[$sid] = ($requiredByStockId[$sid] ?? 0.0) + ((float)$b['qtyPerUnit'] * $tQty);
            }
        }
    } elseif (!empty($project['bomTargetType']) && !empty($project['bomTargetId'])) {
        $pQty = max(1.0, (float)($project['quantity'] ?: 1));
        $bStmt = $pdo->prepare('SELECT * FROM drd_bom_items WHERE targetType = ? AND targetId = ?');
        $bStmt->execute([(string)$project['bomTargetType'], (int)$project['bomTargetId']]);
        foreach ($bStmt->fetchAll() as $b) {
            $sid = (string)$b['stockItemId'];
            $requiredByStockId[$sid] = ($requiredByStockId[$sid] ?? 0.0) + ((float)$b['qtyPerUnit'] * $pQty);
        }
    }

    // Load existing reservations for this project
    $rStmt = $pdo->prepare('SELECT * FROM drd_stock_reservations WHERE projectId = ?' . $forUpdate);
    $rStmt->execute([$projectId]);
    $existingByStock = [];
    foreach ($rStmt->fetchAll() as $r) {
        $existingByStock[(string)$r['stockItemId']] = $r;
    }

    // If mode is RELEASE (e.g. cancelled project)
    if ($mode === 'RELEASE') {
        foreach ($existingByStock as $sid => $res) {
            $resQty = (float)$res['reservedQty'];
            if ($resQty > 0.0) {
                $sStmt = $pdo->prepare('SELECT * FROM drd_stock_items WHERE id = ?' . $forUpdate);
                $sStmt->execute([$sid]);
                if ($sItem = $sStmt->fetch()) {
                    $nextReserved = max(0.0, (float)($sItem['reservedQuantity'] ?? 0) - $resQty);
                    $pdo->prepare('UPDATE drd_stock_items SET reservedQuantity = ? WHERE id = ?')->execute([$nextReserved, $sid]);
                }
            }
            $nextStatus = (float)$res['issuedQty'] > 0 ? 'ISSUED' : 'CANCELLED';
            $pdo->prepare('UPDATE drd_stock_reservations SET reservedQty = 0, status = ?, updatedAt = ? WHERE id = ?')
                ->execute([$nextStatus, $now, $res['id']]);
        }
        $pdo->prepare("UPDATE drd_projects SET bomStatus = 'NONE' WHERE id = ?")->execute([$projectId]);
        return ['bomStatus' => 'NONE', 'issuedCount' => 0, 'reservedCount' => 0, 'shortages' => [], 'autoOrdersCreated' => []];
    }

    // If no BOM items matched directly, keep existing non-cancelled reservations
    if (!$requiredByStockId && $existingByStock) {
        foreach ($existingByStock as $sid => $res) {
            if (($res['status'] ?? '') !== 'CANCELLED' && (float)$res['requiredQty'] > 0) {
                $requiredByStockId[$sid] = (float)$res['requiredQty'];
            }
        }
    }

    if (!$requiredByStockId) {
        $pdo->prepare("UPDATE drd_projects SET bomStatus = 'NONE' WHERE id = ?")->execute([$projectId]);
        return ['bomStatus' => 'NONE', 'issuedCount' => 0, 'reservedCount' => 0, 'shortages' => [], 'autoOrdersCreated' => []];
    }

    // Ensure reservation row exists & update requiredQty
    foreach ($requiredByStockId as $sid => $reqQty) {
        if (isset($existingByStock[$sid])) {
            $res = $existingByStock[$sid];
            $finalReq = max($reqQty, (float)$res['issuedQty']);
            $pdo->prepare('UPDATE drd_stock_reservations SET requiredQty = ?, updatedAt = ? WHERE id = ?')
                ->execute([$finalReq, $now, $res['id']]);
            $existingByStock[$sid]['requiredQty'] = $finalReq;
        } else {
            $resId = uuid4();
            $pdo->prepare(
                "INSERT INTO drd_stock_reservations (id, projectId, stockItemId, requiredQty, reservedQty, issuedQty, status, note, createdAt, updatedAt)
                 VALUES (?, ?, ?, ?, 0, 0, 'PENDING', '', ?, ?)"
            )->execute([$resId, $projectId, $sid, $reqQty, $now, $now]);
            $existingByStock[$sid] = [
                'id'          => $resId,
                'projectId'   => $projectId,
                'stockItemId' => $sid,
                'requiredQty' => $reqQty,
                'reservedQty' => 0.0,
                'issuedQty'   => 0.0,
                'status'      => 'PENDING',
                'note'        => '',
            ];
        }
    }

    $issuedCount = 0;
    $reservedCount = 0;
    $shortages = [];
    $autoOrdersCreated = [];

    // Pre-check shortages when strict ISSUE (!allowPartial)
    if ($mode === 'ISSUE' && !$allowPartial) {
        $missingMsgs = [];
        foreach ($requiredByStockId as $sid => $reqQty) {
            $res = $existingByStock[$sid];
            $remaining = max(0.0, (float)$res['requiredQty'] - (float)$res['issuedQty']);
            if ($remaining <= 0.0) {
                continue;
            }
            $sStmt = $pdo->prepare('SELECT * FROM drd_stock_items WHERE id = ? AND isActive = 1' . $forUpdate);
            $sStmt->execute([$sid]);
            $item = $sStmt->fetch();
            if (!$item) {
                $missingMsgs[] = 'ไม่พบรายการอะไหล่ ID ' . $sid;
                continue;
            }
            $otherReserved = max(0.0, (float)($item['reservedQuantity'] ?? 0) - (float)$res['reservedQty']);
            $usableForProject = max(0.0, (float)$item['quantityOnHand'] - $otherReserved);
            if ($usableForProject + 0.0001 < $remaining) {
                $short = round($remaining - $usableForProject, 2);
                $missingMsgs[] = $item['name'] . ' (ต้องการ ' . $remaining . ' / พร้อมเบิก ' . $usableForProject . ' / ขาด ' . $short . ' ' . $item['unit'] . ')';
            }
        }
        if ($missingMsgs) {
            throw new RuntimeException('อะไหล่ในคลังไม่พอเบิกทั้งชุดตาม BOM: ' . implode(', ', $missingMsgs));
        }
    }

    foreach ($requiredByStockId as $sid => $reqQty) {
        $res = $existingByStock[$sid];
        $currentReq = (float)$res['requiredQty'];
        $currentRes = (float)$res['reservedQty'];
        $currentIss = (float)$res['issuedQty'];

        $sStmt = $pdo->prepare('SELECT * FROM drd_stock_items WHERE id = ? AND isActive = 1' . $forUpdate);
        $sStmt->execute([$sid]);
        $item = $sStmt->fetch();
        if (!$item) {
            continue;
        }

        $onHand = (float)$item['quantityOnHand'];
        $totalReserved = (float)($item['reservedQuantity'] ?? 0);
        $otherReserved = max(0.0, $totalReserved - $currentRes);
        $freeStock = max(0.0, $onHand - $totalReserved);
        $usableForProject = max(0.0, $onHand - $otherReserved);

        if ($mode === 'ISSUE') {
            $remainingToIssue = max(0.0, $currentReq - $currentIss);
            if ($remainingToIssue > 0.0) {
                $issueNow = min($remainingToIssue, $usableForProject);
                if ($issueNow > 0.0) {
                    $usedFromReserve = min($issueNow, $currentRes);
                    $nextOnHand = max(0.0, $onHand - $issueNow);
                    $nextReservedTotal = max(0.0, $totalReserved - $usedFromReserve);

                    $pdo->prepare('UPDATE drd_stock_items SET quantityOnHand = ?, reservedQuantity = ? WHERE id = ?')
                        ->execute([$nextOnHand, $nextReservedTotal, $sid]);

                    $txId = uuid4();
                    $pdo->prepare(
                        "INSERT INTO drd_stock_transactions (id, stockItemId, transactionType, quantity, projectId, projectName, purpose, requestedByEmail, issuedByEmail, note, requestedByUserId, requestedByName, issuedByName, createdAt)
                         VALUES (?, ?, 'ISSUE_PROJECT', ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
                    )->execute([
                        $txId,
                        $sid,
                        $issueNow,
                        $projectId,
                        $project['name'] ?? '',
                        'เบิกอะไหล่ตาม BOM โครงการ',
                        '',
                        $actor['email'] ?? '',
                        'หักอะไหล่อัตโนมัติตาม BOM',
                        $actor['id'] ?? '',
                        $actor['fullName'] ?: ($actor['email'] ?? ''),
                        $actor['fullName'] ?: ($actor['email'] ?? ''),
                        $now,
                    ]);

                    $currentIss += $issueNow;
                    $currentRes = max(0.0, $currentRes - $usedFromReserve);
                    $issuedCount++;

                    $sStmt->execute([$sid]);
                    $afterItem = $sStmt->fetch();
                    logActivity($pdo, $actor['email'] ?? '', 'STOCK_TRANSACTION', $txId, 'CREATE', 'เบิกตาม BOM โครงการ: ' . $item['name'] . ' x' . $issueNow, $item, $afterItem);
                }

                $shortage = max(0.0, $currentReq - $currentIss - $currentRes);
                $sStmt->execute([$sid]);
                $latestItem = $sStmt->fetch() ?: $item;

                if ($shortage > 0.0) {
                    $shortages[] = [
                        'stockItemId' => $sid,
                        'name'        => $latestItem['name'],
                        'itemCode'    => $latestItem['itemCode'],
                        'shortageQty' => $shortage,
                        'unit'        => $latestItem['unit'],
                    ];
                    if ($autoPo = checkAndAutoCreateReplenishmentOrder($pdo, $latestItem, $actor, 'BOM_SHORTAGE', $projectId, $shortage)) {
                        $autoOrdersCreated[] = $autoPo;
                    }
                } elseif ((float)$latestItem['minimumStock'] > 0.0 && (float)$latestItem['quantityOnHand'] <= (float)$latestItem['minimumStock']) {
                    notifyLowStockAndReplenishment(
                        $pdo,
                        'LOW_STOCK',
                        'ชิ้นงาน/อะไหล่ต่ำกว่าขั้นต่ำหลังเบิก BOM',
                        $latestItem['name'] . ' คงเหลือ ' . $latestItem['quantityOnHand'] . ' ' . $latestItem['unit'],
                        'STOCK_ITEM',
                        $sid
                    );
                    if ($autoPo = checkAndAutoCreateReplenishmentOrder($pdo, $latestItem, $actor, 'AUTO_LOW_STOCK', $projectId, 0.0)) {
                        $autoOrdersCreated[] = $autoPo;
                    }
                }
            }
        } else {
            // RESERVE mode
            $stillNeedReserve = max(0.0, $currentReq - $currentIss - $currentRes);
            if ($stillNeedReserve > 0.0 && $freeStock > 0.0) {
                $addRes = min($stillNeedReserve, $freeStock);
                $currentRes += $addRes;
                $totalReserved += $addRes;
                $pdo->prepare('UPDATE drd_stock_items SET reservedQuantity = ? WHERE id = ?')
                    ->execute([$totalReserved, $sid]);
                $reservedCount++;
            }
            $shortage = max(0.0, $currentReq - $currentIss - $currentRes);
            if ($shortage > 0.0) {
                $shortages[] = [
                    'stockItemId' => $sid,
                    'name'        => $item['name'],
                    'itemCode'    => $item['itemCode'],
                    'shortageQty' => $shortage,
                    'unit'        => $item['unit'],
                ];
                if ($autoPo = checkAndAutoCreateReplenishmentOrder($pdo, $item, $actor, 'BOM_SHORTAGE', $projectId, $shortage)) {
                    $autoOrdersCreated[] = $autoPo;
                }
            }
        }

        if ($currentIss + 0.0001 >= $currentReq) {
            $rowStatus = 'ISSUED';
        } elseif ($currentRes + $currentIss + 0.0001 >= $currentReq) {
            $rowStatus = 'RESERVED';
        } elseif ($currentRes > 0.0 || $currentIss > 0.0) {
            $rowStatus = 'PARTIAL';
        } else {
            $rowStatus = 'PENDING';
        }

        $pdo->prepare('UPDATE drd_stock_reservations SET reservedQty = ?, issuedQty = ?, status = ?, updatedAt = ? WHERE id = ?')
            ->execute([$currentRes, $currentIss, $rowStatus, $now, $res['id']]);
        $existingByStock[$sid]['reservedQty'] = $currentRes;
        $existingByStock[$sid]['issuedQty'] = $currentIss;
        $existingByStock[$sid]['status'] = $rowStatus;
    }

    $bomStatus = calculateProjectBomStatus($existingByStock);
    $pdo->prepare('UPDATE drd_projects SET bomStatus = ? WHERE id = ?')->execute([$bomStatus, $projectId]);

    return [
        'bomStatus'         => $bomStatus,
        'issuedCount'       => $issuedCount,
        'reservedCount'     => $reservedCount,
        'shortages'         => $shortages,
        'autoOrdersCreated' => $autoOrdersCreated,
    ];
}

/**
 * สร้างใบขอเบิก/สั่งซื้ออะไหล่แบบกำหนดเองโดยเจ้าหน้าที่ (`triggerSource = 'MANUAL'`)
 */
function saveManualSparePartOrder(PDO $pdo, array $actor, array $payload): array
{
    $items = $payload['items'] ?? [];
    if (!is_array($items) || !count($items)) {
        throw new RuntimeException('กรุณาเพิ่มรายการอะไหล่อย่างน้อย 1 รายการ');
    }

    $orderType = strtoupper((string)($payload['orderType'] ?? 'SUPPLIER_PO'));
    if (!in_array($orderType, DRD_CONFIG['SPARE_PART_ORDER_TYPES'], true)) {
        $orderType = 'SUPPLIER_PO';
    }
    $status = strtoupper((string)($payload['status'] ?? 'REQUESTED'));
    if (!in_array($status, ['DRAFT', 'REQUESTED', 'ORDERED'], true)) {
        $status = 'REQUESTED';
    }
    $supplierName = cleanText($payload['supplierName'] ?? '');
    $supplierContact = cleanText($payload['supplierContact'] ?? '');
    $expectedDate = cleanDate($payload['expectedDate'] ?? '') ?: date('Y-m-d', strtotime('+5 days'));
    $projectId = trim((string)($payload['projectId'] ?? ''));
    $note = cleanText($payload['note'] ?? '');

    $cleanLines = [];
    $totalAmount = 0.0;
    foreach ($items as $line) {
        $sid = trim((string)($line['stockItemId'] ?? ''));
        $qty = (float)($line['orderedQty'] ?? 0);
        if ($sid === '' || !is_finite($qty) || $qty <= 0.0) {
            throw new RuntimeException('รายการอะไหล่และจำนวนสั่งซื้อต้องถูกต้องและมากกว่า 0');
        }
        $sStmt = $pdo->prepare('SELECT * FROM drd_stock_items WHERE id = ? AND isActive = 1 LIMIT 1');
        $sStmt->execute([$sid]);
        $stockItem = $sStmt->fetch();
        if (!$stockItem) {
            throw new RuntimeException('ไม่พบรายการอะไหล่ ID: ' . $sid);
        }
        $cost = isset($line['unitCost']) && $line['unitCost'] !== '' ? max(0.0, (float)$line['unitCost']) : (float)($stockItem['unitCost'] ?? 0);
        $lineTotal = $qty * $cost;
        $totalAmount += $lineTotal;
        $cleanLines[] = [
            'stockItemId' => $sid,
            'orderedQty'  => $qty,
            'unitCost'    => $cost,
            'lineTotal'   => $lineTotal,
            'note'        => cleanText($line['note'] ?? ''),
        ];
    }

    $now = nowTimestamp();
    $orderId = uuid4();
    $poNumber = generateNextSparePartPoNumber($pdo);

    $pdo->prepare(
        "INSERT INTO drd_spare_part_orders (id, poNumber, orderType, triggerSource, supplierName, supplierContact, projectId, status, expectedDate, receivedAt, requestedByUserId, requestedByName, approvedByEmail, totalAmount, note, createdAt, updatedAt)
         VALUES (?, ?, ?, 'MANUAL', ?, ?, ?, ?, ?, NULL, ?, ?, '', ?, ?, ?, ?)"
    )->execute([
        $orderId,
        $poNumber,
        $orderType,
        $supplierName,
        $supplierContact,
        $projectId !== '' ? $projectId : null,
        $status,
        $expectedDate,
        $actor['id'] ?? '',
        $actor['fullName'] ?: ($actor['email'] ?? ''),
        $totalAmount,
        $note,
        $now,
        $now,
    ]);

    $insItem = $pdo->prepare(
        'INSERT INTO drd_spare_part_order_items (id, sparePartOrderId, stockItemId, orderedQty, receivedQty, unitCost, lineTotal, note, createdAt, updatedAt)
         VALUES (?, ?, ?, ?, 0, ?, ?, ?, ?, ?)'
    );
    foreach ($cleanLines as $cl) {
        $insItem->execute([
            uuid4(),
            $orderId,
            $cl['stockItemId'],
            $cl['orderedQty'],
            $cl['unitCost'],
            $cl['lineTotal'],
            $cl['note'],
            $now,
            $now,
        ]);
    }

    $out = $pdo->prepare('SELECT * FROM drd_spare_part_orders WHERE id = ?');
    $out->execute([$orderId]);
    $created = $out->fetch();
    logActivity($pdo, $actor['email'], 'SPARE_PART_ORDER', $orderId, 'CREATE', 'สร้างใบขอเบิก-สั่งซื้ออะไหล่ ' . $poNumber, null, $created);
    return $created;
}

/**
 * อัปเดตสถานะใบสั่งซื้ออะไหล่ (ห้ามตั้งเป็น `RECEIVED` / `PARTIAL_RECEIVED` ตรงๆ ต้องผ่าน `receiveSparePartOrderRecord()` เพื่อปรับยอดสต๊อกจริง)
 */
function updateSparePartOrderStatusRecord(PDO $pdo, array $actor, array $payload): array
{
    validateRequired($payload, ['id', 'status']);
    $id = (string)$payload['id'];
    $status = strtoupper((string)$payload['status']);
    if (!in_array($status, DRD_CONFIG['SPARE_PART_ORDER_STATUS'], true)) {
        throw new RuntimeException('สถานะใบสั่งซื้ออะไหล่ไม่ถูกต้อง');
    }
    if ($status === 'RECEIVED' || $status === 'PARTIAL_RECEIVED') {
        throw new RuntimeException('กรุณาใช้ปุ่มรับเข้าคลัง (RECEIVE) เพื่ออัปเดตยอดสต๊อกจริง');
    }

    $stmt = $pdo->prepare('SELECT * FROM drd_spare_part_orders WHERE id = ?');
    $stmt->execute([$id]);
    $order = $stmt->fetch();
    if (!$order) {
        throw new RuntimeException('ไม่พบใบขอเบิก-สั่งซื้ออะไหล่');
    }
    if ($order['status'] === 'RECEIVED') {
        throw new RuntimeException('ใบสั่งซื้อนี้รับเข้าคลังครบแล้ว');
    }

    $supplierName = array_key_exists('supplierName', $payload) ? cleanText($payload['supplierName']) : (string)$order['supplierName'];
    $expectedDate = array_key_exists('expectedDate', $payload) ? (cleanDate($payload['expectedDate']) ?: $order['expectedDate']) : $order['expectedDate'];
    $note = array_key_exists('note', $payload) ? cleanText($payload['note']) : (string)($order['note'] ?? '');
    $approvedBy = in_array($status, ['ORDERED'], true) ? ($actor['email'] ?? '') : (string)($order['approvedByEmail'] ?? '');

    $pdo->prepare('UPDATE drd_spare_part_orders SET status = ?, supplierName = ?, expectedDate = ?, note = ?, approvedByEmail = ?, updatedAt = ? WHERE id = ?')
        ->execute([$status, $supplierName, $expectedDate, $note, $approvedBy, nowTimestamp(), $id]);

    $stmt->execute([$id]);
    $after = $stmt->fetch();
    logActivity($pdo, $actor['email'], 'SPARE_PART_ORDER', $id, 'UPDATE', 'อัปเดตสถานะ ' . $order['poNumber'] . ' -> ' . $status, $order, $after);
    return $after;
}

/**
 * หลังรับอะไหล่เข้าคลัง จะไล่จัดสรร/จองยอดว่างที่เพิ่มขึ้นมาให้กับโครงการที่รอค้างอยู่ (`PENDING`/`PARTIAL`) ตามลำดับเวลา (FIFO)
 */
function topUpWaitingReservationsForStockItem(PDO $pdo, string $stockItemId): void
{
    $forUpdate = forUpdateClause($pdo);
    $sStmt = $pdo->prepare('SELECT * FROM drd_stock_items WHERE id = ? AND isActive = 1' . $forUpdate);
    $sStmt->execute([$stockItemId]);
    $stockItem = $sStmt->fetch();
    if (!$stockItem) {
        return;
    }

    $freeStock = max(0.0, (float)$stockItem['quantityOnHand'] - (float)($stockItem['reservedQuantity'] ?? 0));
    if ($freeStock <= 0.0) {
        return;
    }

    $rStmt = $pdo->prepare(
        "SELECT r.*, p.bomAutoDeduct
         FROM drd_stock_reservations r
         INNER JOIN drd_projects p ON p.id = r.projectId
         WHERE r.stockItemId = ?
           AND r.status IN ('PENDING', 'PARTIAL')
           AND p.isArchived = 0
           AND p.status NOT IN ('COMPLETED', 'DELIVERED', 'CANCELLED')
         ORDER BY r.createdAt ASC" . $forUpdate
    );
    $rStmt->execute([$stockItemId]);
    $now = nowTimestamp();
    $affectedProjects = [];

    foreach ($rStmt->fetchAll() as $res) {
        if ($freeStock <= 0.0) {
            break;
        }
        $need = max(0.0, (float)$res['requiredQty'] - (float)$res['issuedQty'] - (float)$res['reservedQty']);
        if ($need <= 0.0) {
            continue;
        }
        $addRes = min($need, $freeStock);
        $nextRes = (float)$res['reservedQty'] + $addRes;
        $freeStock -= $addRes;
        $totalReserved = (float)($stockItem['reservedQuantity'] ?? 0) + $addRes;
        $stockItem['reservedQuantity'] = $totalReserved;

        $pdo->prepare('UPDATE drd_stock_items SET reservedQuantity = ? WHERE id = ?')->execute([$totalReserved, $stockItemId]);
        $rowStatus = ($nextRes + (float)$res['issuedQty'] + 0.0001 >= (float)$res['requiredQty']) ? 'RESERVED' : 'PARTIAL';
        $pdo->prepare('UPDATE drd_stock_reservations SET reservedQty = ?, status = ?, updatedAt = ? WHERE id = ?')
            ->execute([$nextRes, $rowStatus, $now, $res['id']]);
        $affectedProjects[(string)$res['projectId']] = true;
    }

    foreach (array_keys($affectedProjects) as $pid) {
        $pRes = $pdo->prepare('SELECT * FROM drd_stock_reservations WHERE projectId = ?');
        $pRes->execute([$pid]);
        $bomStatus = calculateProjectBomStatus($pRes->fetchAll());
        $pdo->prepare('UPDATE drd_projects SET bomStatus = ? WHERE id = ?')->execute([$bomStatus, $pid]);
    }
}

/**
 * รับอะไหล่เข้าคลังตามใบสั่งซื้อ (รองรับทั้งรับครบและรับบางส่วน):
 * เพิ่มยอด `quantityOnHand`, บันทึก transaction ชนิด `RECEIVE`, เรียก `topUpWaitingReservationsForStockItem()`
 * และอัปเดตสถานะใบสั่งซื้อเป็น `PARTIAL_RECEIVED` หรือ `RECEIVED`
 */
function receiveSparePartOrderRecord(PDO $pdo, array $actor, array $payload): array
{
    validateRequired($payload, ['id']);
    $orderId = (string)$payload['id'];
    $forUpdate = forUpdateClause($pdo);
    $now = nowTimestamp();

    $oStmt = $pdo->prepare('SELECT * FROM drd_spare_part_orders WHERE id = ?' . $forUpdate);
    $oStmt->execute([$orderId]);
    $order = $oStmt->fetch();
    if (!$order) {
        throw new RuntimeException('ไม่พบใบขอเบิก-สั่งซื้ออะไหล่');
    }
    if ($order['status'] === 'CANCELLED') {
        throw new RuntimeException('ไม่สามารถรับของจากใบสั่งซื้อที่ยกเลิกแล้ว');
    }
    if ($order['status'] === 'RECEIVED') {
        throw new RuntimeException('ใบสั่งซื้อนี้รับเข้าคลังครบแล้ว');
    }

    $iStmt = $pdo->prepare('SELECT * FROM drd_spare_part_order_items WHERE sparePartOrderId = ?' . $forUpdate);
    $iStmt->execute([$orderId]);
    $orderItems = $iStmt->fetchAll();
    if (!$orderItems) {
        throw new RuntimeException('ใบสั่งซื้อไม่มีรายการอะไหล่');
    }

    $requestedMap = [];
    if (!empty($payload['items']) && is_array($payload['items'])) {
        foreach ($payload['items'] as $row) {
            if (!empty($row['id'])) {
                $requestedMap[(string)$row['id']] = max(0.0, (float)($row['receiveQty'] ?? 0));
            }
        }
    }

    $receivedLinesCount = 0;
    $allComplete = true;

    foreach ($orderItems as $oi) {
        $remaining = max(0.0, (float)$oi['orderedQty'] - (float)$oi['receivedQty']);
        if ($remaining <= 0.0) {
            continue;
        }
        $recvNow = $requestedMap ? ($requestedMap[(string)$oi['id']] ?? 0.0) : $remaining;
        if ($recvNow > $remaining + 0.0001) {
            throw new RuntimeException('จำนวนรับเข้าเกินยอดค้างรับของใบสั่งซื้อ');
        }
        if ($recvNow <= 0.0) {
            $allComplete = false;
            continue;
        }

        $nextReceived = (float)$oi['receivedQty'] + $recvNow;
        if ($nextReceived + 0.0001 < (float)$oi['orderedQty']) {
            $allComplete = false;
        }

        $pdo->prepare('UPDATE drd_spare_part_order_items SET receivedQty = ?, updatedAt = ? WHERE id = ?')
            ->execute([$nextReceived, $now, $oi['id']]);

        $sStmt = $pdo->prepare('SELECT * FROM drd_stock_items WHERE id = ? AND isActive = 1' . $forUpdate);
        $sStmt->execute([$oi['stockItemId']]);
        $stockItem = $sStmt->fetch();
        if (!$stockItem) {
            throw new RuntimeException('ไม่พบรายการอะไหล่ในคลัง ID: ' . $oi['stockItemId']);
        }

        $nextOnHand = (float)$stockItem['quantityOnHand'] + $recvNow;
        $pdo->prepare('UPDATE drd_stock_items SET quantityOnHand = ? WHERE id = ?')
            ->execute([$nextOnHand, $stockItem['id']]);

        $txId = uuid4();
        $pdo->prepare(
            "INSERT INTO drd_stock_transactions (id, stockItemId, transactionType, quantity, projectId, projectName, purpose, requestedByEmail, issuedByEmail, note, requestedByUserId, requestedByName, issuedByName, createdAt)
             VALUES (?, ?, 'RECEIVE', ?, ?, '', ?, ?, ?, ?, ?, ?, ?, ?)"
        )->execute([
            $txId,
            $stockItem['id'],
            $recvNow,
            (string)($order['projectId'] ?? ''),
            'รับเข้าคลังจาก ' . $order['poNumber'],
            '',
            $actor['email'] ?? '',
            cleanText($payload['note'] ?? ('ซัพพลายเออร์: ' . ($order['supplierName'] ?: '-'))),
            $actor['id'] ?? '',
            $actor['fullName'] ?: ($actor['email'] ?? ''),
            $actor['fullName'] ?: ($actor['email'] ?? ''),
            $now,
        ]);

        topUpWaitingReservationsForStockItem($pdo, (string)$stockItem['id']);
        $receivedLinesCount++;
    }

    if ($receivedLinesCount === 0) {
        throw new RuntimeException('กรุณาระบุจำนวนรับเข้าอย่างน้อย 1 รายการ');
    }

    $nextStatus = $allComplete ? 'RECEIVED' : 'PARTIAL_RECEIVED';
    $receivedAt = $allComplete ? $now : $order['receivedAt'];
    $pdo->prepare('UPDATE drd_spare_part_orders SET status = ?, receivedAt = ?, updatedAt = ? WHERE id = ?')
        ->execute([$nextStatus, $receivedAt, $now, $orderId]);

    $oStmt->execute([$orderId]);
    $after = $oStmt->fetch();
    logActivity($pdo, $actor['email'], 'SPARE_PART_ORDER', $orderId, 'RECEIVE', 'รับอะไหล่เข้าคลังตามใบสั่งซื้อ ' . $order['poNumber'] . ' (' . $nextStatus . ')', $order, $after);

    return $after;
}
