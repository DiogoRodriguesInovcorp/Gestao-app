<?php

namespace App\Mail;

use App\Models\Deal;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DealProposalMail extends Mailable
{
    use Queueable, SerializesModels;

    public $deal;
    public $emailBody;

    public function __construct(Deal $deal, string $emailBody)
    {
        $this->deal = $deal;
        $this->emailBody = $emailBody;
    }

    public function build()
    {
        $mail = $this->subject('Proposta - ' . $this->deal->title)
            ->view('emails.deal-proposal');

        if ($this->deal->proposal_file) {
            $mail->attach(storage_path('app/' . $this->deal->proposal_file));
        }

        return $mail;
    }
}
