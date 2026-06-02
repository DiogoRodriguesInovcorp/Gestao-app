<?php

namespace App\Services;

use App\Models\AiSuggestion;
use App\Models\Deal;

class CommercialAiAgent
{
    public function analyzeDeal(Deal $deal): void
    {
        $deal->load(['activities', 'person', 'entidade', 'owner']);

        $lastActivity = $deal->activities()->latest()->first();

        if (! $lastActivity) {
            return;
        }

        $text = mb_strtolower(
            ($lastActivity->title ?? '') . ' ' . ($lastActivity->description ?? '')
        );

        if (str_contains($text, 'informação') || str_contains($text, 'orcamento') || str_contains($text, 'orçamento')) {
            $this->suggest(
                $deal,
                'Responder ao pedido do cliente',
                'A última atividade indica que o cliente pediu informação ou orçamento.',
                'Criar uma tarefa para enviar a informação solicitada ao cliente.',
                now()->addHours(4)
            );
        }

        if (str_contains($text, 'reunião') || str_contains($text, 'reuniao') || str_contains($text, 'chamada')) {
            $this->suggest(
                $deal,
                'Preparar follow up da reunião',
                'Foi registada uma reunião/chamada. Pode ser importante confirmar próximos passos.',
                'Criar tarefa para enviar resumo e próximos passos ao cliente.',
                now()->addDay()->setTime(10, 0)
            );
        }

        if (str_contains($text, 'sem resposta') || str_contains($text, 'não respondeu') || str_contains($text, 'nao respondeu')) {
            $this->suggest(
                $deal,
                'Retomar contacto',
                'Foi detetado que o cliente ainda não respondeu.',
                'Criar chamada ou email de follow up.',
                now()->addDay()->setTime(10, 0)
            );
        }
    }

    private function suggest(Deal $deal, string $title, string $reason, string $action, $dueAt): void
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
                'source' => 'activity_semantic_analysis',
            ],
        ]);
    }
}
