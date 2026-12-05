<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'portal_user_id', 'company_name', 'name', 'email', 'phone', 'address',
    'city', 'region', 'vat_number', 'tax_number', 'onboarding_status',
])]
#[Hidden(['deleted_at'])]
class Customer extends Model
{
    use SoftDeletes;

    protected $table = 'customers';

    protected $casts = [
        'onboarding_status' => 'string',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'portal_user_id', 'id');
    }

    public function wallet()
    {
        return $this->hasOne(CustomerWallet::class, 'customer_id', 'id');
    }

    public function membership()
    {
        return $this->hasOne(CustomerMembership::class, 'customer_id', 'id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'customer_id', 'id');
    }

    public function warehouseBookings()
    {
        return $this->hasMany(WarehouseBooking::class, 'customer_id', 'id');
    }

    public function supportTickets()
    {
        return $this->hasMany(SupportTicket::class, 'owner_id', 'id')
            ->where('owner_type', 'customer');
    }
}
