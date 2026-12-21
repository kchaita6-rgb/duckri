<?php

/**
 * จุดเริ่มต้นหลัก (Front Controller) ของแอปพลิเคชัน Laravel Duckriders
 *
 * ทุก HTTP request ที่ไม่ตรงกับไฟล์ static ใน public/ จะถูกส่งเข้ามาที่ไฟล์นี้
 * เพื่อโหลด Composer autoloader, บูต Laravel Container และส่งให้ HTTP Kernel จัดการต่อ
 */

define('LARAVEL_START', microtime(true));

// 1) โหลดตัวโหลดคลาสอัตโนมัติ (Autoloader) ของ Composer
require __DIR__.'/../vendor/autoload.php';

// 2) สร้างและตั้งค่าอินสแตนซ์แอปพลิเคชัน Laravel
$app = require_once __DIR__.'/../bootstrap/app.php';

// 3) ส่ง request เข้าสู่ HTTP Kernel แล้วคืน response กลับให้ผู้ใช้
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

$response->send();

// 4) รันขั้นตอนเก็บกวาด/งานเบื้องหลังหลังจากส่งข้อมูลให้เบราว์เซอร์เสร็จแล้ว
$kernel->terminate($request, $response);
