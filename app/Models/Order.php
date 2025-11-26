<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    public $timestamps = false;
    
    protected $table = 'order';

    protected $fillable = ['customer_id', 'status', 'total_price'];

    protected $casts = [
        'creation_date' => 'date',  // Cast creation_date to date instance
    ];

    // Get customer who placed this order
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    // Get all items from order
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
