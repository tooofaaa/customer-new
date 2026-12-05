<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'customer_id', 'balance', 'pending', 'currency',
])]
#[Hidden([])]
class CustomerWallet extends Model
{
    protected $table = 'customer_wallets';

    protected $casts = [
        'balance' => 'decimal:2',
        'pending' => 'decimal:2',
        'currency' => 'string',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function transactions()
    {
        return $this->hasMany(WalletTransaction::class, 'wallet_id', 'id')
            ->orderBy('created_at', 'desc');
    }
}
