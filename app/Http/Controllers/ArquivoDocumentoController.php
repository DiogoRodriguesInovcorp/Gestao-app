<?php

namespace App\Http\Controllers;

use App\Models\ArquivoDocumento;
use App\Models\Entidade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class ArquivoDocumentoController extends Controller
{
    public function index()
    {
        return Inertia::render('Arquivo/Index', [
            'documentos' => ArquivoDocumento::with('entidade')->latest()->get(),
            'entidades' => Entidade::orderBy('nome')->get(['id', 'nome', 'tipo']),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'entidade_id' => 'nullable|exists:entidades,id',
            'observacoes' => 'nullable|string',
            'ficheiro' => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx|max:10240',
        ]);

        $file = $request->file('ficheiro');

        $path = $file->store('arquivo-digital', 'local');

        ArquivoDocumento::create([
            'nome' => $validated['nome'],
            'entidade_id' => $validated['entidade_id'] ?? null,
            'observacoes' => $validated['observacoes'] ?? null,
            'ficheiro' => $path,
            'nome_original' => $file->getClientOriginalName(),
            'mime' => $file->getMimeType(),
            'tamanho' => $file->getSize(),
        ]);

        registarLog('Arquivo Documentos', 'Criou o documento');

        return redirect()->route('arquivo.index');
    }

    public function download(ArquivoDocumento $documento)
    {
        return Storage::download (
            $documento->ficheiro,
            $documento->nome_original
        );
    }

    public function destroy(ArquivoDocumento $documento)
    {
        registarLog('Arquivo Documentos', 'Eliminou o documento');

        Storage::disk('local')->delete($documento->ficheiro);

        $documento->delete();

        return redirect()->route('arquivo.index');
    }
}
