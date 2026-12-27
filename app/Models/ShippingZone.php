<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ShippingZone extends Model
{
    use HasFactory;

    protected $fillable = [
        'governorate',
        'governorate_ar',
        'shipping_fee',
        'free_shipping_threshold',
        'estimated_days',
        'is_active',
    ];

    protected $casts = [
        'shipping_fee' => 'decimal:2',
        'free_shipping_threshold' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function calculateShippingFee(float $subtotal): float
    {
        $threshold = $this->free_shipping_threshold ?? StoreSetting::freeShippingThreshold();

        if ($threshold !== null && (float) $threshold > 0 && $subtotal >= (float) $threshold) {
            return 0.0;
        }

        return round((float) $this->shipping_fee, 2);
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->governorate_ar
            ? "{$this->governorate_ar} ({$this->governorate})"
            : $this->governorate;
    }
}
