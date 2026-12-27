<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class StoreSetting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'group',
        'label',
    ];

    protected static function booted(): void
    {
        static::saved(fn (StoreSetting $s) => Cache::forget("store_setting:{$s->key}"));
        static::deleted(fn (StoreSetting $s) => Cache::forget("store_setting:{$s->key}"));
    }

    public static function getValue(string $key, mixed $default = null): mixed
    {
        try {
            if (! Schema::hasTable('store_settings')) {
                return $default;
            }

            return Cache::remember("store_setting:{$key}", 3600, function () use ($key, $default) {
                $record = static::where('key', $key)->first();

                return $record ? $record->value : $default;
            });
        } catch (\Throwable) {
            return $default;
        }
    }

    public static function freeShippingThreshold(): float
    {
        return (float) static::getValue(
            'free_shipping_threshold',
            config('cosmetics.free_shipping_threshold', 1500)
        );
    }

    public static function newsletterWelcomeCoupon(): ?string
    {
        $code = static::getValue('newsletter_welcome_coupon_code', 'WELCOME10');

        return $code ? strtoupper(trim((string) $code)) : null;
    }
}
