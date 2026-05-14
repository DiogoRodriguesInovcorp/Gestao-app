<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Proposta;
use App\Models\Encomenda;
use App\Models\MovimentoContaCorrente;

class Entidade extends Model
{
    protected $fillable = [
        'tipo',
        'numero',
        'nif',
        'nome',
        'morada',
        'codigo_postal',
        'localidade',
        'pais',
        'telefone',
        'telemovel',
        'website',
        'email',
        'rgpd',
        'observacoes',
        'ativo'
    ];

    public function contactos()
    {
        return $this->hasMany(Contacto::class);
    }

    public function propostas()
    {
        return $this->hasMany(Proposta::class, 'cliente_id');
    }

    public function encomendas()
    {
        return $this->hasMany(Encomenda::class, 'cliente_id');
    }

    public function movimentosContaCorrente()
    {
        return $this->hasMany(MovimentoContaCorrente::class);
    }

    public function faturasFornecedor()
    {
        return $this->hasMany(FaturaFornecedor::class, 'fornecedor_id');
    }
}
