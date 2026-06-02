<?php

namespace App\Http\Controllers;

use App\Models\CrmChatConversation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use App\Models\Deal;
use App\Models\Person;
use App\Models\Entidade;
use App\Services\CrmAiQueryService;

class CrmChatController extends Controller
{
    public function index()
    {
        $conversation = CrmChatConversation::with('messages')
            ->where('user_id', Auth::id())
            ->latest()
            ->first();

        return Inertia::render('CrmChat/Index', [
            'conversation' => $conversation,
        ]);
    }

    public function ask(Request $request, CrmAiQueryService $ai)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        $conversation = CrmChatConversation::firstOrCreate([
            'user_id' => Auth::id(),
            'title' => 'Chat CRM',
        ]);

        $conversation->messages()->create([
            'role' => 'user',
            'content' => $validated['message'],
        ]);

        $result = $ai->answer($validated['message']);

        $answer = $result['answer'];
        $actions = $result['actions'] ?? [];

        $conversation->messages()->create([
            'role' => 'assistant',
            'content' => $answer,
            'metadata' => [
                'actions' => $actions,
            ],
        ]);

        return redirect()->back();
    }

    private function gerarResposta(string $message): string
    {
        $msg = mb_strtolower($message);

        if (str_contains($msg, 'volume') || str_contains($msg, 'valor')) {
            if (str_contains($msg, 'negociação') || str_contains($msg, 'negociacao')) {
                $total = Deal::where('stage', 'negociacao')->sum('value');

                return 'O volume total de negócios em negociação é €' . number_format($total, 2, ',', '.');
            }

            $total = Deal::sum('value');

            return 'O volume total do pipeline é €' . number_format($total, 2, ',', '.');
        }

        if (str_contains($msg, 'quantos negócios') || str_contains($msg, 'quantos negocios')) {
            $count = Deal::count();

            return 'Existem ' . $count . ' negócios no pipeline.';
        }

        if (str_contains($msg, 'contacto') || str_contains($msg, 'telemóvel') || str_contains($msg, 'telefone')) {
            $people = Person::limit(5)->get();

            if ($people->isEmpty()) {
                return 'Não encontrei contactos registados.';
            }

            return $people->map(function ($person) {
                return $person->name
                    . ' — ' . ($person->phone ?? 'sem telefone')
                    . ' — ' . ($person->email ?? 'sem email')
                    . "\nAbrir: /people/" . $person->id;
            })->implode("\n\n");
        }

        if (str_contains($msg, 'clientes') || str_contains($msg, 'entidades')) {
            $count = Entidade::count();

            return 'Existem ' . $count . ' entidades registadas neste tenant.';
        }

        return 'Ainda não sei responder a essa pergunta, mas já consigo consultar volume do pipeline, negócios, contactos e entidades.';
    }
}
