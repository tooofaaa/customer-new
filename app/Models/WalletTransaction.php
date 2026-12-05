<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'wallet_type', 'wallet_id', 'type', 'amount', 'balance_before', 'balance_after',
    'reference_type', 'reference_id', 'description', 'created_by',
])]
class WalletTransaction extends Model
{
    protected $table = 'wallet_transactions';

    protected $casts = [
        'amount' => 'decimal:2',
        'balance_before' => 'decimal:2',
        'balance_after' => 'decimal:2',
        'created_by' => 'integer',
    ];

    public function wallet()
    {
        return $this->belongsTo(CustomerWallet::class, 'wallet_id', 'id');
    }
}
