<?php

namespace App\Http\Controllers;

use App\Models\EncomendaFornecedor;
use Inertia\Inertia;

class EncomendaFornecedorController extends Controller
{
    public function index()
    {
        return Inertia::render('EncomendasFornecedor/Index', [
            'encomendas' => EncomendaFornecedor::with('fornecedor', 'encomenda', 'linhas')
                ->latest()
                ->get()
                ->map(fn ($e) => [
                    'id' => $e->id,
                    'numero' => $e->numero,
                    'data' => $e->data,
                    'fornecedor' => $e->fornecedor?->nome,
                    'encomenda_cliente' => $e->encomenda?->numero,
                    'estado' => $e->estado,
                    'valor_total' => $e->linhas->sum(fn ($linha) => $linha->quantidade * $linha->preco),
                ]),
        ]);
    }

    public function destroy(EncomendaFornecedor $encomendaFornecedor)
    {
        registarLog('Encomendas Fornecedor', 'Apagou encomenda fornecedor');

        $encomendaFornecedor->delete();

        return redirect()->route('encomendas-fornecedor.index');
    }
}
