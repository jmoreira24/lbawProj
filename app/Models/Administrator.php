<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Administrator extends Authenticatable
{
    use HasFactory, Notifiable;
    
    // Explicitly define table name
    protected $table = 'administrator';

    // Disable default created_at and updated_at
    public $timestamps = false;

    // Attributes that are mass assignable.
    protected $fillable = [
        'name',
        'email',
        'password',
    ];
    
    // Attributes that should be hidden
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Attributes that should be cast
    protected function casts(): array
    {
        return [
            'password' => 'hashed',  // password must be hashed on set
        ];
    }
}
