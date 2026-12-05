<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'portal_user_id', 'supplier_name', 'name', 'email', 'phone', 'address',
    'city', 'region', 'vat_number', 'cr_number', 'onboarding_status', 'status',
    'account_status', 'verified_at', 'logo_url', 'website_url',
])]
#[Hidden(['deleted_at'])]
class Supplier extends Model
{
    use SoftDeletes;

    protected $table = 'suppliers';

    protected $casts = [
        'verified_at' => 'datetime',
        'onboarding_status' => 'string',
        'status' => 'string',
        'account_status' => 'string',
    ];

    public function products()
    {
        return $this->hasMany(Product::class, 'supplier_id', 'id')->active();
    }

    public function scopeVerified($query)
    {
        return $query->where('onboarding_status', 'approved')
            ->whereNotNull('verified_at')
            ->whereNull('deleted_at');
    }

    public function scopeOnboarded($query)
    {
        return $query->where('onboarding_status', 'approved')->whereNull('deleted_at');
    }
}
