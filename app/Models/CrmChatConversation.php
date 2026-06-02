<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToTenant;

class CrmChatConversation extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'user_id',
        'title',
    ];

    public function messages()
    {
        return $this->hasMany(CrmChatMessage::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
