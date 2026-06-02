<?php

namespace App\Http\Controllers;

use App\Models\LeadForm;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class LeadFormController extends Controller
{
    public function index()
    {
        return Inertia::render('LeadForms/Index', [
            'forms' => LeadForm::withCount('submissions')
                ->latest()
                ->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'success_message' => 'nullable|string',
            'active' => 'nullable|boolean',
            'captcha_enabled' => 'nullable|boolean',
        ]);

        $slug = Str::slug($validated['name']);
        $originalSlug = $slug;
        $counter = 1;

        while (LeadForm::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        LeadForm::create([
            ...$validated,
            'slug' => $slug,
            'active' => $request->boolean('active'),
            'captcha_enabled' => $request->boolean('captcha_enabled'),
        ]);

        return redirect()->back();
    }

    public function destroy(LeadForm $leadForm)
    {
        $leadForm->delete();

        return redirect()->back();
    }

    public function submissions(LeadForm $leadForm)
    {
        return Inertia::render('LeadForms/Submissions', [
            'form' => $leadForm,
            'submissions' => $leadForm->submissions()
                ->with('deal')
                ->latest()
                ->get(),
        ]);
    }
}
