<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToTenant;

class ContaBancaria extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'banco',
        'iban',
        'bic',
        'saldo_inicial',
        'ativo',
        'tenant_id',
    ];
}
