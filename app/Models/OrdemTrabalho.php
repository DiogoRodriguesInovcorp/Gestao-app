<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrdemTrabalho extends Model
{
    protected $fillable = [
        'numero',
        'data',
        'cliente_id',
        'user_id',
        'descricao',
        'estado',
        'observacoes',
    ];

    public function cliente()
    {
        return $this->belongsTo(Entidade::class, 'cliente_id');
    }

    public function utilizador()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
