<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class PermissaoController extends Controller
{
    public function index()
    {
        return Inertia::render('Permissoes/Index', [
            'roles' => Role::with('permissions')->get(),
            'permissions' => Permission::all(),
        ]);
    }

    public function create()
    {
        return Inertia::render('Permissoes/Create', [
            'permissions' => Permission::all(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:roles,name',
            'permissions' => 'array',
        ]);

        $role = Role::create([
            'name' => $validated['name'],
            'guard_name' => 'web',
        ]);

        $role->syncPermissions($validated['permissions'] ?? []);

        return redirect()->route('permissoes.index');
    }

    public function edit(Role $permissao)
    {
        return Inertia::render('Permissoes/Edit', [
            'role' => $permissao->load('permissions'),
            'permissions' => Permission::all(),
        ]);
    }

    public function update(Request $request, Role $permissao)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:roles,name,' . $permissao->id,
            'permissions' => 'array',
        ]);

        $permissao->update([
            'name' => $validated['name'],
        ]);

        $permissao->syncPermissions($validated['permissions'] ?? []);

        return redirect()->route('permissoes.index');
    }

    public function destroy(Role $permissao)
    {
        if ($permissao->name === 'admin') {
            return back();
        }

        $permissao->delete();

        return redirect()->route('permissoes.index');
    }
}
