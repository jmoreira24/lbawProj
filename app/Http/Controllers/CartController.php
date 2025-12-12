<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    // Display cart content (for customers from database, for visitors from session)
    public function index(Request $request): View
    {
        // Customer
        if (Auth::check()) {
            $customerId = Auth::id();
            
            // Retrieve shopping cart from the database
            $cartRow = DB::table('shopping_cart')->where('customer_id', $customerId)->first();
            $items = [];
            $total = 0.0;
            
            // If the user has a shopping cart
            if ($cartRow) {

                // Get all cart items
                $rows = DB::table('shopping_cart_item')
                    ->where('shopping_cart_id', $cartRow->id)
                    ->get();

                // Extract IDs
                $productIds = $rows->pluck('product_id')->all();
                
                // Fetch product details and index them by ID
                $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

                foreach ($rows as $r) {
                    // Skip if product doesn't exist in database
                    if (!isset($products[$r->product_id])) continue;
                    
                    $p = $products[$r->product_id];
                    
                    $line = [
                        'product' => $p,
                        'quantity' => (int) $r->quantity,
                        'line_total' => $p->price * $r->quantity
                    ];
                    
                    $total += $line['line_total'];                    
                    $items[] = $line;
                }
            }
        } 
        // visitor
        else {
            // retrieve shopping cart from session
            $cart = $request->session()->get('cart', []);

            // extract ids (keys are product IDs)
            $productIds = array_keys($cart);
            
            // fetch product details for items in cart
            $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

            $items = [];
            $total = 0.0;
            
            foreach ($cart as $pid => $qty) {
                // skip if product doesn't exist in database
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

        // render cart view
        return view('pages.cart.index', [
            'items' => $items,
            'total' => $total
        ]);
    }



    // get cart summary as JSON
    public function summary(Request $request)
    {
        $summary = $this->computeCartSummary($request);
        return response()->json($summary);
    }    



    // add a product to the cart/increment its quantity.
    public function add(Request $request)
    {
        // validate request data
        $data = $request->validate([
            'product_id' => 'required|integer|exists:product,id',
            'quantity' => 'nullable|integer|min:1'
        ]);

        // default to 1 if not provided
        $quantity = $data['quantity'] ?? 1;

        // check stock availability
        $product = Product::find($data['product_id']);
        if (!$product || $product->stock < $quantity) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Insufficient stock available.'], 400);
            }
            return redirect()->back()->with('error', 'Insufficient stock available.');
        }

        // customer
        if (Auth::check()) {
            $customerId = Auth::id();
            $cartRow = DB::table('shopping_cart')->where('customer_id', $customerId)->first();
            
            // create cart if none exists
            if (!$cartRow) {
                $cartId = DB::table('shopping_cart')->insertGetId(['customer_id' => $customerId]);
            } else {
                $cartId = $cartRow->id;
            }

            // if product is already in cart
            $existing = DB::table('shopping_cart_item')
                ->where('shopping_cart_id', $cartId)
                ->where('product_id', $data['product_id'])
                ->first();

            // calculate total quantity after addition
            $totalQty = ($existing ? $existing->quantity : 0) + $quantity;

            // check if total quantity would exceed stock
            if ($totalQty > $product->stock) {
                if ($request->wantsJson() || $request->ajax()) {
                    return response()->json(['success' => false, 'message' => 'Cannot add more than available stock.'], 400);
                }
                return redirect()->back()->with('error', 'Cannot add more than available stock.');
            }

            // if already in cart - increment its quantity / else insert into cart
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
        // visitor
        else {
            $cart = $request->session()->get('cart', []);

            // calculate total quantity after addition
            $totalQty = (isset($cart[$data['product_id']]) ? $cart[$data['product_id']] : 0) + $quantity;

            // check if total quantity exceeds stock
            if ($totalQty > $product->stock) {
                if ($request->wantsJson() || $request->ajax()) {
                    return response()->json(['success' => false, 'message' => 'Cannot add more than available stock.'], 400);
                }
                return redirect()->back()->with('error', 'Cannot add more than available stock.');
            }

            // if already in cart - increment its quantity / else insert into cart
            if (isset($cart[$data['product_id']])) {
                $cart[$data['product_id']] += $quantity;
            } else {
                $cart[$data['product_id']] = $quantity;
            }

            // save updated cart back to session
            $request->session()->put('cart', $cart);
        }

        // return response based on request type
        if ($request->wantsJson() || $request->ajax()) {
            $summary = $this->computeCartSummary($request);
            return response()->json(array_merge(['success' => true, 'message' => 'Product added to cart.'], $summary));
        }

        // redirect back with success message
        return redirect()->back()->with('success', 'Product added to cart.');
    }



    // update the quantity of an item in the cart
    public function update(Request $request)
    {
        // validate the incoming request data
        $data = $request->validate([
            'product_id' => 'required|integer|exists:product,id',
            'quantity' => 'required|integer|min:1'
        ]);

        // check stock availability
        $product = Product::find($data['product_id']);
        if (!$product || $product->stock < $data['quantity']) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Insufficient stock available.'], 400);
            }
            return redirect()->back()->with('error', 'Insufficient stock available.');
        }

        // customer
        if (Auth::check()) {
            $customerId = Auth::id();
            
            // get shopping cart
            $cartRow = DB::table('shopping_cart')->where('customer_id', $customerId)->first();
            
            // if cart exists - update the quantity for product
            if ($cartRow) {
                DB::table('shopping_cart_item')
                    ->where('shopping_cart_id', $cartRow->id)
                    ->where('product_id', $data['product_id'])
                    ->update(['quantity' => $data['quantity']]);
            }
        } 
        // visitor
        else {
            $cart = $request->session()->get('cart', []);
            
            // check if product exists in session cart
            if (isset($cart[$data['product_id']])) {
                $cart[$data['product_id']] = $data['quantity'];
                $request->session()->put('cart', $cart);
            }
        }

        // return JSON with updated cart summary
        if ($request->wantsJson() || $request->ajax()) {
            $summary = $this->computeCartSummary($request);
            
            $lineTotal = $product ? ($product->price * $data['quantity']) : 0.0;
            
            return response()->json(array_merge(['success' => true, 'message' => 'Cart updated.', 'line_total' => $lineTotal], $summary));
        }

        // redirect to cart with success message
        return redirect()->route('cart.index')->with('success', 'Cart updated.');
    }



    // remove an item from the cart
    public function remove(Request $request)
    {
        // validate request data
        $data = $request->validate([
            'product_id' => 'required|integer|exists:product,id'
        ]);

        // customer
        if (Auth::check()) {
            $customerId = Auth::id();
            $cartRow = DB::table('shopping_cart')->where('customer_id', $customerId)->first();
            
            // if cart exists - delete product
            if ($cartRow) {
                DB::table('shopping_cart_item')
                    ->where('shopping_cart_id', $cartRow->id)
                    ->where('product_id', $data['product_id'])
                    ->delete();
            }
        } 
        // visitor
        else {
            $cart = $request->session()->get('cart', []);
            
            // if product exists in cart
            if (isset($cart[$data['product_id']])) {
                unset($cart[$data['product_id']]);
                $request->session()->put('cart', $cart);
            }
        }

        // return JSON with updated cart summary
        if ($request->wantsJson() || $request->ajax()) {
            $summary = $this->computeCartSummary($request);
            return response()->json(array_merge(['success' => true, 'message' => 'Item removed.'], $summary));
        }

        // redirect to cart with success message
        return redirect()->route('cart.index')->with('success', 'Item removed.');
    }


    // calculate cart summary
    private function computeCartSummary(Request $request): array
    {
        $count = 0;
        $total = 0.0;

        // customer
        if (Auth::check()) {
            $customerId = Auth::id();
            $cartRow = DB::table('shopping_cart')->where('customer_id', $customerId)->first();
            
            // if cart exists, sum up all items
            if ($cartRow) {
                // get items from cart
                $rows = DB::table('shopping_cart_item')->where('shopping_cart_id', $cartRow->id)->get();
                
                // Extract IDs
                $productIds = $rows->pluck('product_id')->all();
                
                // Fetch product details and index by ID
                $products = Product::whereIn('id', $productIds)->get()->keyBy('id');
                
                foreach ($rows as $r) {
                    // Skip if product doesn't exist
                    if (!isset($products[$r->product_id])) continue;
                    
                    $p = $products[$r->product_id];
                    
                    $count += (int) $r->quantity;
                    $total += $p->price * $r->quantity;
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



    // Clear all items from the cart
    public function clear(Request $request)
    {
        // Customer
        if (Auth::check()) {
            $customerId = Auth::id();
            
            // Get shopping cart
            $cartRow = DB::table('shopping_cart')->where('customer_id', $customerId)->first();
            
            // If cart exists - delete items
            if ($cartRow) {
                DB::table('shopping_cart_item')
                    ->where('shopping_cart_id', $cartRow->id)
                    ->delete();
            }
        } 
        // Visitor
        else {
            $request->session()->forget('cart');
        }

        // Return JSON with updated cart summary (now empty)
        if ($request->wantsJson() || $request->ajax()) {
            $summary = $this->computeCartSummary($request);
            return response()->json(array_merge(['success' => true], $summary));
        }

        // Redirect to cart without success message
        return redirect()->route('cart.index');
    }
}
