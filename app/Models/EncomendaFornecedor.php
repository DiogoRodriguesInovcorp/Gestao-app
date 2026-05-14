<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EncomendaFornecedor extends Model
{
    protected $fillable = [
        'numero',
        'data',
        'fornecedor_id',
        'encomenda_id',
        'estado',
    ];

    public function fornecedor()
    {
        return $this->belongsTo(Entidade::class, 'fornecedor_id');
    }

    public function encomenda()
    {
        return $this->belongsTo(Encomenda::class);
    }

    public function linhas()
    {
        return $this->hasMany(EncomendaFornecedorLinha::class);
    }
}
