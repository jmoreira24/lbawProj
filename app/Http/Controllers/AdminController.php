<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Administrator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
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

    // Show the form for creating«
    public function createCustomer()
    {
        return view('admin.customers.create');
    }

    // Store customer in the database
    public function storeCustomer(Request $request)
    {
        // Rules for validation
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

    public function showCustomer($id)
    {
        // Throws 404 error if not found
        $customer = Customer::findOrFail($id);
        return view('admin.customers.show', ['customer' => $customer]);
    }

    public function editCustomer($id)
    {
        $customer = Customer::findOrFail($id);
        return view('admin.customers.edit', ['customer' => $customer]);
    }

    public function updateCustomer(Request $request, $id)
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

    /**
     * List all reviews for moderation (US62)
     */
    public function listReviews(Request $request)
    {
        $query = \App\Models\Review::query()
            ->with(['customer', 'product'])
            ->orderBy('creation_date', 'desc');

        // Apply search filter if provided - only search by customer name
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('customer', function ($q) use ($search) {
                $q->where('name', 'ILIKE', "%{$search}%");
            });
        }

        $reviews = $query->paginate(10);

        // Return JSON for AJAX requests
        if ($request->wantsJson()) {
            return response()->json([
                'reviews' => $reviews->items(),
                'pagination' => [
                    'current_page' => $reviews->currentPage(),
                    'last_page' => $reviews->lastPage(),
                    'total' => $reviews->total(),
                ]
            ]);
        }

        return view('admin.reviews.index', compact('reviews'));
    }

    /**
     * Delete a review (US62)
     */
    public function deleteReview($reviewId)
    {
        $review = \App\Models\Review::findOrFail($reviewId);
        $review->delete();

        return redirect()->route('admin.reviews.index')
            ->with('success', 'Review deleted successfully!');
    }
}
