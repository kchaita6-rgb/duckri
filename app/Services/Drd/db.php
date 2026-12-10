<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

/**
 * Returns a shared PDO connection to MySQL (duckri_db).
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

function uuid4(): string
{
    $data = random_bytes(16);
    $data[6] = chr((ord($data[6]) & 0x0f) | 0x40);
    $data[8] = chr((ord($data[8]) & 0x3f) | 0x80);
    return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
}

function validateRequired(array $payload, array $fields): void
{
    foreach ($fields as $field) {
        if (!array_key_exists($field, $payload) || $payload[$field] === null || trim((string)$payload[$field]) === '') {
            throw new RuntimeException('กรุณาระบุ ' . $field);
        }
    }
}

function cleanText($value): string
{
    return str_replace(['<', '>'], '', trim((string)($value ?? '')));
}

function cleanEmail($value): string
{
    $email = strtolower(trim((string)($value ?? '')));
    return ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) ? $email : '';
}

function cleanDate($value): ?string
{
    $s = trim((string)($value ?? ''));
    if ($s === '') {
        return null;
    }
    $date = substr($s, 0, 10);
    return preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) ? $date : null;
}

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
 * Resolves the active operator account from PHP session or configured default admin.
 */
function getCurrentUser(PDO $pdo): array
{
    $email = '';
    if (function_exists('session') && session()->get('backend_logined') === true && session()->has('backend_email')) {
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
        $stmt = $pdo->prepare('SELECT * FROM drd_users WHERE LOWER(email) = ? AND isActive = 1 LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user) {
            return $user;
        }
        if (function_exists('session') && session()->get('backend_logined') === true) {
            throw new RuntimeException('บัญชีผู้ใช้ (' . $email . ') ไม่มีสิทธิ์เข้าใช้งานระบบ DRD หรือถูกปิดใช้งาน');
        }
    }

    $fallback = $pdo->query("SELECT * FROM drd_users WHERE role = 'ADMIN' AND isActive = 1 ORDER BY createdAt ASC LIMIT 1")->fetch();
    if (!$fallback) {
        throw new RuntimeException('ไม่พบบัญชีผู้ใช้ที่มีสิทธิ์เข้าใช้งานในตาราง drd_users กรุณานำเข้า schema.sql ก่อนใช้งาน');
    }
    return $fallback;
}

function requireRole(PDO $pdo, array $roles): array
{
    $user = getCurrentUser($pdo);
    if (!in_array($user['role'], $roles, true)) {
        throw new RuntimeException('คุณไม่มีสิทธิ์ดำเนินการนี้');
    }
    return $user;
}

function canManageProject(array $user, array $project): bool
{
    return $user['role'] === 'ADMIN'
        || $user['role'] === 'PROJECT_MANAGER'
        || ($project['projectManagerEmail'] ?? '') === ($user['email'] ?? '');
}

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

function isMysqlDriver(PDO $pdo): bool
{
    try {
        return $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql';
    } catch (Throwable $e) {
        return false;
    }
}

function forUpdateClause(PDO $pdo): string
{
    return isMysqlDriver($pdo) ? ' FOR UPDATE' : '';
}

function nowTimestamp(): string
{
    return date('Y-m-d H:i:s');
}
