<?php

namespace App\Http\Controllers;

use App\Models\GameGift;
use App\Models\GameGiftClaim;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * API Controller ฝั่งหน้าเว็บสำหรับระบบแจกของแถมจากมินิเกม FujiMAC
 * ออก session token แบบลงลายมือชื่อ HMAC, แสดงของแถมที่ยังมีสต๊อก และรับคำขอรับสิทธิ์แบบจำกัด 1 สิทธิ์ต่อคน
 */
class GameRewardController extends Controller
{
    // รายชื่อ slug ของมินิเกมที่อนุญาตให้ขอรับของแถมได้
    private const ALLOWED_GAMES = [
        'fujimac-air-flow',
        'fujimac-match-pull',
    ];

    // เวลาเล่นขั้นต่ำก่อนรับสิทธิ์ (กันยิง API ทันทีโดยไม่ได้เล่น) และอายุสูงสุดของ session token (2 ชั่วโมง)
    private const MIN_PLAY_SECONDS = 5;
    private const TOKEN_TTL_SECONDS = 7200;

    /**
     * เริ่มรอบการเล่นเกมและออก session_token ที่ลงลายมือชื่อ HMAC-SHA256
     * ใช้ยืนยันตอน claimGift ว่าผู้ใช้เปิดเกมจริงและเล่นครบเวลาขั้นต่ำแล้ว
     */
    public function startSession(Request $request)
    {
        $gameSlug = trim((string) $request->input('game_slug', ''));
        if (!in_array($gameSlug, self::ALLOWED_GAMES, true)) {
            return response()->json([
                'ok' => false,
                'message' => 'ไม่พบเกมที่ระบุ',
            ], 422);
        }

        $payload = [
            'game_slug' => $gameSlug,
            'issued_at' => time(),
            'nonce' => Str::random(16),
        ];

        $encoded = rtrim(strtr(base64_encode(json_encode($payload)), '+/', '-_'), '=');
        $sig = hash_hmac('sha256', $encoded, $this->signingSecret());

        return response()->json([
            'ok' => true,
            'session_token' => $encoded . '.' . $sig,
        ]);
    }

    /**
     * ดึงรายการของแถมที่เปิดแจก (is_active = true) และยังมีสต๊อกเหลือมากกว่า 0
     */
    public function listGifts()
    {
        if (!Schema::hasTable('game_gifts')) {
            return response()->json([
                'ok' => true,
                'gifts' => [],
            ]);
        }

        $gifts = GameGift::where('is_active', true)
            ->where('stock_remaining', '>', 0)
            ->orderBy('id', 'asc')
            ->get(['id', 'sku', 'name_th', 'description_th', 'stock_remaining']);

        return response()->json([
            'ok' => true,
            'gifts' => $gifts,
        ]);
    }

    /**
     * ตรวจสอบสิทธิ์และตัดสต๊อกของแถมให้ผู้เล่น พร้อมออกรหัสรับสิทธิ์ (DRD-GIFT-XXXXXX) ที่มีอายุ 30 วัน
     * ขั้นตอนสำคัญ: ตรวจ token, ตรวจความยินยอม PDPA, แปลงข้อมูลติดต่อเป็น SHA-256 hash เพื่อตรวจสิทธิ์ซ้ำ
     * และใช้ DB::transaction + lockForUpdate() ป้องกัน race condition แย่งสต๊อกชิ้นสุดท้าย
     */
    public function claimGift(Request $request)
    {
        if (!Schema::hasTable('game_gifts') || !Schema::hasTable('game_gift_claims')) {
            return response()->json([
                'ok' => false,
                'message' => 'ระบบของแถมยังไม่พร้อมใช้งาน (กรุณารัน migration ก่อน)',
            ], 503);
        }

        $gameSlug = trim((string) $request->input('game_slug', ''));
        $token = trim((string) $request->input('session_token', ''));
        $giftId = (int) $request->input('gift_id', 0);
        $rawContact = trim((string) $request->input('contact', ''));
        $pdpaConsent = filter_var($request->input('pdpa_consent', false), FILTER_VALIDATE_BOOLEAN);

        if (!in_array($gameSlug, self::ALLOWED_GAMES, true)) {
            return response()->json(['ok' => false, 'message' => 'ข้อมูลเกมไม่ถูกต้อง'], 422);
        }

        if (!$this->verifySessionToken($token, $gameSlug)) {
            return response()->json([
                'ok' => false,
                'message' => 'เซสชันการเล่นไม่ถูกต้องหรือหมดอายุ กรุณาเริ่มเล่นใหม่อีกครั้ง',
            ], 403);
        }

        if (!$pdpaConsent) {
            return response()->json([
                'ok' => false,
                'message' => 'กรุณายอมรับเงื่อนไขการคุ้มครองข้อมูลส่วนบุคคล (PDPA) ก่อนรับสิทธิ์',
            ], 422);
        }

        $normalizedContact = $this->normalizeContact($rawContact);
        if ($normalizedContact === null) {
            return response()->json([
                'ok' => false,
                'message' => 'กรุณากรอกอีเมล หรือเบอร์โทรศัพท์มือถือ (9-10 หลัก) ที่ถูกต้อง',
            ], 422);
        }

        // แปลงข้อมูลติดต่อเป็น hash เพื่อใช้ตรวจสิทธิ์ซ้ำ 1 ท่านต่อ 1 สิทธิ์
        $contactHash = hash('sha256', $normalizedContact);
        $existingClaim = GameGiftClaim::where('contact_hash', $contactHash)->first();
        if ($existingClaim) {
            return response()->json([
                'ok' => false,
                'message' => 'อีเมลหรือเบอร์โทรศัพท์นี้ได้รับสิทธิ์ของแถมไปแล้ว (จำกัด 1 สิทธิ์ต่อท่าน)',
            ], 409);
        }

        // ล็อกแถวของแถมภายใน transaction เพื่อกันการตัดสต๊อกพร้อมกันจนติดลบ
        $result = DB::transaction(function () use ($giftId, $gameSlug, $rawContact, $contactHash, $request) {
            $gift = GameGift::where('id', $giftId)
                ->where('is_active', true)
                ->lockForUpdate()
                ->first();

            if (!$gift || $gift->stock_remaining <= 0) {
                return null;
            }

            $gift->stock_remaining = $gift->stock_remaining - 1;
            $gift->save();

            $claimCode = $this->generateUniqueClaimCode();

            $claim = GameGiftClaim::create([
                'claim_code' => $claimCode,
                'game_slug' => $gameSlug,
                'gift_id' => $gift->id,
                'contact_value' => mb_substr($rawContact, 0, 191),
                'contact_hash' => $contactHash,
                'pdpa_accepted_at' => now(),
                'ip_address' => (string) $request->ip(),
                'status' => 'issued',
                'expires_at' => now()->addDays(30),
            ]);

            return [
                'claim' => $claim,
                'gift' => $gift,
            ];
        });

        if ($result === null) {
            return response()->json([
                'ok' => false,
                'message' => 'ของแถมรายการที่เลือกหมดสต๊อกแล้ว กรุณาเลือกรายการอื่น',
            ], 409);
        }

        return response()->json([
            'ok' => true,
            'claim_code' => $result['claim']->claim_code,
            'gift_name' => $result['gift']->name_th,
            'expires_at' => $result['claim']->expires_at->format('d/m/Y'),
        ]);
    }

    /** ดึง secret key สำหรับเซ็น/ตรวจ HMAC token โดยถอดรหัส base64 หาก APP_KEY ขึ้นต้นด้วย 'base64:' */
    private function signingSecret(): string
    {
        $key = (string) config('app.key', 'duckriders-game-secret');
        if (strpos($key, 'base64:') === 0) {
            $decoded = base64_decode(substr($key, 7), true);
            if ($decoded !== false) {
                return $decoded;
            }
        }
        return $key;
    }

    /**
     * ตรวจสอบความถูกต้องของ session_token ด้วย hash_equals (ป้องกัน Timing Attack)
     * เช็กว่า game_slug ตรงกัน และระยะเวลาตั้งแต่เริ่มเกมอยู่ในช่วง MIN_PLAY_SECONDS ถึง TOKEN_TTL_SECONDS
     */
    private function verifySessionToken(string $token, string $expectedGameSlug): bool
    {
        $parts = explode('.', $token, 2);
        if (count($parts) !== 2) {
            return false;
        }

        [$encoded, $sig] = $parts;
        $expectedSig = hash_hmac('sha256', $encoded, $this->signingSecret());
        if (!hash_equals($expectedSig, $sig)) {
            return false;
        }

        $padded = str_pad(strtr($encoded, '-_', '+/'), strlen($encoded) % 4 === 0 ? strlen($encoded) : strlen($encoded) + 4 - (strlen($encoded) % 4), '=');
        $payload = json_decode((string) base64_decode($padded, true), true);
        if (!is_array($payload)) {
            return false;
        }

        if (($payload['game_slug'] ?? '') !== $expectedGameSlug) {
            return false;
        }

        $issuedAt = (int) ($payload['issued_at'] ?? 0);
        $elapsed = time() - $issuedAt;

        return $elapsed >= self::MIN_PLAY_SECONDS && $elapsed <= self::TOKEN_TTL_SECONDS;
    }

    /** จัดรูปแบบอีเมล (ตัวพิมพ์เล็ก) หรือเบอร์โทร (ตัวเลข 9-10 หลัก) ให้เป็นมาตรฐานเดียวกันก่อนนำไป hash */
    private function normalizeContact(string $raw): ?string
    {
        if (filter_var($raw, FILTER_VALIDATE_EMAIL)) {
            return mb_strtolower($raw);
        }

        $digits = preg_replace('/[^0-9]/', '', $raw);
        if ($digits !== null && strlen($digits) >= 9 && strlen($digits) <= 10) {
            return 'tel:' . $digits;
        }

        return null;
    }

    /** สุ่มสร้างรหัสรับสิทธิ์รูปแบบ DRD-GIFT-XXXXXX โดยวนซ้ำจนกว่าจะไม่ซ้ำในฐานข้อมูล */
    private function generateUniqueClaimCode(): string
    {
        do {
            $code = 'DRD-GIFT-' . strtoupper(Str::random(6));
        } while (GameGiftClaim::where('claim_code', $code)->exists());

        return $code;
    }
}
