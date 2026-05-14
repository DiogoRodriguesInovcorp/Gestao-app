<?php

namespace App\Http\Controllers;

use App\Models\Contacto;
use App\Models\Entidade;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ContactoController extends Controller
{
    public function index()
    {
        return Inertia::render('Contactos/Index', [
            'contactos' => Contacto::with('entidade')->latest()->get(),
        ]);
    }

    public function create()
    {
        return Inertia::render('Contactos/Create', [
            'entidades' => Entidade::orderBy('nome')->get(['id', 'nome', 'tipo']),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'entidade_id' => 'required|exists:entidades,id',
            'nome' => 'required|string|max:255',
            'apelido' => 'nullable|string|max:255',
            'funcao' => 'nullable|string|max:255',
            'telefone' => 'nullable|string|max:255',
            'telemovel' => 'nullable|string|max:255',
            'email' => 'nullable|email',
            'rgpd' => 'boolean',
            'observacoes' => 'nullable|string',
            'ativo' => 'boolean',
        ]);

        $validated['numero'] = (Contacto::max('numero') ?? 0) + 1;

        Contacto::create($validated);

        registarLog('Contactos', 'Criou o contacto');

        return redirect()->route('contactos.index');
    }

    public function edit(Contacto $contacto)
    {
        return Inertia::render('Contactos/Edit', [
            'contacto' => $contacto,
            'entidades' => Entidade::orderBy('nome')->get(['id', 'nome', 'tipo']),
        ]);
    }

    public function update(Request $request, Contacto $contacto)
    {
        $validated = $request->validate([
            'entidade_id' => 'required|exists:entidades,id',
            'nome' => 'required|string|max:255',
            'apelido' => 'nullable|string|max:255',
            'funcao' => 'nullable|string|max:255',
            'telefone' => 'nullable|string|max:255',
            'telemovel' => 'nullable|string|max:255',
            'email' => 'nullable|email',
            'rgpd' => 'boolean',
            'observacoes' => 'nullable|string',
            'ativo' => 'boolean',
        ]);

        $contacto->update($validated);

        registarLog('Contactos', 'Atualizou o contacto');

        return redirect()->route('contactos.index');
    }

    public function destroy(Contacto $contacto)
    {

        registarLog('Contactos', 'Eliminou o contacto');

        $contacto->delete();

        return redirect()->route('contactos.index');
    }
}
