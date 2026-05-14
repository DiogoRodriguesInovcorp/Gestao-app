<?php

namespace App\Http\Controllers;

use App\Models\Entidade;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Rules\NifPortugues;

class ClienteController extends Controller
{
    public function index()
    {
        return Inertia::render('Clientes/Index', [
            'clientes' => Entidade::where('tipo', 'cliente')
                ->latest()
                ->get()
        ]);
    }

    public function create()
    {
        return Inertia::render('Clientes/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nif' => ['required', 'string', 'max:20', 'unique:entidades,nif', new NifPortugues],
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

        $validated['tipo'] = 'cliente';
        $validated['numero'] = (Entidade::max('numero') ?? 0) + 1;

        Entidade::create($validated);

        registarLog('Clientes', 'Criou o cliente');

        return redirect()->route('clientes.index');
    }

    public function edit(Entidade $cliente)
    {
        return Inertia::render('Clientes/Edit', [
            'cliente' => $cliente
        ]);
    }

    public function update(Request $request, Entidade $cliente)
    {
        $validated = $request->validate([
            'nif' => ['required', 'string', 'max:20', 'unique:entidades,nif,' . $cliente->id, new NifPortugues],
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

        $cliente->update($validated);

        registarLog('Clientes', 'Atualizou o cliente');

        return redirect()->route('clientes.index');
    }

    public function destroy(Entidade $cliente)
    {
        registarLog('Clientes', 'Eliminou o cliente');

        $cliente->delete();

        return redirect()->route('clientes.index');
    }
}
