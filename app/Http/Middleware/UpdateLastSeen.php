<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class UpdateLastSeen
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check()) {
            $userId = auth()->id();
            if (!Cache::has('user-online-' . $userId)) {
                auth()->user()->update(['last_seen_at' => now()]);
                Cache::put('user-online-' . $userId, true, now()->addMinutes(5));
            }
        }
        return $next($request);
    }
}
