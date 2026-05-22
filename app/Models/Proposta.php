<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToTenant;

class Proposta extends Model
{

    use BelongsToTenant;

    protected $fillable = [
        'numero',
        'data_proposta',
        'cliente_id',
        'validade',
        'estado',
    ];

    public function cliente()
    {
        return $this->belongsTo(Entidade::class, 'cliente_id');
    }

    public function linhas()
    {
        return $this->hasMany(PropostaLinha::class);
    }
}
