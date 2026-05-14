<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use Illuminate\Http\Request;
use Inertia\Inertia;

class EmpresaController extends Controller
{
    public function edit()
    {
        $empresa = Empresa::first();

        return Inertia::render('Configuracoes/Empresa', [
            'empresa' => $empresa,
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'morada' => 'nullable|string|max:255',
            'codigo_postal' => 'nullable|string|max:20',
            'localidade' => 'nullable|string|max:255',
            'nif' => 'nullable|string|max:50',
            'logo' => 'nullable|image|max:2048',
        ]);

        $empresa = Empresa::first();

        if (! $empresa) {
            $empresa = new Empresa();
        }

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request
                ->file('logo')
                ->store('empresa', 'public');
        }

        $empresa->fill($validated);
        $empresa->save();

        return redirect()
            ->back()
            ->with('success', 'Dados da empresa guardados.');
    }
}
