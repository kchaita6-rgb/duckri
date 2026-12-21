<?php

/*
|--------------------------------------------------------------------------
| สร้างอินสแตนซ์หลักของแอปพลิเคชัน Laravel (Bootstrap)
|--------------------------------------------------------------------------
|
| ไฟล์นี้เป็นศูนย์กลางการประกอบระบบ (IoC Container) ของ Laravel
| โดยกำหนด root path ของโปรเจกต์ และผูกคลาสสำคัญสำหรับจัดการ Request
| ทั้งฝั่งเว็บ (HTTP), คำสั่งเทอร์มินัล (Artisan CLI) และตัวจัดการ Error
|
*/

$app = new Illuminate\Foundation\Application(
    $_ENV['APP_BASE_PATH'] ?? dirname(__DIR__)
);

/*
|--------------------------------------------------------------------------
| ผูกคลาสหลัก (Kernel & Exception Handler) เข้ากับ Container
|--------------------------------------------------------------------------
|
| ใช้ singleton เพื่อให้อินสแตนซ์เหล่านี้ถูกสร้างครั้งเดียวต่อหนึ่ง request
| - Http\Kernel      : จัดการ HTTP request/response และ Middleware
| - Console\Kernel   : จัดการคำสั่ง Artisan และงานตั้งเวลา (Scheduler)
| - Exceptions\Handler : ดักจับและแปลง Exception เป็นหน้าจอ/Log ที่เหมาะสม
|
*/

$app->singleton(
    Illuminate\Contracts\Http\Kernel::class,
    App\Http\Kernel::class
);

$app->singleton(
    Illuminate\Contracts\Console\Kernel::class,
    App\Console\Kernel::class
);

$app->singleton(
    Illuminate\Contracts\Debug\ExceptionHandler::class,
    App\Exceptions\Handler::class
);

// ส่งคืนอ็อบเจกต์ $app ให้ public/index.php หรือ artisan นำไปรันต่อ
return $app;
