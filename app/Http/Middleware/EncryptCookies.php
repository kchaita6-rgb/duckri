<?php

namespace App\Http\Middleware;

use Illuminate\Cookie\Middleware\EncryptCookies as Middleware;

/**
 * Middleware เข้ารหัส/ถอดรหัส Cookie อัตโนมัติของ Laravel เพื่อป้องกันการแก้ไขค่าจากฝั่ง client
 */
class EncryptCookies extends Middleware
{
    /**
     * รายชื่อ Cookie ที่ยกเว้นไม่ต้องเข้ารหัส
     *
     * @var array
     */
    protected $except = [
        //
    ];
}
