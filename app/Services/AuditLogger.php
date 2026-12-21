<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * Service: AuditLogger
 * บันทึก Audit Trail ของการทำงานสำคัญในระบบหลังบ้านลงตาราง `audit_logs`
 *
 * แก้ปัญหาอะไร:
 * - รวมศูนย์การบันทึกประวัติการกระทำ (ใคร ทำอะไร กับข้อมูลไหน จาก IP/Browser ไหน)
 * - ตัด/ปิดบังข้อมูลอ่อนไหวและข้อมูลส่วนบุคคล (PII) อัตโนมัติก่อนบันทึกลง DB
 * - ปลอดภัยต่อ environment ที่จำกัดสิทธิ์ DB หรือยังไม่ได้รัน migration (ไม่โยน exception ทำให้ flow หลักพัง)
 *
 * ข้อควรระวัง:
 * - ข้อมูล user_id / user_type อ่านจาก session หลังบ้าน (`backend_user_id`, `backend_user_type`)
 * - user_agent จะถูกตัดให้ไม่เกิน 512 ตัวอักษรตามขนาดคอลัมน์
 */
class AuditLogger
{
    /**
     * ตรวจสอบและสร้างตาราง `audit_logs` อัตโนมัติหากยังไม่มี
     * จะจับ exception และ log warning แทนการ throw เพื่อไม่ให้กระทบการทำงานหลักใน DB ที่จำกัดสิทธิ์ DDL
     */
    public static function ensureTable(): bool
    {
        try {
            if (Schema::hasTable('audit_logs')) {
                return true;
            }

            Schema::create('audit_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->tinyInteger('user_type')->nullable();
                $table->string('action', 100)->index();
                $table->string('target_type', 100)->nullable();
                $table->string('target_id', 64)->nullable();
                $table->text('details')->nullable();
                $table->string('ip_address', 45)->nullable();
                $table->string('user_agent', 512)->nullable();
                $table->timestamps();
            });

            return Schema::hasTable('audit_logs');
        } catch (\Throwable $e) {
            Log::warning('Unable to ensure audit_logs table: ' . $e->getMessage());

            return false;
        }
    }

    /**
     * บันทึกเหตุการณ์ลงตาราง `audit_logs` พร้อม redact ข้อมูลลับใน `$details`
     * หากบันทึกไม่สำเร็จจะ log warning และคืนอ็อบเจ็กต์ AuditLog ที่ยังไม่ได้ persist กลับไปแทนการ throw
     *
     * @param  string       $action
     * @param  string|null  $targetType
     * @param  mixed        $targetId
     * @param  array        $details
     * @param  Request|null $request
     * @return AuditLog
     */
    public static function log(
        string $action,
        ?string $targetType = null,
        $targetId = null,
        array $details = [],
        ?Request $request = null
    ): AuditLog {
        $req = $request ?: (function_exists('request') ? request() : null);

        $userId = session()->has('backend_user_id') ? (int) session('backend_user_id') : null;
        $userType = session()->has('backend_user_type') ? (int) session('backend_user_type') : null;

        $sanitizedDetails = self::redactSensitive($details);

        $userAgent = null;
        $ipAddress = null;
        if ($req instanceof Request) {
            $ipAddress = $req->ip();
            $ua = $req->userAgent();
            if ($ua !== null) {
                $userAgent = substr((string) $ua, 0, 512);
            }
        }

        $payload = [
            'user_id' => $userId,
            'user_type' => $userType,
            'action' => $action,
            'target_type' => $targetType,
            'target_id' => $targetId !== null ? (string) $targetId : null,
            'details' => empty($sanitizedDetails) ? null : $sanitizedDetails,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
        ];

        try {
            if (!self::ensureTable()) {
                return new AuditLog($payload);
            }

            return AuditLog::create($payload);
        } catch (\Throwable $e) {
            Log::warning('AuditLogger::log failed: ' . $e->getMessage(), [
                'action' => $action,
            ]);

            return new AuditLog($payload);
        }
    }

    /**
     * ไล่ปิดบังค่าที่มี key เสี่ยง (แบบ recursive รองรับ array ซ้อนกัน) เป็น `[REDACTED]`
     *
     * @param  array $data
     * @return array
     */
    public static function redactSensitive(array $data): array
    {
        $result = [];

        foreach ($data as $key => $value) {
            $keyStr = (string) $key;
            if (self::isSensitiveKey($keyStr)) {
                $result[$key] = '[REDACTED]';
                continue;
            }

            if (is_array($value)) {
                $result[$key] = self::redactSensitive($value);
            } else {
                $result[$key] = $value;
            }
        }

        return $result;
    }

    /**
     * ตรวจว่าชื่อ key เป็นข้อมูลลับหรือ PII หรือไม่
     * ครอบคลุม password, token, secret, email, phone, body และ key ที่มีคำว่า address
     *
     * @param  string $key
     * @return bool
     */
    protected static function isSensitiveKey(string $key): bool
    {
        $normalized = strtolower($key);

        if (in_array($normalized, [
            'password',
            'current_password',
            'password_confirmation',
            'new_password',
            'token',
            'secret',
            'email',
            'phone',
            'body',
        ], true)) {
            return true;
        }

        if (strpos($normalized, 'address') !== false) {
            return true;
        }

        if (preg_match('/(password|token|secret|email|phone)/i', $normalized) === 1) {
            return true;
        }

        return false;
    }
}
