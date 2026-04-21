<?php

namespace App\Http\Middleware;

use App\Models\IpBan;
use Closure;
use Illuminate\Http\Request;

class CheckIpBan
{
    public function handle(Request $request, Closure $next)
    {
        $ban = IpBan::where('ip_address', $request->ip())
            ->where(fn($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->first();

        if ($ban) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Access denied.'], 403);
            }
            abort(403, 'Your IP has been blocked from accessing this platform.');
        }

        return $next($request);
    }
}
