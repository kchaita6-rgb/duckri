<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * เทสต์ตัวอย่างระดับ Unit Test สำหรับเช็กว่า PHPUnit ทำงานได้ปกติ
 */
class ExampleTest extends TestCase
{
    /**
     * ทดสอบ assertion พื้นฐาน (sanity check)
     *
     * @return void
     */
    public function testBasicTest()
    {
        $this->assertTrue(true);
    }
}
