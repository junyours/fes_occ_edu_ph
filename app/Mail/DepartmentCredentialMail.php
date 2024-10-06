<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DepartmentCredentialMail extends Mailable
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
            ->subject('Office of Registrar')
            ->view('mis-dash.user.mail');
    }
}
