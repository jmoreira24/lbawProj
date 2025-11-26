<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Authenticate
{
    // Handle an incoming request
    public function handle(Request $request, Closure $next, ...$guards)
    {
        // If no guards specified, use default guard (null)
        $guards = empty($guards) ? [null] : $guards;

        // Check each guard in sequence
        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                // User is authenticated, proceed to next request
                return $next($request);
            }
        }

        // User is not authenticated, redirect to login page
        return redirect()->route('login');
    }
}
