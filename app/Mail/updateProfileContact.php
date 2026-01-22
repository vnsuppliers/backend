<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class updateProfileContact extends Mailable
{
    use Queueable, SerializesModels;

    public $otp;
    public $email;

    public function __construct($otp, $email)
    {
        $this->otp = $otp;
        $this->email = $email;
    }

    public function build()
    {
        return $this->subject('Your Profile Contact Change OTP')
            ->view('emails.verify_profile_contact')
            ->with([
                'otp' => $this->otp,
                'email' => $this->email,
            ]);
    }
}
