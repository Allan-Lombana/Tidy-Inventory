<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PasswordResetMail extends Mailable
{
    use Queueable, SerializesModels;

    public $enlace;

    public function __construct($enlace)
    {
        $this->enlace = $enlace;
    }

    public function build()
    {
        return $this->view('emails.password_reset')
                    ->with('enlace', $this->enlace);
    }
}