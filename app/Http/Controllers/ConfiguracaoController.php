<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use App\Models\Pais;
use App\Models\Iva;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ConfiguracaoController extends Controller
{
    public function index()
    {
        return Inertia::render('Configuracoes/Index');
    }

    public function empresa()
    {
        return Inertia::render('Configuracoes/Empresa', [
            'empresa' => Empresa::first()
        ]);
    }

    public function guardarEmpresa(Request $request)
    {
        $data = $request->validate([
            'nome' => 'required',
            'nif' => 'nullable',
            'morada' => 'nullable',
            'codigo_postal' => 'nullable',
            'localidade' => 'nullable',
        ]);

        Empresa::updateOrCreate(['id' => 1], $data);

        registarLog('Empresa', 'Atualizou a empresa');

        return back();
    }

    public function paises()
    {
        return Inertia::render('Configuracoes/Paises', [
            'paises' => Pais::all()
        ]);
    }

    public function storePais(Request $request)
    {
        $pais = Pais::create($request->validate([
            'nome' => 'required'
        ]));

        registarLog('Paises', 'Criou o país');

        return back();
    }

    public function iva()
    {
        return Inertia::render('Configuracoes/Iva', [
            'ivas' => Iva::all()
        ]);
    }

    public function storeIva(Request $request)
    {
        $iva = Iva::create($request->validate([
            'nome' => 'required',
            'percentagem' => 'required|numeric'
        ]));

        registarLog('Iva', 'Criou o iva');

        return back();
    }
}
