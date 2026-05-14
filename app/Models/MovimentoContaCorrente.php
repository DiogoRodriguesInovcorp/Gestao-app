<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MovimentoContaCorrente extends Model
{
    protected $fillable = [
        'entidade_id',
        'data',
        'descricao',
        'debito',
        'credito',
        'documento_tipo',
        'documento_id',
    ];

    public function entidade()
    {
        return $this->belongsTo(Entidade::class);
    }


}
