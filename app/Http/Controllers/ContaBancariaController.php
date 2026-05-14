<?php

namespace App\Http\Controllers;

use App\Models\ContaBancaria;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ContaBancariaController extends Controller
{
    public function index()
    {
        return Inertia::render('ContasBancarias/Index', [
            'contas' => ContaBancaria::latest()->get(),
        ]);
    }

    public function create()
    {
        return Inertia::render('ContasBancarias/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'banco' => 'required|string|max:255',
            'iban' => 'required|string|max:255',
            'bic' => 'nullable|string|max:255',
            'saldo_inicial' => 'required|numeric|min:0',
            'ativo' => 'boolean',
        ]);

        ContaBancaria::create($validated);

        registarLog('Contas Bancárias', 'Criou a conta bancária');

        return redirect()->route('contas-bancarias.index');
    }

    public function edit(ContaBancaria $contas_bancaria)
    {
        return Inertia::render('ContasBancarias/Edit', [
            'conta' => $contas_bancaria,
        ]);
    }

    public function update(Request $request, ContaBancaria $contas_bancaria)
    {
        $validated = $request->validate([
            'banco' => 'required|string|max:255',
            'iban' => 'required|string|max:255',
            'bic' => 'nullable|string|max:255',
            'saldo_inicial' => 'required|numeric|min:0',
            'ativo' => 'boolean',
        ]);

        $contas_bancaria->update($validated);

        registarLog('Contas Bancárias', 'Atualizou a conta bancária');

        return redirect()->route('contas-bancarias.index');
    }

    public function destroy(ContaBancaria $contas_bancaria)
    {
        registarLog('Contas Bancárias', 'Apagou a conta bancária');

        $contas_bancaria->delete();

        return redirect()->route('contas-bancarias.index');
    }
}
