<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Evento extends Model
{
    protected $fillable = [
        'user_id',
        'data',
        'hora',
        'duracao',
        'partilha',
        'conhecimento',
        'entidade_id',
        'tipo',
        'acao',
        'descricao',
        'estado',
    ];

    public function entidade()
    {
        return $this->belongsTo(Entidade::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
