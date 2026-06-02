<?php

namespace App\Console\Commands;

use App\Mail\DealFollowUpMail;
use App\Models\Deal;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendDealFollowUps extends Command
{
    protected $signature = 'deals:send-follow-ups';

    protected $description = 'Envia emails automáticos de follow up para negócios';

    public function handle(): int
    {
        $templates = [
            'Olá, queria saber se teve oportunidade de analisar a proposta. Fico disponível para qualquer questão.',
            'Bom dia, venho apenas fazer um pequeno follow up relativamente à proposta enviada.',
            'Olá, precisava de ajuda com algum ponto da proposta?',
            'Bom dia, há alguma novidade relativamente à decisão sobre a proposta?',
            'Olá, posso esclarecer alguma dúvida ou ajustar algum detalhe da proposta?',
            'Bom dia, continuo disponível para ajudar no que for necessário.',
            'Olá, queria confirmar se recebeu tudo corretamente e se precisa de mais alguma informação.',
            'Bom dia, gostaria de saber se faz sentido marcarmos uma breve chamada para alinhar próximos passos.',
            'Olá, posso enviar uma versão ajustada da proposta se houver algum detalhe a rever.',
            'Bom dia, fico atento a qualquer feedback sobre a proposta.',
        ];

        $deals = Deal::with(['person', 'entidade', 'activities'])
            ->where('follow_up_active', true)
            ->where('stage', 'follow_up')
            ->whereNotNull('follow_up_next_at')
            ->where('follow_up_next_at', '<=', now())
            ->get();

        foreach ($deals as $deal) {
            $email = $deal->person?->email ?? $deal->entidade?->email;

            if (! $email) {
                continue;
            }

            $index = $deal->follow_up_email_index % count($templates);
            $body = $templates[$index];

            Mail::to($email)->send(new DealFollowUpMail($deal, $body));

            $deal->activities()->create([
                'user_id' => $deal->owner_id,
                'type' => 'note',
                'title' => 'Follow up enviado',
                'description' => 'Email automático enviado para ' . $email,
            ]);

            $deal->update([
                'follow_up_email_index' => $deal->follow_up_email_index + 1,
                'follow_up_next_at' => now()->addDays(2)->setTime(10, 0),
            ]);
        }

        $this->info('Follow ups enviados.');

        return self::SUCCESS;
    }
}
