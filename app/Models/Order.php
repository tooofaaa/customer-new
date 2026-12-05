<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'po_code', 'user_id', 'customer_id', 'supplier_id', 'status', 'total_cost',
    'subtotal', 'membership_discount_pct', 'membership_discount_amt',
    'coupon_discount_pct', 'coupon_discount_amt', 'tax_rate', 'tax_amount',
    'membership_tier', 'coupon_code', 'expected_delivery_date',
    'shipping_address', 'shipping_city', 'shipping_method', 'notes',
    'affiliate_link_id',
])]
#[Hidden([])]
class Order extends Model
{
    use SoftDeletes;

    protected $table = 'orders';

    protected $casts = [
        'total_cost' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'membership_discount_pct' => 'decimal:2',
        'membership_discount_amt' => 'decimal:2',
        'coupon_discount_pct' => 'decimal:2',
        'coupon_discount_amt' => 'decimal:2',
        'expected_delivery_date' => 'date',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class, 'order_id', 'id');
    }

    public function statusHistory()
    {
        return $this->hasMany(OrderStatusHistory::class, 'order_id', 'id')
            ->orderBy('created_at', 'desc');
    }

    public function scopeForCustomer($query, int $customerId)
    {
        return $query->where('customer_id', $customerId)->whereNull('deleted_at');
    }
}
