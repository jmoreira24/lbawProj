<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Product;
use App\Models\ShoppingCart;
use App\Models\ShoppingCartItem;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    private function buildCartLines($cartItems): array
    {
        $productIds = $cartItems->pluck('product_id')->all();
        $products = Product::whereIn('id', $productIds)->get()->keyBy('id');
        
        $lines = [];
        foreach ($cartItems as $item) {
            if (!isset($products[$item->product_id])) continue;
            
            $product = $products[$item->product_id];
            $lines[] = [
                'product' => $product,
                'quantity' => $item->quantity,
                'line_total' => $product->price * $item->quantity
            ];
        }
        
        return $lines;
    }

    private function calculateTotal(array $lines): float
    {
        return array_reduce($lines, fn($sum, $line) => $sum + $line['line_total'], 0.0);
    }

    public static function getCartCountForDisplay(Request $request): int
    {
        if (Auth::check()) {
            $cart = ShoppingCart::where('customer_id', Auth::id())->first();
            if ($cart) {
                return (int) $cart->items()->sum('quantity');
            }
            return 0;
        } else {
            $sessionCart = $request->session()->get('cart', []);
            return array_sum($sessionCart);
        }
    }

    public function displayCart(Request $request): View
    {
        $items = [];
        $total = 0.0;

        if (Auth::check()) {
            $cart = ShoppingCart::where('customer_id', Auth::id())->first();
            
            if ($cart) {
                $cartItems = $cart->items()->with('product')->get();
                $items = $this->buildCartLines($cartItems);
                $total = $this->calculateTotal($items);
            }
        } 
        else {
            $sessionCart = $request->session()->get('cart', []);
            
            if (!empty($sessionCart)) {
                $products = Product::whereIn('id', array_keys($sessionCart))->get()->keyBy('id');
                
                foreach ($sessionCart as $productId => $quantity) {
                    if (!isset($products[$productId])) continue;
                    
                    $product = $products[$productId];
                    $lineTotal = $product->price * $quantity;
                    
                    $items[] = [
                        'product' => $product,
                        'quantity' => $quantity,
                        'line_total' => $lineTotal
                    ];
                    
                    $total += $lineTotal;
                }
            }
        }

        return view('pages.cart.index', ['items' => $items, 'total' => $total]);
    }

    public function cartSummary(Request $request)
    {
        $summary = $this->getCartSummary($request);
        return response()->json($summary);
    }    

    public function addItem(Request $request)
    {
        try {
            $data = $request->validate([
                'product_id' => 'required|integer|exists:product,id',
                'quantity' => 'nullable|integer|min:1'
            ]);

            $quantity = $data['quantity'] ?? 1;

            $product = Product::find($data['product_id']);
            if (!$product) {
                return response()->json(['success' => false, 'message' => 'Product not found.'], 404);
            }

            if (Auth::check()) {
                $customerId = Auth::id();
                
                $cart = ShoppingCart::firstOrCreate(['customer_id' => $customerId]);

                $item = ShoppingCartItem::where('shopping_cart_id', $cart->id)
                    ->where('product_id', $data['product_id'])
                    ->first();

                $existingQty = $item ? $item->quantity : 0;
                $totalQty = $existingQty + $quantity;

                if ($totalQty > $product->stock) {
                    return response()->json(['success' => false, 'message' => 'Cannot add more than available stock.'], 400);
                }

                if ($item) {
                    ShoppingCartItem::where('shopping_cart_id', $cart->id)
                        ->where('product_id', $data['product_id'])
                        ->update(['quantity' => $totalQty]);
                } else {
                    ShoppingCartItem::create([
                        'shopping_cart_id' => $cart->id,
                        'product_id' => $data['product_id'],
                        'quantity' => $totalQty
                    ]);
                }
            } 
            else {
                $cart = $request->session()->get('cart', []);
                $totalQty = ($cart[$data['product_id']] ?? 0) + $quantity;

                if ($totalQty > $product->stock) {
                    return response()->json(['success' => false, 'message' => 'Cannot add more than available stock.'], 400);
                }

                $cart[$data['product_id']] = $totalQty;
                $request->session()->put('cart', $cart);
            }

            $summary = $this->getCartSummary($request);
            return response()->json(array_merge(['success' => true, 'message' => 'Product added to cart.'], $summary));
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    public function updateQuantity(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|integer|exists:product,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::find($data['product_id']);
        if (!$product) {
            return response()->json(['success' => false, 'message' => 'Product not found.'], 404);
        }

        if ($data['quantity'] > $product->stock) {
            return response()->json(['success' => false, 'message' => 'Cannot set quantity higher than available stock.'], 400);
        }

        if (Auth::check()) {
            $cart = ShoppingCart::where('customer_id', Auth::id())->first();
            
            if ($cart) {
                ShoppingCartItem::where('shopping_cart_id', $cart->id)
                    ->where('product_id', $data['product_id'])
                    ->update(['quantity' => $data['quantity']]);
            }
        } 
        else {
            $cart = $request->session()->get('cart', []);
            
            if (isset($cart[$data['product_id']])) {
                $cart[$data['product_id']] = $data['quantity'];
                $request->session()->put('cart', $cart);
            }
        }

        if ($request->wantsJson() || $request->ajax()) {
            $summary = $this->getCartSummary($request);
            $lineTotal = $product ? ($product->price * $data['quantity']) : 0.0;
            return response()->json(array_merge(['success' => true, 'message' => 'Cart updated.', 'line_total' => $lineTotal], $summary));
        }

        return redirect()->route('cart.index')->with('success', 'Cart updated.');
    }

    public function removeItem(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|integer|exists:product,id'
        ]);

        if (Auth::check()) {
            $cart = ShoppingCart::where('customer_id', Auth::id())->first();
            
            if ($cart) {
                ShoppingCartItem::where('shopping_cart_id', $cart->id)
                    ->where('product_id', $data['product_id'])
                    ->delete();
            }
        } 
        else {
            $cart = $request->session()->get('cart', []);
            
            if (isset($cart[$data['product_id']])) {
                unset($cart[$data['product_id']]);
                $request->session()->put('cart', $cart);
            }
        }

        $summary = $this->getCartSummary($request);
        return response()->json(array_merge(['success' => true, 'message' => 'Item removed.'], $summary));
    }

    private function getCartSummary(Request $request): array
    {
        $count = 0;
        $total = 0.0;

        if (Auth::check()) {
            $cart = ShoppingCart::where('customer_id', Auth::id())->first();
            
            if ($cart) {
                $items = $cart->items()->with('product')->get();
                $lines = $this->buildCartLines($items);
                
                foreach ($lines as $line) {
                    $count += $line['quantity'];
                    $total += $line['line_total'];
                }
            }
        } 
        else {
            $sessionCart = $request->session()->get('cart', []);
            
            if (is_array($sessionCart) && count($sessionCart) > 0) {
                $products = Product::whereIn('id', array_keys($sessionCart))->get()->keyBy('id');
                
                foreach ($sessionCart as $productId => $qty) {
                    if (!isset($products[$productId])) continue;
                    
                    $count += $qty;
                    $total += $products[$productId]->price * $qty;
                }
            }
        }

        return ['cart_count' => $count, 'cart_total' => $total];
    }

    public function clearCart(Request $request)
    {
        if (Auth::check()) {
            $cart = ShoppingCart::where('customer_id', Auth::id())->first();
            
            if ($cart) {
                $cart->clear();
            }
        } 
        else {
            $request->session()->forget('cart');
        }

        if ($request->wantsJson() || $request->ajax()) {
            $summary = $this->getCartSummary($request);
            return response()->json(array_merge(['success' => true], $summary));
        }

        return redirect()->route('cart.index');
    }
}
