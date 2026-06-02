<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToTenant;

class LeadSubmission extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'lead_form_id',
        'deal_id',
        'data',
        'ip',
        'origin',
    ];

    protected $casts = [
        'data' => 'array',
    ];

    public function form()
    {
        return $this->belongsTo(LeadForm::class, 'lead_form_id');
    }

    public function deal()
    {
        return $this->belongsTo(Deal::class);
    }
}
