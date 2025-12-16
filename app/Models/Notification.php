<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    public $timestamps = false;

    protected $table = 'notification';

    protected $fillable = [
        'description',
        'creation_date',
        'is_read',
        'customer_id'
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'creation_date' => 'date',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function customerNotification()
    {
        return $this->hasOne(CustomerNotification::class, 'id');
    }

    public function buyerNotification()
    {
        return $this->hasOne(BuyerNotification::class, 'id');
    }

    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeRecent($query)
    {
        return $query->orderBy('creation_date', 'desc');
    }
}
