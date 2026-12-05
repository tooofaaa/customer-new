<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'user_id', 'type', 'title_en', 'title_ar', 'body_en', 'body_ar',
    'reference_type', 'reference_id', 'is_read', 'read_at',
])]
class Notification extends Model
{
    protected $table = 'notifications';

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
        'reference_id' => 'integer',
    ];

    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeForUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }
}
