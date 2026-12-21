<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/**
 * Mailable: RequestQuoteMail
 * ใช้สำหรับส่งอีเมลแจ้งทีมงานเมื่อมีลูกค้าส่งคำขอใบเสนอราคาจากหน้าเว็บไซต์
 *
 * เทมเพลตที่ใช้งาน: `resources/views/emails/request_quote.blade.php`
 *
 * การทำงานสำคัญ:
 * - สร้างหัวข้ออีเมลรูปแบบ `[Request Quote] <ref> - <name> (<company>)` เพื่อให้ง่ายต่อการค้นหาและติดตาม
 * - หากลูกค้ากรอกอีเมลมา จะตั้ง `replyTo` เป็นอีเมลของลูกค้าเพื่อให้ทีมขายกดตอบกลับได้ทันที
 */
class RequestQuoteMail extends Mailable
{
    use Queueable, SerializesModels;

    /** @var array */
    public $quoteData;

    /**
     * รับข้อมูลคำขอใบเสนอราคาจากฟอร์มหน้าเว็บไซต์
     *
     * @param array $quoteData
     * @return void
     */
    public function __construct(array $quoteData)
    {
        $this->quoteData = $quoteData;
    }

    /**
     * ประกอบอีเมลแจ้งเตือนคำขอใบเสนอราคา พร้อมตั้ง replyTo ไปยังอีเมลลูกค้าเมื่อมีข้อมูล
     *
     * @return $this
     */
    public function build()
    {
        $ref = $this->quoteData['ref'] ?? '';
        $name = $this->quoteData['name'] ?? 'Customer';
        $company = trim((string) ($this->quoteData['company'] ?? ''));

        $subject = '[Request Quote] ' . $ref . ' - ' . $name;
        if ($company !== '') {
            $subject .= ' (' . $company . ')';
        }

        $mail = $this->subject($subject)
            ->view('emails.request_quote');

        $replyEmail = trim((string) ($this->quoteData['email'] ?? ''));
        if ($replyEmail !== '') {
            $mail->replyTo($replyEmail, $name);
        }

        return $mail;
    }
}
