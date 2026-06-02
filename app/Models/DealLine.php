<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToTenant;

class DealLine extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'deal_id',
        'artigo_id',
        'description',
        'quantity',
        'unit_price',
    ];

    public function deal()
    {
        return $this->belongsTo(Deal::class);
    }

    public function artigo()
    {
        return $this->belongsTo(Artigo::class);
    }

    public function getTotalAttribute()
    {
        return $this->quantity * $this->unit_price;
    }
}
