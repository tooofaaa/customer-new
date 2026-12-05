<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name', 'location', 'total_capacity_m2', 'available_capacity_m2',
    'rate_per_m2_day', 'min_size_m2', 'features_json', 'is_active',
])]
#[Hidden([])]
class WarehouseZone extends Model
{
    protected $table = 'warehouse_zones';

    protected $casts = [
        'total_capacity_m2' => 'integer',
        'available_capacity_m2' => 'integer',
        'rate_per_m2_day' => 'decimal:2',
        'min_size_m2' => 'integer',
        'features_json' => 'array',
        'is_active' => 'boolean',
    ];

    public function bookings()
    {
        return $this->hasMany(WarehouseBooking::class, 'zone_id', 'id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
