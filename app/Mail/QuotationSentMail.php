<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/**
 * Mailable: QuotationSentMail
 * ใช้สำหรับส่งใบเสนอราคาที่จัดทำเสร็จแล้วให้ลูกค้า พร้อมแนบไฟล์ PDF (ถ้ามี)
 *
 * เทมเพลตที่ใช้งาน: `resources/views/backend/mail_template/quotation_sent.blade.php`
 *
 * การทำงานสำคัญ:
 * - รับข้อมูลรายละเอียด ($details), หัวข้ออีเมล ($subjectLine), พาธไฟล์ PDF แบบ absolute และชื่อไฟล์แนบ
 * - จะแนบไฟล์ PDF เฉพาะเมื่อมีการระบุ `$pdfAbsolutePath` และไฟล์นั้นมีอยู่จริง (`is_file`)
 *   เพื่อป้องกัน error กรณีไฟล์ถูกลบหรือยังไม่ได้สร้าง
 */
class QuotationSentMail extends Mailable
{
    use Queueable, SerializesModels;

    public $details;
    public $subjectLine;
    public $pdfAbsolutePath;
    public $pdfFilename;

    /**
     * กำหนดข้อมูลใบเสนอราคา หัวข้ออีเมล และไฟล์ PDF แนบ (optional)
     */
    public function __construct(array $details, string $subjectLine, ?string $pdfAbsolutePath = null, string $pdfFilename = 'quotation.pdf')
    {
        $this->details = $details;
        $this->subjectLine = $subjectLine;
        $this->pdfAbsolutePath = $pdfAbsolutePath;
        $this->pdfFilename = $pdfFilename;
    }

    /**
     * ประกอบอีเมลและแนบไฟล์ PDF หากพาธที่ส่งมามีไฟล์อยู่จริง
     */
    public function build()
    {
        $mail = $this->subject($this->subjectLine)
            ->view('backend.mail_template.quotation_sent');

        if (!empty($this->pdfAbsolutePath) && is_file($this->pdfAbsolutePath)) {
            $mail->attach($this->pdfAbsolutePath, [
                'as' => $this->pdfFilename,
                'mime' => 'application/pdf',
            ]);
        }

        return $mail;
    }
}
