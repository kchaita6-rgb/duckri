<?php

namespace Tests\E2E;

use App\Http\Middleware\VerifyCsrfToken;
use App\Models\users;
use Illuminate\Cache\RateLimiter;
use Illuminate\Contracts\Encryption\Encrypter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Mail\Transport\ArrayTransport;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use Tests\E2E\Fixtures\FoundationFixtures;
use Tests\TestCase;

abstract class E2ETestCase extends TestCase
{
    use RefreshDatabase;

    /**
     * @var array<string, bool>
     */
    protected $publicImgBaselineFiles = [];

    /**
     * @var array<string, bool>
     */
    protected $publicImgBaselineDirs = [];

    /**
     * @var array<int, string>
     */
    protected $trackedUploadedPaths = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->snapshotPublicImages();
        $this->flushSentEmails();
    }

    protected function tearDown(): void
    {
        $this->cleanupUploadedImages();
        $this->withoutCsrfProtection();

        parent::tearDown();
    }

    /**
     * Authenticate a backend session for the given user_type (4 or 8) or explicit override.
     */
    protected function actingAsRole(int $userType, array $overrides = []): users
    {
        $user = FoundationFixtures::createUser(array_merge([
            'user_type' => $userType,
            'status' => 1,
        ], $overrides));

        $displayName = $user->username ?: trim(($user->firstname ?? '') . ' ' . ($user->surname ?? ''));
        if ($displayName === '') {
            $displayName = 'Staff ' . $user->id;
        }

        $this->withSession([
            'backend_user_id' => $user->id,
            'backend_username' => $displayName,
            'backend_user_type' => (int) $user->user_type,
            'backend_email' => $user->email,
            'backend_logined' => true,
        ]);

        return $user;
    }

    protected function actingAsProgrammer(array $overrides = []): users
    {
        return $this->actingAsRole(8, $overrides);
    }

    protected function actingAsMaster(array $overrides = []): users
    {
        return $this->actingAsRole(4, $overrides);
    }

    /**
     * Create a customer (user_type=1). Never sets backend_logined=true unless
     * $forgeBackendSession is explicitly true for session-tampering tests.
     */
    protected function actingAsCustomer(array $overrides = [], bool $forgeBackendSession = false): users
    {
        $user = FoundationFixtures::createCustomer($overrides);

        if ($forgeBackendSession) {
            $this->withSession([
                'backend_user_id' => $user->id,
                'backend_username' => $user->username ?: 'Customer',
                'backend_user_type' => (int) ($overrides['session_user_type'] ?? $user->user_type),
                'backend_email' => $user->email,
                'backend_logined' => true,
            ]);
        } else {
            $this->withSession([
                'user_id' => $user->id,
                'user_type' => 1,
                'email' => $user->email,
                'logined' => true,
            ]);
        }

        return $user;
    }

    /**
     * Perform an HTTP POST to /new-backend-login.
     *
     * @return \Illuminate\Testing\TestResponse
     */
    protected function loginViaHttp(string $email, string $password, array $headers = [], bool $includeCsrf = true)
    {
        $payload = [
            'email' => $email,
            'password' => $password,
        ];

        if ($includeCsrf) {
            $payload['_token'] = $this->csrfToken();
        }

        return $this->post('/new-backend-login', $payload, $headers);
    }

    protected function clearLoginThrottle(string $email = '', string $ip = '127.0.0.1'): void
    {
        /** @var RateLimiter $limiter */
        $limiter = $this->app->make(RateLimiter::class);

        $candidates = [
            sha1('|' . $ip),
            sha1('localhost|' . $ip),
            sha1('127.0.0.1|' . $ip),
            sha1('POST|localhost|new-backend-login|' . $ip),
            sha1('POST||new-backend-login|' . $ip),
        ];

        if ($email !== '') {
            $normalizedEmail = strtolower(trim($email));
            $candidates[] = sha1($normalizedEmail . '|' . $ip);
            $candidates[] = $normalizedEmail . '|' . $ip;
        }

        foreach ($candidates as $key) {
            $limiter->clear($key);
        }
    }

    /**
     * Enforce real CSRF token verification even under APP_ENV=testing.
     *
     * @return $this
     */
    protected function withCsrfProtection()
    {
        $this->startSession();

        $encrypter = $this->app->make(Encrypter::class);
        $middleware = new class($this->app, $encrypter) extends VerifyCsrfToken {
            protected function runningUnitTests()
            {
                return false;
            }
        };

        $this->app->instance(VerifyCsrfToken::class, $middleware);

        return $this;
    }

    /**
     * Restore default testing VerifyCsrfToken behavior.
     *
     * @return $this
     */
    protected function withoutCsrfProtection()
    {
        $this->app->forgetInstance(VerifyCsrfToken::class);

        return $this;
    }

    protected function csrfToken(): string
    {
        if (!$this->app['session']->isStarted()) {
            $this->startSession();
        }

        return (string) csrf_token();
    }

    /**
     * Snapshot existing files and directories under public/backend/img before each test.
     */
    protected function snapshotPublicImages(): void
    {
        $this->publicImgBaselineFiles = [];
        $this->publicImgBaselineDirs = [];
        $this->trackedUploadedPaths = [];

        $baseDir = public_path('backend/img');
        if (!is_dir($baseDir)) {
            return;
        }

        $realBase = realpath($baseDir);
        if ($realBase === false) {
            return;
        }

        $this->publicImgBaselineDirs[$this->normalizePath($realBase)] = true;

        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($realBase, RecursiveDirectoryIterator::SKIP_DOTS),
            RecursiveIteratorIterator::SELF_FIRST
        );

        foreach ($iterator as $item) {
            $path = $this->normalizePath($item->getPathname());
            if ($item->isDir()) {
                $this->publicImgBaselineDirs[$path] = true;
            } else {
                $this->publicImgBaselineFiles[$path] = true;
            }
        }
    }

    protected function registerUploadedPath(string $path): void
    {
        $this->trackedUploadedPaths[] = $path;
    }

    /**
     * Delete only files and newly created empty directories created under public/backend/img
     * during the test; never remove pre-existing production assets.
     */
    protected function cleanupUploadedImages(): void
    {
        $baseDir = public_path('backend/img');
        $realBase = is_dir($baseDir) ? realpath($baseDir) : false;
        $normalizedBase = $realBase !== false ? $this->normalizePath($realBase) : null;

        foreach ($this->trackedUploadedPaths as $path) {
            $normalized = $this->normalizePath($path);
            if (
                $normalizedBase !== null
                && strpos($normalized, $normalizedBase . '/') === 0
                && !isset($this->publicImgBaselineFiles[$normalized])
                && is_file($path)
            ) {
                @unlink($path);
            }
        }

        if ($realBase === false) {
            return;
        }

        $filesIterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($realBase, RecursiveDirectoryIterator::SKIP_DOTS),
            RecursiveIteratorIterator::CHILD_FIRST
        );

        foreach ($filesIterator as $item) {
            $path = $this->normalizePath($item->getPathname());
            if ($item->isFile()) {
                if (!isset($this->publicImgBaselineFiles[$path])) {
                    @unlink($item->getPathname());
                }
            } elseif ($item->isDir()) {
                if (!isset($this->publicImgBaselineDirs[$path])) {
                    $entries = @scandir($item->getPathname());
                    if (is_array($entries) && count($entries) <= 2) {
                        @rmdir($item->getPathname());
                    }
                }
            }
        }
    }

    protected function normalizePath(string $path): string
    {
        return rtrim(str_replace('\\', '/', $path), '/');
    }

    protected function sentEmails(): Collection
    {
        $transport = $this->app->make('mailer')->getSwiftMailer()->getTransport();
        if ($transport instanceof ArrayTransport) {
            return $transport->messages();
        }

        return collect([]);
    }

    protected function flushSentEmails(): void
    {
        if (!$this->app->bound('mailer')) {
            return;
        }

        $transport = $this->app->make('mailer')->getSwiftMailer()->getTransport();
        if ($transport instanceof ArrayTransport) {
            $transport->flush();
        }
    }

    /**
     * Resolve first matching named route to a relative URI, or return fallback URI.
     *
     * @param  array<int, string>  $candidateNames
     */
    protected function resolveRouteUrl(array $candidateNames, string $fallbackUri): string
    {
        foreach ($candidateNames as $name) {
            if (Route::has($name)) {
                return route($name, [], false);
            }
        }

        return $fallbackUri;
    }

    /**
     * Send an HTTP request using whichever write verb (PUT, PATCH, POST) the matched route supports.
     *
     * @return \Illuminate\Testing\TestResponse
     */
    protected function sendWriteRequest(string $uri, array $data = [], array $headers = [], array $preferredMethods = ['POST', 'PUT', 'PATCH'])
    {
        $chosenMethod = $preferredMethods[0];
        $cleanPath = ltrim(parse_url($uri, PHP_URL_PATH) ?: $uri, '/');

        foreach (Route::getRoutes() as $route) {
            if ($route->uri() === $cleanPath) {
                $methods = $route->methods();
                foreach ($preferredMethods as $candidate) {
                    if (in_array($candidate, $methods, true)) {
                        $chosenMethod = $candidate;
                        break 2;
                    }
                }
            }
        }

        return $this->call($chosenMethod, $uri, $data, [], [], $this->transformHeadersToServerVars($headers));
    }

    protected function assertAuditLogExists(string $action, array $attributes = []): void
    {
        $this->assertTrue(
            Schema::hasTable('audit_logs'),
            'Expected audit_logs table to exist when asserting audit log entry.'
        );

        $query = DB::table('audit_logs')->where('action', $action);
        foreach ($attributes as $column => $value) {
            $query->where($column, $value);
        }

        $this->assertTrue(
            $query->exists(),
            sprintf(
                'Expected audit_logs entry with action="%s" and attributes=%s.',
                $action,
                json_encode($attributes)
            )
        );
    }

    protected function assertTableExists(string $table): void
    {
        $this->assertTrue(
            Schema::hasTable($table),
            sprintf('Expected database table "%s" to exist.', $table)
        );
    }
}
