<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToTenant;

class DealAutomation extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'name',
        'inactive_days',
        'action_type',
        'activity_title',
        'activity_description',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];
}
