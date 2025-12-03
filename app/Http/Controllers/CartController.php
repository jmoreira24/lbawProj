<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;


class CartController extends Controller
{
    public function displayCart(Request $request): View
    {
        // Customer
        if (Auth::check()) {
            $customerId = Auth::id();
            
            // Get shopping cart from database
            $cartRow = DB::table('shopping_cart')->where('customer_id', $customerId)->first();
            $items = [];
            $total = 0.0;
            
            // If the user has a shopping cart
            if ($cartRow) {
                // Get all cart items
                $cartItems = DB::table('shopping_cart_item')
                    ->where('shopping_cart_id', $cartRow->id)
                    ->get();

                // Get IDs
                $productIds = $cartItems->pluck('product_id')->all();
                
                // Get details and index by ID
                $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

                foreach ($cartItems as $item) {
                    // Skip if product doesn't exist
                    if (!isset($products[$item->product_id])) continue;
                    
                    $product = $products[$item->product_id];
                    
                    $line = [
                        'product' => $product,
                        'quantity' => $item->quantity,
                        'line_total' => $product->price * $item->quantity
                    ];
                    
                    $total += $line['line_total'];                    
                    $items[] = $line;
                }
            }
        } 

        // Visitor
        else {
            // Get shopping cart from session
            $cart = $request->session()->get('cart', []);

            // Get IDs
            $productIds = array_keys($cart);
            
            // Get details and index by ID
            $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

            $items = [];
            $total = 0.0;
            
            foreach ($cart as $pid => $qty) {
                // Skip if product doesn't exist
                if (!isset($products[$pid])) continue;
                
                $p = $products[$pid];
                
                $line = [
                    'product' => $p,
                    'quantity' => (int) $qty,
                    'line_total' => $p->price * $qty
                ];
                
                $total += $line['line_total'];
                $items[] = $line;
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
        // Validation with contextual massage rules
       $validator = Validator::make($request->all(), [
            'product_id' => 'required|integer|exists:product,id',
            'quantity' => 'required|integer|min:1'
        ], [
            'quantity.required' => 'Please choose a quantity before adding this product to your cart.',
            'quantity.integer' => 'Quantity must be a whole number.',
            'quantity.min' => 'Quantity must be at least 1.',
            'product_id.exists' => 'The selected product is no longer availabre.',
        ]);

        if($validator->fails()){
            return response()->json(['success' => false, 'message' => $validator->errors()->first('quantity')
            ?? $validator->errors()->first('product_id')
            ?? 'There was an error adding the product to your cart.',
            ], 422);
        }
        $data = $validator->validated();
        $quantity = $data['quantity'];

        // Check stock availability
        $product = Product::find($data['product_id']);

        if(!$product){
            return response()->json(['success' => false, 'message' => 'The selected product is no longer available.'], 404);
        }
        if ($product->stock <=0) {
            return response()->json(['success' => false, 'message' => 'This product is out of stock.'], 400);
        }
        if($quantity > $product->stock){
            return response()->json(['success' => false, 'message' => 'Only '.$product->stock.' units are available in stock.'], 400);
        }

        // Customer
        if (Auth::check()) {
            $customerId = Auth::id();
            $cart = DB::table('shopping_cart')->where('customer_id', $customerId)->first();
            
            // If no cart exists, create one
            if (!$cart) {
                $cartId = DB::table('shopping_cart')->insertGetId(['customer_id' => $customerId]);
            } else {
                $cartId = $cart->id;
            }

            // Check if product is already in the cart
            $existing = DB::table('shopping_cart_item')
                ->where('shopping_cart_id', $cartId)
                ->where('product_id', $data['product_id'])
                ->first();

            $totalQty = ($existing ? $existing->quantity : 0) + $quantity;

            if ($totalQty > $product->stock) {
                return response()->json(['success' => false, 'message' => 'Cannot add more than available stock.'], 400);
            }

            // If already in cart increment its quantity else insert into cart
            if ($existing) {
                DB::table('shopping_cart_item')
                    ->where('shopping_cart_id', $cartId)
                    ->where('product_id', $data['product_id'])
                    ->update(['quantity' => $totalQty]);
            } else {
                DB::table('shopping_cart_item')->insert([
                    'shopping_cart_id' => $cartId,
                    'product_id' => $data['product_id'],
                    'quantity' => $quantity
                ]);
            }
        } 

        // Visitor
        else {
            $cart = $request->session()->get('cart', []);

            $totalQty = (isset($cart[$data['product_id']]) ? $cart[$data['product_id']] : 0) + $quantity;

            if ($totalQty > $product->stock) {
                return response()->json(['success' => false, 'message' => 'Cannot add more than available stock.'], 400);
            }

            if (isset($cart[$data['product_id']])) {
                $cart[$data['product_id']] += $quantity;
            } else {
                $cart[$data['product_id']] = $quantity;
            }

            $request->session()->put('cart', $cart);
        }

        $summary = $this->getCartSummary($request);
        return response()->json(array_merge(['success' => true, 'message' => 'Product added to cart.'], $summary));
    }

    public function updateQuantity(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|integer|exists:product,id',
            'quantity' => 'required|integer|min:1'
        ]);

        // Check stock availability
        $product = Product::find($data['product_id']);
        if (!$product || $product->stock < $data['quantity']) {
            return response()->json(['success' => false, 'message' => 'Insufficient stock available.'], 400);
        }

        // Customer
        if (Auth::check()) {
            $customerId = Auth::id();
            
            $cart = DB::table('shopping_cart')->where('customer_id', $customerId)->first();
            
            // If cart exists, update the quantity for product
            if ($cart) {
                DB::table('shopping_cart_item')
                    ->where('shopping_cart_id', $cart->id)
                    ->where('product_id', $data['product_id'])
                    ->update(['quantity' => $data['quantity']]);
            }
        } 

        // Visitor
        else {
            $cart = $request->session()->get('cart', []);
            
            // Check if product exists in session cart
            if (isset($cart[$data['product_id']])) {
                $cart[$data['product_id']] = $data['quantity'];
                $request->session()->put('cart', $cart);
            }
        }

        // Return JSON with updated cart summary
        if ($request->wantsJson() || $request->ajax()) {
            $summary = $this->getCartSummary($request);
            
            $lineTotal = $product ? ($product->price * $data['quantity']) : 0.0;
            
            return response()->json(array_merge(['success' => true, 'message' => 'Cart updated.', 'line_total' => $lineTotal], $summary));
        }

        // Redirect to cart with success message
        return redirect()->route('cart.index')->with('success', 'Cart updated.');
    }

    public function removeItem(Request $request)
    {
        // Validate request data
        $data = $request->validate([
            'product_id' => 'required|integer|exists:product,id'
        ]);

        // Customer
        if (Auth::check()) {
            $customerId = Auth::id();
            $cart = DB::table('shopping_cart')->where('customer_id', $customerId)->first();
            
            // If cart exists delete product
            if ($cart) {
                DB::table('shopping_cart_item')
                    ->where('shopping_cart_id', $cart->id)
                    ->where('product_id', $data['product_id'])
                    ->delete();
            }
        } 

        // Visitor
        else {
            $cart = $request->session()->get('cart', []);
            
            // If product exists in cart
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

        // Customer
        if (Auth::check()) {
            $customerId = Auth::id();
            $cart = DB::table('shopping_cart')->where('customer_id', $customerId)->first();
            
            // If cart exists, sum all items
            if ($cart) {
                $items = DB::table('shopping_cart_item')->where('shopping_cart_id', $cart->id)->get();
                
                // Extract IDs
                $productIds = $items->pluck('product_id')->all();
                
                // Fetch product details and index by ID
                $products = Product::whereIn('id', $productIds)->get()->keyBy('id');
                
                foreach ($items as $item) {                    
                    $product = $products[$item->product_id];
                    
                    $count += (int) $item->quantity;
                    $total += $product->price * $item->quantity;
                }
            }
        } 

        // Visitor
        else {
            $cart = $request->session()->get('cart', []);
            
            // If cart has items
            if (is_array($cart) && count($cart) > 0) {
                // Extract IDs
                $productIds = array_keys($cart);
                
                // Fetch product details and index by ID
                $products = Product::whereIn('id', $productIds)->get()->keyBy('id');
                
                foreach ($cart as $pid => $qty) {
                    // Skip if product doesn't exist
                    if (!isset($products[$pid])) continue;
                    
                    $p = $products[$pid];
                    
                    $count += (int) $qty;
                    $total += $p->price * $qty;
                }
            }
        }

        return ['cart_count' => $count, 'cart_total' => $total];
    }

    public function clearCart(Request $request)
    {
        // Customer
        if (Auth::check()) {
            $customerId = Auth::id();
            
            $cart = DB::table('shopping_cart')->where('customer_id', $customerId)->first();
            
            if ($cart) {
                DB::table('shopping_cart_item')
                    ->where('shopping_cart_id', $cart->id)
                    ->delete();
            }
        } 
        
        // Visitor
        else {
            $request->session()->forget('cart');
        }

        // Return JSON for AJAX requests
        if ($request->wantsJson() || $request->ajax()) {
            $summary = $this->getCartSummary($request);
            return response()->json(array_merge(['success' => true], $summary));
        }

        // Redirect to cart for normal form submission
        return redirect()->route('cart.index');
    }
}
