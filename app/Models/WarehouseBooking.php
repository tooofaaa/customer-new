<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'zone_id', 'requester_type', 'customer_id', 'supplier_id', 'size_m2',
    'start_date', 'end_date', 'status', 'total_cost', 'requirements_json',
    'admin_notes', 'confirmed_at',
])]
class WarehouseBooking extends Model
{
    protected $table = 'warehouse_bookings';

    protected $casts = [
        'size_m2' => 'integer',
        'start_date' => 'date',
        'end_date' => 'date',
        'total_cost' => 'decimal:2',
        'requirements_json' => 'array',
        'confirmed_at' => 'datetime',
    ];

    public function zone()
    {
        return $this->belongsTo(WarehouseZone::class, 'zone_id', 'id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function scopeForCustomer($query, int $customerId)
    {
        return $query->where('customer_id', $customerId);
    }
}
