<?php

namespace Tests;

use Illuminate\Contracts\Console\Kernel;

/**
 * Trait สำหรับบูตอินสแตนซ์ของแอปพลิเคชัน Laravel เพื่อใช้ในการรัน PHPUnit
 */
trait CreatesApplication
{
    /**
     * สร้างและเตรียมแอปพลิเคชัน Laravel ให้พร้อมสำหรับแต่ละเทสต์เคส
     *
     * @return \Illuminate\Foundation\Application
     */
    public function createApplication()
    {
        $app = require __DIR__.'/../bootstrap/app.php';

        $app->make(Kernel::class)->bootstrap();

        return $app;
    }
}
