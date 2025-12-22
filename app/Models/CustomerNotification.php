<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerNotification extends Model
{
    protected $table = 'customer_notification';
    
    public $timestamps = false;
    public $incrementing = false;
    
    protected $fillable = [
        'id',
        'type',
    ];
    
    public function notification()
    {
        return $this->belongsTo(Notification::class, 'id', 'id');
    }
}
