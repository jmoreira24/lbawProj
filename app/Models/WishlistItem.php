<?php

<<<<<<< HEAD

=======
>>>>>>> notifications
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WishlistItem extends Model
{
    protected $table = 'wishlist_item';
<<<<<<< HEAD
    public $timestamps = false;

    protected $fillable = [
        'wishlist_id',
        'product_id'
    ];

=======
    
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
    
>>>>>>> notifications
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
