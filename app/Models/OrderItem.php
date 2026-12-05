<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'order_id', 'product_id', 'variant_id', 'quantity', 'cost_per_item',
    'product_name', 'product_sku',
])]
class OrderItem extends Model
{
    protected $table = 'order_items';

    protected $casts = [
        'quantity' => 'integer',
        'cost_per_item' => 'decimal:2',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id', 'id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function variant()
    {
        return $this->belongsTo(ProductVariant::class, 'variant_id', 'id');
    }
}
