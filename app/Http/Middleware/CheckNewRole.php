<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\users;
use App\Services\NewBackend\AuditLogger;

class CheckNewRole
{
    /**
     * Handle an incoming request and enforce allowed backend role(s).
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \Closure                 $next
     * @param  mixed                    ...$roles
     * @return mixed
     */
    public function handle($request, Closure $next, ...$roles)
    {
        $allowedRoles = array_map(function ($role) {
            return (int) $role;
        }, $roles);

        $isLoggedIn = session()->get('backend_logined') === true
            && session()->has('backend_user_id');

        $sessionRole = (int) session()->get('backend_user_type', 0);
        $userId = (int) session()->get('backend_user_id', 0);

        $user = $isLoggedIn && $userId > 0
            ? users::where('id', $userId)->where('status', 1)->first()
            : null;

        $dbRole = $user ? (int) $user->user_type : 0;
        $roleMatches = $user !== null
            && $dbRole === $sessionRole
            && !empty($allowedRoles)
            && in_array($dbRole, $allowedRoles, true);

        if (!$roleMatches) {
            AuditLogger::log(
                'unauthorized_role_access',
                'route',
                null,
                [
                    'path' => $request->path(),
                    'method' => $request->method(),
                    'current_role' => $dbRole > 0 ? $dbRole : $sessionRole,
                    'session_role' => $sessionRole,
                    'required_roles' => $allowedRoles,
                ],
                $request
            );

            if ($user === null || $dbRole !== $sessionRole) {
                session()->forget([
                    'backend_user_id',
                    'backend_username',
                    'backend_user_type',
                    'backend_email',
                    'backend_logined',
                ]);
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Forbidden',
                ], 403);
            }

            abort(403, 'ไม่มีสิทธิ์เข้าถึงส่วนนี้');
        }

        return $next($request);
    }
}
