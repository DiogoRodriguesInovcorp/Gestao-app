<?php

namespace App\Http\Controllers;

use App\Models\Entidade;
use Inertia\Inertia;
use App\Models\FaturaFornecedor;

class ContaCorrenteFornecedorController extends Controller
{
    public function index()
    {
        $fornecedores = Entidade::where('tipo', 'fornecedor')
            ->with('faturasFornecedor')
            ->get()
            ->map(function ($fornecedor) {
                $totalFaturado = $fornecedor->faturasFornecedor->sum('valor_total');

                $totalPago = $fornecedor->faturasFornecedor
                    ->where('estado', 'paga')
                    ->sum('valor_total');

                $totalPendente = $fornecedor->faturasFornecedor
                    ->where('estado', 'pendente')
                    ->sum('valor_total');

                return [
                    'id' => $fornecedor->id,
                    'nome' => $fornecedor->nome,
                    'nif' => $fornecedor->nif,
                    'email' => $fornecedor->email,
                    'total_faturado' => $totalFaturado,
                    'total_pago' => $totalPago,
                    'total_pendente' => $totalPendente,
                    'saldo' => $totalPendente,
                ];
            });

        return Inertia::render('ContaCorrenteFornecedores/Index', [
            'fornecedores' => $fornecedores,
        ]);
    }

    public function faturasFornecedor()
    {
        return $this->hasMany(FaturaFornecedor::class, 'fornecedor_id');
    }
}
