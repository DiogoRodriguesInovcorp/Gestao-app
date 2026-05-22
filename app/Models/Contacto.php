<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToTenant;

class Contacto extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'numero',
        'entidade_id',
        'nome',
        'apelido',
        'funcao',
        'telefone',
        'telemovel',
        'email',
        'rgpd',
        'observacoes',
        'ativo',
        'tenant_id',
    ];

    public function entidade()
    {
        return $this->belongsTo(Entidade::class);
    }
}
