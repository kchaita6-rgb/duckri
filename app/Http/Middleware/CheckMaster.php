<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Config;
use App\Http\Controllers\f_cache;
use App\Http\Controllers\b_dashboardController;
use App\Models\users;

class CheckMaster
{
    protected $b_dashboardController;
    public function __construct(b_dashboardController $b_dashboardController)
    {
        $this->b_dashboardController = $b_dashboardController;
    }
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (session()->get('backend_logined') === true && session()->has('backend_user_id')) {
            $userId = session()->get('backend_user_id');
            $userType = (int) session()->get('backend_user_type');

            if (in_array($userType, [4, 8], true)) {
                $isActiveAdmin = users::where('id', $userId)
                    ->whereIn('user_type', [4, 8])
                    ->where('status', 1)
                    ->exists();

                if ($isActiveAdmin) {
                    return $next($request);
                }

                session()->forget([
                    'backend_user_id',
                    'backend_username',
                    'backend_user_type',
                    'backend_email',
                    'backend_logined',
                ]);
            }
        }

        return redirect('/backend-login');
    }
}