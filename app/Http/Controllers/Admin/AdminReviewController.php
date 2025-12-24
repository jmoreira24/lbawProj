<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class AdminReviewController extends Controller
{
    public function index(Request $request)
    {
        $query = Review::query()
            ->with(['customer', 'product'])
            ->orderBy('creation_date', 'desc');

        // Apply search filter if provided - only search by customer name
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('customer', function ($q) use ($search) {
                $q->where('name', 'ILIKE', "%{$search}%");
            });
        }

        $reviews = $query->paginate(10);

        // Return JSON for AJAX requests
        if ($request->wantsJson()) {
            return response()->json([
                'reviews' => $reviews->items(),
                'pagination' => [
                    'current_page' => $reviews->currentPage(),
                    'last_page' => $reviews->lastPage(),
                    'total' => $reviews->total(),
                ]
            ]);
        }

        return view('admin.reviews.index', compact('reviews'));
    }

    public function destroy(Request $request, $reviewId)
    {
        $review = Review::findOrFail($reviewId);
        $review->delete();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Review deleted successfully!'
            ]);
        }

        return redirect()->route('admin.reviews.index')
            ->with('success', 'Review deleted successfully!');
    }
}
