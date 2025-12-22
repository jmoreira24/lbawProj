<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $table = 'notification';
    
    public $timestamps = false;
    
    protected $fillable = [
        'description',
        'creation_date',
        'is_read',
        'customer_id',
    ];
    
    protected $casts = [
        'creation_date' => 'date',
        'is_read' => 'boolean',
    ];
    
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
    
    public function buyerNotification()
    {
        return $this->hasOne(BuyerNotification::class, 'id', 'id');
    }
    
    public function customerNotification()
    {
        return $this->hasOne(CustomerNotification::class, 'id', 'id');
    }
    
    public function getTypeAttribute()
    {
        if ($this->buyerNotification) {
            return $this->buyerNotification->type;
        }
        if ($this->customerNotification) {
            return $this->customerNotification->type;
        }
        return null;
    }
}
