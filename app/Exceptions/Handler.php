<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

/**
 * ตัวจัดการ Exception ส่วนกลางของแอปพลิเคชัน
 * ควบคุมว่าจะบันทึก Exception ไหนลง Log และแปลง Exception เป็น HTTP Response อย่างไร
 */
class Handler extends ExceptionHandler
{
    /**
     * รายชื่อ Exception ที่ไม่ต้องบันทึกลง Log หรือส่งเข้า Error Reporting
     *
     * @var array
     */
    protected $dontReport = [
        //
    ];

    /**
     * ฟิลด์ข้อมูลที่ไม่ต้อง flash กลับไปเก็บใน session เมื่อ validation ไม่ผ่าน
     * (ป้องกันรหัสผ่านหลุดไปแสดงหรือค้างใน session)
     *
     * @var array
     */
    protected $dontFlash = [
        'password',
        'password_confirmation',
    ];

    /**
     * บันทึกหรือส่งรายงาน Exception ที่เกิดขึ้น (ปัจจุบันใช้พฤติกรรมเริ่มต้นของ Laravel)
     *
     * @param  \Throwable  $exception
     * @return void
     *
     * @throws \Exception
     */
    public function report(Throwable $exception)
    {
        parent::report($exception);
    }

    /**
     * แปลง Exception ให้เป็น HTTP Response เพื่อส่งกลับไปยังผู้ใช้ (เช่น หน้า Error หรือ JSON)
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Throwable  $exception
     * @return \Symfony\Component\HttpFoundation\Response
     *
     * @throws \Throwable
     */
    public function render($request, Throwable $exception)
    {
        return parent::render($request, $exception);
    }
}
