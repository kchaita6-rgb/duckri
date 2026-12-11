<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AntiBotService
{
    public const HONEYPOT_FIELD = 'website_url';
    public const TIMESTAMP_FIELD = '_form_ts';
    public const TURNSTILE_FIELD = 'cf-turnstile-response';

    /**
     * Generate a signed timestamp token for public form rendering.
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
     * Verify that the signed timestamp token is authentic, not expired, and not submitted too quickly.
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
     * Check whether the hidden honeypot field was filled by a bot.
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
     * Determine whether Cloudflare Turnstile is configured.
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
     * Verify Cloudflare Turnstile response when configured.
     * Returns true when Turnstile is not configured.
     *
     * @param Request $request
     * @return bool
     */
    public function verifyTurnstile(Request $request): bool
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
            return is_array($payload) && !empty($payload['success']);
        } catch (\Throwable $e) {
            Log::warning('Turnstile verification request failed', [
                'ip' => $request->ip(),
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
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
