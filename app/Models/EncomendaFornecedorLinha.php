<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EncomendaFornecedorLinha extends Model
{
    protected $fillable = [
        'encomenda_fornecedor_id',
        'artigo_id',
        'quantidade',
        'preco',
    ];

    public function encomendaFornecedor()
    {
        return $this->belongsTo(EncomendaFornecedor::class);
    }

    public function artigo()
    {
        return $this->belongsTo(Artigo::class);
    }
}
