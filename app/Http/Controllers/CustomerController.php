<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    public function showProfile($id)
    {
        $customer = Customer::findOrFail($id);
        $this->authorize('view', $customer);
        
        return view('pages.profile', ['customer' => $customer]);
    }

    public function editProfile($id)
    {
        $customer = Customer::findOrFail($id);
        $this->authorize('edit', $customer);
        
        return view('pages.profile_edit', ['customer' => $customer]);
    }

    public function updateProfile(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);
        $this->authorize('edit', $customer);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:customer,email,' . $customer->id,
            'image' => 'nullable|image|max:2048', // max 2MB
        ]);

        $customer->name = $request->name;
        $customer->email = $request->email;

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('profile_pictures', 'public');
            $customer->image_url = '/storage/' . $path;
        }

        $customer->save();

        return redirect()->route('customer.show', $customer->id)
                        ->with('success', 'Profile updated successfully.');
    }

    public function deleteAccount(Request $request)
    {
        $customer = Auth::user();

        $this->authorize('edit', $customer);

        Auth::logout();
        $customer->delete();

        return redirect('/')->with('success', 'Account deleted successfully.');
    }

}
