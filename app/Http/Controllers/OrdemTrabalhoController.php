<?php

namespace App\Http\Controllers;

use App\Models\Entidade;
use App\Models\OrdemTrabalho;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class OrdemTrabalhoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render('OrdensTrabalho/Index', [
            'ordens' => OrdemTrabalho::with(['cliente', 'utilizador'])
                ->latest()
                ->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('OrdensTrabalho/Create', [
            'clientes' => Entidade::where('tipo', 'cliente')
                ->orderBy('nome')
                ->get(),

            'utilizadores' => User::orderBy('name')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'numero' => 'required|string|max:255',
            'data' => 'required|date',
            'cliente_id' => 'required|exists:entidades,id',
            'user_id' => 'nullable|exists:users,id',
            'descricao' => 'nullable|string',
            'estado' => 'required|string',
            'observacoes' => 'nullable|string',
        ]);

        OrdemTrabalho::create($validated);

        registarLog('Ordens Trabalho', 'Criou ordem de trabalho');

        return redirect()->route('ordens-trabalho.index');
    }


    public function destroy(OrdemTrabalho $ordens_trabalho)
    {
        $ordens_trabalho->delete();

        registarLog('Ordens Trabalho', 'Apagou ordem de trabalho');

        return redirect()->route('ordens-trabalho.index');
    }
}
