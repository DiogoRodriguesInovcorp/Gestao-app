<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContaBancaria extends Model
{
    protected $fillable = [
        'banco',
        'iban',
        'bic',
        'saldo_inicial',
        'ativo',
    ];
}
