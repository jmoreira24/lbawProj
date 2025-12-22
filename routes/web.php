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
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\NotificationController;

// Currenty no home page yet, products list page as a subtitute
Route::redirect('/', '/products');


// Product
Route::controller(ProductController::class)->group(function () {
    // List all products with optional category filtering
    Route::get('/products', 'displayProductList')->name('products.index');
    
    // Smart/unified search - real-time AJAX search
    Route::get('/products/api/search', 'unifiedSearch')->name('products.api.search');
    
    // Search products by keyword
    Route::get('/products/search', 'keyword')->name('products.search');
    
    // Exact match search
    Route::get('/products/exact', 'exactMatch')->name('products.exact');
    
    // Full-text search
    Route::get('/products/fulltext', 'fulltextSearch')->name('products.fulltext');
    
    // View details of a product
    Route::get('/products/{product}', 'displayProduct')->name('products.show')->where('product', '[0-9]+');
    
    // Get reviews list for a product (for AJAX reload)
    Route::get('/products/{product}/reviews-list', 'getReviewsList')->name('products.reviews-list')->where('product', '[0-9]+');
});


// Shopping Cart
Route::controller(CartController::class)->group(function () {
    // Display cart
    Route::get('/cart', 'displayCart')->name('cart.index');
    
    // Get cart summary as JSON
    Route::get('/cart/summary', 'cartSummary')->name('cart.summary');
    
    // Add item
    Route::post('/cart/add', 'addItem')->name('cart.add');
    
    // Update quantity
    Route::post('/cart/update', 'updateQuantity')->name('cart.update');
    
    // Remove an item
    Route::post('/cart/remove', 'removeItem')->name('cart.remove');
    
    // Clear all items
    Route::post('/cart/clear', 'clearCart')->name('cart.clear');
});


// Login
Route::controller(LoginController::class)->middleware('guest')->group(function () {
    Route::get('/login', 'showLoginForm')->name('login');
    Route::post('/login', 'authenticate');
});

// Logout
Route::controller(LogoutController::class)->group(function () {
    Route::get('/logout', 'logout')->name('logout');
});

// Registration
Route::controller(RegisterController::class)->middleware('guest')->group(function () {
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

Route::get('/orders', [PurchaseController::class, 'index'])
    ->name('orders.index')
    ->middleware('auth');

Route::get('/orders/{id}', [PurchaseController::class, 'show'])
    ->name('orders.show')
    ->middleware('auth');

// View profile
Route::get('/customer/{id}', [CustomerController::class, 'showProfile'])
    ->name('customer.show')
    ->middleware('auth');

// Edit profile
Route::get('/customer/{id}/edit', [CustomerController::class, 'editProfile'])
    ->name('customer.edit')
    ->middleware('auth');

Route::post('/customer/{id}/edit', [CustomerController::class, 'updateProfile'])
    ->name('customer.update')
    ->middleware('auth');

// Reviews (US14, US41, US51, US52)
Route::controller(ReviewController::class)->group(function () {
    // View reviews for a product (US14)
    Route::get('/products/{productId}/reviews', 'showProductReviews')->name('reviews.product');
    
    // Authenticated user routes
    Route::middleware('auth')->group(function () {
        // Create review form (US41)
        Route::get('/products/{productId}/reviews/create', 'createReview')->name('reviews.create');
        
        // Store review (US41)
        Route::post('/products/{productId}/reviews', 'storeReview')->name('reviews.store');
        
        // Edit review (US51)
        Route::get('/reviews/{reviewId}/edit', 'editReview')->name('reviews.edit');
        
        // Update review (US51)
        Route::put('/reviews/{reviewId}', 'updateReview')->name('reviews.update');
        
        // Delete review (US52)
        Route::delete('/reviews/{reviewId}', 'deleteReview')->name('reviews.delete');
    });
});

// Notifications (US312, US313, US314)
Route::middleware('auth')->prefix('notifications')->name('notifications.')->group(function () {
    Route::get('/', [NotificationController::class, 'index'])->name('index');
    Route::post('/{id}/read', [NotificationController::class, 'markAsRead'])->name('read');
    Route::post('/read-all', [NotificationController::class, 'markAllAsRead'])->name('readAll');
    Route::get('/unread-count', [NotificationController::class, 'getUnreadCount'])->name('unreadCount');
    Route::get('/recent', [NotificationController::class, 'getRecent'])->name('recent');
});

// Admin Routes (protected by IsAdmin middleware)
Route::middleware('isAdmin')->prefix('admin')->name('admin.')->group(function () {
    Route::controller(AdminController::class)->group(function () {
        Route::get('/customers', 'listCustomer')->name('customers.index');
        Route::get('/customers/create', 'createCustomer')->name('customers.create');
        Route::post('/customers', 'storeCustomer')->name('customers.store');
        Route::get('/customers/{id}', 'showCustomer')->name('customers.show');
        Route::get('/customers/{id}/edit', 'editCustomer')->name('customers.edit');
        Route::put('/customers/{id}', 'updateCustomer')->name('customers.update');
        Route::post('/customers/{id}/toggle-block', 'toggleBlock')->name('customers.toggleBlock');
    });
});
