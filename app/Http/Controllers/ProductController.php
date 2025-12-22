<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function displayProductList(Request $request)
    {
        $query = Product::with('category');

        // Apply category filter if provided
        if ($request->filled('category')) {
            $query->where('category_id', $request->input('category'));
        }

        // Newest products first
        $query->orderBy('creation_date', 'desc');

        // 12 items per page
        // Preserve all query parameters except 'page' and 'ajax' in pagination links
        $products = $query->paginate(12)->appends($request->except(['page', 'ajax']));
        
        // Retrieve all categories for the filter sidebar
        $categories = Category::all();

        // Return partial HTML for AJAX requests (check Accept header or ajax parameter)
        if ($request->wantsJson() || $request->header('Accept') === 'application/json' || $request->has('ajax')) {
            return response()->json([
                'products' => view('partials.products-grid', ['products' => $products])->render(),
                'pagination' => (string) $products->links(),
            ]);
        }

        return view('pages.products.index', [
            'products' => $products,
            'categories' => $categories
        ]);
    }

    public function displayProduct(Product $product): View
    {
        $product->load('category');

        return view('pages.products.show', [
            'product' => $product
        ]);
    }

    /**
     * Get the current stock level for a product (AJAX endpoint)
     */
    public function getStock(Product $product)
    {
        return response()->json([
            'product_id' => $product->id,
            'stock' => $product->stock,
            'in_stock' => $product->stock > 0
        ]);
    }

    public function getReviewsList(Product $product, Request $request)
    {
        $page = $request->input('page', 1);
        
        // Paginate reviews: 3 per page, ordered by newest first
        $reviews = $product->reviews()
            ->with('customer')
            ->orderBy('creation_date', 'desc')
            ->paginate(3, ['*'], 'page', $page);

        // Return partial HTML for AJAX requests
        if ($request->has('ajax')) {
            return response()->json([
                'reviews' => view('partials.reviews-list', [
                    'reviews' => $reviews,
                    'product' => $product
                ])->render(),
                'pagination' => (string) $reviews->links(),
            ]);
        }

        return view('partials.reviews-list', [
            'reviews' => $reviews,
            'product' => $product
        ])->render();
    }

    public function keyword(Request $request)
    {
        $search = $request->input('q');
        $categories = Category::all();

        // If empty search, show all products
        if (!$search) {
            $query = Product::with('category');
            
            // Apply category filter if provided
            if ($request->filled('category')) {
                $query->where('category_id', $request->input('category'));
            }
            
            $products = $query
                ->orderBy('creation_date', 'desc')
                ->paginate(12)
                ->appends($request->except('page'));
            
            // Return JSON for AJAX requests
            if ($request->wantsJson()) {
                return response()->json([
                    'products' => $products->items(),
                    'total' => $products->total(),
                    'has_more' => $products->hasMorePages()
                ]);
            }
            
            return view('pages.products.index', [
                'products' => $products,
                'categories' => $categories
            ]);
        }

        // Partial match using ILIKE on name and description
        $query = Product::with('category')
            ->where(function($q) use ($search) {
                $q->where('name', 'ILIKE', "%{$search}%")
                  ->orWhere('description', 'ILIKE', "%{$search}%");
            });
        
        // Apply category filter if provided
        if ($request->filled('category')) {
            $query->where('category_id', $request->input('category'));
        }
        
        $products = $query
            ->orderBy('creation_date', 'desc')
            ->paginate(12)
            ->appends($request->except('page'));

        // Return JSON for AJAX requests
        if ($request->wantsJson()) {
            return response()->json([
                'products' => $products->items(),
                'total' => $products->total(),
                'has_more' => $products->hasMorePages()
            ]);
        }

        return view('pages.products.index', [
            'products' => $products,
            'categories' => $categories,
            'search' => $search
        ]);
    }

    public function exactMatch(Request $request)
    {
        $query = Product::with('category');
        $search = $request->input('q');
        $categories = Category::all();

        // If empty search, show all products
        if (!$search) {
            $query->orderBy('creation_date', 'desc');
            $products = $query->paginate(12)->appends($request->except('page'));
            
            // Return JSON for AJAX requests
            if ($request->wantsJson()) {
                return response()->json([
                    'products' => $products->items(),
                    'total' => $products->total(),
                    'has_more' => $products->hasMorePages()
                ]);
            }
            
            return view('pages.products.index', [
                'products' => $products,
                'categories' => $categories
            ]);
        }

        // Exact match search on product name only
        $query->where('name', '=', $search);

        $products = $query->orderBy('creation_date', 'desc')->paginate(12)->appends($request->except('page'));

        // Return JSON for AJAX requests
        if ($request->wantsJson()) {
            return response()->json([
                'products' => $products->items(),
                'total' => $products->total(),
                'has_more' => $products->hasMorePages()
            ]);
        }

        return view('pages.products.index', [
            'products' => $products,
            'categories' => $categories,
            'search' => $search,
            'exact' => true
        ]);
    }

    public function fulltextSearch(Request $request)
    {
        $search = $request->input('q');
        $categories = Category::all();

        // If empty search, show all products
        if (!$search) {
            $products = Product::with('category')
                ->orderBy('creation_date', 'desc')
                ->paginate(12)
                ->appends($request->except('page'));
            
            // Return JSON for AJAX requests
            if ($request->wantsJson()) {
                return response()->json([
                    'products' => $products->items(),
                    'total' => $products->total(),
                    'has_more' => $products->hasMorePages()
                ]);
            }
            
            return view('pages.products.index', [
                'products' => $products,
                'categories' => $categories
            ]);
        }

        // Full-text search using tsvector and plainto_tsquery (natural language query parsing)
        $products = Product::with('category')
            ->whereRaw("tsvectors @@ plainto_tsquery('english', ?)", [$search])
            ->orderBy('creation_date', 'desc')
            ->paginate(12)
            ->appends($request->except('page'));

        // Return JSON for AJAX requests
        if ($request->wantsJson()) {
            return response()->json([
                'products' => $products->items(),
                'total' => $products->total(),
                'has_more' => $products->hasMorePages()
            ]);
        }

        return view('pages.products.index', [
            'products' => $products,
            'categories' => $categories,
            'search' => $search,
            'fulltext' => true
        ]);
    }

    public function unifiedSearch(Request $request)
    {
        $search = $request->input('q', '');

         // Empty search returns all products
         if (!$search) {
             return response()->json([
                 'products' => [],
                 'total' => 0,
                 'has_more' => false
             ]);
        }

        if (!$search) {
            $products = Product::with('category')
                ->orderBy('creation_date', 'desc')
                ->limit(12)
                ->get();
            
            return response()->json([
                'products' => $products,
                'total' => $products->count(),
                'has_more' => false
            ]);
        }

        // Check if search is quoted (indicates user wants exact match)
        $isExactMatch = (str_starts_with($search, '"') && str_ends_with($search, '"'));
        
        if ($isExactMatch) {
            // Perform exact match (without the quotes)
            $cleanSearch = trim($search, '"');
            $products = Product::with('category')
                ->where('name', 'ILIKE', $cleanSearch)
                ->orderBy('creation_date', 'desc')
                ->limit(12)
                ->get();
        } else {
            // Try full-text search
            $products = Product::with('category')
                ->whereRaw("tsvectors @@ plainto_tsquery('english', ?)", [$search])
                ->orderBy('creation_date', 'desc')
                ->limit(12)
                ->get();

            // Try keyword search if no full-text results found
            if ($products->isEmpty()) {
                $products = Product::with('category')
                    ->where('name', 'ILIKE', "%{$search}%")
                    ->orWhere('description', 'ILIKE', "%{$search}%")
                    ->orderBy('creation_date', 'desc')
                    ->limit(12)
                    ->get();
            }
        }

        return response()->json([
            'products' => $products,
            'total' => $products->count(),
            'has_more' => false
        ]);
    }
}
