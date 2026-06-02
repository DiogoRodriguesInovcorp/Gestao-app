<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToTenant;

class LeadForm extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'name',
        'slug',
        'success_message',
        'active',
        'captcha_enabled',
    ];

    protected $casts = [
        'active' => 'boolean',
        'captcha_enabled' => 'boolean',
    ];

    public function submissions()
    {
        return $this->hasMany(LeadSubmission::class);
    }
}
