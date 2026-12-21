<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/**
 * Mailable: DuckMail_forget_password
 * ใช้สำหรับส่งอีเมลลืมรหัสผ่าน/รีเซ็ตรหัสผ่านให้ผู้ใช้งาน
 *
 * เทมเพลตที่ใช้งาน: `resources/views/backend/mail_template/send_forgetpassword_mail.blade.php`
 * ตัวแปรที่ส่งเข้า view: `$details` (ข้อมูลผู้ใช้/ลิงก์หรือรหัสสำหรับรีเซ็ต) และ `$subject2` (หัวข้ออีเมล)
 *
 * ข้อควรระวัง: ระวังอย่า log ค่า `$details` ที่มี token หรือรหัสผ่านชั่วคราวลงไฟล์ log
 */
class DuckMail_forget_password extends Mailable
{
    use Queueable, SerializesModels;
    public $details;
    public $subject2;

    /**
     * รับข้อมูลสำหรับอีเมลลืมรหัสผ่าน ($details) และหัวข้ออีเมล ($subject2)
     *
     * @return void
     */
    public function __construct($details, $subject2)
    {
        $this->details = $details;
        $this->subject2 = $subject2;
    }

    /**
     * ประกอบอีเมลรีเซ็ตรหัสผ่านด้วยเทมเพลต send_forgetpassword_mail
     *
     * @return $this
     */
    public function build()
    {
        //return $this->view('view.name');
        return $this->subject($this->subject2)
        ->view('backend.mail_template.send_forgetpassword_mail');
    }
}
