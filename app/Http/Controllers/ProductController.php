<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;

use Illuminate\Http\Request;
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
}
