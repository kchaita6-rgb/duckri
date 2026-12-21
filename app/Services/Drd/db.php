<?php
declare(strict_types=1);

/**
 * DRD Database & Auth Helpers (`app/Services/Drd/db.php`)
 * รวมฟังก์ชันพื้นฐานสำหรับโมดูล DRD: การเชื่อมต่อ PDO, การสร้าง UUID, การทำความสะอาด input,
 * การระบุตัวตนผู้ใช้/ตรวจสิทธิ์ (RBAC), การบันทึก Activity Log และการส่ง Notification ภายในระบบ
 *
 * การทำงานสำคัญ:
 * - `getDb()`: ใช้ PDO connection เดียวกับ Laravel หากถูกเรียกผ่าน Laravel bridge มิฉะนั้นเปิด PDO ตรงด้วยค่าจาก config.php
 * - `getCurrentUser()`: ดึงผู้ใช้ปัจจุบันจาก Laravel backend session เป็นหลัก (และ auto-sync เข้า `drd_users` ถ้ายังไม่เคยมี)
 *   หากรันแบบ standalone จะอ่านจาก `$_SESSION['drd_user_email']` หรือ fallback ไป default admin
 * - `forUpdateClause()`: เติม `FOR UPDATE` เฉพาะตอนใช้ MySQL เพื่อให้รองรับ SQLite ในชุดทดสอบได้โดยไม่พัง
 *
 * ข้อควรระวัง:
 * - โมดูลนี้เขียนในรูปแบบ procedural helper เพื่อใช้งานได้ทั้งผ่าน Laravel และ standalone PHP
 */

require_once __DIR__ . '/config.php';

/**
 * คืนค่า PDO connection ร่วมของระบบ (ใช้ connection ของ Laravel ก่อนหากมี มิฉะนั้นเปิด PDO ตรงไปยัง MySQL)
 */
function getDb(): PDO
{
    static $pdo = null;
    if (class_exists(\Illuminate\Support\Facades\DB::class)) {
        try {
            $laravelPdo = \Illuminate\Support\Facades\DB::connection()->getPdo();
            $laravelPdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $laravelPdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            return $laravelPdo;
        } catch (Throwable $e) {
            // Fall back to direct PDO below
        }
    }
    if ($pdo !== null) {
        return $pdo;
    }
    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        DRD_DB_HOST,
        DRD_DB_PORT,
        DRD_DB_NAME
    );
    $pdo = new PDO($dsn, DRD_DB_USER, DRD_DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
    return $pdo;
}

/**
 * สร้างรหัส UUID เวอร์ชัน 4 สำหรับ primary key ของตารางกลุ่ม `drd_*`
 */
function uuid4(): string
{
    $data = random_bytes(16);
    $data[6] = chr((ord($data[6]) & 0x0f) | 0x40);
    $data[8] = chr((ord($data[8]) & 0x3f) | 0x80);
    return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
}

/**
 * ตรวจสอบว่าฟิลด์บังคับใน `$payload` มีค่าครบและไม่เป็นค่าว่าง มิฉะนั้น throw RuntimeException
 */
function validateRequired(array $payload, array $fields): void
{
    foreach ($fields as $field) {
        if (!array_key_exists($field, $payload) || $payload[$field] === null || trim((string)$payload[$field]) === '') {
            throw new RuntimeException('กรุณาระบุ ' . $field);
        }
    }
}

/**
 * ทำความสะอาดข้อความทั่วไปโดย trim ช่องว่างและตัด `<` `>` เพื่อลดความเสี่ยง HTML injection
 */
function cleanText($value): string
{
    return str_replace(['<', '>'], '', trim((string)($value ?? '')));
}

/**
 * แปลงและตรวจสอบรูปแบบอีเมล หากไม่ถูกต้องจะคืนค่า string ว่าง
 */
function cleanEmail($value): string
{
    $email = strtolower(trim((string)($value ?? '')));
    return ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) ? $email : '';
}

/**
 * แปลงค่าวันที่ให้เป็นรูปแบบ `YYYY-MM-DD` (รับเฉพาะ 10 ตัวแรก) หากไม่ถูกต้องคืน null
 */
function cleanDate($value): ?string
{
    $s = trim((string)($value ?? ''));
    if ($s === '') {
        return null;
    }
    $date = substr($s, 0, 10);
    return preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) ? $date : null;
}

/**
 * ค้นหาพนักงานที่ยังเปิดใช้งานอยู่ (`isActive = 1`) จากตาราง `drd_users`
 */
function findEmployee(PDO $pdo, string $employeeId): ?array
{
    if ($employeeId === '') {
        return null;
    }
    $stmt = $pdo->prepare('SELECT * FROM drd_users WHERE id = ? AND isActive = 1 LIMIT 1');
    $stmt->execute([$employeeId]);
    $row = $stmt->fetch();
    return $row ?: null;
}

/**
 * ระบุบัญชีผู้ใช้งานปัจจุบัน:
 * - ถ้ารันผ่าน Laravel backend session จะจับคู่ด้วย `backend_email` และ auto-sync จาก `users` ไป `drd_users` หากยังไม่พบ
 * - ถ้ารันแบบ standalone จะดู `$_SESSION['drd_user_email']`, `DRD_DEFAULT_ADMIN_EMAIL` และ fallback แอดมินคนแรกใน `drd_users`
 */
function getCurrentUser(PDO $pdo): array
{
    $email = '';
    $isLaravelSession = function_exists('session') && session()->get('backend_logined') === true && session()->has('backend_email');
    if ($isLaravelSession) {
        $email = strtolower(trim((string) session()->get('backend_email')));
    } else {
        if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
            session_start();
        }
        if (!empty($_SESSION['drd_user_email'])) {
            $email = strtolower(trim((string)$_SESSION['drd_user_email']));
        } elseif (DRD_DEFAULT_ADMIN_EMAIL !== '') {
            $email = strtolower(DRD_DEFAULT_ADMIN_EMAIL);
        }
    }

    if ($email !== '') {
        $stmt = $pdo->prepare('SELECT * FROM drd_users WHERE LOWER(email) = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user) {
            if ((int) ($user['isActive'] ?? 0) !== 1) {
                throw new RuntimeException('บัญชีผู้ใช้ (' . $email . ') ถูกปิดใช้งาน');
            }
            if ($isLaravelSession) {
                $user['username'] = (string) session()->get('backend_username', '');
            }
            return $user;
        }
        if ($isLaravelSession) {
            $sessionUserId = (int) session()->get('backend_user_id', 0);
            if ($sessionUserId > 0 && class_exists(\App\Models\users::class) && class_exists(\App\Services\BackendStaffService::class)) {
                $laravelUser = \App\Models\users::where('id', $sessionUserId)
                    ->whereIn('user_type', [4, 8])
                    ->where('status', 1)
                    ->first();
                if ($laravelUser) {
                    app(\App\Services\BackendStaffService::class)->syncToDrdUsers($laravelUser);
                    $stmt->execute([$email]);
                    $synced = $stmt->fetch();
                    if ($synced && (int) ($synced['isActive'] ?? 0) === 1) {
                        $synced['username'] = (string) ($laravelUser->username ?? '');
                        return $synced;
                    }
                }
            }
            throw new RuntimeException('บัญชีผู้ใช้ (' . $email . ') ไม่มีสิทธิ์เข้าใช้งานระบบ DRD หรือถูกปิดใช้งาน');
        }
    }

    $fallback = $pdo->query("SELECT * FROM drd_users WHERE role IN ('ADMIN', 'PROGRAMMER') AND isActive = 1 ORDER BY createdAt ASC LIMIT 1")->fetch();
    if (!$fallback) {
        throw new RuntimeException('ไม่พบบัญชีผู้ใช้ที่มีสิทธิ์เข้าใช้งานในตาราง drd_users กรุณานำเข้า schema.sql ก่อนใช้งาน');
    }
    return $fallback;
}

/**
 * ตรวจสอบว่า role เป็นผู้ดูแลระบบสูงสุดของ DRD (`ADMIN` หรือ `PROGRAMMER`) หรือไม่
 */
function isDrdAdminRole(string $role): bool
{
    return in_array($role, ['ADMIN', 'PROGRAMMER'], true);
}

/**
 * บังคับตรวจสิทธิ์ก่อนทำ action หาก `$roles` มี `ADMIN` จะนับรวม `PROGRAMMER` ให้โดยอัตโนมัติ
 */
function requireRole(PDO $pdo, array $roles): array
{
    $user = getCurrentUser($pdo);
    $effectiveRoles = $roles;
    if (in_array('ADMIN', $roles, true) && !in_array('PROGRAMMER', $effectiveRoles, true)) {
        $effectiveRoles[] = 'PROGRAMMER';
    }
    if (!in_array($user['role'], $effectiveRoles, true)) {
        throw new RuntimeException('คุณไม่มีสิทธิ์ดำเนินการนี้');
    }
    return $user;
}

/**
 * ตรวจสอบว่าผู้ใช้มีสิทธิ์จัดการโครงการนั้นหรือไม่ (Admin/Programmer, PM, เจ้าของโครงการ, ผู้รับมอบหมาย หรือผู้รับมอบงานต่อ)
 */
function canManageProject(array $user, array $project): bool
{
    $uid = (string)($user['id'] ?? '');
    $uEmail = strtolower((string)($user['email'] ?? ''));
    return isDrdAdminRole((string) ($user['role'] ?? ''))
        || $user['role'] === 'PROJECT_MANAGER'
        || ($uid !== '' && $uid === (string)($project['projectManagerId'] ?? ''))
        || ($uEmail !== '' && $uEmail === strtolower((string)($project['projectManagerEmail'] ?? '')))
        || ($uid !== '' && $uid === (string)($project['assigneeUserId'] ?? ''))
        || ($uEmail !== '' && $uEmail === strtolower((string)($project['assigneeUserEmail'] ?? '')))
        || ((bool)($project['isHandedOver'] ?? false) && (
            ($uid !== '' && $uid === (string)($project['handoverToUserId'] ?? ''))
            || ($uEmail !== '' && $uEmail === strtolower((string)($project['handoverToEmail'] ?? '')))
        ));
}

/**
 * บันทึกประวัติการเปลี่ยนแปลง (before/after JSON) ลงตาราง `drd_activity_log`
 */
function logActivity(
    PDO $pdo,
    string $actorEmail,
    string $entityType,
    string $entityId,
    string $action,
    string $summary,
    $before = null,
    $after = null
): void {
    $stmt = $pdo->prepare(
        'INSERT INTO drd_activity_log (id, actorEmail, entityType, entityId, action, summary, beforeJson, afterJson) VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        uuid4(),
        $actorEmail,
        $entityType,
        $entityId,
        $action,
        $summary,
        $before ? json_encode($before, JSON_UNESCAPED_UNICODE) : '',
        $after ? json_encode($after, JSON_UNESCAPED_UNICODE) : '',
    ]);
}

/**
 * สร้างการแจ้งเตือนภายในระบบ DRD ลงตาราง `drd_notifications` (ข้ามทันทีหากไม่มีอีเมลผู้รับ)
 */
function notifyUser(
    PDO $pdo,
    string $recipientEmail,
    string $type,
    string $title,
    string $message,
    string $entityType,
    string $entityId
): void {
    if ($recipientEmail === '') {
        return;
    }
    $stmt = $pdo->prepare(
        'INSERT INTO drd_notifications (id, recipientEmail, type, title, message, entityType, entityId, isRead) VALUES (?, ?, ?, ?, ?, ?, ?, 0)'
    );
    $stmt->execute([uuid4(), $recipientEmail, $type, $title, $message, $entityType, $entityId]);
}

/**
 * เช็กว่า PDO driver ปัจจุบันเป็น MySQL หรือไม่ (ใช้แยก syntax เฉพาะ MySQL เช่น `FOR UPDATE` / DDL)
 */
function isMysqlDriver(PDO $pdo): bool
{
    try {
        return $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql';
    } catch (Throwable $e) {
        return false;
    }
}

/**
 * คืนข้อความ ` FOR UPDATE` เฉพาะบน MySQL เพื่อ lock แถวกัน race condition ระหว่างทำ transaction
 */
function forUpdateClause(PDO $pdo): string
{
    return isMysqlDriver($pdo) ? ' FOR UPDATE' : '';
}

/**
 * คืนเวลาปัจจุบันรูปแบบ `Y-m-d H:i:s` (ตาม timezone `Asia/Bangkok`)
 */
function nowTimestamp(): string
{
    return date('Y-m-d H:i:s');
}
