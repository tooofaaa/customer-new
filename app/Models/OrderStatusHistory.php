<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'order_id', 'old_status', 'new_status', 'actor_id', 'actor_type', 'notes',
    'tracking_number', 'carrier',
])]
class OrderStatusHistory extends Model
{
    protected $table = 'order_status_history';

    protected $casts = [
        'actor_id' => 'integer',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id', 'id');
    }
}
