<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DuckMail_forget_password extends Mailable
{
    use Queueable, SerializesModels;
    public $details;
    public $subject2;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($details, $subject2)
    {
        $this->details = $details;
        $this->subject2 = $subject2;
    }

    /**
     * Build the message.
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
