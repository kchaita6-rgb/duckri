<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\CheckForMaintenanceMode as Middleware;

/**
 * Middleware ตรวจสอบโหมดปิดปรับปรุงเว็บไซต์ (php artisan down)
 */
class CheckForMaintenanceMode extends Middleware
{
    /**
     * รายการ URI ที่ยังอนุญาตให้เข้าถึงได้แม้เปิดโหมดปิดปรับปรุงอยู่
     *
     * @var array
     */
    protected $except = [
        //
    ];
}
