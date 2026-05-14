<?php

namespace App\Http\Controllers;

use App\Models\Entidade;
use Inertia\Inertia;

class ContaCorrenteClienteController extends Controller
{
    public function index()
    {
        $clientes = Entidade::where('tipo', 'cliente')
            ->with('movimentosContaCorrente')
            ->get()
            ->map(function ($cliente) {
                $totalDebito = $cliente->movimentosContaCorrente->sum('debito');
                $totalCredito = $cliente->movimentosContaCorrente->sum('credito');

                return [
                    'id' => $cliente->id,
                    'nome' => $cliente->nome,
                    'nif' => $cliente->nif,
                    'email' => $cliente->email,
                    'total_debito' => $totalDebito,
                    'total_credito' => $totalCredito,
                    'saldo' => $totalDebito - $totalCredito,
                ];
            });

        return Inertia::render('ContaCorrenteClientes/Index', [
            'clientes' => $clientes,
        ]);
    }
}
