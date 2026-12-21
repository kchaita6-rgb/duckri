<?php

/*
|--------------------------------------------------------------------------
| เส้นทาง API (routes/api.php)
|--------------------------------------------------------------------------
| ใช้ลงทะเบียน API endpoint ที่ทำงานภายใต้ middleware group 'api' (มี prefix /api อัตโนมัติ)
| ปัจจุบันมีเฉพาะ route ตัวอย่างเริ่มต้นของ Laravel (/api/user) ที่ป้องกันด้วย auth:api
| หมายเหตุ: API ภายในของระบบ DRD Backend ปัจจุบันถูกผูกไว้ที่ POST /backend/api ใน routes/web.php
| เพื่อใช้ session เดียวกับระบบหลังบ้าน
*/

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});
