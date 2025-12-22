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
    
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Get all customers who have this product in their wishlist
     */
    public function getCustomersWithProductInWishlist()
    {
        return DB::table('wishlist_item')
            ->join('wishlist', 'wishlist_item.wishlist_id', '=', 'wishlist.id')
            ->where('wishlist_item.product_id', $this->id)
            ->pluck('wishlist.customer_id');
    }

    /**
     * Get all customers who have this product in their cart
     */
    public function getCustomersWithProductInCart()
    {
        return DB::table('shopping_cart_item')
            ->join('shopping_cart', 'shopping_cart_item.shopping_cart_id', '=', 'shopping_cart.id')
            ->where('shopping_cart_item.product_id', $this->id)
            ->pluck('shopping_cart.customer_id');
    }
}
