<?php

namespace App\Http\Controllers;

use App\Models\Entidade;
use App\Models\Person;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PersonController extends Controller
{
    public function index()
    {
        return Inertia::render('People/Index', [
            'people' => Person::with('entidade')
                ->latest()
                ->get(),
        ]);
    }

    public function create()
    {
        return Inertia::render('People/Create', [
            'entidades' => Entidade::orderBy('nome')->get(['id', 'nome']),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'entidade_id' => 'nullable|exists:entidades,id',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'position' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        Person::create($validated);

        return redirect()->route('people.index');
    }

    public function show(Person $person)
    {
        $person->load('entidade', 'deals');

        return Inertia::render('People/Show', [
            'person' => $person,
        ]);
    }

    public function destroy(Person $person)
    {
        $person->delete();

        return redirect()->route('people.index');
    }
}
