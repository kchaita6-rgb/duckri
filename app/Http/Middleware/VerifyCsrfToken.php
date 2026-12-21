<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

/**
 * Middleware ตรวจสอบ CSRF Token สำหรับ request ที่เปลี่ยนแปลงข้อมูล (POST/PUT/PATCH/DELETE)
 */
class VerifyCsrfToken extends Middleware
{
    /**
     * รายการ URI ที่ยกเว้นไม่ต้องตรวจ CSRF Token
     *
     * @var array
     */
    protected $except = [
        //
    ];
}
