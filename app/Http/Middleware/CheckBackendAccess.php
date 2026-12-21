<?php

namespace App\Http\Middleware;

use App\Support\BackendRole;
use Closure;

/**
 * Middleware ควบคุมสิทธิ์การเข้าถึงเมนู/โมดูลในฝั่ง /backend ตาม Role (RBAC)
 * ใช้ร่วมกับ App\Support\BackendRole และผูกผ่านชื่อย่อ 'backend.access:<module>'
 */
class CheckBackendAccess
{
    /**
     * ตรวจสอบว่า Role ของผู้ใช้ปัจจุบันใน session มีสิทธิ์เข้าถึงโมดูลที่ระบุหรือไม่
     * หากไม่มีสิทธิ์ จะคืน JSON 403 (กรณี API/AJAX) หรือหน้า view 403
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $module  ชื่อโมดูลที่ต้องการตรวจสิทธิ์ เช่น orders, products, staff
     * @return mixed
     */
    public function handle($request, Closure $next, string $module)
    {
        $role = BackendRole::currentFromSession();

        if (BackendRole::canAccess($role, $module)) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => false,
                'message' => 'คุณไม่มีสิทธิ์เข้าถึงเมนูหรือข้อมูลในส่วนนี้',
                'role' => $role,
                'module' => $module,
            ], 403);
        }

        return response()->view('backend.dashboard.403', [
            'role' => $role,
            'roleLabel' => BackendRole::shortLabel($role),
            'module' => $module,
        ], 403);
    }
}
