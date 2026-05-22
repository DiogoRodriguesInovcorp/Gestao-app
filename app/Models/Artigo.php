<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToTenant;

class Artigo extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'referencia',
        'nome',
        'descricao',
        'preco',
        'iva',
        'foto',
        'observacoes',
        'ativo',
        'tenant_id',
    ];
}
