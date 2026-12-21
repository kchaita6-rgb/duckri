<?php

/**
 * ไฟล์จำลองการทำงานของ Apache mod_rewrite สำหรับ PHP Built-in Server
 *
 * ใช้เวลาพัฒนาด้วยคำสั่ง `php artisan serve` เพื่อให้ URL สวยงาม (Clean URL)
 * และไฟล์ static ใน public/ ถูกเสิร์ฟได้ถูกต้องโดยไม่ต้องตั้งค่า Apache
 */

// แยกเฉพาะ path จาก URL แล้วถอดรหัสอักขระ เพื่อเทียบกับไฟล์จริงในโฟลเดอร์ public/
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';
$uri = urldecode($path);
$publicPath = __DIR__.'/public'.$uri;

// ถ้าผู้ใช้เข้า URL ที่เป็นโฟลเดอร์แต่ไม่มี "/" ปิดท้าย (เช่น /phpMyAdmin)
// ให้ Redirect 302 ไปเติม "/" ต่อท้าย เพื่อไม่ให้ path ของไฟล์ CSS/JS แบบ relative พัง
if ($uri !== '/' && substr($uri, -1) !== '/' && is_dir($publicPath)) {
    $query = parse_url($_SERVER['REQUEST_URI'], PHP_URL_QUERY);
    $location = '/'.ltrim($path, '/').'/'.($query !== null && $query !== '' ? '?'.$query : '');
    header('Location: '.$location, true, 302);
    exit;
}

// ถ้าไฟล์นั้นมีอยู่จริงใน public/ (เช่น รูปภาพ, CSS, JS) ให้ PHP server ส่งไฟล์ออกไปตรงๆ
if ($uri !== '/' && file_exists($publicPath)) {
    return false;
}

// นอกเหนือจากนั้นส่งเข้า Front Controller ของ Laravel เพื่อให้ Router จัดการต่อ
require_once __DIR__.'/public/index.php';
