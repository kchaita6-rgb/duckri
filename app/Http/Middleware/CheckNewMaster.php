<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\users;

class CheckNewMaster
{
    public function handle($request, Closure $next)
    {
        $isCustomer = false;

        if (session()->get('backend_logined') === true && session()->has('backend_user_id')) {
            $userId = session()->get('backend_user_id');
            $userType = (int) session()->get('backend_user_type');

            if (in_array($userType, [4, 8], true)) {
                $user = users::where('id', $userId)
                    ->whereIn('user_type', [4, 8])
                    ->where('status', 1)
                    ->first();

                if ($user && (int) $user->user_type === $userType) {
                    return $next($request);
                }

                if ($user) {
                    $isCustomer = true;
                }
            } else {
                $isCustomer = true;
            }
        } elseif (session()->has('user_type') && (int) session()->get('user_type') === 1) {
            $isCustomer = true;
        }

        session()->forget([
            'backend_user_id',
            'backend_username',
            'backend_user_type',
            'backend_email',
            'backend_logined',
        ]);

        if ($request->expectsJson()) {
            if ($isCustomer) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Forbidden.',
                ], 403);
            }

            return response()->json([
                'ok' => false,
                'message' => 'Unauthenticated.',
            ], 401);
        }

        return redirect('/new-backend-login');
    }
}
