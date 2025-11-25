<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CardController;
use App\Http\Controllers\ItemController;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LogoutController;

// Home
Route::redirect('/', '/login');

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
});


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
