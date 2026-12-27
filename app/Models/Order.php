<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use HasFactory;

    public const STATUS_NEW = 'new';
    public const STATUS_PROCESSING = 'processing';
    public const STATUS_SHIPPED = 'shipped';
    public const STATUS_DELIVERED = 'deliverd'; // matches legacy DB enum
    public const STATUS_CANCELED = 'canceled';

    public const STATUS_LABELS = [
        self::STATUS_NEW => 'New',
        self::STATUS_PROCESSING => 'Processing',
        self::STATUS_SHIPPED => 'Shipped',
        self::STATUS_DELIVERED => 'Delivered',
        self::STATUS_CANCELED => 'Canceled',
    ];

    protected $fillable = [
        'user_id',
        'subtotal',
        'discount_amount',
        'coupon_id',
        'coupon_code',
        'grand_total',
        'payment_method',
        'payment_status',
        'payment_reference',
        'payment_payload',
        'status',
        'currency',
        'shipping_amount',
        'shipping_zone_id',
        'shiping_method',
        'shipping_method',
        'notes',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'grand_total' => 'decimal:2',
        'shipping_amount' => 'decimal:2',
        'payment_payload' => 'array',
    ];

    // Backward-compatible alias for legacy `shiping_method` column
    public function getShippingMethodAttribute(): ?string
    {
        return $this->attributes['shiping_method'] ?? null;
    }

    public function setShippingMethodAttribute(?string $value): void
    {
        $this->attributes['shiping_method'] = $value;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function address(): HasOne
    {
        return $this->hasOne(Address::class);
    }

    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class);
    }

    public function shippingZone(): BelongsTo
    {
        return $this->belongsTo(ShippingZone::class);
    }
}
