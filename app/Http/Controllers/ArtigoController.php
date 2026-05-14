<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Artigo;
use Inertia\Inertia;

class ArtigoController extends Controller
{
    public function index()
    {
        return Inertia::render('Artigos/Index', [
            'artigos' => Artigo::latest()->get()
        ]);
    }

    public function create()
    {
        return Inertia::render('Artigos/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([

            'referencia' => 'required|string|max:255|unique:artigos,referencia',
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'preco' => 'required|numeric|min:0',
            'iva' => 'required|numeric|min:0',
            'observacoes' => 'nullable|string',
            'ativo' => 'boolean',
        ]);

        Artigo::create($validated);

        registarLog('Artigos', 'Criou o artigo');

        return redirect('/artigos');
    }

    public function edit(Artigo $artigo)
    {
        return Inertia::render('Artigos/Edit', [
            'artigo' => $artigo,
        ]);
    }

    public function update(Request $request, Artigo $artigo)
    {
        $validated = $request->validate([
            'referencia' => 'required|string|max:255|unique:artigos,referencia,' . $artigo->id,
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'preco' => 'required|numeric|min:0',
            'iva' => 'required|numeric|min:0',
            'observacoes' => 'nullable|string',
            'ativo' => 'boolean',
        ]);

        $artigo->update($validated);

        registarLog('Artigos', 'Atualizou o artigo');

        return redirect()->route('artigos.index');
    }

    public function destroy(Artigo $artigo)
    {
        registarLog('Artigos', 'Eliminou o artigo');

        $artigo->delete();

        return redirect()->route('artigos.index');
    }

}
