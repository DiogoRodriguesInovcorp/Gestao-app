<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToTenant;

class CalendarEvent extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'eventable_type',
        'eventable_id',
        'owner_id',
        'title',
        'description',
        'start_at',
        'end_at',
        'location',
    ];

    public function eventable()
    {
        return $this->morphTo();
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
}
