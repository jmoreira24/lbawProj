<?php

namespace App\Observers;

use App\Models\Product;
use App\Models\CartItem;
use App\Models\Notification;
use App\Models\CustomerNotification;
use Illuminate\Support\Facades\DB;

class ProductObserver
{
    /**
     * Handle the Product "updated" event.
     * Detect price changes and notify customers who have the product in their cart.
     */
    public function updated(Product $product)
    {
        // Check if the price has changed
        if ($product->isDirty('price')) {
            $oldPrice = $product->getOriginal('price');
            $newPrice = $product->price;
            
            // Only notify if there's an actual change
            if ($oldPrice != $newPrice) {
                $this->notifyCustomersAboutPriceChange($product, $oldPrice, $newPrice);
            }
        }
    }

    /**
     * Notify all customers who have this product in their cart about the price change
     */
    private function notifyCustomersAboutPriceChange(Product $product, $oldPrice, $newPrice)
    {
        // Get unique customer IDs from cart items
        $customerIds = DB::table('shopping_cart_item as sci')
            ->join('shopping_cart as sc', 'sci.shopping_cart_id', '=', 'sc.id')
            ->where('sci.product_id', $product->id)
            ->distinct()
            ->pluck('sc.customer_id');

        if ($customerIds->isEmpty()) {
            return; // No customers have this product in cart
        }

        $priceDifference = $newPrice - $oldPrice;
        $priceChangeType = $priceDifference > 0 ? 'increased' : 'decreased';

        // Create notification for each customer
        foreach ($customerIds as $customerId) {
            // Create the main notification
            $notification = Notification::create([
                'description' => "The price of '{$product->name}' in your cart has {$priceChangeType} from €" . number_format($oldPrice, 2) . " to €" . number_format($newPrice, 2) . ".",
                'creation_date' => now()->toDateString(),
                'is_read' => false,
                'customer_id' => $customerId
            ]);

            // Create the customer-specific notification entry
            CustomerNotification::create([
                'id' => $notification->id,
                'type' => 'product_on_cart_price_change'
            ]);
        }
    }
}
