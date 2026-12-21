<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

/**
 * คลาสพื้นฐานสำหรับ Feature Tests ทั้งหมดของโปรเจกต์ DuckRiders
 * แยกโฟลเดอร์ public_path ชั่วคราวในแต่ละเทสต์เพื่อไม่ให้ไปยุ่งกับไฟล์อัปโหลดจริงในเครื่อง
 */
abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    /** @var string|null โฟลเดอร์ public ชั่วคราวที่แยกเฉพาะเทสต์นั้น ๆ เพื่อป้องกันการแตะไฟล์จริง */
    protected $isolatedPublicPath;

    /**
     * สร้างโฟลเดอร์ public/backend/img ชั่วคราวและผูกเข้ากับ service container
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->isolatedPublicPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'duckriders_public_' . uniqid('', true);
        mkdir($this->isolatedPublicPath . DIRECTORY_SEPARATOR . 'backend' . DIRECTORY_SEPARATOR . 'img', 0777, true);
        $this->app->instance('path.public', $this->isolatedPublicPath);
    }

    /**
     * ลบโฟลเดอร์ public ชั่วคราวทิ้งหลังรันเทสต์จบ เพื่อไม่ให้เหลือไฟล์ขยะค้างใน temp
     */
    protected function tearDown(): void
    {
        $path = $this->isolatedPublicPath;
        $this->isolatedPublicPath = null;

        parent::tearDown();

        if ($path && is_dir($path)) {
            $it = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($path, \FilesystemIterator::SKIP_DOTS),
                \RecursiveIteratorIterator::CHILD_FIRST
            );
            foreach ($it as $f) {
                $f->isDir() ? @rmdir($f->getPathname()) : @unlink($f->getPathname());
            }
            @rmdir($path);
        }
    }
}
