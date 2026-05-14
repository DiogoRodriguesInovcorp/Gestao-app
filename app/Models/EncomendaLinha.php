<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EncomendaLinha extends Model
{
    protected $table = 'encomenda_linhas';

    protected $fillable = [
        'encomenda_id',
        'artigo_id',
        'fornecedor_id',
        'quantidade',
        'preco',
    ];

    public function encomenda()
    {
        return $this->belongsTo(Encomenda::class);
    }

    public function artigo()
    {
        return $this->belongsTo(Artigo::class);
    }

    public function fornecedor()
    {
        return $this->belongsTo(Entidade::class, 'fornecedor_id');
    }
}