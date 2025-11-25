<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    // Disable automatic timestamp
    public $timestamps = false;
    
    // Explicitly define table name
    protected $table = "category";
    
    // Define attributes to be assigned
    protected $fillable = ['name'];
    
    // Get all products in category
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
