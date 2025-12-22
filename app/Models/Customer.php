<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Authenticatable
{
    use HasFactory, Notifiable;

    public $timestamps = false;

    protected $table = 'customer';

    protected $fillable = [
        'name',
        'email',
        'password',
        'image_url',
        'registration_date',
        'is_blocked',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'registration_date' => 'date',
            'is_blocked' => 'boolean',
            'password' => 'hashed',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('is_blocked', false);
    }

    public function scopeBlocked($query)
    {
        return $query->where('is_blocked', true);
    }

    // Get orders for customer.
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    // Get reviews by customer.
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}
