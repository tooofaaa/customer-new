<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'supplier_id', 'name_en', 'name_ar', 'description_en', 'description_ar',
    'sku', 'barcode', 'price', 'cost_price', 'stock_qty', 'min_stock_alert',
    'unit_of_measure', 'tax_class', 'brand', 'tags', 'status',
])]
#[Hidden(['deleted_at'])]
class Product extends Model
{
    use SoftDeletes;

    protected $table = 'products';

    protected $casts = [
        'price' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'stock_qty' => 'integer',
        'status' => 'string',
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id');
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class, 'product_id', 'id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active')->whereNull('deleted_at');
    }

    public function scopeFromVerifiedSuppliers($query)
    {
        return $query->whereHas('supplier', function ($q) {
            $q->where('onboarding_status', 'approved')
              ->where('status', 'approved')
              ->whereNull('deleted_at');
        });
    }
}
