<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'ticket_code', 'owner_type', 'owner_id', 'category', 'priority', 'status',
    'subject', 'notes', 'sla_deadline', 'assigned_to',
])]
class SupportTicket extends Model
{
    protected $table = 'support_tickets';

    protected $casts = [
        'sla_deadline' => 'datetime',
        'assigned_to' => 'integer',
    ];

    public function messages()
    {
        return $this->hasMany(SupportTicketMessage::class, 'ticket_id', 'id')
            ->orderBy('created_at', 'asc');
    }

    public function scopeForOwner($query, string $ownerType, int $ownerId)
    {
        return $query->where('owner_type', $ownerType)->where('owner_id', $ownerId);
    }
}
