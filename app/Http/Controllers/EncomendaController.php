<?php

namespace App\Http\Controllers;

use App\Models\Artigo;
use App\Models\Encomenda;
use App\Models\Entidade;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\EncomendaFornecedor;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\MovimentoContaCorrente;

class EncomendaController extends Controller
{
    public function index()
    {
        return Inertia::render('Encomendas/Index', [
            'encomendas' => Encomenda::with('cliente', 'linhas')
                ->latest()
                ->get()
                ->map(fn ($e) => [
                    'id' => $e->id,
                    'numero' => $e->numero,
                    'data' => $e->data,
                    'cliente' => $e->cliente?->nome,
                    'estado' => $e->estado,
                    'valor_total' => $e->linhas->sum(fn ($linha) => $linha->quantidade * $linha->preco),
                ]),
        ]);
    }

    public function create()
    {
        return Inertia::render('Encomendas/Create', [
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

        $encomenda = Encomenda::create([
            'numero' => (Encomenda::max('numero') ?? 0) + 1,
            'data' => now(),
            'cliente_id' => $validated['cliente_id'],
            'estado' => $validated['estado'],
        ]);

        registarLog('Encomendas', 'Criou a encomenda');

        foreach ($validated['linhas'] as $linha) {
            $encomenda->linhas()->create($linha);
        }

        if ($encomenda->estado === 'fechado') {
            $total = $encomenda->linhas->sum(function ($linha) {
                return $linha->quantidade * $linha->preco;
            });

            MovimentoContaCorrente::create([
                'entidade_id' => $encomenda->cliente_id,
                'data' => now(),
                'descricao' => 'Encomenda nº ' . $encomenda->numero,
                'debito' => $total,
                'credito' => 0,
                'documento_tipo' => Encomenda::class,
                'documento_id' => $encomenda->id,
            ]);
        }

        return redirect()->route('encomendas.index');
    }

    public function destroy(Encomenda $encomenda)
    {
        registarLog('Encomendas', 'Eliminou a encomenda');

        $encomenda->delete();

        return redirect()->route('encomendas.index');
    }

    public function converterFornecedores(Encomenda $encomenda)
    {
        $encomenda->load('linhas');

        if ($encomenda->estado !== 'fechado') {
            return back()->withErrors([
                'estado' => 'A encomenda precisa estar fechada para converter.',
            ]);
        }

        $linhasPorFornecedor = $encomenda->linhas
            ->filter(fn ($linha) => $linha->fornecedor_id)
            ->groupBy('fornecedor_id');

        if ($linhasPorFornecedor->isEmpty()) {
            return back()->withErrors([
                'fornecedor' => 'Nenhuma linha da encomenda tem fornecedor associado.',
            ]);
        }

        foreach ($linhasPorFornecedor as $fornecedorId => $linhas) {
            $encomendaFornecedor = EncomendaFornecedor::create([
                'numero' => (EncomendaFornecedor::max('numero') ?? 0) + 1,
                'data' => now(),
                'fornecedor_id' => $fornecedorId,
                'encomenda_id' => $encomenda->id,
                'estado' => 'fechado',
            ]);

            foreach ($linhas as $linha) {
                $encomendaFornecedor->linhas()->create([
                    'artigo_id' => $linha->artigo_id,
                    'quantidade' => $linha->quantidade,
                    'preco' => $linha->preco,
                ]);
            }
        }

        registarLog('Encomendas', 'Converteu encomenda em encomendas fornecedor');

        return redirect()->route('encomendas-fornecedor.index');
    }

    public function pdf(Encomenda $encomenda)
    {
        $encomenda->load('cliente', 'linhas.artigo');

        $pdf = Pdf::loadView('pdfs.encomenda', [
            'encomenda' => $encomenda,
        ]);

        registarLog('Encomendas', 'Descarregou PDF da encomenda');

        return $pdf->download('encomenda-' . $encomenda->numero . '.pdf');
    }
}
