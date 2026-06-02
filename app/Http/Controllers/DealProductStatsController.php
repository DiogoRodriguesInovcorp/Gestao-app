<?php

namespace App\Http\Controllers;

use App\Models\DealLine;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Artigo;

class DealProductStatsController extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render('Deals/ProductStats', [
            'stats' => $this->queryStats($request)->get(),
            'filters' => $request->only(['date_from', 'date_to', 'stage', 'owner_id']),
            'users' => User::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function export(Request $request)
    {
        $stats = $this->queryStats($request)->get();

        $filename = 'estatisticas-produtos.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($stats) {
            $file = fopen('php://output', 'w');

            fputcsv($file, [
                'Produto',
                'Quantidade',
                'Valor Total',
                'Nº Negócios',
            ]);

            foreach ($stats as $item) {
                fputcsv($file, [
                    $item->artigo?->nome ?? $item->description ?? 'Produto manual',
                    $item->total_quantity,
                    $item->total_value,
                    $item->deals_count,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function queryStats(Request $request)
    {
        return DealLine::query()
            ->with('artigo')
            ->join('deals', 'deal_lines.deal_id', '=', 'deals.id')
            ->when($request->date_from, function ($query, $date) {
                $query->whereDate('deals.created_at', '>=', $date);
            })
            ->when($request->date_to, function ($query, $date) {
                $query->whereDate('deals.created_at', '<=', $date);
            })
            ->when($request->stage, function ($query, $stage) {
                $query->where('deals.stage', $stage);
            })
            ->when($request->owner_id, function ($query, $ownerId) {
                $query->where('deals.owner_id', $ownerId);
            })
            ->selectRaw('
                deal_lines.artigo_id,
                deal_lines.description,
                SUM(deal_lines.quantity) as total_quantity,
                SUM(deal_lines.quantity * deal_lines.unit_price) as total_value,
                COUNT(DISTINCT deal_lines.deal_id) as deals_count
            ')
            ->groupBy('deal_lines.artigo_id', 'deal_lines.description')
            ->orderByDesc('total_value');
    }
    
    public function show(Artigo $artigo)
    {
        $lines = DealLine::with(['deal.entidade', 'deal.person', 'deal.owner'])
            ->where('artigo_id', $artigo->id)
            ->latest()
            ->get();

        return Inertia::render('Deals/ProductDetail', [
            'artigo' => $artigo,
            'lines' => $lines,
        ]);
    }
}
