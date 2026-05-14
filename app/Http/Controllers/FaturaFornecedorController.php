<?php

namespace App\Http\Controllers;

use App\Models\Entidade;
use App\Models\FaturaFornecedor;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Mail\ComprovativoPagamentoMail;
use Illuminate\Support\Facades\Mail;

class FaturaFornecedorController extends Controller
{
    public function index()
    {
        return Inertia::render('FaturasFornecedor/Index', [
            'faturas' => FaturaFornecedor::with('fornecedor')->latest()->get(),
        ]);
    }

    public function create()
    {
        return Inertia::render('FaturasFornecedor/Create', [
            'fornecedores' => Entidade::where('tipo', 'fornecedor')
                ->orderBy('nome')
                ->get(['id', 'nome']),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'numero' => 'required|string|max:255',
            'data_fatura' => 'required|date',
            'data_vencimento' => 'required|date',
            'fornecedor_id' => 'required|exists:entidades,id',
            'valor_total' => 'required|numeric|min:0',
            'estado' => 'required|in:pendente,paga',
            'documento' => 'nullable|file|mimes:pdf,jpg,jpeg,png',
            'comprovativo' => 'nullable|file|mimes:pdf,jpg,jpeg,png',
        ]);

        if ($request->hasFile('documento')) {
            $validated['documento'] = $request->file('documento')->store('faturas/documentos');
        }

        if ($request->hasFile('comprovativo')) {
            $validated['comprovativo'] = $request->file('comprovativo')->store('faturas/comprovativos');
        }

        $fatura = FaturaFornecedor::create($validated);

        registarLog('Faturas Fornecedor', 'Criou a fatura fornecedor');

        return redirect()->route('faturas-fornecedor.index');
    }

    public function destroy(FaturaFornecedor $faturas_fornecedor)
    {
        registarLog('Faturas Fornecedor', 'Eliminou a fatura fornecedor');
        $faturas_fornecedor->delete();

        return redirect()->route('faturas-fornecedor.index');
    }

    public function edit(FaturaFornecedor $faturas_fornecedor)
    {
        return Inertia::render('FaturasFornecedor/Edit', [
            'fatura' => $faturas_fornecedor->load('fornecedor'),
            'fornecedores' => Entidade::where('tipo', 'fornecedor')
                ->orderBy('nome')
                ->get(['id', 'nome']),
        ]);
    }

    public function update(Request $request, FaturaFornecedor $faturas_fornecedor)
    {
        $validated = $request->validate([
            'numero' => 'required|string|max:255',
            'data_fatura' => 'required|date',
            'data_vencimento' => 'required|date',
            'fornecedor_id' => 'required|exists:entidades,id',
            'valor_total' => 'required|numeric|min:0',
            'estado' => 'required|in:pendente,paga',
            'documento' => 'nullable|file|mimes:pdf,jpg,jpeg,png',
            'comprovativo' => 'nullable|file|mimes:pdf,jpg,jpeg,png',
            'enviar_email' => 'nullable|boolean',
        ]);

        if ($request->hasFile('documento')) {
            $validated['documento'] = $request->file('documento')->store('faturas/documentos');
        }

        if ($request->hasFile('comprovativo')) {
            $validated['comprovativo'] = $request->file('comprovativo')->store('faturas/comprovativos');
        }

        $enviarEmail = $request->boolean('enviar_email');

        unset($validated['enviar_email']);

        $estadoAnterior = $faturas_fornecedor->estado;

        $faturas_fornecedor->update($validated);
        $faturas_fornecedor->refresh();

        if (
            $estadoAnterior !== 'paga'
            && $faturas_fornecedor->estado === 'paga'
            && $enviarEmail
            && $faturas_fornecedor->comprovativo
            && $faturas_fornecedor->fornecedor?->email
        ) {
            Mail::to($faturas_fornecedor->fornecedor->email)
                ->send(new ComprovativoPagamentoMail($faturas_fornecedor));
        }

        registarLog('Faturas Fornecedor', 'Atualizou a fatura fornecedor');

        return redirect()->route('faturas-fornecedor.index');
    }
}
