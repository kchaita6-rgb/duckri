<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * เทสต์ตัวอย่างระดับ Feature Test สำหรับเช็กว่าหน้าแรกของเว็บไซต์โหลดขึ้นปกติ
 */
class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * ทดสอบว่าเข้าหน้าแรก (/) แล้วตอบกลับ HTTP 200
     *
     * @return void
     */
    public function testBasicTest()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
