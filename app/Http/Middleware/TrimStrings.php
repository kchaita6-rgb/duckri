<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\TrimStrings as Middleware;

/**
 * Middleware ตัดช่องว่างหัว-ท้ายของค่า string ที่ส่งเข้ามาใน request อัตโนมัติ
 */
class TrimStrings extends Middleware
{
    /**
     * รายชื่อฟิลด์ที่ยกเว้นไม่ให้ตัดช่องว่าง (รหัสผ่านอาจตั้งใจมีช่องว่างนำหน้า/ต่อท้าย)
     *
     * @var array
     */
    protected $except = [
        'password',
        'password_confirmation',
    ];
}
