<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use App\Models\Review;
use App\Models\Wishlist;
use App\Policies\ReviewPolicy;
use App\Policies\WishlistPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Event;
use App\Events\ProductAvailableNotification;
use App\Listeners\NotifyWishlistCustomersOfAvailability;

class AppServiceProvider extends ServiceProvider
{
    protected $listen = [
        ProductAvailableNotification::class => [
            NotifyWishlistCustomersOfAvailability::class,
        ],
    ];

    public function register(): void
    {
    }

    public function boot(): void
    {
        Paginator::useBootstrap();

        Gate::policy(Review::class, ReviewPolicy::class);
        Gate::policy(Wishlist::class, WishlistPolicy::class);

        Event::listen(
            ProductAvailableNotification::class,
            NotifyWishlistCustomersOfAvailability::class
        );
    }
}
