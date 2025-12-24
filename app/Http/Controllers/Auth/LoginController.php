<?php
 
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use App\Models\ShoppingCart;
use App\Models\ShoppingCartItem;

class LoginController extends Controller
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
            'email' => ['required'],
            'password' => ['required'],
        ]);
 
        if (Auth::guard('admin')->attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $user = Auth::user();
            
            if ($user->is_blocked) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Your account has been blocked. Please contact support.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();
            $this->mergeSessionCartWithCustomer($request, $user);
            
            return redirect()->intended(route('products.index'));
        }
 
        return back()->withErrors([
            'email' => 'Invalid credentials',
        ])->onlyInput('email');
    }

    private function mergeSessionCartWithCustomer(Request $request, $customer)
    {
        $sessionCart = $request->session()->get('cart', []);
        
        if (empty($sessionCart)) {
            return;
        }

        $shoppingCart = ShoppingCart::firstOrCreate(
            ['customer_id' => $customer->id],
            ['customer_id' => $customer->id]
        );

        foreach ($sessionCart as $productId => $quantity) {
            $existingItem = ShoppingCartItem::where('shopping_cart_id', $shoppingCart->id)
                ->where('product_id', $productId)
                ->first();

            if ($existingItem) {
                $existingItem->update(['quantity' => $existingItem->quantity + $quantity]);
            } else {
                ShoppingCartItem::create([
                    'shopping_cart_id' => $shoppingCart->id,
                    'product_id' => $productId,
                    'quantity' => $quantity
                ]);
            }
        }

        $request->session()->forget('cart');
    }
}
