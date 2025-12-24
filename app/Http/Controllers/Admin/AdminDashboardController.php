<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\Review;

class AdminDashboardController extends Controller
{
    public function index()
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
}
