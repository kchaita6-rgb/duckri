<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/**
 * Mailable: DuckMail
 * ใช้สำหรับส่งอีเมลทั่วไปจากระบบหลังบ้าน (เช่น ส่งข้อความหรือประกาศถึงลูกค้า/ผู้ใช้)
 *
 * เทมเพลตที่ใช้งาน: `resources/views/backend/mail_template/sendmail.blade.php`
 * ตัวแปรที่ส่งเข้า view: `$details` (เนื้อหา/ข้อมูลเมล) และ `$subject2` (หัวข้ออีเมล)
 *
 * ข้อควรระวัง: คงชื่อ property `$subject2` ไว้ตามเดิมเพราะ view/caller เดิมอ้างอิงชื่อนี้
 */
class DuckMail extends Mailable
{
    use Queueable, SerializesModels;
    public $details;
    public $subject2;

    /**
     * กำหนดข้อมูลเนื้อหา ($details) และหัวข้ออีเมล ($subject2) ก่อนส่ง
     *
     * @return void
     */
    public function __construct($details, $subject2)
    {
        $this->details = $details;
        $this->subject2 = $subject2;
    }

    /**
     * ประกอบอีเมลโดยตั้งหัวข้อและผูกกับ Blade template ฝั่ง backend
     *
     * @return $this
     */
    public function build()
    {
        //return $this->view('view.name');
        return $this->subject($this->subject2)
        ->view('backend.mail_template.sendmail');
    }
}
