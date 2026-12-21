<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

/**
 * Service Provider สำหรับโหลดไฟล์ route ของแอปพลิเคชัน (web และ api)
 * และกำหนด namespace เริ่มต้นของ Controller ให้เป็น App\Http\Controllers
 */
class RouteServiceProvider extends ServiceProvider
{
    /**
     * Namespace หลักที่จะถูกเติมหน้าชื่อ Controller ใน route แบบ string
     * และใช้เป็น root namespace ของตัวสร้าง URL
     *
     * @var string
     */
    protected $namespace = 'App\Http\Controllers';

    /**
     * Path หน้าหลักเริ่มต้นหลังล็อกอินของ Laravel
     *
     * @var string
     */
    public const HOME = '/home';

    /**
     * กำหนด route model binding หรือ pattern filter เพิ่มเติม
     *
     * @return void
     */
    public function boot()
    {
        //

        parent::boot();
    }

    /**
     * เรียกโหลดชุด route ทั้งหมดของแอปพลิเคชัน
     *
     * @return void
     */
    public function map()
    {
        $this->mapApiRoutes();

        $this->mapWebRoutes();

        //
    }

    /**
     * โหลด route กลุ่ม "web" จากไฟล์ routes/web.php (มี session, cookie และ CSRF protection)
     *
     * @return void
     */
    protected function mapWebRoutes()
    {
        Route::middleware('web')
             ->namespace($this->namespace)
             ->group(base_path('routes/web.php'));
    }

    /**
     * โหลด route กลุ่ม "api" จากไฟล์ routes/api.php (เติม prefix /api และเป็นแบบ stateless)
     *
     * @return void
     */
    protected function mapApiRoutes()
    {
        Route::prefix('api')
             ->middleware('api')
             ->namespace($this->namespace)
             ->group(base_path('routes/api.php'));
    }
}
