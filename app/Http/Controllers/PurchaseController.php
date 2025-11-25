<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Order;

class PurchaseController extends Controller
{
    // Display customer's purchase history
    public function index()
    {
        $customer = Auth::user();
        
        // Get all orders for the current customer with order items
        $orders = Order::where('customer_id', $customer->id)
            ->with('orderItems.product')
            ->orderBy('creation_date', 'desc')
            ->get();

        return view('pages.orders', [
            'orders' => $orders
        ]);
    }
}
