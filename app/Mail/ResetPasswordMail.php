<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ResetPasswordMail extends Mailable
{
    use Queueable, SerializesModels;

    public $resetUrl;

    /**
     * Create a new message instance.
     */
    public function __construct($resetUrl)
    {
        $this->resetUrl = $resetUrl; // Asignamos la URL
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->view('emails.reset_password') // La vista del correo
                    ->with([
                        'resetUrl' => $this->resetUrl, // Pasamos la URL a la vista
                    ]);
    }
}
