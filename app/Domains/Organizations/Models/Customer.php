<?php

namespace App\Domains\Organizations\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Customer extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $table = 'customers';

    protected $fillable = [
        'portal_user_id',
        'company_name',
        'name',
        'email',
        'phone',
        'address',
        'city',
        'region',
        'vat_number',
        'tax_number',
        'onboarding_status',
        'status',
        'account_status',
        'deleted_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(\App\Domains\Auth\Models\User::class, 'portal_user_id');
    }

    public function wallet()
    {
        return $this->hasOne(\App\Domains\Wallet\Models\CustomerWallet::class, 'customer_id');
    }

    public function orders()
    {
        return $this->hasMany(\App\Domains\Orders\Models\Order::class, 'customer_id');
    }

    public function membership()
    {
        return $this->hasOne(\App\Domains\Membership\Models\CustomerMembership::class, 'customer_id');
    }

    public function warehouseBookings()
    {
        return $this->hasMany(\App\Domains\Warehouse\Models\WarehouseBooking::class, 'customer_id');
    }

    public function supportTickets()
    {
        return $this->hasMany(\App\Domains\Support\Models\SupportTicket::class, 'owner_id');
    }

    public function documents()
    {
        return $this->hasMany(\App\Domains\Compliance\Models\CustomerDocument::class, 'customer_id');
    }

    public function isVerified(): bool
    {
        return $this->onboarding_status === 'approved';
    }

    public function canPlaceOrders(): bool
    {
        return $this->onboarding_status === 'approved';
    }
}
