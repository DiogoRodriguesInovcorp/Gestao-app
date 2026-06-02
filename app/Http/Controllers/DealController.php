<?php

namespace App\Http\Controllers;

use App\Models\Deal;
use App\Models\Entidade;
use App\Models\Person;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use App\Mail\DealProposalMail;
use Illuminate\Support\Facades\Mail;
use App\Models\Artigo;

class DealController extends Controller
{
    public function index()
    {
        return Inertia::render('Deals/Index', [
            'deals' => Deal::with(['entidade', 'person', 'owner'])
                ->latest()
                ->get(),

            'stages' => [
                'lead' => 'Lead',
                'proposta' => 'Proposta',
                'negociacao' => 'Negociação',
                'follow_up' => 'Follow Up',
                'ganho' => 'Ganho',
                'perdido' => 'Perdido',
            ],
        ]);
    }

    public function create()
    {
        return Inertia::render('Deals/Create', [
            'entidades' => Entidade::orderBy('nome')->get(['id', 'nome']),
            'people' => Person::orderBy('name')->get(['id', 'name']),
            'users' => User::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'entidade_id' => 'nullable|exists:entidades,id',
            'person_id' => 'nullable|exists:people,id',
            'owner_id' => 'nullable|exists:users,id',
            'title' => 'required|string|max:255',
            'value' => 'nullable|numeric|min:0',
            'stage' => 'required|string',
            'probability' => 'nullable|integer|min:0|max:100',
            'expected_close_date' => 'nullable|date',
        ]);

        $validated['owner_id'] = $validated['owner_id'] ?? Auth::id();

        Deal::create($validated);

        return redirect()->route('deals.index');
    }

    public function update(Request $request, Deal $deal)
    {
        $validated = $request->validate([
            'stage' => 'required|string',
        ]);

        $oldStage = $deal->stage;

        $deal->update([
            'stage' => $validated['stage'],
        ]);

        if ($oldStage !== 'follow_up' && $validated['stage'] === 'follow_up') {
            $deal->update([
                'follow_up_active' => true,
                'follow_up_next_at' => now()->addDays(2)->setTime(10, 0),
                'follow_up_email_index' => 0,
            ]);

            $deal->activities()->create([
                'user_id' => auth()->id(),
                'type' => 'note',
                'title' => 'Follow Up automático iniciado',
                'description' => 'Foi iniciado o ciclo automático de emails de follow up.',
            ]);
        }

        if ($oldStage === 'follow_up' && $validated['stage'] !== 'follow_up') {
            $deal->update([
                'follow_up_active' => false,
                'follow_up_next_at' => null,
            ]);

            $deal->activities()->create([
                'user_id' => auth()->id(),
                'type' => 'note',
                'title' => 'Follow Up automático parado',
                'description' => 'O ciclo automático foi parado porque o negócio saiu do estado Follow Up.',
            ]);
        }

        return redirect()->back();
    }

    public function show(Deal $deal)
    {
        $deal->load([
            'entidade',
            'person',
            'owner',
            'activities.user',
            'lines.artigo',
        ]);

        return Inertia::render('Deals/Show', [
            'deal' => $deal,
            'artigos' => Artigo::orderBy('nome')->get(['id', 'nome', 'preco']),
        ]);
    }

    public function destroy(Deal $deal)
    {
        $deal->delete();

        return redirect()->route('deals.index');
    }

    public function uploadProposal(Request $request, Deal $deal)
    {
        $validated = $request->validate([
            'proposal_file' => 'required|file|mimes:pdf,doc,docx|max:5120',
        ]);

        $path = $request->file('proposal_file')->store('deals/proposals');

        $deal->update([
            'proposal_file' => $path,
        ]);

        $deal->activities()->create([
            'user_id' => auth()->id(),
            'type' => 'note',
            'title' => 'Proposta carregada',
            'description' => 'Foi carregado um ficheiro de proposta.',
        ]);

        return redirect()->back();
    }

    public function sendProposal(Request $request, Deal $deal)
    {
        $validated = $request->validate([
            'email_body' => 'required|string',
        ]);

        if (! $deal->proposal_file) {
            return back()->withErrors([
                'proposal_file' => 'Este negócio ainda não tem proposta anexada.',
            ]);
        }

        $email = $deal->person?->email
            ?? $deal->entidade?->email;

        if (! $email) {
            return back()->withErrors([
                'email' => 'Não existe email associado ao cliente.',
            ]);
        }

        Mail::to($email)
            ->send(new DealProposalMail($deal, $validated['email_body']));

        $deal->update([
            'proposal_sent_at' => now(),
        ]);

        $deal->activities()->create([
            'user_id' => auth()->id(),
            'type' => 'note',
            'title' => 'Proposta enviada',
            'description' => 'Proposta enviada por email para ' . $email,
        ]);

        return redirect()->back()
            ->with('success', 'Proposta enviada com sucesso.');
    }

    public function cancelFollowUp(Deal $deal)
    {
        $deal->update([
            'follow_up_active' => false,
            'follow_up_next_at' => null,
        ]);

        $deal->activities()->create([
            'user_id' => auth()->id(),
            'type' => 'note',
            'title' => 'Follow Up automático cancelado',
            'description' => 'O ciclo automático foi cancelado manualmente.',
        ]);

        return redirect()->back();
    }
}
