<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CardController;
use App\Http\Controllers\ItemController;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LogoutController;

// Home
Route::redirect('/', '/products');

// Products List
Route::controller(ProductController::class)->group(function () {
    Route::get('/products', 'index')->name('products.index');
});

/*
// Cards (authentication required)
Route::middleware('auth')->controller(CardController::class)->group(function () {
    Route::get('/cards', 'index')->name('cards.index');
    Route::get('/cards/{card}', 'show')->name('cards.show');
});


// API (authentication required)
Route::middleware('auth')->controller(CardController::class)->group(function () {
    Route::post('/api/cards', 'store');              // create card
    Route::delete('/api/cards/{card}', 'destroy');   // delete card
});

Route::middleware('auth')->controller(ItemController::class)->group(function () {
    Route::post('/api/cards/{card}/items', 'store'); // add item to card
    Route::patch('/api/items/{item}', 'update');     // update item
    Route::delete('/api/items/{item}', 'destroy');   // delete item
});
*/


// Authentication
Route::controller(LoginController::class)->group(function () {
    Route::get('/login', 'showLoginForm')->name('login');
    Route::post('/login', 'authenticate');
});

Route::controller(LogoutController::class)->group(function () {
    Route::get('/logout', 'logout')->name('logout');
});

Route::controller(RegisterController::class)->group(function () {
    Route::get('/register', 'showRegistrationForm')->name('register');
    Route::post('/register', 'register');
});

//Checkout
Route::get('/checkout', [CheckoutController::class, 'showForm'])
    ->name('checkout.form')
    ->middleware('auth');

Route::post('/checkout', [CheckoutController::class, 'placeOrder'])
    ->name('checkout.place')
    ->middleware('auth');

Route::get('/orders', [PurchaseController::class, 'index'])
    ->name('orders.index')
    ->middleware('auth');

//View Profile
Route::get('/profile', [App\Http\Controllers\CustomerController::class, 'showProfile'])
    ->name('profile.show')
    ->middleware('auth');

//Edit Profile
Route::get('/profile/edit', [CustomerController::class, 'editProfile'])
    ->name('profile.edit')
    ->middleware('auth');

Route::post('/profile/edit', [CustomerController::class, 'updateProfile'])
    ->name('profile.update')
    ->middleware('auth');

