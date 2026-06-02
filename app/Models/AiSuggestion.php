<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToTenant;

class AiSuggestion extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'deal_id',
        'user_id',
        'type',
        'title',
        'reason',
        'suggested_action',
        'status',
        'suggested_due_at',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
        'suggested_due_at' => 'datetime',
    ];

    public function deal()
    {
        return $this->belongsTo(Deal::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
