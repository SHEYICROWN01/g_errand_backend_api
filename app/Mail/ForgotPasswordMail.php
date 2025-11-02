<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ForgotPasswordMail extends Mailable
{
    use Queueable, SerializesModels;

    public $username, $code;

    public function __construct($username, $code)
    {
        $this->username = $username;
        $this->code = $code;
    }

    public function build()
    {
        return $this->subject('Password Reset Code')
                    ->view('emails.forgot-password')
                    ->with([
                        'username' => $this->username,
                        'code' => $this->code,
                    ]);
    }
}