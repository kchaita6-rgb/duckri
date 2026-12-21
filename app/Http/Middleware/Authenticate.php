<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

/**
 * Middleware ตรวจสอบการเข้าสู่ระบบสำหรับ route ที่ใช้ guard มาตรฐานของ Laravel
 */
class Authenticate extends Middleware
{
    /**
     * กำหนด URL ที่จะ redirect ผู้ใช้ไปเมื่อยังไม่ได้ล็อกอิน (ยกเว้น request แบบ JSON/API)
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    protected function redirectTo($request)
    {
        if (! $request->expectsJson()) {
            return route('login');
        }
    }
}
