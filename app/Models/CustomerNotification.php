<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerNotification extends Model
{
    public $timestamps = false;
    public $incrementing = false;

    protected $table = 'customer_notification';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'type'
    ];

    public function notification(): BelongsTo
    {
        return $this->belongsTo(Notification::class, 'id');
    }
}
