<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\WishlistController;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\UserManagementController;

// Currenty no home page yet, products list page as a subtitute
Route::redirect('/', '/products');

// About Us page
Route::view('/about', 'pages.about')->name('about');

// Contact Us page
Route::view('/contact', 'pages.contact')->name('contact');

//main features
Route::view('/features', 'pages.features')->name('features');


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

// Forgot Password
Route::controller(ForgotPasswordController::class)->middleware('guest')->group(function () {
    Route::get('/forgot-password', 'showLinkRequestForm')->name('password.request');
    Route::post('/forgot-password', 'sendResetLinkEmail')->name('password.email');
    Route::get('/reset-password/{token}', 'showResetForm')->name('password.reset');
    Route::post('/reset-password', 'reset')->name('password.update');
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

//Delete my account
Route::middleware('auth')->delete('/profile', [CustomerController::class, 'deleteAccount'])
    ->name('customer.delete');

// Wishlist
Route::middleware('auth')->group(function () {
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/add', [WishlistController::class, 'add'])->name('wishlist.add');
    Route::post('/wishlist/remove', [WishlistController::class, 'remove'])->name('wishlist.remove');
    Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
});

// Notifications
Route::middleware('auth')->prefix('notifications')->name('notifications.')->group(function () {
    Route::get('/', [NotificationController::class, 'index'])->name('index');
    Route::post('/{id}/read', [NotificationController::class, 'markAsRead'])->name('markAsRead');
    Route::post('/read-all', [NotificationController::class, 'markAllAsRead'])->name('markAllAsRead');
    Route::get('/unread-count', [NotificationController::class, 'getUnreadCount'])->name('unreadCount');
});


// Admin Authentication
Route::controller(AdminLoginController::class)->group(function () {
    Route::get('/admin/login', 'showLoginForm')->name('admin.login.form');
    Route::post('/admin/login', 'authenticate')->name('admin.login');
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
        Route::delete('/customers/{id}', 'destroyCustomer')->name('customers.destroy');
    });
    
    // Product Management
    Route::controller(AdminController::class)->prefix('products')->name('products.')->group(function () {
        Route::get('/', 'listProducts')->name('index');
        Route::get('/create', 'createProduct')->name('create');
        Route::post('/', 'storeProduct')->name('store');
        Route::get('/{id}/edit', 'editProduct')->name('edit');
        Route::put('/{id}', 'updateProduct')->name('update');
        Route::delete('/{id}', 'destroyProduct')->name('destroy');
    });
    
    // Category Management
    Route::controller(AdminController::class)->prefix('categories')->name('categories.')->group(function () {
        Route::get('/', 'listCategories')->name('index');
        Route::get('/create', 'createCategory')->name('create');
        Route::post('/', 'storeCategory')->name('store');
        Route::get('/{id}/edit', 'editCategory')->name('edit');
        Route::put('/{id}', 'updateCategory')->name('update');
        Route::delete('/{id}', 'destroyCategory')->name('destroy');
    });

    // Order Management
    Route::controller(AdminController::class)->prefix('orders')->name('orders.')->group(function () {
        Route::get('/', 'listOrders')->name('index');
        Route::post('/{id}/status', 'updateOrderStatus')->name('updateStatus');
    });
});
