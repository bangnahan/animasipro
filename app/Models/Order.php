<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Order extends Model
{
    public const PENDING = 'pending';
    public const PAID = 'paid';
    public const EXPIRED = 'expired';
    public const FAILED = 'failed';
    public const REFUND = 'refund';
    public const ERROR = 'error';

    protected $guarded = ['id'];

    protected $hidden = ['ip', 'user_agent', 'fbp', 'fbc'];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'paid_at' => 'datetime',
            'expires_at' => 'datetime',
            'instructions' => 'array',
            'needs_review' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'merchant_ref';
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function capiEvents(): HasMany
    {
        return $this->hasMany(CapiEvent::class);
    }

    public function emailLogs(): HasMany
    {
        return $this->hasMany(EmailLog::class);
    }

    public function isPaid(): bool
    {
        return $this->status === self::PAID;
    }

    public function purchaseEventId(): string
    {
        return 'purchase-'.$this->merchant_ref;
    }

    /** Format AP-YYYYMMDD-XXXX (XXXX = 4 karakter acak huruf besar/angka). */
    public static function generateMerchantRef(): string
    {
        do {
            $ref = 'AP-'.now()->format('Ymd').'-'.Str::upper(Str::random(4));
        } while (static::where('merchant_ref', $ref)->exists());

        return $ref;
    }
}
