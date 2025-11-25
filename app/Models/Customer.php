<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Authenticatable
{
    // Disable automatic timestamp
    public $timestamps = false;
    
    // Explicitly define table name
    protected $table = "customer";
    
    // Define attributes to be assigned
    protected $fillable = [
        'name',
        'email',
        'password',
        'image_url'
    ];
    
    // Define which attributes should not be exposed in API responses
    protected $hidden = [
        'password',
        'remember_token',
    ];
    
    // Define casting of attributes when retrieved
    protected $casts = [
        'registration_date' => 'date',     // registration_date to date instance
        'is_blocked' => 'boolean'          // is_blocked to boolean
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
