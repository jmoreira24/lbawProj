<?php

namespace App\Http\Controllers;


use App\Models\Order;
use App\Models\OrderItem;
use App\Models\CartItem;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    // GET /checkout
    public function showForm()
    {
        $user = Auth::user();
        $cartItems = CartItem::where('user_id', $user->id)->get();

        return view('pages.checkout', [
            'cartItems' => $cartItems
        ]);
    }

    // POST /checkout
    public function placeOrder(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|string',
            'billing_address' => 'required|string',
            'shipping_address' => 'required|string'
        ]);

        $user = Auth::user();
        $cartItems = CartItem::where('user_id', $user->id)->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('checkout.form')->with('error', 'Your cart is empty.');
        }

        DB::transaction(function () use ($user, $cartItems) {
            $order = Order::create([
                'user_id' => $user->id,
                'total' => $cartItems->sum(fn($item) => $item->quantity * $item->price),
                'status' => 'Pending',
            ]);

            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                ]);
            }

            // Clear cart
            CartItem::where('user_id', $user->id)->delete();
        });

        return redirect()->route('orders.index')->with('success', 'Order placed successfully!');
    }
}
