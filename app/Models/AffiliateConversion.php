<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'link_id', 'affiliate_id', 'customer_id', 'item_type', 'item_id',
    'sale_amount', 'commission_pct', 'commission_amount', 'status',
    'confirmed_at', 'confirmed_by',
])]
class AffiliateConversion extends Model
{
    protected $table = 'affiliate_conversions';

    protected $casts = [
        'sale_amount' => 'decimal:2',
        'commission_pct' => 'decimal:2',
        'commission_amount' => 'decimal:2',
        'confirmed_at' => 'datetime',
        'confirmed_by' => 'integer',
    ];
}
