<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccessCode extends Model
{
    protected $fillable = ['code', 'batch', 'order_id', 'assigned_at', 'used_at'];

    protected $casts = [
        'assigned_at' => 'datetime',
        'used_at' => 'datetime',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
