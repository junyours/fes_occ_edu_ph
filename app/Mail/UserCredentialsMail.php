<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class UserCredentialsMail extends Mailable
{
    use Queueable, SerializesModels;

    public $idNumber;
    public $randomPassword;

    public function __construct($idNumber, $randomPassword)
    {
        $this->idNumber = $idNumber;
        $this->randomPassword = $randomPassword;
    }

    public function build()
    {
        return $this
            ->subject('STUDENTS ASSESSMENT OF FACULTY TEACHING PERFORMANCE')
            ->view('components.user.mail');
    }

}

