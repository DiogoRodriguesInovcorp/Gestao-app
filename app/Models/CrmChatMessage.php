<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToTenant;

class CrmChatMessage extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'crm_chat_conversation_id',
        'role',
        'content',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    public function conversation()
    {
        return $this->belongsTo(CrmChatConversation::class, 'crm_chat_conversation_id');
    }
}
