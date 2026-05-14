<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArquivoDocumento extends Model
{
    protected $fillable = [
        'nome',
        'entidade_id',
        'ficheiro',
        'nome_original',
        'mime',
        'tamanho',
        'observacoes',
    ];

    public function entidade()
    {
        return $this->belongsTo(Entidade::class);
    }
}
