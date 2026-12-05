<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'affiliate_id', 'slug', 'full_url', 'item_type', 'item_id', 'conversions', 'status',
])]
class AffiliateLink extends Model
{
    protected $table = 'affiliate_links';

    protected $casts = [
        'conversions' => 'integer',
    ];

    public function conversions()
    {
        return $this->hasMany(AffiliateConversion::class, 'link_id', 'id');
    }
}
