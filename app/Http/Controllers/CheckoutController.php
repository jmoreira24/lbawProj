<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    private function getCartItems($customerId)
    {
        return DB::table('shopping_cart_item as sci')
            ->join('product as p', 'sci.product_id', '=', 'p.id')
            ->join('shopping_cart as sc', 'sci.shopping_cart_id', '=', 'sc.id')
            ->where('sc.customer_id', $customerId)
            ->select('sci.product_id', 'sci.quantity', 'p.name', 'p.price', 'p.image_url', 'p.stock')
            ->get();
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

        // Validate stock availability for all items before creating order
        foreach ($cartItems as $item) {
            if ($item->quantity > $item->stock) {
                return redirect()->route('cart.index')
                    ->with('error', "Product (ID: {$item->product_id}) has insufficient stock.");
            }
        }

        DB::transaction(function () use ($customer, $cartItems) {
        DB::transaction(function () use ($customer, $cartItems) {
            $order = Order::create([
                'customer_id' => $customer->id,
                'total' => $cartItems->sum(fn($item) => $item->quantity * $item->price),
                'status' => 'processing',
            ]);

            foreach ($cartItems as $item) {
                \DB::table('order_item')->insert([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->price,
                    'unit_price' => $item->price,
                ]);
            }

            // Clear cart - delete from shopping_cart_item for this customer's cart
            $shoppingCart = \DB::table('shopping_cart')->where('customer_id', $customer->id)->first();
            if ($shoppingCart) {
                \DB::table('shopping_cart_item')->where('shopping_cart_id', $shoppingCart->id)->delete();
            }
        });

        return redirect()->route('orders.index')->with('success', 'Order placed successfully!');

        return redirect()->route('orders.index')->with('success', 'Order placed successfully!');
    }
}
