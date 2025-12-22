<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WishlistItem extends Model
{
    protected $table = 'wishlist_item';
    
    public $timestamps = false;
    public $incrementing = false;
    
    protected $primaryKey = ['wishlist_id', 'product_id'];
    
    protected $fillable = [
        'wishlist_id',
        'product_id',
    ];
    
    public function wishlist()
    {
        return $this->belongsTo(Wishlist::class);
    }
    
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
