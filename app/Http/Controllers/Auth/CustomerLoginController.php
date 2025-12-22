<?php
 
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use App\Models\ShoppingCart;
use App\Models\ShoppingCartItem;

class CustomerLoginController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('products.index');
        } else {
            return view('auth.login');
        }
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'], // Must be valid email format
            'password' => ['required'],
        ]);
 
        // Try as admin first
        if (Auth::guard('admin')->attempt($credentials, $request->filled('remember'))) {
 
        }

        // If not admin, try to authenticate as customer
        if (Auth::attempt($credentials, $request->filled('remember'))) {
            // Regenerate the session ID to prevent session fixation attacks.
            $request->session()->regenerate();
            
            // Merge session cart with customer's cart
            $this->mergeSessionCartWithCustomer($request, Auth::user());
 
            // Redirect the user to their intended destination (default: /products).
            return redirect()->intended(route('products.index'));
        }
 
        // Authentication failed: return back with an error message.
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Merge session cart items into customer's shopping cart
     */
    private function mergeSessionCartWithCustomer(Request $request, $customer)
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
