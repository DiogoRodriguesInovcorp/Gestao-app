<?php

namespace App\Http\Controllers;

use App\Models\Deal;
use Illuminate\Http\Request;

class DealLineController extends Controller
{
    public function store(Request $request, Deal $deal)
    {
        $validated = $request->validate([
            'artigo_id' => 'nullable|exists:artigos,id',
            'description' => 'nullable|string|max:255',
            'quantity' => 'required|integer|min:1',
            'unit_price' => 'required|numeric|min:0',
        ]);

        $deal->lines()->create($validated);

        return redirect()->back();
    }

    public function destroy(Deal $deal, $line)
    {
        $deal->lines()->where('id', $line)->delete();

        return redirect()->back();
    }
}
