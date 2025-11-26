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

        // Validation rules
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:customer,email,' . $customer->id,
        ]);

        $customer->name = $request->name;
        $customer->email = $request->email;
        $customer->save();

        return redirect()->route('customer.show', $customer->id)->with('success', 'Profile updated successfully.');
    }

    public function deleteAccount(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);
        $this->authorize('edit', $customer);

        $customer->delete();
        Auth::logout();

        return redirect('/')->with('success', 'Account deleted successfully.');
    }
}
