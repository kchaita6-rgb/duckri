<?php

namespace App\Http\Middleware;

use App\Models\users;
use App\Support\BackendRole;
use Closure;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Middleware ตรวจสอบ session หลังบ้านสำหรับโซน /backend_II
 * ใช้ session และสิทธิ์เดียวกับ CheckMaster แต่ redirect กลับไปยัง /backend_II/login แทน /backend-login
 */
class CheckMasterII
{
    public function handle($request, Closure $next)
    {
        if (session()->get('backend_logined') === true && session()->has('backend_user_id')) {
            $userId = (int) session()->get('backend_user_id');
            $userType = (int) session()->get('backend_user_type');

            if (in_array($userType, [4, 8], true)) {
                $user = users::where('id', $userId)
                    ->whereIn('user_type', [4, 8])
                    ->where('status', 1)
                    ->first();

                if ($user) {
                    $drdInactive = false;
                    $email = strtolower(trim((string) $user->email));
                    if ($email !== '' && Schema::hasTable('drd_users')) {
                        try {
                            $drdActiveVal = DB::table('drd_users')
                                ->whereRaw('LOWER(email) = ?', [$email])
                                ->value('isActive');
                            if ($drdActiveVal !== null && (int) $drdActiveVal === 0) {
                                $drdInactive = true;
                            }
                        } catch (\Throwable $e) {
                            // Skip if DRD table/column unavailable
                        }
                    }

                    if (!$drdInactive) {
                        $resolvedRole = BackendRole::resolveForUser($user);
                        $displayName = BackendRole::displayName($user);
                        session([
                            'backend_username' => $user->username !== '' && $user->username !== null ? $user->username : $displayName,
                            'backend_display_name' => $displayName,
                            'backend_user_type' => (int) $user->user_type,
                            'backend_role' => $resolvedRole,
                            'backend_position' => (string) ($user->position ?? ''),
                            'backend_email' => (string) $user->email,
                        ]);

                        return $next($request);
                    }
                }
            }
        }

        session()->forget([
            'backend_user_id',
            'backend_username',
            'backend_display_name',
            'backend_user_type',
            'backend_role',
            'backend_position',
            'backend_email',
            'backend_logined',
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => false,
                'message' => 'กรุณาเข้าสู่ระบบใหม่อีกครั้ง',
                'redirect' => '/backend_II/login',
            ], 401);
        }

        return redirect('/backend_II/login');
    }
}
