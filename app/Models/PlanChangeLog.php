<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlanChangeLog extends Model
{
    protected $fillable = [
        'tenant_id',
        'user_id',
        'old_plan_id',
        'new_plan_id',
        'change_type',
        'notes',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function oldPlan()
    {
        return $this->belongsTo(Plan::class, 'old_plan_id');
    }

    public function newPlan()
    {
        return $this->belongsTo(Plan::class, 'new_plan_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
