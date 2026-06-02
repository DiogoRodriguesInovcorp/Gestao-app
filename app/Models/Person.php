<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToTenant;

class Person extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'entidade_id',
        'name',
        'email',
        'phone',
        'position',
        'notes',
    ];

    public function entidade()
    {
        return $this->belongsTo(Entidade::class);
    }

    public function deals()
    {
        return $this->hasMany(Deal::class);
    }
}
