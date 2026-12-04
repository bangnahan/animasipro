<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MemberWebhookLog extends Model
{
    protected $fillable = ['order_id', 'event', 'status', 'http_status', 'response', 'attempts', 'sent_at'];

    protected $casts = [
        'sent_at' => 'datetime',
        'http_status' => 'integer',
        'attempts' => 'integer',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
