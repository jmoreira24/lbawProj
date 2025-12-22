<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wishlist extends Model
{
    protected $table = 'wishlist';
    
    public $timestamps = false;
    
    protected $fillable = [
        'customer_id',
    ];
    
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
    
    public function items()
    {
        return $this->hasMany(WishlistItem::class);
    }
    
    public function products()
    {
        return $this->belongsToMany(Product::class, 'wishlist_item', 'wishlist_id', 'product_id');
    }
}
