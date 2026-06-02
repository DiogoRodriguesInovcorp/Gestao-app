<?php

namespace App\Mail;

use App\Models\Deal;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DealFollowUpMail extends Mailable
{
    use Queueable, SerializesModels;

    public Deal $deal;
    public string $body;

    public function __construct(Deal $deal, string $body)
    {
        $this->deal = $deal;
        $this->body = $body;
    }

    public function build()
    {
        return $this->subject('Follow up - ' . $this->deal->title)
            ->view('emails.deal-follow-up');
    }
}
