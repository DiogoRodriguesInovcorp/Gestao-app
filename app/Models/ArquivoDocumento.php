<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToTenant;

class ArquivoDocumento extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'nome',
        'entidade_id',
        'ficheiro',
        'nome_original',
        'mime',
        'tamanho',
        'observacoes',
        'tenant_id',
    ];

    public function entidade()
    {
        return $this->belongsTo(Entidade::class);
    }
}
