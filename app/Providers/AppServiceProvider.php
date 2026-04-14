<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // ── Password rules ────────────────────────────────────────────────────
        // Applied wherever Rules\Password::defaults() is used (registration,
        // password reset, profile password update).
        Password::defaults(function () {
            return Password::min(8)
                ->mixedCase()
                ->numbers()
                ->symbols()
                ->uncompromised();
        });

        // ── Rate limiters ─────────────────────────────────────────────────────

        // Registration — 5 new accounts per hour per IP
        RateLimiter::for('register', function (Request $request) {
            return Limit::perHour(5)->by($request->ip())
                ->response(fn () => back()->withErrors([
                    'email' => 'Too many registration attempts. Please try again later.',
                ]));
        });

        // Flutterwave payment verification — 10 per minute per user
        RateLimiter::for('flw-verify', function (Request $request) {
            return Limit::perMinute(10)->by($request->user()?->id ?: $request->ip());
        });

        // Order cancellation — 5 per minute per user
        RateLimiter::for('order-cancel', function (Request $request) {
            return Limit::perMinute(5)->by($request->user()?->id ?: $request->ip());
        });

        // Chat messages — 30 per minute per user
        RateLimiter::for('chat-send', function (Request $request) {
            return Limit::perMinute(30)->by($request->user()?->id ?: $request->ip());
        });

        // Contact form — 3 submissions per hour per IP
        RateLimiter::for('contact', function (Request $request) {
            return Limit::perHour(3)->by($request->ip())
                ->response(fn () => back()->withErrors([
                    'email' => 'Too many contact requests. Please wait before submitting again.',
                ]));
        });

        // FCM token save — 20 per minute per user
        RateLimiter::for('fcm', function (Request $request) {
            return Limit::perMinute(20)->by($request->user()?->id ?: $request->ip());
        });
    }
}
