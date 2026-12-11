<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class QuotationSentMail extends Mailable
{
    use Queueable, SerializesModels;

    public $details;
    public $subjectLine;
    public $pdfAbsolutePath;
    public $pdfFilename;

    public function __construct(array $details, string $subjectLine, ?string $pdfAbsolutePath = null, string $pdfFilename = 'quotation.pdf')
    {
        $this->details = $details;
        $this->subjectLine = $subjectLine;
        $this->pdfAbsolutePath = $pdfAbsolutePath;
        $this->pdfFilename = $pdfFilename;
    }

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
