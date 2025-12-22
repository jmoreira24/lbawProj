<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Order;

class PurchaseController extends Controller
{
    public function index()
    {
        $customer = Auth::user();
        
        $orders = Order::where('customer_id', $customer->id)
            ->with('orderItems.product')
            ->orderBy('creation_date', 'desc')
            ->get();

        return view('pages.orders', [
            'orders' => $orders
        ]);
    }

    public function show($id)
    {
        $order = Order::findOrFail($id);

        if ($order->customer_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this order.');
        }

        $order->load('orderItems.product');

        return view('pages.order-details', [
            'order' => $order
        ]);
    }
}
