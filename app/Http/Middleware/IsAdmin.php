<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use App\Models\Administrator;

class IsAdmin
{
    // Handle an incoming request.
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated with admin guard
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('admin.login.form');
        }

        // Double-check user is in administrator table
        $user = Auth::guard('admin')->user();
        if (!Administrator::find($user->id)) {
            Auth::guard('admin')->logout();
            return redirect()->route('admin.login.form');
        }

        return $next($request);
    }
}
