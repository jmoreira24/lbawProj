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
        $customer = Auth::user();
        $cartItems = $this->getCartItems($customer->id);

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        // Validate stock availability
        foreach ($cartItems as $item) {
            if ($item->quantity > $item->stock) {
                return redirect()->route('cart.index')
                    ->with('error', "Product (ID: {$item->product_id}) has insufficient stock.");
            }
        }

        try {
            DB::transaction(function () use ($customer, $cartItems) {
                // Create order with only customer_id (let DB handle defaults)
                $order = DB::table('order')->insertGetId([
                    'customer_id' => $customer->id,
                    'status' => 'processing',
                ]);

                // Create order items (DB trigger will automatically decrease stock)
                foreach ($cartItems as $item) {
                    DB::table('order_item')->insert([
                        'order_id' => $order,
                        'product_id' => $item->product_id,
                        'quantity' => $item->quantity,
                        'unit_price' => $item->price,
                    ]);
                }

                // Clear cart
                DB::table('shopping_cart_item')
                    ->whereIn('shopping_cart_id', 
                        DB::table('shopping_cart')->where('customer_id', $customer->id)->pluck('id')
                    )
                    ->delete();
            });

            return redirect()->route('purchases.index')->with('success', 'Order placed successfully!');
        } catch (\Exception $e) {
            \Log::error('Checkout error: ' . $e->getMessage() . ' ' . $e->getFile() . ':' . $e->getLine());
            return redirect()->route('cart.index')->with('error', 'Checkout failed: ' . $e->getMessage());
        }
    }
}
