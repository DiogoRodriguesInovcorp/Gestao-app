<?php

namespace App\Http\Controllers;

use App\Models\Evento;
use App\Models\Entidade;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class EventoController extends Controller
{
    public function index(Request $request)
    {
        $eventos = Evento::with(['entidade', 'user'])
            ->when($request->entidade_id, function ($query) use ($request) {
                $query->where('entidade_id', $request->entidade_id);
            })
            ->when($request->user_id, function ($query) use ($request) {
                $query->where('user_id', $request->user_id);
            })
            ->get();

        return Inertia::render('Calendario/Index', [
            'eventos' => $eventos,
            'entidades' => Entidade::orderBy('nome')->get(['id', 'nome', 'tipo']),
            'utilizadores' => User::orderBy('name')->get(['id', 'name']),
            'filtros' => [
                'entidade_id' => $request->entidade_id,
                'user_id' => $request->user_id,
            ],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'data' => 'required|date',
            'hora' => 'nullable',
            'duracao' => 'nullable|integer|min:1',
            'partilha' => 'nullable|string',
            'conhecimento' => 'nullable|string',
            'entidade_id' => 'nullable|exists:entidades,id',
            'tipo' => 'nullable|string',
            'acao' => 'nullable|string',
            'descricao' => 'nullable|string',
            'estado' => 'boolean',
        ]);

        $validated['user_id'] = Auth::id();

        Evento::create($validated);

        return redirect()->route('calendario.index');
    }
}
