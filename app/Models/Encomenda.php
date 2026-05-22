<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToTenant;

class Encomenda extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'numero',
        'data',
        'cliente_id',
        'estado',
        'tenant_id',
    ];

    public function cliente()
    {
        return $this->belongsTo(Entidade::class, 'cliente_id');
    }

    public function linhas()
    {
        return $this->hasMany(EncomendaLinha::class);
    }
}
