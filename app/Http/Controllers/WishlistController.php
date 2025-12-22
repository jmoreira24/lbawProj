<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Product;

class WishlistController extends Controller
{
    // show user wishlist
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $customerId = Auth::id();

        // get the user's wishlist id
        $wishlist = DB::table('wishlist')
            ->where('customer_id', $customerId)
            ->first();

        if (!$wishlist) {
            $items = collect(); // empty wishlist
        } else {
            $wishlistId = $wishlist->id;

            // get all products from the wishlist
            $items = DB::table('wishlist_item')
                ->where('wishlist_id', $wishlistId)
                ->join('product', 'wishlist_item.product_id', '=', 'product.id')
                ->select('product.*')
                ->get();
        }

        return view('pages.wishlist.index', ['items' => $items]);
    }

    // add product to wishlist
    public function add(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $request->validate([
            'product_id' => 'required|integer|exists:product,id'
        ]);

        $customerId = Auth::id();
        $productId = $request->product_id;

        // get or create the user's wishlist
        $wishlist = DB::table('wishlist')->where('customer_id', $customerId)->first();
        if (!$wishlist) {
            $wishlistId = DB::table('wishlist')->insertGetId([
                'customer_id' => $customerId
            ]);
        } else {
            $wishlistId = $wishlist->id;
        }

        // check if the product is already in wishlist
        $exists = DB::table('wishlist_item')
            ->where('wishlist_id', $wishlistId)
            ->where('product_id', $productId)
            ->first();

        if (!$exists) {
            DB::table('wishlist_item')->insert([
                'wishlist_id' => $wishlistId,
                'product_id' => $productId
            ]);
        }

        return redirect()->back()->with('success', 'Added to wishlist');
    }

    // remove product from wishlist
    public function remove(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $request->validate([
            'product_id' => 'required|integer|exists:product,id'
        ]);

        $customerId = Auth::id();
        $productId = $request->product_id;

        $wishlist = DB::table('wishlist')->where('customer_id', $customerId)->first();
        if ($wishlist) {
            DB::table('wishlist_item')
                ->where('wishlist_id', $wishlist->id)
                ->where('product_id', $productId)
                ->delete();
        }

        return redirect()->back()->with('success', 'Removed from wishlist');
    }
    public static function isInWishlist($productId): bool
    {
        if (!Auth::check()) return false;

        $customerId = Auth::id();
        $wishlist = DB::table('wishlist')->where('customer_id', $customerId)->first();
        if (!$wishlist) return false;

        $exists = DB::table('wishlist_item')
            ->where('wishlist_id', $wishlist->id)
            ->where('product_id', $productId)
            ->exists();

        return $exists;
    }

    public function toggle(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Not authenticated'], 401);
        }

        $request->validate([
            'product_id' => 'required|integer|exists:product,id'
        ]);

        $customerId = Auth::id();
        $productId = $request->product_id;

        // Get or create wishlist
        $wishlist = DB::table('wishlist')->where('customer_id', $customerId)->first();
        if (!$wishlist) {
            $wishlistId = DB::table('wishlist')->insertGetId(['customer_id' => $customerId]);
        } else {
            $wishlistId = $wishlist->id;
        }

        // toggle
        $exists = DB::table('wishlist_item')
            ->where('wishlist_id', $wishlistId)
            ->where('product_id', $productId)
            ->first();

        if ($exists) {
            DB::table('wishlist_item')
                ->where('wishlist_id', $wishlistId)
                ->where('product_id', $productId)
                ->delete();
            return response()->json(['success' => true, 'status' => 'removed']);
        } else {
            DB::table('wishlist_item')->insert([
                'wishlist_id' => $wishlistId,
                'product_id' => $productId
            ]);
            return response()->json(['success' => true, 'status' => 'added']);
        }
    }

}
