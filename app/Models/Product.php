<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'compare_price' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public static function current(): self
    {
        return static::query()->where('is_active', true)->orderBy('id')->firstOrFail();
    }

    public function memberUrl(): string
    {
        return $this->member_url ?: (string) config('services.animasipro.member_url');
    }
}
