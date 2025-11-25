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

// Currenty no home page yet, products list page as a subtitute
Route::redirect('/', '/products');


// Cards (authentication required)
Route::middleware('auth')->controller(CardController::class)->group(function () {

    Route::get('/cards', 'index')->name('cards.index');

    // FULL-TEXT SEARCH ROUTE (us19)
    Route::get('/cards/search', 'search')->name('cards.search');

    // KEYWORD FILTER SEARCH ROUTE (US17)
    Route::get('/cards/filter', 'filter')->name('cards.filter');

    // exact match filter route (US18)
    Route::get('/cards/exact', 'exact')->name('cards.exact');

    // IMPORTANT: LAST
    Route::get('/cards/{card}', 'show')->name('cards.show');

// Product
Route::controller(ProductController::class)->group(function () {
    // List all products with optional category filtering
    Route::get('/products', 'index')->name('products.index');
    
    // View details of a product
    Route::get('/products/{product}', 'show')->name('products.show');
});


// API (authentication required)
Route::middleware('auth')->controller(CardController::class)->group(function () {
    Route::post('/api/cards', 'store');
    Route::delete('/api/cards/{card}', 'destroy');
});

Route::middleware('auth')->controller(ItemController::class)->group(function () {
    Route::post('/api/cards/{card}/items', 'store');
    Route::patch('/api/items/{item}', 'update');
    Route::delete('/api/items/{item}', 'destroy');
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


// Checkout
Route::get('/checkout', [CheckoutController::class, 'showForm'])
    ->name('checkout.form')
    ->middleware('auth');

Route::post('/checkout', [CheckoutController::class, 'placeOrder'])
    ->name('checkout.place')
    ->middleware('auth');

Route::get('/purchases', [PurchaseController::class, 'index'])
    ->name('purchases.index')
    ->middleware('auth');

// View Profile
Route::get('/profile', [CustomerController::class, 'showProfile'])
    ->name('profile.show')
    ->middleware('auth');

// Edit Profile
Route::get('/profile/edit', [CustomerController::class, 'editProfile'])
    ->name('profile.edit')
    ->middleware('auth');

Route::post('/profile/edit', [CustomerController::class, 'updateProfile'])
    ->name('profile.update')
    ->middleware('auth');

