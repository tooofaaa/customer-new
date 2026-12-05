<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'ticket_id', 'sender_id', 'message',
])]
class SupportTicketMessage extends Model
{
    protected $table = 'support_ticket_messages';

    protected $casts = [
        'sender_id' => 'integer',
    ];

    public function ticket()
    {
        return $this->belongsTo(SupportTicket::class, 'ticket_id', 'id');
    }
}
