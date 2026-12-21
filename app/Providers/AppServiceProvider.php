<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

/**
 * Service Provider หลักของแอปพลิเคชัน
 * ใช้โหลดไฟล์ helper ส่วนกลางและตั้งค่าพื้นฐานก่อนเริ่มประมวลผล request
 */
class AppServiceProvider extends ServiceProvider
{
    /**
     * ลงทะเบียน Service หรือโหลดไฟล์เสริมที่ต้องใช้ทั่วทั้งแอป
     *
     * @return void
     */
    public function register()
    {
        // โหลด helper จัดการสองภาษา (th/en) ตั้งแต่ช่วง boot เพื่อให้ Blade และ Controller เรียกใช้ฟังก์ชัน dr_* ได้ทันที
        $helperPath = app_path('Support/LocaleHelper.php');
        if (file_exists($helperPath)) {
            require_once $helperPath;
        }
    }

    /**
     * ตั้งค่าที่จำเป็นหลังจาก Service ทั้งหมดถูกลงทะเบียนแล้ว
     *
     * @return void
     */
    public function boot()
    {
        // บน production บังคับให้สร้าง URL เป็น https เสมอ เพื่อป้องกันปัญหา Mixed Content เมื่อรันหลัง Reverse Proxy
        if (app()->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
