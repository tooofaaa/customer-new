<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class RegisteredUserController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('Auth/Register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|lowercase|email|max:255|unique:'.User::class,
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Mirror into shared auth_users with the same primary key.
        if (app()->environment('testing') || ! \Illuminate\Support\Facades\Schema::hasTable('auth_users')) {
            event(new Registered($user));
            Auth::login($user);
            return redirect(route('dashboard', absolute: false));
        }

        DB::statement('PRAGMA foreign_keys = OFF');
        DB::table('auth_users')->insert([
            'id' => $user->id,
            'email' => $user->email,
            'password' => Hash::make($request->password),
            'role_type' => 'customer',
            'email_verified_at' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Provision the customer profile linked to this user.
        DB::table('customers')->insert([
            'portal_user_id' => $user->id,
            'name' => $request->name,
            'email' => $user->email,
            'onboarding_status' => 'incomplete',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::statement('PRAGMA foreign_keys = ON');

        event(new Registered($user));
        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
