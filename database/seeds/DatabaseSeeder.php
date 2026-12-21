<?php

/*
|--------------------------------------------------------------------------
| Seeder หลักของระบบ (DatabaseSeeder.php)
|--------------------------------------------------------------------------
| เรียกใช้งานเมื่อรัน `php artisan db:seed` โดยจะเรียงลำดับ:
| 1. OperationalSeeder               (ข้อมูลตัวอย่างคิวผลิต/สต็อก/ตารางเครื่องจักร)
| 2. LocalDrdSeeder                  (บัญชีแอดมิน Local, เลข PO/QT, ข้อมูลจำลอง DRD)
| 3. EnglishCatalogTranslationSeeder (เติมคำแปลภาษาอังกฤษเฉพาะช่อง *_en ที่ยังว่าง)
| ข้อควรระวัง: ห้ามรัน LocalDrdSeeder บน Production เพราะมีการสร้าง/รีเซ็ตรหัสผ่านบัญชี local admin
*/

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        require_once __DIR__ . '/OperationalSeeder.php';
        require_once __DIR__ . '/LocalDrdSeeder.php';
        require_once __DIR__ . '/EnglishCatalogTranslationSeeder.php';
        $this->call(OperationalSeeder::class);
        $this->call(LocalDrdSeeder::class);
        $this->call(EnglishCatalogTranslationSeeder::class);
    }
}
