<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Administrator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    /**
     * Display a list of customers with search and filter capabilities.
     */
    public function listCustomer(Request $request)
    {
        $query = Customer::query();

        // Apply search filter if provided
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'ILIKE', "%{$search}%")
                  ->orWhere('email', 'ILIKE', "%{$search}%")
                  ->orWhere('id', 'ILIKE', "%{$search}%");
            });
        }

        // Apply status filter if provided
        if ($request->has('status')) {
            if ($request->status === 'blocked') {
                $query->blocked();
            } elseif ($request->status === 'active') {
                $query->active();
            }
        }

        // Newest registration date first
        $customers = $query->orderBy('registration_date', 'desc')->paginate(10);

        // Return JSON for AJAX requests
        if ($request->wantsJson()) {
            return response()->json([
                'customers' => $customers->items(),
                'pagination' => [
                    'current_page' => $customers->currentPage(),
                    'last_page' => $customers->lastPage(),
                    'total' => $customers->total(),
                ]
            ]);
        }

        return view('admin.customers.index', ['customers' => $customers]);
    }

    /**
     * Show the form for creating a new customer.
     */
    public function createCustomer()
    {
        return view('admin.customers.create');
    }

    /**
     * Store a newly created customer in the database.
     */
    public function storeCustomer(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:customer,email',
            'password' => 'required|string|min:8|confirmed',
            'image_url' => 'nullable|url',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['registration_date'] = now()->toDateString();
        $validated['is_blocked'] = false;

        Customer::create($validated);

        return redirect()->route('admin.customers.index');
    }

    /**
     * Display the specified customer.
     */
    public function showCustomer($id)
    {
        $customer = Customer::findOrFail($id);
        return view('admin.customers.show', ['customer' => $customer]);
    }

    /**
     * Show the form for editing the specified customer.
     */
    public function editCustomer($id)
    {
        $customer = Customer::findOrFail($id);
        return view('admin.customers.edit', ['customer' => $customer]);
    }

    /**
     * Update the specified customer in storage.
     */
    public function updateCustomer(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('customer', 'email')->ignore($customer->id)],
            'password' => 'nullable|string|min:8|confirmed',
            'image_url' => 'nullable|url',
        ]);

        // Only update password if provided
        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $customer->update($validated);

        return redirect()->route('admin.customers.index')->with('success', 'Customer updated successfully.');
    }

    /**
     * Toggle the block status of a customer.
     */
    public function toggleBlock($id)
    {
        $customer = Customer::findOrFail($id);
        $customer->is_blocked = !$customer->is_blocked;
        $customer->save();

        $status = $customer->is_blocked ? 'blocked' : 'unblocked';
        
        return response()->json([
            'success' => true,
            'customer' => $customer,
            'message' => "Customer has been {$status}."
        ]);
    }
}
