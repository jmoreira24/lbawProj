<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Administrator;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalCustomers = Customer::count();
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $ordersThisMonth = Order::whereBetween('creation_date', [
            now()->startOfMonth(),
            now()->endOfMonth(),
        ])->count();

        $recentOrders = Order::with('customer')
            ->orderBy('creation_date', 'desc')
            ->limit(5)
            ->get();

        $recentReviews = Review::with(['customer', 'product'])
            ->orderBy('creation_date', 'desc')
            ->limit(5)
            ->get();

        $lowStockProducts = Product::where('stock', '<', 5)
            ->orderBy('stock', 'asc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalCustomers',
            'totalProducts',
            'totalCategories',
            'ordersThisMonth',
            'recentOrders',
            'recentReviews',
            'lowStockProducts'
        ));
    }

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

    // ============================================
    // Product Management Methods
    // ============================================

    public function listProducts(Request $request)
    {
        $query = Product::with('category');

        // Apply search filter if provided
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'ILIKE', "%{$search}%")
                  ->orWhere('description', 'ILIKE', "%{$search}%")
                  ->orWhere('id', 'ILIKE', "%{$search}%");
            });
        }

        // Apply category filter if provided
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Newest products first
        $products = $query->orderBy('creation_date', 'desc')->paginate(10);
        $categories = Category::all();

        // Return JSON for AJAX requests
        if ($request->wantsJson()) {
            return response()->json([
                'products' => $products->items(),
                'pagination' => [
                    'current_page' => $products->currentPage(),
                    'last_page' => $products->lastPage(),
                    'total' => $products->total(),
                ]
            ]);
        }

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function createProduct()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function storeProduct(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:category,id',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $validated['image_url'] = '/storage/' . $path;
        }

        $validated['creation_date'] = now()->toDateString();

        Product::create($validated);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product created successfully.');
    }

    public function editProduct($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function updateProduct(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:category,id',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $validated['image_url'] = '/storage/' . $path;
        }

        $product->update($validated);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroyProduct($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Product deleted successfully.'
        ]);
    }

    // ============================================
    //   Funções para gestão das categorias us66        
    // ============================================

    public function listCategories(Request $request)
    {
        $query = Category::withCount('products');

        // Search filter
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('name', 'ILIKE', "%{$search}%");
        }

        // Order by name
        $categories = $query->orderBy('name', 'asc')->paginate(15);

        // Return JSON for AJAX requests
        if ($request->wantsJson()) {
            return response()->json([
                'categories' => $categories->items(),
                'pagination' => [
                    'current_page' => $categories->currentPage(),
                    'last_page' => $categories->lastPage(),
                    'total' => $categories->total(),
                ]
            ]);
        }

        return view('admin.categories.index', compact('categories'));
    }

    public function createCategory()
    {
        return view('admin.categories.create');
    }

    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:category,name',
        ]);

        Category::create($validated);

        return redirect()->route('admin.categories.index')->with('success', 'Category created successfully.');
    }

    public function editCategory($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.categories.edit', compact('category'));
    }

    public function updateCategory(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('category', 'name')->ignore($category->id)],
        ]);

        $category->update($validated);

        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroyCategory($id)
    {
        $category = Category::findOrFail($id);
        
        if ($category->products()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete category with existing products.'
            ], 400);
        }

        $category->delete();

        return response()->json([
            'success' => true,
            'message' => 'Category deleted successfully.'
        ]);
    }

    // ============================================
    //   Order Management Methods
    // ============================================

    public function listOrders(Request $request)
    {
        $query = Order::with(['customer', 'orderItems.product']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->orderBy('creation_date', 'desc')->paginate(10);

        return view('admin.orders.index', [
            'orders' => $orders,
            'statusFilter' => $request->status,
            'statuses' => [
                'processing',
                'ready_for_shipment',
                'shipped',
                'delivered',
                'cancelled',
            ],
        ]);
    }

    public function updateOrderStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in([
                'processing',
                'ready_for_shipment',
                'shipped',
                'delivered',
                'cancelled',
            ])],
        ]);

        $order = Order::findOrFail($id);

        try {
            $order->update(['status' => $validated['status']]);
        } catch (QueryException $exception) {
            return redirect()
                ->route('admin.orders.index')
                ->with('error', 'Could not update order status.');
        }

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'Order status updated successfully.');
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
