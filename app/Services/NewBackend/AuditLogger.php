<?php

namespace App\Services\NewBackend;

use App\Models\AuditLog;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class AuditLogger
{
    /**
     * Ensure the audit_logs table exists without throwing on restricted DB environments.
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
     * Record an administrative audit log entry with sensitive fields redacted.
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
     * Recursively redact sensitive keys from audit log details.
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
     * Determine whether a detail key contains sensitive/PII data.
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
