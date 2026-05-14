<?php

namespace App\Mail;

use App\Models\FaturaFornecedor;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ComprovativoPagamentoMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public FaturaFornecedor $fatura)
    {
    }

    public function build()
    {
        $mail = $this->subject('Comprovativo de Pagamento - Fatura ' . $this->fatura->numero)
            ->view('emails.comprovativo-pagamento');

        if ($this->fatura->comprovativo) {
            $mail->attach(storage_path('app/private/' . $this->fatura->comprovativo));
        }

        return $mail;
    }
}
