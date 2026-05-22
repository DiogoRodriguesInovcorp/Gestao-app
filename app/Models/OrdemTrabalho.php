<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToTenant;

class OrdemTrabalho extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'numero',
        'data',
        'cliente_id',
        'user_id',
        'descricao',
        'estado',
        'observacoes',
        'tenant_id',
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
