<?php

namespace App\Http\Controllers;

use App\Models\Deal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\CommercialAiAgent;

class DealActivityController extends Controller
{
    public function store(Request $request, Deal $deal, CommercialAiAgent $agent)
    {
        $validated = $request->validate([
            'type' => 'required|in:call,task,meeting,note',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_at' => 'nullable|date',
        ]);

        $deal->activities()->create([
            ...$validated,
            'user_id' => Auth::id(),
        ]);

        $agent->analyzeDeal($deal);

        return redirect()->back();
    }
}
