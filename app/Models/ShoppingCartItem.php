<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShoppingCartItem extends Model
{
    public $timestamps = false;
    public $incrementing = false;

    protected $table = 'shopping_cart_item';

    protected $fillable = [
        'shopping_cart_id',
        'product_id',
        'quantity',
    ];

    protected $primaryKey = null;

    public function shoppingCart(): BelongsTo
    {
        return $this->belongsTo(ShoppingCart::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getLineTotalAttribute(): float
    {
        return $this->product->price * $this->quantity;
    }
}
