<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\Wishlist;
use App\Models\WishlistItem;

class WishlistController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $customerId = Auth::id();
        $wishlist = Wishlist::where('customer_id', $customerId)->first();

        $items = $wishlist ? $wishlist->products()->get() : collect();

        return view('pages.wishlist.index', ['items' => $items]);
    }

    public function add(Request $request)
    {
        if (!Auth::check()) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Not authenticated'], 401);
            }
            return redirect()->route('login');
        }

        try {
            $validated = $request->validate([
                'product_id' => 'required|integer|exists:product,id'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Invalid product'], 422);
            }
            return redirect()->back()->withErrors($e->errors());
        }

        $customerId = Auth::id();
        $productId = $request->product_id;

        $wishlist = Wishlist::firstOrCreate(['customer_id' => $customerId]);

        $exists = WishlistItem::where('wishlist_id', $wishlist->id)
            ->where('product_id', $productId)
            ->exists();

        if (!$exists) {
            WishlistItem::create([
                'wishlist_id' => $wishlist->id,
                'product_id' => $productId
            ]);
        }

        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }
        return redirect()->back()->with('success', 'Added to wishlist');
    }

    public function remove(Request $request)
    {
        if (!Auth::check()) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Not authenticated'], 401);
            }
            return redirect()->route('login');
        }

        try {
            $validated = $request->validate([
                'product_id' => 'required|integer|exists:product,id'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Invalid product'], 422);
            }
            return redirect()->back()->withErrors($e->errors());
        }

        $customerId = Auth::id();
        $productId = $request->product_id;

        $wishlist = Wishlist::where('customer_id', $customerId)->first();
        if ($wishlist) {
            WishlistItem::where('wishlist_id', $wishlist->id)
                ->where('product_id', $productId)
                ->delete();
        }

        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }
        return redirect()->back()->with('success', 'Removed from wishlist');
    }

    public static function isInWishlist($productId): bool
    {
        if (!Auth::check()) return false;

        $customerId = Auth::id();
        $wishlist = Wishlist::where('customer_id', $customerId)->first();
        if (!$wishlist) return false;

        return WishlistItem::where('wishlist_id', $wishlist->id)
            ->where('product_id', $productId)
            ->exists();
    }

    public function toggle(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Not authenticated'], 401);
        }

        try {
            $validated = $request->validate([
                'product_id' => 'required|integer|exists:product,id'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['success' => false, 'message' => 'Invalid product ID'], 422);
        }

        $customerId = Auth::id();
        $productId = $request->product_id;

        $wishlist = Wishlist::firstOrCreate(['customer_id' => $customerId]);

        $exists = WishlistItem::where('wishlist_id', $wishlist->id)
            ->where('product_id', $productId)
            ->first();

        if ($exists) {
            $exists->delete();
            return response()->json(['success' => true, 'status' => 'removed']);
        } else {
            WishlistItem::create([
                'wishlist_id' => $wishlist->id,
                'product_id' => $productId
            ]);
            return response()->json(['success' => true, 'status' => 'added']);
        }
    }
}
