<?php

namespace App\Http\Controllers;

use App\Models\AiSuggestion;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AiSuggestionController extends Controller
{
    public function index()
    {
        return Inertia::render('AiSuggestions/Index', [
            'suggestions' => AiSuggestion::with(['deal.entidade', 'deal.person', 'user'])
                ->where('status', 'pending')
                ->latest()
                ->get(),
        ]);
    }

    public function accept(AiSuggestion $suggestion)
    {
        if ($suggestion->deal) {
            $suggestion->deal->activities()->create([
                'user_id' => auth()->id(),
                'type' => 'task',
                'title' => $suggestion->title,
                'description' => $suggestion->suggested_action,
                'due_at' => $suggestion->suggested_due_at,
            ]);
        }

        $suggestion->update([
            'status' => 'accepted',
        ]);

        return redirect()->back();
    }

    public function postpone(AiSuggestion $suggestion)
    {
        $suggestion->update([
            'status' => 'postponed',
            'suggested_due_at' => now()->addDays(2),
        ]);

        return redirect()->back();
    }

    public function archive(AiSuggestion $suggestion)
    {
        $suggestion->update([
            'status' => 'archived',
        ]);

        return redirect()->back();
    }
}
