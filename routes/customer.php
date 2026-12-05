<?php

use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\DashboardController;
use App\Http\Controllers\Customer\MembershipController;
use App\Http\Controllers\Customer\NotificationController;
use App\Http\Controllers\Customer\OnboardingController;
use App\Http\Controllers\Customer\OrderController;
use App\Http\Controllers\Customer\ProductController;
use App\Http\Controllers\Customer\SupplierController;
use App\Http\Controllers\Customer\SupportController;
use App\Http\Controllers\Customer\WarehouseController;
use App\Http\Controllers\Customer\WalletController;
use Illuminate\Support\Facades\Route;

// Alias registered in bootstrap/app.php: 'verified.gate' => VerificationGate::class
Route::middleware(['auth', 'verified'])->group(function () {
    // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
    // Dashboard
    // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
    // Onboarding wizard (always reachable; VerificationGate skips these routes)
    // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
    Route::get('/onboarding', [OnboardingController::class, 'index'])
        ->name('onboarding.index');
    Route::post('/onboarding/step/{step}', [OnboardingController::class, 'saveStep'])
        ->name('onboarding.step');
    Route::post('/onboarding/submit', [OnboardingController::class, 'submit'])
        ->name('onboarding.submit');

    // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
    // Product catalog — active products from verified suppliers only
    // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
    Route::get('/products', [ProductController::class, 'index'])
        ->name('products.index');
    Route::get('/products/{id}', [ProductController::class, 'show'])
        ->name('products.show');

    // Supplier profile + product catalog
    Route::get('/suppliers/{id}', [SupplierController::class, 'show'])
        ->name('suppliers.show');

    // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
    // Cart (session-backed) — requires approved onboarding
    // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
    Route::get('/cart', [CartController::class, 'index'])
        ->name('cart.index')
        ->middleware('verified.gate');
    Route::post('/cart/add', [CartController::class, 'add'])
        ->name('cart.add')
        ->middleware('verified.gate');
    Route::patch('/cart/item/{id}', [CartController::class, 'update'])
        ->name('cart.update')
        ->middleware('verified.gate');
    Route::delete('/cart/item/{id}', [CartController::class, 'remove'])
        ->name('cart.remove')
        ->middleware('verified.gate');
    Route::post('/cart/validate', [CartController::class, 'validate'])
        ->name('cart.validate')
        ->middleware('verified.gate');

    // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
    // Checkout — requires approved onboarding
    // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
    Route::get('/checkout', [CheckoutController::class, 'index'])
        ->name('checkout.index')
        ->middleware('verified.gate');
    Route::post('/checkout', [CheckoutController::class, 'store'])
        ->name('checkout.store')
        ->middleware('verified.gate');
    Route::get('/checkout/success', [CheckoutController::class, 'success'])
        ->name('checkout.success');

    // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
    // Orders — requires approved onboarding
    // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
    Route::get('/orders', [OrderController::class, 'index'])
        ->name('orders.index')
        ->middleware('verified.gate');
    Route::get('/orders/{id}', [OrderController::class, 'show'])
        ->name('orders.show')
        ->middleware('verified.gate');
    Route::post('/orders/{id}/cancel', [OrderController::class, 'cancel'])
        ->name('orders.cancel')
        ->middleware('verified.gate');
    Route::post('/orders/{id}/confirm-delivery', [OrderController::class, 'confirmDelivery'])
        ->name('orders.confirm-delivery')
        ->middleware('verified.gate');

    // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
    // Wallet
    // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
    Route::get('/wallet', [WalletController::class, 'index'])
        ->name('wallet.index');
    Route::post('/wallet/withdraw', [WalletController::class, 'requestWithdrawal'])
        ->name('wallet.withdraw');

    // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
    // Membership
    // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
    Route::get('/membership', [MembershipController::class, 'index'])
        ->name('membership.index');

    // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
    // Warehouse booking
    // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
    Route::get('/warehouse', [WarehouseController::class, 'index'])
        ->name('warehouse.index');
    Route::post('/warehouse/book', [WarehouseController::class, 'book'])
        ->name('warehouse.book');

    // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
    // Support tickets
    // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
    Route::resource('support', SupportController::class)
        ->only(['index', 'show', 'store']);

    // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
    // Notifications
    // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])
        ->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])
        ->name('notifications.read-all');
});
