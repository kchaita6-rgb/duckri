<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/**
 * Mailable: DuckMail_register
 * ใช้สำหรับส่งอีเมลต้อนรับและยืนยันการสมัครสมาชิกใหม่
 *
 * เทมเพลตที่ใช้งาน: `resources/views/backend/mail_template/send_register_mail.blade.php`
 * ตัวแปรที่ส่งเข้า view: `$details` (ข้อมูลสมาชิก/ลิงก์ยืนยันอีเมล) และ `$subject2` (หัวข้ออีเมล)
 */
class DuckMail_register extends Mailable
{
    use Queueable, SerializesModels;
    public $details;
    public $subject2;

    /**
     * รับข้อมูลการสมัครสมาชิก ($details) และหัวข้ออีเมล ($subject2)
     *
     * @return void
     */
    public function __construct($details, $subject2)
    {
        $this->details = $details;
        $this->subject2 = $subject2;
    }

    /**
     * ประกอบอีเมลยืนยันการสมัครสมาชิกด้วยเทมเพลต send_register_mail
     *
     * @return $this
     */
    public function build()
    {
        //return $this->view('view.name');
        return $this->subject($this->subject2)
        ->view('backend.mail_template.send_register_mail');
    }
}
