<?php

namespace App\Console\Commands;

use App\Models\Deal;
use App\Models\DealAutomation;
use Illuminate\Console\Command;

class RunDealAutomations extends Command
{
    protected $signature = 'deals:run-automations';

    protected $description = 'Executa automações de negócios sem atividade';

    public function handle(): int
    {
        $automations = DealAutomation::where('active', true)->get();

        foreach ($automations as $automation) {
            $limitDate = now()->subDays($automation->inactive_days);

            $deals = Deal::with('activities')
                ->whereDoesntHave('activities', function ($query) use ($limitDate) {
                    $query->where('created_at', '>=', $limitDate);
                })
                ->get();

            foreach ($deals as $deal) {
                $alreadyCreated = $deal->activities()
                    ->where('title', $automation->activity_title)
                    ->where('created_at', '>=', now()->subDay())
                    ->exists();

                if ($alreadyCreated) {
                    continue;
                }

                $deal->activities()->create([
                    'user_id' => $deal->owner_id,
                    'type' => $automation->action_type,
                    'title' => $automation->activity_title,
                    'description' => $automation->activity_description
                        ?? 'Atividade criada automaticamente por ausência de interação.',
                    'due_at' => now()->addDay()->setTime(10, 0),
                ]);
            }
        }

        $this->info('Automações executadas com sucesso.');

        return self::SUCCESS;
    }
}
