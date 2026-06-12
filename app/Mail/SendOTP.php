<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendOTP extends Mailable
{
    use Queueable, SerializesModels;

    public $as_a;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($as_a)
    {
        $this->as_a = $as_a;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('AUM Securities | OTP')->view('emails.send-otp');
    }
}
