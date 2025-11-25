<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProductController extends Controller
{
    // Displays all products with optional filtering by category
    public function index(Request $request): View
    {
        // Start query for products with their category relationship
        $query = Product::with('category');

        // Filter by category if provided
        if ($request->filled('category')) {
            $query->where('category_id', $request->input('category'));
        }

        // Order products by creation date in descending order (newest first)
        $query->orderBy('creation_date', 'desc');

        // Paginate 12 results per page (6 per row, 2 rows)
        $products = $query->paginate(12)->appends($request->except('page'));
        
        // Retrieve all categories
        $categories = Category::all();

        // Return the products index view with paginated products and categories
        return view('pages.products.index', [
            'products' => $products,
            'categories' => $categories
        ]);
    }

    // Display a product's details
    public function show(Product $product): View
    {
        $product->load('category');

        return view('pages.products.show', [
            'product' => $product
        ]);
    }

    /**
     * Keyword/Filter search for products (US17)
     */
    public function search(Request $request): View
    {
        $search = $request->input('q');
        $categories = Category::all();

        // If empty search, show all products
        if (!$search) {
            $products = Product::with('category')
                ->orderBy('creation_date', 'desc')
                ->paginate(12)
                ->appends($request->except('page'));
            
            return view('pages.products.index', [
                'products' => $products,
                'categories' => $categories
            ]);
        }

        // Basic keyword search - partial match using ILIKE on name and description
        $products = Product::with('category')
            ->where('name', 'ILIKE', "%{$search}%")
            ->orWhere('description', 'ILIKE', "%{$search}%")
            ->orderBy('creation_date', 'desc')
            ->paginate(12)
            ->appends($request->except('page'));

        return view('pages.products.index', [
            'products' => $products,
            'categories' => $categories,
            'search' => $search
        ]);
    }

    /**
     * Exact match search for products (US18)
     */
    public function exact(Request $request): View
    {
        $query = Product::with('category');
        $search = $request->input('q');
        $categories = Category::all();

        // If empty search, show all products
        if (!$search) {
            $query->orderBy('creation_date', 'desc');
            $products = $query->paginate(12)->appends($request->except('page'));
            
            return view('pages.products.index', [
                'products' => $products,
                'categories' => $categories
            ]);
        }

        // Exact match search
        $query->where('name', '=', $search);

        $products = $query->orderBy('creation_date', 'desc')->paginate(12)->appends($request->except('page'));

        return view('pages.products.index', [
            'products' => $products,
            'categories' => $categories,
            'search' => $search,
            'exact' => true
        ]);
    }

    /**
     * Full-text search for products (US19)
     */
    public function fulltext(Request $request): View
    {
        $search = $request->input('q');
        $categories = Category::all();

        // If empty search, show all products
        if (!$search) {
            $products = Product::with('category')
                ->orderBy('creation_date', 'desc')
                ->paginate(12)
                ->appends($request->except('page'));
            
            return view('pages.products.index', [
                'products' => $products,
                'categories' => $categories
            ]);
        }

        // Full-text search using PostgreSQL tsvector
        $products = Product::with('category')
            ->whereRaw("tsvectors @@ plainto_tsquery('english', ?)", [$search])
            ->orderBy('creation_date', 'desc')
            ->paginate(12)
            ->appends($request->except('page'));

        return view('pages.products.index', [
            'products' => $products,
            'categories' => $categories,
            'search' => $search,
            'fulltext' => true
        ]);
    }
}
