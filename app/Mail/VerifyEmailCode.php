<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class VerifyEmailCode extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $otp;

    public function __construct($user, $otp)
    {
        $this->user = $user;
        $this->otp = $otp;
    }

    public function build()
    {
        return $this->subject('رمز التحقق من البريد الإلكتروني')
                    ->view('emails.activate_account')
                    ->with([
                        'name' => $this->user->name,
                        'otp' => $this->otp,
                    ]);
    }
}
