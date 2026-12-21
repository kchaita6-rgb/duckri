<?php

namespace App\Http\Middleware;

use App\Services\AntiBotService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Middleware ป้องกันบอทส่งฟอร์มอัตโนมัติ (ผูกกับ route ผ่านชื่อย่อ 'antibot')
 * ตรวจ 3 ชั้นผ่าน AntiBotService: ช่องล่อ Honeypot -> Timestamp Token -> Cloudflare Turnstile
 */
class VerifyAntiBot
{
    /** @var AntiBotService บริการหลักสำหรับตรวจสอบสัญญาณบอท */
    private $antiBot;

    public function __construct(AntiBotService $antiBot)
    {
        $this->antiBot = $antiBot;
    }

    /**
     * ตรวจสอบความถูกต้องของ request ก่อนส่งต่อไปยัง controller
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string|null  $expectedAction  ชื่อ action ของ Turnstile ที่คาดหวัง (ถ้ามี)
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ?string $expectedAction = null)
    {
        // ชั้นที่ 1: หากช่อง Honeypot ถูกกรอก แปลว่าน่าจะเป็นบอทกรอกทุก input
        if ($this->antiBot->isHoneypotTriggered($request)) {
            return $this->reject($request, 'honeypot');
        }

        // ชั้นที่ 2: ตรวจ Timestamp Token กันการส่งฟอร์มเร็วผิดปกติหรือนำ token หมดอายุมาใช้ซ้ำ
        $token = $request->input(AntiBotService::TIMESTAMP_FIELD);
        if (!$this->antiBot->verifyTimestampToken(is_string($token) ? $token : null)) {
            return $this->reject($request, 'timestamp');
        }

        // ชั้นที่ 3: ยืนยันผล Cloudflare Turnstile กับเซิร์ฟเวอร์ (ถ้าเปิดใช้งาน)
        if (!$this->antiBot->verifyTurnstile($request, $expectedAction)) {
            return $this->reject($request, 'turnstile');
        }

        return $next($request);
    }

    /**
     * บันทึก Log และปฏิเสธการส่งฟอร์ม โดยไม่ส่งค่า anti-bot token กลับไป flash ลง session
     *
     * @param  Request  $request
     * @param  string  $reason  สาเหตุที่ถูกบล็อก (honeypot | timestamp | turnstile)
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
     */
    private function reject(Request $request, string $reason)
    {
        Log::warning('Blocked automated form submission', [
            'reason' => $reason,
            'path' => $request->path(),
            'ip' => $request->ip(),
            'user_agent' => (string) $request->userAgent(),
        ]);

        $message = __('commerce.quote.anti_bot_failed');

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'errors' => ['anti_bot' => [$message]],
            ], 422);
        }

        return redirect()->back()
            ->withInput($request->except([
                AntiBotService::HONEYPOT_FIELD,
                AntiBotService::TIMESTAMP_FIELD,
                AntiBotService::TURNSTILE_FIELD,
            ]))
            ->withErrors(['anti_bot' => $message]);
    }
}
