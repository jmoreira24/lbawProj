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
        
        // Order by newest first
        $query->orderBy('creation_date', 'desc');
        
        $products = $query->paginate(12);
        $categories = Category::all();
        
        return view('pages.products.index', [
            'products' => $products,
            'categories' => $categories
        ]);
    }
}