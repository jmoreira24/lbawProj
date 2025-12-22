<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use Illuminate\View\View;

use App\Models\Customer;
use App\Models\ShoppingCart;
use App\Models\ShoppingCartItem;

class RegisterController extends Controller
{
    public function showRegistrationForm(): View
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // Rules for validation
        $request->validate([
            'name' => 'required|string|max:250',
            'email' => 'required|email|max:250|unique:customer,email',
            'password' => 'required|min:8|confirmed'
        ]);

        $customer = Customer::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        Auth::login($customer);

        // Merge session cart with customer's cart
        $this->mergeSessionCartWithCustomer($request, $customer);

        return redirect()->route('products.index');
    }

    /**
     * Merge session cart items into customer's shopping cart
     */
    private function mergeSessionCartWithCustomer(Request $request, Customer $customer)
    {
        $sessionCart = $request->session()->get('cart', []);
        
        if (empty($sessionCart)) {
            return;
        }

        // Get or create customer's shopping cart
        $shoppingCart = ShoppingCart::firstOrCreate(
            ['customer_id' => $customer->id],
            ['customer_id' => $customer->id]
        );

        // Merge session cart items into customer's cart
        foreach ($sessionCart as $productId => $quantity) {
            $existingItem = ShoppingCartItem::where('shopping_cart_id', $shoppingCart->id)
                ->where('product_id', $productId)
                ->first();

            if ($existingItem) {
                // Add to existing quantity
                $existingItem->update(['quantity' => $existingItem->quantity + $quantity]);
            } else {
                // Create new cart item
                ShoppingCartItem::create([
                    'shopping_cart_id' => $shoppingCart->id,
                    'product_id' => $productId,
                    'quantity' => $quantity
                ]);
            }
        }

        // Clear session cart
        $request->session()->forget('cart');
    }
}
