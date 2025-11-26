<?php
 
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Administrator;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminLoginController extends Controller
{
    public function showLoginForm()
    {
        // Check if user is already authenticated as admin using the 'admin' guard
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.customers.index');
        }
        
        return view('auth.admin-login');
    }

    public function authenticate(Request $request): RedirectResponse
    {
        // Validate request data
        $credentials = $request->validate([
            'email' => ['required'],
            'password' => ['required'],
        ]);
 
        // Authenticate using the 'admin' guard
        if (Auth::guard('admin')->attempt($credentials, $request->filled('remember'))) {
            // Regenerate session ID to prevent session fixation attacks
            $request->session()->regenerate();
            return redirect()->intended(route('admin.customers.index'));
        }
 
        // Redirect back to login on error
        return back()->withErrors([
            'email' => 'Invalid credentials',
        ])->onlyInput('email');
    }
}
