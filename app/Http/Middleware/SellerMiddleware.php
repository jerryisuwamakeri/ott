<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SellerMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        $user = auth()->user();
        if (!$user->isSeller() && !$user->isAdmin()) {
            abort(403, 'You need a store to access this area.');
        }
        return $next($request);
    }
}
