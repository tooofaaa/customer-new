<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'level_name_i18n', 'discount_percentage', 'threshold_sar', 'color',
    'benefits_json', 'sort_order',
])]
class MembershipLevel extends Model
{
    protected $table = 'membership_levels';

    protected $casts = [
        'discount_percentage' => 'decimal:2',
        'threshold_sar' => 'decimal:2',
        'level_name_i18n' => 'array',
        'benefits_json' => 'array',
        'sort_order' => 'integer',
    ];

    public function customers()
    {
        return $this->hasMany(CustomerMembership::class, 'level_id', 'id');
    }

    public function getNameAttribute($value)
    {
        $decoded = is_string($value) ? json_decode($value, true) : $value;

        return is_array($decoded) && isset($decoded['en'])
            ? $decoded['en']
            : $value;
    }
}
