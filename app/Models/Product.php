<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Product extends Model
{
    public $timestamps = false;
    
    protected $table = "product";
    
    protected $fillable = [
        'name',
        'price',
        'stock',
        'description',
        'image_url',
        'category_id',
        'creation_date'
    ];
    
    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer',
        'creation_date' => 'date'
    ];

    protected static function boot()
    {
        parent::boot();

        static::updated(function ($product) {
            // Notify wishlist customers when product becomes available (stock goes from 0 to positive)
            if ($product->isDirty('stock') && $product->stock > 0 && $product->getOriginal('stock') <= 0) {
                $wishlistItems = WishlistItem::where('product_id', $product->id)
                    ->with('wishlist.customer')
                    ->get();

                foreach ($wishlistItems as $item) {
                    $customer = $item->wishlist->customer;

                    $notification = Notification::create([
                        'customer_id' => $customer->id,
                        'description' => ucfirst($product->name) . ' is now available in stock!',
                        'is_read' => false
                    ]);

                    CustomerNotification::create([
                        'id' => $notification->id,
                        'type' => 'product_in_wishlist_available'
                    ]);
                }
            }

            // Notify cart customers when price changes
            if ($product->isDirty('price')) {
                $oldPrice = $product->getOriginal('price');
                $newPrice = $product->price;
                
                // Get all shopping cart items containing this product
                $cartItems = ShoppingCartItem::where('product_id', $product->id)
                    ->with('shoppingCart.customer')
                    ->get();

                foreach ($cartItems as $cartItem) {
                    $customer = $cartItem->shoppingCart->customer;
                    
                    $priceDirection = $newPrice > $oldPrice ? 'increased' : 'decreased';
                    $description = "Price of {$product->name} in your cart has {$priceDirection} from €" . 
                        number_format($oldPrice, 2) . " to €" . number_format($newPrice, 2);

                    $notification = Notification::create([
                        'customer_id' => $customer->id,
                        'description' => $description,
                        'is_read' => false
                    ]);

                    CustomerNotification::create([
                        'id' => $notification->id,
                        'type' => 'product_on_cart_price_change'
                    ]);
                }
            }
        });
    }
    
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}
