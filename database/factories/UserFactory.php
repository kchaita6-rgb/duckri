<?php

/*
|--------------------------------------------------------------------------
| Factory สำหรับสร้างข้อมูลผู้ใช้จำลอง (UserFactory.php)
|--------------------------------------------------------------------------
| ใช้สำหรับสร้าง instance ของ App\User ด้วย Faker ในการทดสอบหรือ seed ข้อมูล
| ข้อควรระวัง: เป็นโครงสร้างเริ่มต้นของ Laravel 7 (password ตัวอย่างคือ "password")
| โปรดตรวจสอบว่าคอลัมน์เสริมของ users (เช่น username, user_type) ถูกตั้งค่าครบหากนำไปใช้จริง
*/

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\User;
use Faker\Generator as Faker;
use Illuminate\Support\Str;

/*
|--------------------------------------------------------------------------
| Model Factories
|--------------------------------------------------------------------------
|
| This directory should contain each of the model factory definitions for
| your application. Factories provide a convenient way to generate new
| model instances for testing / seeding your application's database.
|
*/

$factory->define(User::class, function (Faker $faker) {
    return [
        'name' => $faker->name,
        'email' => $faker->unique()->safeEmail,
        'email_verified_at' => now(),
        'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // password
        'remember_token' => Str::random(10),
    ];
});
