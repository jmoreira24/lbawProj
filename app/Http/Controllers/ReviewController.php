<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    /**
     * Display reviews for a product (US14)
     */
    public function showProductReviews($productId)
    {
        $product = Product::findOrFail($productId);
        $reviews = Review::where('product_id', $productId)
            ->with('customer')
            ->orderBy('creation_date', 'desc')
            ->paginate(10);

        return view('reviews.product-reviews', [
            'product' => $product,
            'reviews' => $reviews,
        ]);
    }

    /**
     * Show form to create a review (US41)
     */
    public function createReview($productId)
    {
        $this->authorize('create', Review::class);
        
        $product = Product::findOrFail($productId);
        $customer = Auth::user();

        // Check if customer has already reviewed this product (BR03)
        $existingReview = Review::where('customer_id', $customer->id)
            ->where('product_id', $productId)
            ->first();

        if ($existingReview) {
            return redirect()->back()->with('error', 'You have already reviewed this product.');
        }

        // Check if customer has purchased this product (BR07)
        $hasPurchased = $customer->orders()
            ->whereHas('orderItems', function ($query) use ($productId) {
                $query->where('product_id', $productId);
            })
            ->exists();

        if (!$hasPurchased) {
            return redirect()->back()->with('error', 'You can only review products you have purchased.');
        }

        return view('reviews.create', ['product' => $product]);
    }

    /**
     * Store a new review (US41)
     */
    public function storeReview(Request $request, $productId)
    {
        $this->authorize('create', Review::class);

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'content' => 'required|string|max:1000',
        ]);

        $product = Product::findOrFail($productId);
        $customer = Auth::user();

        // Check if customer has already reviewed this product (BR03)
        $existingReview = Review::where('customer_id', $customer->id)
            ->where('product_id', $productId)
            ->first();

        if ($existingReview) {
            $errorMsg = 'You have already reviewed this product.';
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $errorMsg], 422);
            }
            return redirect()->back()->with('error', $errorMsg);
        }

        // Check if customer has purchased this product (BR07)
        $hasPurchased = $customer->orders()
            ->whereHas('orderItems', function ($query) use ($productId) {
                $query->where('product_id', $productId);
            })
            ->exists();

        if (!$hasPurchased) {
            $errorMsg = 'You can only review products you have purchased.';
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $errorMsg], 403);
            }
            return redirect()->back()->with('error', $errorMsg);
        }

        $review = Review::create([
            'rating' => $validated['rating'],
            'content' => $validated['content'],
            'creation_date' => now()->toDateString(),
            'customer_id' => $customer->id,
            'product_id' => $productId,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Review submitted successfully!',
                'review' => [
                    'id' => $review->id,
                    'rating' => $review->rating,
                    'content' => $review->content,
                    'creation_date' => $review->creation_date,
                    'customer_name' => $customer->name,
                ]
            ]);
        }

        return redirect()->route('products.show', $productId)->with('success', 'Review submitted successfully!');
    }

    /**
     * Show form to edit review (US51)
     */
    public function editReview($reviewId)
    {
        $review = Review::findOrFail($reviewId);
        
        $this->authorize('update', $review);

        $product = $review->product;

        return view('reviews.edit', [
            'review' => $review,
            'product' => $product,
        ]);
    }

    /**
     * Update review (US51)
     */
    public function updateReview(Request $request, $reviewId)
    {
        $review = Review::findOrFail($reviewId);
        
        $this->authorize('update', $review);

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'content' => 'required|string|max:1000',
        ]);

        $review->update([
            'rating' => $validated['rating'],
            'content' => $validated['content'],
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Review updated successfully!',
                'review' => [
                    'id' => $review->id,
                    'rating' => $review->rating,
                    'content' => $review->content,
                    'creation_date' => $review->creation_date,
                    'customer_name' => $review->customer->name,
                ]
            ]);
        }

        return redirect()->route('products.show', $review->product_id)->with('success', 'Review updated successfully!');
    }

    /**
     * Delete review (US52)
     */
    public function deleteReview(Request $request, $reviewId)
    {
        $review = Review::findOrFail($reviewId);
        
        $this->authorize('delete', $review);

        $productId = $review->product_id;
        $review->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Review deleted successfully!'
            ]);
        }

        return redirect()->route('products.show', $productId)->with('success', 'Review deleted successfully!');
    }
}
