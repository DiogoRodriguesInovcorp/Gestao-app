<?php

namespace App\Http\Controllers;

use App\Models\Entidade;
use Illuminate\Http\Request;
use Inertia\Inertia;

class FornecedorController extends Controller
{
    public function index()
    {
        return Inertia::render('Fornecedores/Index', [
            'fornecedores' => Entidade::where('tipo', 'fornecedor')->latest()->get()
        ]);
    }

    public function create()
    {
        return Inertia::render('Fornecedores/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nif' => 'required|string|max:20|unique:entidades,nif',
            'nome' => 'required|string|max:255',
            'morada' => 'nullable|string',
            'codigo_postal' => ['nullable', 'regex:/^\d{4}-\d{3}$/'],
            'localidade' => 'nullable|string',
            'pais' => 'nullable|string',
            'telefone' => 'nullable|string',
            'telemovel' => 'nullable|string',
            'website' => 'nullable|string',
            'email' => 'nullable|email',
            'rgpd' => 'boolean',
            'observacoes' => 'nullable|string',
            'ativo' => 'boolean',
        ]);

        $validated['tipo'] = 'fornecedor';
        $validated['numero'] = (Entidade::max('numero') ?? 0) + 1;

        $fornecedor = Entidade::create($validated);

        registarLog('Fornecedores', 'Criou o fornecedor');

        return redirect()->route('fornecedores.index');
    }

    public function edit(Entidade $fornecedore)
    {
        return Inertia::render('Fornecedores/Edit', [
            'fornecedor' => $fornecedore
        ]);
    }

    public function update(Request $request, Entidade $fornecedore)
    {
        $validated = $request->validate([
            'nif' => 'required|string|max:20|unique:entidades,nif,' . $fornecedore->id,
            'nome' => 'required|string|max:255',
            'morada' => 'nullable|string',
            'codigo_postal' => ['nullable', 'regex:/^\d{4}-\d{3}$/'],
            'localidade' => 'nullable|string',
            'pais' => 'nullable|string',
            'telefone' => 'nullable|string',
            'telemovel' => 'nullable|string',
            'website' => 'nullable|string',
            'email' => 'nullable|email',
            'rgpd' => 'boolean',
            'observacoes' => 'nullable|string',
            'ativo' => 'boolean',
        ]);

        $fornecedore->update($validated);

        registarLog('Fornecedores', 'Atualizou o fornecedor');

        return redirect()->route('fornecedores.index');
    }

    public function destroy(Entidade $fornecedore)
    {
        registarLog('Fornecedores', 'Eliminou o fornecedor');

        $fornecedore->delete();

        return redirect()->route('fornecedores.index');
    }
}
