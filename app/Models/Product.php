<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use App\Events\ProductAvailableNotification;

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
            if ($product->isDirty('stock') && $product->stock > 0 && $product->getOriginal('stock') <= 0) {
                ProductAvailableNotification::dispatch($product);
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
