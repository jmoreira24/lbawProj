<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use App\Models\Review;
use App\Models\Wishlist;
use App\Models\Administrator;
use App\Policies\ReviewPolicy;
use App\Policies\WishlistPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        Paginator::useBootstrap();

        Gate::policy(Review::class, ReviewPolicy::class);
        Gate::policy(Wishlist::class, WishlistPolicy::class);

        // Admin authorization gate
        Gate::define('admin-access', function () {
            $user = Auth::guard('admin')->user();
            return $user && $user instanceof Administrator;
        });
    }
}
