<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BuyerNotification extends Model
{
    public $timestamps = false;

    protected $table = 'buyer_notification';

    protected $fillable = [
        'id',
        'type'
    ];

    public function notification(): BelongsTo
    {
        return $this->belongsTo(Notification::class, 'id');
    }
}
