<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RequestQuoteMail extends Mailable
{
    use Queueable, SerializesModels;

    /** @var array */
    public $quoteData;

    /**
     * Create a new message instance.
     *
     * @param array $quoteData
     * @return void
     */
    public function __construct(array $quoteData)
    {
        $this->quoteData = $quoteData;
    }

    /**
     * Build the message.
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
