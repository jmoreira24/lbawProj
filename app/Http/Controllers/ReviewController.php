<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    private function validateReviewEligibility($customer, $productId): ?string
    {
        // Check if customer has already reviewed this product
        $existingReview = Review::where('customer_id', $customer->id)
            ->where('product_id', $productId)
            ->first();

        if ($existingReview) {
            return 'You have already reviewed this product.';
        }

        // Check if customer has purchased this product
        $hasPurchased = $customer->orders()
            ->whereHas('orderItems', function ($query) use ($productId) {
                $query->where('product_id', $productId);
            })
            ->exists();

        if (!$hasPurchased) {
            return 'You can only review products you have purchased.';
        }

        return null;
    }

    public function showProductReviews($productId)
    {
        $product = Product::findOrFail($productId);
        $reviews = Review::where('product_id', $productId)
            ->with('customer')
            ->orderBy('creation_date', 'desc')
            ->paginate(10);

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => [
                    'product_id' => $product->id,
                    'reviews' => $reviews->items(),
                    'pagination' => [
                        'current_page' => $reviews->currentPage(),
                        'last_page' => $reviews->lastPage(),
                        'total' => $reviews->total(),
                        'per_page' => $reviews->perPage(),
                    ],
                ],
            ]);
        }

        return view('reviews.product-reviews', [
            'product' => $product,
            'reviews' => $reviews,
        ]);
    }

    public function createReview($productId)
    {
        $this->authorize('create', Review::class);
        
        $product = Product::findOrFail($productId);
        $customer = Auth::user();

        $eligibilityError = $this->validateReviewEligibility($customer, $productId);
        if ($eligibilityError) {
            return redirect()->back()->with('error', $eligibilityError);
        }

        return view('reviews.create', ['product' => $product]);
    }

    public function storeReview(Request $request, $productId)
    {
        $this->authorize('create', Review::class);

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'content' => 'required|string|max:1000',
        ]);

        $product = Product::findOrFail($productId);
        $customer = Auth::user();

        $eligibilityError = $this->validateReviewEligibility($customer, $productId);
        if ($eligibilityError) {
            $statusCode = str_contains($eligibilityError, 'already reviewed') ? 422 : 403;
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $eligibilityError], $statusCode);
            }
            return redirect()->back()->with('error', $eligibilityError);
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
