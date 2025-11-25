<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    // View Profile
    public function showProfile()
    {
        $customer = Auth::user();
        return view('pages.profile', ['customer' => $customer]);
    }

    // Edit Profile
    public function editProfile()
    {
        $customer = Auth::user();
        return view('pages.profile_edit', ['customer' => $customer]);
    }

    // Update Profile
    public function updateProfile(Request $request)
    {
        $customer = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:customer,email,' . $customer->id,
        ]);

        $customer->name = $request->name;
        $customer->email = $request->email;
        $customer->save();

        return redirect()->route('profile.show')->with('success', 'Profile updated successfully.');
    }
}
