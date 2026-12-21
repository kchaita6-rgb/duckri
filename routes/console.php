<?php

/*
|--------------------------------------------------------------------------
| คำสั่ง Artisan แบบ Closure (routes/console.php)
|--------------------------------------------------------------------------
| ใช้เพิ่มคำสั่ง CLI เฉพาะกิจแบบสั้น ๆ ที่เรียกผ่าน `php artisan <command>`
| ปัจจุบันมีเฉพาะคำสั่งตัวอย่าง `inspire` ของ Laravel
*/

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of your Closure based console
| commands. Each Closure is bound to a command instance allowing a
| simple approach to interacting with each command's IO methods.
|
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->describe('Display an inspiring quote');
