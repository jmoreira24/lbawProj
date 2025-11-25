<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\CustomerController;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\AdminController;

// Currenty no home page yet, products list page as a subtitute
Route::redirect('/', '/products');


// Product
Route::controller(ProductController::class)->group(function () {
    // List all products with optional category filtering
    Route::get('/products', 'index')->name('products.index');
    
    // Search products by keyword
    Route::get('/products/search', 'search')->name('products.search');
    
    // Exact match search
    Route::get('/products/exact', 'exact')->name('products.exact');
    
    // Full-text search
    Route::get('/products/fulltext', 'fulltext')->name('products.fulltext');
    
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

// Checkout form
Route::get('/checkout', [CheckoutController::class, 'showForm'])
    ->name('checkout.form')
    ->middleware('auth');

// Place order
Route::post('/checkout', [CheckoutController::class, 'placeOrder'])
    ->name('checkout.place')
    ->middleware('auth');

Route::get('/purchases', [PurchaseController::class, 'index'])
    ->name('purchases.index')
    ->middleware('auth');

// View profile
Route::get('/profile', [CustomerController::class, 'showProfile'])
    ->name('profile.show')
    ->middleware('auth');

// Edit profile
Route::get('/profile/edit', [CustomerController::class, 'editProfile'])
    ->name('profile.edit')
    ->middleware('auth');

// Update profile
Route::post('/profile/edit', [CustomerController::class, 'updateProfile'])
    ->name('profile.update')
    ->middleware('auth');

// Admin Authentication
Route::controller(AdminLoginController::class)->group(function () {
    Route::get('/admin/login', 'showLoginForm')->name('admin.login.form');
    Route::post('/admin/login', 'authenticate')->name('admin.login');
});

// Admin Routes (authentication + admin middleware required)
Route::middleware('isAdmin')->prefix('admin')->name('admin.')->group(function () {
    Route::controller(AdminController::class)->group(function () {
        Route::get('/customers', 'index')->name('customers.index');
        Route::get('/customers/create', 'create')->name('customers.create');
        Route::post('/customers', 'store')->name('customers.store');
        Route::get('/customers/{id}', 'show')->name('customers.show');
        Route::get('/customers/{id}/edit', 'edit')->name('customers.edit');
        Route::put('/customers/{id}', 'update')->name('customers.update');
        Route::post('/customers/{id}/toggle-block', 'toggleBlock')->name('customers.toggleBlock');
    });
});
