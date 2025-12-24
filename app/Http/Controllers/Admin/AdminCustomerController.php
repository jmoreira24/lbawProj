<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminCustomerController extends Controller
{
    public function index(Request $request)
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

    public function create()
    {
        return view('admin.customers.create');
    }

    public function store(Request $request)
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

    public function show($id)
    {
        $customer = Customer::findOrFail($id);
        return view('admin.customers.show', ['customer' => $customer]);
    }

    public function edit($id)
    {
        $customer = Customer::findOrFail($id);
        return view('admin.customers.edit', ['customer' => $customer]);
    }

    public function update(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('customer', 'email')->ignore($customer->id)],
            'password' => 'nullable|string|min:8|confirmed',
            'image_url' => 'nullable|url',
        ]);

        // If not provided old one stays
        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $customer->update($validated);

        return redirect()->route('admin.customers.index')->with('success', 'Customer updated successfully.');
    }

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

    public function destroy(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);
        
        \DB::table('order_item')
            ->whereIn('order_id', function($query) use ($id) {
                $query->select('id')->from('order')->where('customer_id', $id);
            })
            ->delete();
        
        \DB::table('order')->where('customer_id', $id)->delete();
        
        $customer->delete();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Customer deleted successfully.'
            ]);
        }

        return redirect()->route('admin.customers.index')
            ->with('success', 'Customer deleted successfully.');
    }
}
