<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContacFrom extends Mailable
{
    use Queueable, SerializesModels;
    public $creaContactMail;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($creaContactMail)
    {
        $this->creaContactMail = $creaContactMail;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject($this->creaContactMail->subject)
            ->view('mail.contactMail')
            ->text('mail.contactMail_plain');
    }
}
