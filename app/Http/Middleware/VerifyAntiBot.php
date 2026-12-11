<?php

namespace App\Http\Middleware;

use App\Services\AntiBotService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class VerifyAntiBot
{
    /** @var AntiBotService */
    private $antiBot;

    public function __construct(AntiBotService $antiBot)
    {
        $this->antiBot = $antiBot;
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if ($this->antiBot->isHoneypotTriggered($request)) {
            return $this->reject($request, 'honeypot');
        }

        $token = $request->input(AntiBotService::TIMESTAMP_FIELD);
        if (!$this->antiBot->verifyTimestampToken(is_string($token) ? $token : null)) {
            return $this->reject($request, 'timestamp');
        }

        if (!$this->antiBot->verifyTurnstile($request)) {
            return $this->reject($request, 'turnstile');
        }

        return $next($request);
    }

    /**
     * @param Request $request
     * @param string $reason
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
