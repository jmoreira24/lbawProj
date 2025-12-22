<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ShoppingCart;
use App\Models\ShoppingCartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    private function getCartItems($customerId)
    {
        $cart = ShoppingCart::where('customer_id', $customerId)->first();
        
        if (!$cart) {
            return collect([]);
        }

        return $cart->items()->with('product')->get()->map(function ($item) {
            return (object) [
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'name' => $item->product->name,
                'price' => $item->product->price,
                'image_url' => $item->product->image_url,
                'stock' => $item->product->stock,
            ];
        });
    }

    public function showForm()
    {
        $customer = Auth::user();
        $cartItems = $this->getCartItems($customer->id);

        return view('pages.checkout', [
            'cartItems' => $cartItems,
            'totalPrice' => $cartItems->sum(fn($item) => $item->quantity * $item->price),
        ]);
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|string',
            'billing_address' => 'required|string',
            'shipping_address' => 'required|string'
        ]);

        $customer = Auth::user();
        $cartItems = $this->getCartItems($customer->id);

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        foreach ($cartItems as $item) {
            if ($item->quantity > $item->stock) {
                return redirect()->route('cart.index')
                    ->with('error', "Product (ID: {$item->product_id}) has insufficient stock.");
            }
        }

        DB::transaction(function () use ($customer, $cartItems) {
            $order = Order::create([
                'customer_id' => $customer->id,
                'total_price' => $cartItems->sum(fn($item) => $item->quantity * $item->price),
                'status' => 'processing',
            ]);

            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->price,
                ]);
            }

            $shoppingCart = ShoppingCart::where('customer_id', $customer->id)->first();
            if ($shoppingCart) {
                $shoppingCart->items()->delete();
            }
        });

        return redirect()->route('orders.index')->with('success', 'Order placed successfully!');
    }
}
