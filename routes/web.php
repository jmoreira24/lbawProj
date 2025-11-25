<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LogoutController;

// Currenty no home page yet, products list page as a subtitute
Route::redirect('/', '/products');


// Product
Route::controller(ProductController::class)->group(function () {
    // List all products with optional category filtering
    Route::get('/products', 'index')->name('products.index');
    
    // View details of a product
    Route::get('/products/{product}', 'show')->name('products.show');
});


// Shopping Cart
Route::controller(CartController::class)->group(function () {
    // Display cart
    Route::get('/cart', 'index')->name('cart.index');
    
    // Get cart summary as JSON
    Route::get('/cart/summary', 'summary')->name('cart.summary');
    
    // Add item
    Route::post('/cart/add', 'add')->name('cart.add');
    
    // Update quantity
    Route::post('/cart/update', 'update')->name('cart.update');
    
    // Remove an item
    Route::post('/cart/remove', 'remove')->name('cart.remove');
    
    // Clear all items
    Route::post('/cart/clear', 'clear')->name('cart.clear');
});


// Login
Route::controller(LoginController::class)->group(function () {
    Route::get('/login', 'showLoginForm')->name('login');
    Route::post('/login', 'authenticate');
});

// Logout
Route::controller(LogoutController::class)->group(function () {
    Route::get('/logout', 'logout')->name('logout');
});

// Registration
Route::controller(RegisterController::class)->group(function () {
    Route::get('/register', 'showRegistrationForm')->name('register');
    Route::post('/register', 'register');
});
