<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    // Disable automatic timestamp
    public $timestamps = false;
    
    // Explicitly define table name
    protected $table = "product";
    
    // Define attributes to be assigned
    protected $fillable = [
        'name',
        'price',
        'stock',
        'description',
        'image_url',
        'category_id'
    ];
    
    // Define casting of attributes when retrieved
    protected $casts = [
        'price' => 'decimal:2',      // price to decimal with 2 places
        'stock' => 'integer',         // stock to an integer
        'creation_date' => 'date'     // creation_date to a date instance
    ];
    
    // Get the category product belongs to
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
