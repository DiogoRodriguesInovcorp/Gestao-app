<?php

namespace App\Http\Controllers;

use App\Models\Entidade;
use App\Models\Contacto;
use App\Models\Proposta;
use App\Models\Encomenda;
use App\Models\FaturaFornecedor;
use App\Models\ArquivoDocumento;
use App\Models\Evento;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        return Inertia::render('Dashboard', [
            'stats' => [
                'clientes' => Entidade::where('tipo', 'cliente')->count(),
                'fornecedores' => Entidade::where('tipo', 'fornecedor')->count(),
                'contactos' => Contacto::count(),
                'propostas' => Proposta::count(),
                'encomendas' => Encomenda::count(),
                'faturas_pendentes' => FaturaFornecedor::where('estado', 'pendente')->count(),
                'documentos' => ArquivoDocumento::count(),
                'eventos' => Evento::count(),
            ],

            'ultimas_propostas' => Proposta::with('cliente')
                ->latest()
                ->limit(5)
                ->get(),

            'ultimas_encomendas' => Encomenda::with('cliente')
                ->latest()
                ->limit(5)
                ->get(),

            'proximos_eventos' => Evento::with('entidade')
                ->whereDate('data', '>=', now())
                ->orderBy('data')
                ->limit(5)
                ->get(),
        ]);
    }
}
