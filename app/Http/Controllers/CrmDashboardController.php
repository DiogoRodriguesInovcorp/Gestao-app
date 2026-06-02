<?php

namespace App\Http\Controllers;

use App\Models\Deal;
use App\Models\LeadSubmission;
use App\Models\AiSuggestion;
use Inertia\Inertia;

class CrmDashboardController extends Controller
{
    public function index()
    {
        $deals = Deal::with('activities')->get();

        return Inertia::render('CrmDashboard/Index', [
            'stats' => [
                'total_deals' => $deals->count(),
                'pipeline_value' => $deals->sum('value'),
                'negotiation_value' => $deals->where('stage', 'negociacao')->sum('value'),
                'expected_revenue' => $deals->sum(fn ($deal) => $deal->value * ($deal->probability / 100)),
                'won_deals' => $deals->where('stage', 'ganho')->count(),
                'lost_deals' => $deals->where('stage', 'perdido')->count(),
                'leads_count' => LeadSubmission::count(),
                'pending_ai_suggestions' => AiSuggestion::where('status', 'pending')->count(),
            ],

            'stages' => [
                'lead' => [
                    'label' => 'Lead',
                    'count' => $deals->where('stage', 'lead')->count(),
                    'value' => $deals->where('stage', 'lead')->sum('value'),
                ],
                'proposta' => [
                    'label' => 'Proposta',
                    'count' => $deals->where('stage', 'proposta')->count(),
                    'value' => $deals->where('stage', 'proposta')->sum('value'),
                ],
                'negociacao' => [
                    'label' => 'Negociação',
                    'count' => $deals->where('stage', 'negociacao')->count(),
                    'value' => $deals->where('stage', 'negociacao')->sum('value'),
                ],
                'follow_up' => [
                    'label' => 'Follow Up',
                    'count' => $deals->where('stage', 'follow_up')->count(),
                    'value' => $deals->where('stage', 'follow_up')->sum('value'),
                ],
                'ganho' => [
                    'label' => 'Ganho',
                    'count' => $deals->where('stage', 'ganho')->count(),
                    'value' => $deals->where('stage', 'ganho')->sum('value'),
                ],
                'perdido' => [
                    'label' => 'Perdido',
                    'count' => $deals->where('stage', 'perdido')->count(),
                    'value' => $deals->where('stage', 'perdido')->sum('value'),
                ],
            ],

            'attentionDeals' => $deals
                ->filter(function ($deal) {
                    $lastActivity = $deal->activities->sortByDesc('created_at')->first();

                    $days = $lastActivity
                        ? $lastActivity->created_at->diffInDays(now())
                        : $deal->created_at->diffInDays(now());

                    return $days >= 7 && ! in_array($deal->stage, ['ganho', 'perdido']);
                })
                ->values()
                ->map(fn ($deal) => [
                    'id' => $deal->id,
                    'title' => $deal->title,
                    'stage' => $deal->stage,
                    'value' => $deal->value,
                ]),
        ]);
    }
}
