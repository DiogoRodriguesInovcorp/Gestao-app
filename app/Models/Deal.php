<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToTenant;

class Deal extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'entidade_id',
        'person_id',
        'owner_id',
        'title',
        'value',
        'stage',
        'probability',
        'expected_close_date',
        'proposal_file',
        'proposal_sent_at',
        'follow_up_next_at',
        'follow_up_active',
        'follow_up_email_index',
    ];

    protected $casts = [
        'follow_up_active' => 'boolean',
        'follow_up_next_at' => 'datetime',
    ];

    public function entidade()
    {
        return $this->belongsTo(Entidade::class);
    }

    public function person()
    {
        return $this->belongsTo(Person::class);
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function activities()
    {
        return $this->hasMany(DealActivity::class);
    }

    public function lines()
    {
        return $this->hasMany(DealLine::class);
    }
}
