<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class AccountEnquiry extends Mailable
{
    use Queueable, SerializesModels;

    public $mobile_no;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($mobile_no)
    {
        $this->mobile_no = $mobile_no;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('AUM Securities | Account Opening Enquiry Details')->view('emails.account-enquiry-details');
    }
}
