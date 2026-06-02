<?php

namespace App\Console\Commands;

use App\Models\AiSuggestion;
use App\Models\Deal;
use Illuminate\Console\Command;

class AnalyzeDealsWithAi extends Command
{
    protected $signature = 'ai:analyze-deals';

    protected $description = 'Analisa negócios e gera sugestões comerciais AI';

    public function handle(): int
    {
        $deals = Deal::with(['activities', 'person', 'entidade', 'owner'])
            ->whereNotIn('stage', ['ganho', 'perdido'])
            ->get();

        foreach ($deals as $deal) {
            $lastActivity = $deal->activities()
                ->latest()
                ->first();

            $daysWithoutActivity = $lastActivity
                ? $lastActivity->created_at->diffInDays(now())
                : $deal->created_at->diffInDays(now());

            if ($daysWithoutActivity >= 5) {
                $this->createSuggestion(
                    $deal,
                    'Retomar contacto com o cliente',
                    'O negócio está sem atividade há ' . $daysWithoutActivity . ' dias.',
                    'Criar uma chamada de follow up com o cliente.',
                    now()->addDay()->setTime(10, 0)
                );
            }

            if ($deal->stage === 'proposta' && $daysWithoutActivity >= 3) {
                $this->createSuggestion(
                    $deal,
                    'Enviar follow up da proposta',
                    'A proposta foi enviada/está em análise e não houve atualização recente.',
                    'Enviar email de follow up sobre a proposta.',
                    now()->addDay()->setTime(11, 0)
                );
            }

            if ($deal->expected_close_date && now()->greaterThan($deal->expected_close_date)) {
                $this->createSuggestion(
                    $deal,
                    'Rever data prevista de fecho',
                    'A data prevista de fecho já passou.',
                    'Atualizar a previsão de fecho ou contactar o cliente.',
                    now()->addDay()->setTime(9, 30)
                );
            }

            $lastNote = $deal->activities()
                ->whereNotNull('description')
                ->latest()
                ->first();

            if ($lastNote && str_contains(mb_strtolower($lastNote->description), 'informação')) {
                $this->createSuggestion(
                    $deal,
                    'Responder ao pedido de informação',
                    'Foi detetada uma atividade onde o cliente aparenta pedir informação.',
                    'Enviar resposta com a informação solicitada.',
                    now()->addHours(4)
                );
            }
        }

        $this->info('Sugestões AI geradas com sucesso.');

        return self::SUCCESS;
    }

    private function createSuggestion($deal, string $title, string $reason, string $action, $dueAt): void
    {
        $exists = AiSuggestion::where('deal_id', $deal->id)
            ->where('title', $title)
            ->where('status', 'pending')
            ->exists();

        if ($exists) {
            return;
        }

        AiSuggestion::create([
            'deal_id' => $deal->id,
            'user_id' => $deal->owner_id,
            'type' => 'next_step',
            'title' => $title,
            'reason' => $reason,
            'suggested_action' => $action,
            'status' => 'pending',
            'suggested_due_at' => $dueAt,
            'metadata' => [
                'stage' => $deal->stage,
                'value' => $deal->value,
                'probability' => $deal->probability,
            ],
        ]);
    }
}
