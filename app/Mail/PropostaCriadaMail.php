<?php

namespace App\Mail;

use App\Models\Proposta;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PropostaCriadaMail extends Mailable
{
    use Queueable, SerializesModels;

    public $proposta;

    public function __construct(Proposta $proposta)
    {
        $this->proposta = $proposta;
    }

    public function build()
    {
        return $this->subject('Nova proposta criada')
            ->view('emails.proposta-criada');
    }
}
