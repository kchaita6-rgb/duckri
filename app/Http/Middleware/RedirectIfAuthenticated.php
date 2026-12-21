<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Support\Facades\Auth;

/**
 * Middleware สำหรับหน้า Guest (เช่น Login/Register) เพื่อส่งผู้ใช้ที่ล็อกอินแล้วกลับไปหน้าหลัก
 */
class RedirectIfAuthenticated
{
    /**
     * ตรวจสอบว่าผู้ใช้ล็อกอินผ่าน guard ที่ระบุแล้วหรือไม่ หากล็อกอินแล้วให้ redirect ไปยัง HOME
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string|null  $guard
     * @return mixed
     */
    public function handle($request, Closure $next, $guard = null)
    {
        if (Auth::guard($guard)->check()) {
            return redirect(RouteServiceProvider::HOME);
        }

        return $next($request);
    }
}
