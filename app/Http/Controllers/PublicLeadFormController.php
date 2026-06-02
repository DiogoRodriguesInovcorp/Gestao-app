<?php

namespace App\Http\Controllers;

use App\Models\Deal;
use App\Models\Entidade;
use App\Models\LeadForm;
use App\Models\LeadSubmission;
use App\Models\Person;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PublicLeadFormController extends Controller
{
    public function show(string $slug)
    {
        $form = LeadForm::where('slug', $slug)
            ->where('active', true)
            ->firstOrFail();

        return Inertia::render('LeadForms/Public', [
            'form' => $form,
        ]);
    }

    public function submit(Request $request, string $slug)
    {
        $form = LeadForm::where('slug', $slug)
            ->where('active', true)
            ->firstOrFail();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:255',
            'company' => 'nullable|string|max:255',
            'message' => 'nullable|string',
            'captcha_answer' => 'nullable|string',
        ]);

        $entidade = null;

        if ($form->captcha_enabled && ($validated['captcha_answer'] ?? null) !== '7') {
            return back()->withErrors([
                'captcha_answer' => 'Resposta de verificação incorreta.',
            ]);
        }

        if (! empty($validated['company'])) {
            $entidade = Entidade::firstOrCreate([
                'nome' => $validated['company'],
            ]);
        }

        $person = Person::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'entidade_id' => $entidade?->id,
        ]);

        $deal = Deal::create([
            'title' => 'Lead - ' . $validated['name'],
            'stage' => 'lead',
            'value' => 0,
            'probability' => 10,
            'entidade_id' => $entidade?->id,
            'person_id' => $person->id,
            'owner_id' => auth()->id(),
            'description' => $validated['message'] ?? null,
        ]);

        LeadSubmission::create([
            'lead_form_id' => $form->id,
            'deal_id' => $deal->id,
            'data' => $validated,
            'ip' => $request->ip(),
            'origin' => $request->headers->get('referer'),
        ]);

        $deal->activities()->create([
            'type' => 'note',
            'title' => 'Lead recebido via formulário',
            'description' => 'Lead criado automaticamente através do formulário público.',
        ]);

        return back()->with('success', $form->success_message);
    }
}
