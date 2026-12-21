<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Service: AntiBotService
 * ป้องกันสแปมและบอทยิงฟอร์มสาธารณะ (เช่น ฟอร์มติดต่อ, ขอใบเสนอราคา, สมัครสมาชิก) แบบ 3 ชั้น:
 * 1) Signed timestamp token (`_form_ts`): เช็กว่าฟอร์มถูกโหลดจริง ไม่หมดอายุ และไม่ถูกส่งเร็วเกินไปเหมือนบอท
 * 2) Honeypot field (`website_url`): ช่องซ่อนที่คนปกติไม่กรอก แต่บอทมักกรอกอัตโนมัติ
 * 3) Cloudflare Turnstile (`cf-turnstile-response`): ตรวจสอบผ่าน siteverify API เมื่อมีการตั้งค่า key ใน .env
 *
 * ข้อควรระวัง:
 * - หากยังไม่ได้ตั้งค่า TURNSTILE site_key/secret_key เมธอด verifyTurnstile() จะคืน `true` เสมอ (fail-open เฉพาะตอนปิดฟีเจอร์)
 * - แต่ถ้าเปิดใช้ Turnstile แล้ว API ล่ม/timeout จะคืน `false` (fail-closed) เพื่อกันสแปม
 * - signingKey() ใช้ `app.key` (ถ้าเปลี่ยน APP_KEY ฟอร์มที่เปิดค้างอยู่จะส่งไม่ผ่านจนกว่าจะรีเฟรชหน้า)
 */
class AntiBotService
{
    public const HONEYPOT_FIELD = 'website_url';
    public const TIMESTAMP_FIELD = '_form_ts';
    public const TURNSTILE_FIELD = 'cf-turnstile-response';

    /**
     * สร้าง timestamp token ที่ลงลายเซ็น HMAC-SHA256 สำหรับฝังในฟอร์มสาธารณะ
     * รูปแบบผลลัพธ์: `<unix_timestamp>.<hmac_signature>`
     *
     * @param int|null $timestamp
     * @return string
     */
    public function generateTimestampToken(?int $timestamp = null): string
    {
        $ts = $timestamp !== null ? $timestamp : time();
        $signature = hash_hmac('sha256', (string) $ts, $this->signingKey());

        return $ts . '.' . $signature;
    }

    /**
     * ตรวจสอบความถูกต้องของ timestamp token ด้วย `hash_equals()` (กัน timing attack)
     * พร้อมเช็กระยะเวลาที่ผ่านไปว่าอยู่ระหว่าง `$minSeconds` (กันบอทส่งทันที) ถึง `$maxSeconds` (กัน token หมดอายุ)
     *
     * @param string|null $token
     * @param int $minSeconds
     * @param int $maxSeconds
     * @return bool
     */
    public function verifyTimestampToken(?string $token, int $minSeconds = 2, int $maxSeconds = 7200): bool
    {
        if (!is_string($token) || trim($token) === '') {
            return false;
        }

        $parts = explode('.', trim($token), 2);
        if (count($parts) !== 2 || !ctype_digit($parts[0])) {
            return false;
        }

        $ts = (int) $parts[0];
        $providedSig = $parts[1];
        $expectedSig = hash_hmac('sha256', (string) $ts, $this->signingKey());

        if (!hash_equals($expectedSig, $providedSig)) {
            return false;
        }

        $elapsed = time() - $ts;
        if ($elapsed < $minSeconds || $elapsed > $maxSeconds) {
            return false;
        }

        return true;
    }

    /**
     * ตรวจว่าช่อง honeypot (`website_url`) ถูกกรอกหรือไม่ (หากมีค่า แสดงว่าเป็นบอท)
     *
     * @param Request $request
     * @return bool
     */
    public function isHoneypotTriggered(Request $request): bool
    {
        $value = $request->input(self::HONEYPOT_FIELD);

        return is_string($value) && trim($value) !== '';
    }

    /**
     * เช็กว่าระบบเปิดใช้งาน Cloudflare Turnstile หรือยัง (ต้องมีทั้ง site_key และ secret_key)
     *
     * @return bool
     */
    public function isTurnstileEnabled(): bool
    {
        $siteKey = trim((string) config('services.turnstile.site_key', ''));
        $secretKey = trim((string) config('services.turnstile.secret_key', ''));

        return $siteKey !== '' && $secretKey !== '';
    }

    /**
     * ตรวจสอบ token ของ Cloudflare Turnstile กับ endpoint `siteverify`
     * - หากไม่ได้ตั้งค่า Turnstile จะคืน `true` ทันที
     * - ตรวจสอบทั้ง `success`, `hostname` (ถ้ากำหนด allowlist) และ `expectedAction` (ถ้าส่งมา)
     * - timeout 5 วินาที; หากเกิด exception หรือเครือข่ายล่มจะ log warning และคืน `false`
     *
     * @param Request $request
     * @param string|null $expectedAction
     * @return bool
     */
    public function verifyTurnstile(Request $request, ?string $expectedAction = null): bool
    {
        if (!$this->isTurnstileEnabled()) {
            return true;
        }

        $token = trim((string) $request->input(self::TURNSTILE_FIELD, ''));
        if ($token === '') {
            return false;
        }

        try {
            /** @var Client $client */
            $client = app(Client::class);
            $response = $client->request('POST', 'https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                'form_params' => [
                    'secret' => (string) config('services.turnstile.secret_key'),
                    'response' => $token,
                    'remoteip' => (string) $request->ip(),
                ],
                'timeout' => 5,
            ]);

            $payload = json_decode((string) $response->getBody(), true);
            if (!is_array($payload) || empty($payload['success'])) {
                Log::warning('Turnstile siteverify rejected token', [
                    'ip' => $request->ip(),
                    'error_codes' => $payload['error-codes'] ?? [],
                ]);
                return false;
            }

            $allowedHostnames = array_values(array_filter(array_map(
                static function ($h) {
                    return strtolower(trim((string) $h));
                },
                explode(',', (string) config('services.turnstile.hostnames', ''))
            )));

            if (!empty($allowedHostnames)) {
                $hostname = strtolower(trim((string) ($payload['hostname'] ?? '')));
                if ($hostname === '' || !in_array($hostname, $allowedHostnames, true)) {
                    Log::warning('Turnstile hostname mismatch', [
                        'ip' => $request->ip(),
                        'hostname' => $hostname,
                    ]);
                    return false;
                }
            }

            if ($expectedAction !== null && $expectedAction !== '') {
                $action = trim((string) ($payload['action'] ?? ''));
                if ($action !== $expectedAction) {
                    Log::warning('Turnstile action mismatch', [
                        'ip' => $request->ip(),
                        'expected' => $expectedAction,
                        'actual' => $action,
                    ]);
                    return false;
                }
            }

            return true;
        } catch (\Throwable $e) {
            Log::warning('Turnstile verification request failed', [
                'ip' => $request->ip(),
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * ดึงกุญแจสำหรับลงนาม HMAC จาก `config('app.key')` (รองรับรูปแบบ `base64:...`)
     * มี fallback string ไว้กันระบบล่มใน environment ทดสอบที่ยังไม่ได้ตั้ง APP_KEY
     *
     * @return string
     */
    private function signingKey(): string
    {
        $key = (string) config('app.key', 'duckriders-antibot-fallback-key');
        if (strpos($key, 'base64:') === 0) {
            $decoded = base64_decode(substr($key, 7), true);
            if ($decoded !== false && $decoded !== '') {
                return $decoded;
            }
        }

        return $key !== '' ? $key : 'duckriders-antibot-fallback-key';
    }
}
