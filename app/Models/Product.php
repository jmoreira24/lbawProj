<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
        'category_id'
    ];
    
    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer',
        'creation_date' => 'date'
    ];
    
    // get the category product belongs to
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
