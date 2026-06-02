<?php

namespace App\Http\Controllers;

use App\Models\DealAutomation;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DealAutomationController extends Controller
{
    public function index()
    {
        return Inertia::render('Deals/Automations/Index', [
            'automations' => DealAutomation::latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'inactive_days' => 'required|integer|min:1',
            'action_type' => 'required|string',
            'activity_title' => 'required|string|max:255',
            'activity_description' => 'nullable|string',
            'active' => 'nullable|boolean',
        ]);

        $validated['active'] = $request->boolean('active');

        DealAutomation::create($validated);

        return redirect()->back();
    }

    public function destroy(DealAutomation $dealAutomation)
    {
        $dealAutomation->delete();

        return redirect()->back();
    }
}
