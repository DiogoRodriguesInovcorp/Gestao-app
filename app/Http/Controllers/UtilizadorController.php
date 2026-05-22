<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Spatie\Permission\Models\Role;
use App\Support\TenantFeatures;

class UtilizadorController extends Controller
{
    public function index()
    {
        return Inertia::render('Utilizadores/Index', [
            'utilizadores' => User::with('roles')->latest()->get(),
        ]);
    }

    public function create()
    {
        return Inertia::render('Utilizadores/Create', [
            'roles' => Role::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'telemovel' => 'nullable|string|max:255',
            'password' => 'required|min:8',
            'ativo' => 'boolean',
            'role' => 'required|exists:roles,name',
        ]);

        $role = $validated['role'];
        unset($validated['role']);

        $validated['password'] = Hash::make($validated['password']);

        if (! TenantFeatures::canAddUsers()) {
            return back()->withErrors([
                'plan' => 'O limite de utilizadores do plano foi atingido.',
            ]);
        }
        
        $user = User::create($validated);
        $user->assignRole($role);
        registarLog('Utilizadores', 'Criou o utilizador');
        return redirect()->route('utilizadores.index');
    }

    public function edit(User $utilizadore)
    {
        return Inertia::render('Utilizadores/Edit', [
            'utilizador' => $utilizadore->load('roles'),
            'roles' => Role::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, User $utilizadore)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $utilizadore->id,
            'telemovel' => 'nullable|string|max:255',
            'ativo' => 'boolean',
            'password' => 'nullable|min:8',
            'role' => 'required|exists:roles,name',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $role = $validated['role'];
        unset($validated['role']);

        $utilizadore->update($validated);

        $utilizadore->syncRoles($role);

        registarLog('Utilizadores', 'Atualizou o utilizador');

        return redirect()->route('utilizadores.index');
    }

    public function destroy(User $utilizadore)
    {
        registarLog('Utilizadores', 'Eliminou o utilizador');
        $utilizadore->delete();

        return redirect()->route('utilizadores.index');
    }
}
