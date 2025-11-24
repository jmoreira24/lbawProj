<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Customer extends Authenticatable
{
    public $timestamps = false;
    protected $table = "customer";
    
    protected $fillable = [
        'name',
        'email',
        'password',
        'image_url'
    ];
    
    protected $hidden = [
        'password',
        'remember_token',
    ];
    
    protected $casts = [
        'registration_date' => 'date',
        'is_blocked' => 'boolean'
    ];
}