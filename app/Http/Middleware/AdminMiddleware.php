<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if (! $user || $user->role?->name !== 'admin') {
            return redirect()->route('dashboard')->with('error', 'Admin access required.');
        }

        return $next($request);
    }
}
