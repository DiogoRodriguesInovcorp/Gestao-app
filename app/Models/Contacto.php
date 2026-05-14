<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contacto extends Model
{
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
    ];

    public function entidade()
    {
        return $this->belongsTo(Entidade::class);
    }
}