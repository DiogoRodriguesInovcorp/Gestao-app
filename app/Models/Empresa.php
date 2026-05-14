<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Empresa extends Model
{
    protected $fillable = [
        'logo',
        'nome',
        'morada',
        'codigo_postal',
        'localidade',
        'nif',
    ];
}
