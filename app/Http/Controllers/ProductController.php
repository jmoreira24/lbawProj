<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;

use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Display a list of products
     */
    public function index(Request $request): View
    {
        $query = Product::with('category');

        // Filter by category if provided
        if ($request->filled('category')) {
            $query->where('category_id', $request->input('category'));
        }

        // Order by newest first
        $query->orderBy('creation_date', 'desc');

        $products = $query->paginate(12)->appends($request->except('page'));
        $categories = Category::all();

        return view('pages.products.index', [
            'products' => $products,
            'categories' => $categories
        ]);
    }

    /**
     * Display a specific product's details.
     */
    public function show(Product $product): View
    {
        $product->load('category');

        return view('pages.products.show', [
            'product' => $product
        ]);
    }
}