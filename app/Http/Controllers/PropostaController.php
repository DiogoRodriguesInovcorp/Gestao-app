<?php

namespace App\Http\Controllers;

use App\Models\Artigo;
use App\Models\Entidade;
use App\Models\Proposta;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Encomenda;
use Illuminate\Support\Facades\Mail;
use App\Mail\PropostaCriadaMail;

class PropostaController extends Controller
{
    public function index()
    {
        return Inertia::render('Propostas/Index', [
            'propostas' => Proposta::with('cliente', 'linhas')
                ->latest()
                ->get()
                ->map(function ($proposta) {
                    return [
                        'id' => $proposta->id,
                        'numero' => $proposta->numero,
                        'data_proposta' => $proposta->data_proposta,
                        'validade' => $proposta->validade,
                        'cliente' => $proposta->cliente?->nome,
                        'estado' => $proposta->estado,
                        'valor_total' => $proposta->linhas->sum(fn ($linha) => $linha->quantidade * $linha->preco),
                    ];
                }),
        ]);
    }

    public function create()
    {
        return Inertia::render('Propostas/Create', [
            'clientes' => Entidade::where('tipo', 'cliente')->orderBy('nome')->get(['id', 'nome']),
            'fornecedores' => Entidade::where('tipo', 'fornecedor')->orderBy('nome')->get(['id', 'nome']),
            'artigos' => Artigo::where('ativo', true)->orderBy('nome')->get(['id', 'referencia', 'nome', 'preco']),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'cliente_id' => 'required|exists:entidades,id',
            'estado' => 'required|in:rascunho,fechado',
            'linhas' => 'required|array|min:1',
            'linhas.*.artigo_id' => 'required|exists:artigos,id',
            'linhas.*.fornecedor_id' => 'nullable|exists:entidades,id',
            'linhas.*.quantidade' => 'required|integer|min:1',
            'linhas.*.preco' => 'required|numeric|min:0',
        ]);

        $data = now();

        $proposta = Proposta::create([
            'numero' => (Proposta::max('numero') ?? 0) + 1,
            'data_proposta' => $data,
            'cliente_id' => $validated['cliente_id'],
            'validade' => $data->copy()->addDays(30),
            'estado' => $validated['estado'],
        ]);

        Mail::to('rodriguesdidi25@gmail.com')->send(new PropostaCriadaMail($proposta));

        registarLog('Propostas', 'Criou a proposta');

        foreach ($validated['linhas'] as $linha) {
            $proposta->linhas()->create($linha);
        }

        return redirect()->route('propostas.index');
    }

    public function destroy(Proposta $proposta)
    {
        registarLog('Propostas', 'Eliminou a proposta');

        $proposta->delete();

        return redirect()->route('propostas.index');
    }

    public function pdf(Proposta $proposta)
    {
        $proposta->load('cliente', 'linhas');

        $pdf = Pdf::loadView('pdfs.proposta', [
            'proposta' => $proposta
        ]);

        return $pdf->download('proposta-'.$proposta->numero.'.pdf');
    }

    public function converter(Proposta $proposta)
    {
        $proposta->load('linhas');

        $encomenda = Encomenda::create([
            'numero' => (Encomenda::max('numero') ?? 0) + 1,
            'data' => now(),
            'cliente_id' => $proposta->cliente_id,
            'estado' => 'fechado',
        ]);

        foreach ($proposta->linhas as $linha) {
            $encomenda->linhas()->create([
                'artigo_id' => $linha->artigo_id,
                'fornecedor_id' => $linha->fornecedor_id,
                'quantidade' => $linha->quantidade,
                'preco' => $linha->preco,
            ]);
        }

        registarLog('Propostas', 'Converteu a proposta em encomenda');

        return redirect()->route('encomendas.index');
    }

}
