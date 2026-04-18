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
        Password::defaults(function () {
            $rule = Password::min(8)->mixedCase()->numbers()->symbols();
            return app()->isProduction() ? $rule->uncompromised() : $rule;
        });

        RateLimiter::for('register', function (Request $request) {
            return Limit::perHour(5)->by($request->ip())
                ->response(fn () => back()->withErrors([
                    'email' => 'Too many registration attempts. Please try again later.',
                ]));
        });

        RateLimiter::for('flw-verify', function (Request $request) {
            return Limit::perMinute(10)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('order-cancel', function (Request $request) {
            return Limit::perMinute(5)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('chat-send', function (Request $request) {
            return Limit::perMinute(30)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('contact', function (Request $request) {
            return Limit::perHour(3)->by($request->ip())
                ->response(fn () => back()->withErrors([
                    'email' => 'Too many contact requests. Please wait before submitting again.',
                ]));
        });

        RateLimiter::for('fcm', function (Request $request) {
            return Limit::perMinute(20)->by($request->user()?->id ?: $request->ip());
        });
    }
}
