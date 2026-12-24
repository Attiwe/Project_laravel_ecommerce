<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'grand_total',
        'payment_method',
        'payment_status',
        'status',
        'currency',
        'shipping_amount',
        'shiping_method',
        'notes',
        'stock_restored_at',
    ];

    protected function casts(): array
    {
        return [
            'grand_total' => 'decimal:2',
            'shipping_amount' => 'decimal:2',
            'stock_restored_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::updated(function (Order $order): void {
            if (
                $order->wasChanged('status')
                && $order->status === 'canceled'
                && $order->stock_restored_at === null
            ) {
                DB::transaction(function () use ($order): void {
                    $lockedOrder = self::query()->lockForUpdate()->find($order->id);

                    if (! $lockedOrder || $lockedOrder->stock_restored_at !== null) {
                        return;
                    }

                    foreach ($lockedOrder->items()->get() as $item) {
                        Product::query()->whereKey($item->product_id)->increment('in_stock', $item->quantity);
                    }

                    $lockedOrder->forceFill(['stock_restored_at' => now()])->saveQuietly();
                });
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function address()
    {
        return $this->hasOne(Address::class);
    }
}
