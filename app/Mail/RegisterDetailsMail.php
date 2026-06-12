<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RegisterDetailsMail extends Mailable
{
    use Queueable, SerializesModels;

    public $name;
    public $email;
    public $mobile_no;
    public $product;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($name, $email, $mobile_no, $product)
    {
        $this->name = $name;
        $this->email = $email;
        $this->mobile_no = $mobile_no;
        $this->product = $product;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('AUM Securities | Enquiry Details')->view('emails.send-register-details');
    }
}
