<?php

namespace App\Listeners;

use App\Events\ProductAvailableNotification;
use App\Models\Notification;
use App\Models\WishlistItem;

class NotifyWishlistCustomersOfAvailability
{
    public function handle(ProductAvailableNotification $event): void
    {
        $product = $event->product;

        if ($product->stock <= 0) {
            return;
        }

        $wishlistItems = WishlistItem::where('product_id', $product->id)
            ->with('wishlist.customer')
            ->get();

        foreach ($wishlistItems as $item) {
            $customer = $item->wishlist->customer;

            Notification::create([
                'customer_id' => $customer->id,
                'type' => 'product_available',
                'title' => $product->name,
                'message' => ucfirst($product->name) . ' is now available in stock!',
                'data' => json_encode(['product_id' => $product->id]),
                'read' => false
            ]);
        }
    }
}
