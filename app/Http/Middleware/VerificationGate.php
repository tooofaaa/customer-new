<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use App\Models\Customer;

class VerificationGate
{
    /**
     * Routes that are always accessible even when onboarding is not approved.
     */
    protected array $allowedRoutes = [
        'onboarding.index',
        'onboarding.step',
        'onboarding.submit',
        'dashboard',
        'logout',
        'password.confirm',
        'password.update',
        'profile.edit',
        'profile.update',
    ];

    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (! $user) {
            return $next($request);
        }

        $customer = Customer::where('portal_user_id', $user->id)->first();

        // No customer record on file: nothing to gate.
        if (! $customer) {
            return $next($request);
        }

        // Always allow the onboarding wizard, dashboard and account routes so
        // a customer can complete onboarding / view their profile.
        if ($this->isAllowedRoute($request)) {
            return $next($request);
        }

        // Gate: only fully approved customers may proceed to cart/checkout/orders.
        if ($customer->onboarding_status !== 'approved') {
            return Redirect::route('onboarding.index')
                ->with('warning', 'Please complete the onboarding wizard before placing orders or accessing your cart.');
        }

        return $next($request);
    }

    protected function isAllowedRoute(Request $request): bool
    {
        $routeName = $request->route()?->getName();

        return in_array($routeName, $this->allowedRoutes, true)
            || str_starts_with($routeName, 'onboarding.')
            || str_starts_with($routeName, 'verification')
            || str_starts_with($routeName, 'password')
            || str_starts_with($routeName, 'profile');
    }
}
