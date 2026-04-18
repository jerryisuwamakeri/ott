<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Services\NotificationService;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'       => ['required', 'string', 'max:255'],
            'email'      => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password'   => ['required', 'confirmed', Rules\Password::defaults()],
            'role'       => ['required', 'in:buyer,seller'],
            'store_name' => ['required_if:role,seller', 'nullable', 'string', 'max:100'],
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        // Auto-create draft store for sellers
        $store = null;
        if ($request->role === 'seller' && $request->filled('store_name')) {
            $store = \App\Models\Store::create([
                'user_id'   => $user->id,
                'name'      => $request->store_name,
                'slug'      => \Illuminate\Support\Str::slug($request->store_name) . '-' . substr(uniqid(), -4),
                'is_active' => false,
            ]);
        }

        event(new Registered($user));

        Auth::login($user);

        // Send welcome email
        $notif = app(NotificationService::class);
        if ($store) {
            $notif->sendWelcomeEmail($user, $store->name, route('subscription.store', $store));
            return redirect()->route('subscription.store', $store);
        }

        $notif->sendWelcomeEmail($user);
        return redirect(route('dashboard', absolute: false));
    }
}
