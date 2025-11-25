<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Authenticatable
{
    use HasFactory, Notifiable;

    // Disable default created_at and updated_at timestamps
    public $timestamps = false;

    // Specify the table name
    protected $table = 'customer';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'image_url',
        'registration_date',
        'is_blocked',
    ];

    /**
     * The attributes that should be hidden when serializing.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'registration_date' => 'date',
            'is_blocked' => 'boolean',
        ];
    }

    /**
     * Scope to filter only non-blocked customers.
     */
    public function scopeActive($query)
    {
        return $query->where('is_blocked', false);
    }

    /**
     * Scope to filter only blocked customers.
     */
    public function scopeBlocked($query)
    {
        return $query->where('is_blocked', true);
    }

    /**
     * Get orders for this customer.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
