<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TestMail extends Mailable
{
    use Queueable, SerializesModels;

    public function build()
    {
        return $this->subject('Restablecimiento de Contraseña')
                    ->view('emails.resetPassword')
                    ->with(['token' => $this->token]); // Pasar el token a la vista
    }
}
