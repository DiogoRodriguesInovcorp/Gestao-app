<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Concerns\BelongsToTenant;

class Evento extends Model
{
    use BelongsToTenant;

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
        'tenant_id',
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
