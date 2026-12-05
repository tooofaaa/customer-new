<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'customer_id', 'level_id', 'total_spent_sar',
])]
class CustomerMembership extends Model
{
    protected $table = 'customer_memberships';

    protected $casts = [
        'total_spent_sar' => 'decimal:2',
        'level_id' => 'integer',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function level()
    {
        return $this->belongsTo(MembershipLevel::class, 'level_id', 'id');
    }
}
