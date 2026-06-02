<?php

namespace App\Services;

use App\Models\Deal;
use App\Models\Person;
use App\Models\Entidade;
use App\Models\AiSuggestion;

class CrmAiQueryService
{
    public function answer(string $question): array
    {
        $q = mb_strtolower($question);

        if ($this->contains($q, ['volume', 'valor', 'pipeline'])) {
            return $this->answerPipelineValue($q);
        }

        if ($this->contains($q, ['quantos negócios', 'quantos negocios', 'número de negócios', 'numero de negocios'])) {
            return $this->answerDealsCount($q);
        }

        if ($this->contains($q, ['telefone', 'telemóvel', 'telemovel', 'email', 'contacto'])) {
            return $this->answerContactSearch($question);
        }

        if ($this->contains($q, ['negócios em risco', 'negocios em risco', 'sem atividade', 'sem atividade'])) {
            return $this->answerRiskDeals();
        }

        if ($this->contains($q, [
            'sugestões',
            'sugestoes',
            'recomendações',
            'recomendacoes',
            'o que devo fazer',
            'tarefas recomendadas',
        ])) {
            return $this->answerSuggestions();
        }

        return [
            'answer' => 'Ainda não consegui interpretar essa pergunta. Podes perguntar sobre volume do pipeline, negócios por estado, contactos ou negócios sem atividade.',
            'actions' => [],
        ];
    }

    private function answerSuggestions(): array
    {
        $suggestions = AiSuggestion::with('deal')
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        if ($suggestions->isEmpty()) {
            return [
                'answer' => 'Não tens sugestões AI pendentes neste momento.',
                'actions' => [],
            ];
        }

        $text = "Tens {$suggestions->count()} sugestões pendentes:\n\n";

        foreach ($suggestions as $suggestion) {
            $text .= "• {$suggestion->title}\n";
        }

        return [
            'answer' => $text,
            'actions' => $suggestions
                ->filter(fn ($s) => $s->deal)
                ->map(fn ($s) => [
                    'label' => $s->title,
                    'url' => '/deals/' . $s->deal_id,
                ])
                ->values()
                ->toArray(),
        ];
    }

    private function answerPipelineValue(string $q): array
    {
        $stage = $this->detectStage($q);

        $query = Deal::query();

        if ($stage) {
            $query->where('stage', $stage);
        }

        $total = $query->sum('value');

        return [
            'answer' => $stage
                ? 'O volume de negócios no estado "' . $stage . '" é €' . number_format($total, 2, ',', '.')
                : 'O volume total do pipeline é €' . number_format($total, 2, ',', '.'),
            'actions' => [
                [
                    'label' => 'Abrir pipeline',
                    'url' => '/deals',
                ],
            ],
        ];
    }

    private function answerDealsCount(string $q): array
    {
        $stage = $this->detectStage($q);

        $query = Deal::query();

        if ($stage) {
            $query->where('stage', $stage);
        }

        $count = $query->count();

        return [
            'answer' => $stage
                ? 'Existem ' . $count . ' negócios no estado "' . $stage . '".'
                : 'Existem ' . $count . ' negócios no pipeline.',
            'actions' => [
                [
                    'label' => 'Ver negócios',
                    'url' => '/deals',
                ],
            ],
        ];
    }

    private function answerContactSearch(string $question): array
    {
        $name = trim(
            str_replace(
                ['telefone', 'telemóvel', 'telemovel', 'email', 'contacto', 'do', 'da', 'de', '?'],
                '',
                mb_strtolower($question)
            )
        );

        $people = Person::query()
            ->when($name, fn ($q) => $q->whereRaw('LOWER(name) LIKE ?', ['%' . $name . '%']))
            ->limit(5)
            ->get();

        if ($people->isEmpty()) {
            return [
                'answer' => 'Não encontrei nenhum contacto com esse nome.',
                'actions' => [],
            ];
        }

        $answer = $people->map(function ($person) {
            return $person->name . ' — ' .
                ($person->phone ?? 'sem telefone') . ' — ' .
                ($person->email ?? 'sem email');
        })->implode("\n");

        return [
            'answer' => $answer,
            'actions' => $people->map(fn ($person) => [
                'label' => 'Abrir ' . $person->name,
                'url' => '/people/' . $person->id,
            ])->values()->toArray(),
        ];
    }

    private function answerRiskDeals(): array
    {
        $deals = Deal::with('activities')
            ->whereNotIn('stage', ['ganho', 'perdido'])
            ->get()
            ->filter(function ($deal) {
                $last = $deal->activities->sortByDesc('created_at')->first();

                $days = $last
                    ? $last->created_at->diffInDays(now())
                    : $deal->created_at->diffInDays(now());

                return $days >= 7;
            })
            ->take(5)
            ->values();

        if ($deals->isEmpty()) {
            return [
                'answer' => 'Não encontrei negócios em risco por falta de atividade.',
                'actions' => [],
            ];
        }

        return [
            'answer' => 'Encontrei ' . $deals->count() . ' negócios sem atividade recente.',
            'actions' => $deals->map(fn ($deal) => [
                'label' => 'Abrir ' . $deal->title,
                'url' => '/deals/' . $deal->id,
            ])->toArray(),
        ];
    }

    private function detectStage(string $q): ?string
    {
        return match (true) {
            str_contains($q, 'negociação') || str_contains($q, 'negociacao') => 'negociacao',
            str_contains($q, 'proposta') => 'proposta',
            str_contains($q, 'follow') => 'follow_up',
            str_contains($q, 'lead') => 'lead',
            str_contains($q, 'ganho') => 'ganho',
            str_contains($q, 'perdido') => 'perdido',
            default => null,
        };
    }

    private function contains(string $text, array $terms): bool
    {
        foreach ($terms as $term) {
            if (str_contains($text, $term)) {
                return true;
            }
        }

        return false;
    }
}
