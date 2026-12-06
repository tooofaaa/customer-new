<?php

use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\DB;

Broadcast::channel('customer:orders.{customerId}', function ($user, $customerId) {
    return DB::table('customers')
        ->where('id', $customerId)
        ->where('portal_user_id', $user->id)
        ->exists();
});

Broadcast::channel('customer:wallet.{customerId}', function ($user, $customerId) {
    return DB::table('customers')
        ->where('id', $customerId)
        ->where('portal_user_id', $user->id)
        ->exists();
});

Broadcast::channel('supplier:orders.{supplierId}', function ($user, $supplierId) {
    return DB::table('suppliers')
        ->where('id', $supplierId)
        ->where('portal_user_id', $user->id)
        ->exists();
});

Broadcast::channel('supplier:wallet.{supplierId}', function ($user, $supplierId) {
    return DB::table('suppliers')
        ->where('id', $supplierId)
        ->where('portal_user_id', $user->id)
        ->exists();
});

Broadcast::channel('customer:verification.{userId}', function ($user, $userId) {
    return (int) $user->id === (int) $userId;
});

Broadcast::channel('supplier:verification.{userId}', function ($user, $userId) {
    return (int) $user->id === (int) $userId;
});

Broadcast::channel('admin:orders:all', function ($user) {
    return false;
});
