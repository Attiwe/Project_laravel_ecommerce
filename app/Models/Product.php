<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'brand_id',
        'name',
        'slug',
        'sku',
        'barcode',
        'images',
        'descriptian',
        'description',
        'size',
        'ingredients',
        'skin_type',
        'hair_type',
        'usage_instructions',
        'warnings',
        'price',
        'original_price',
        'selling_price',
        'discount_percentage',
        'is_active',
        'is_featured',
        'is_trending',
        'is_daily_essential',
        'in_stock',
        'low_stock_threshold',
        'on_sale',
        'views_count',
    ];

    protected $casts = [
        'images' => 'array',
        'price' => 'decimal:2',
        'original_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'discount_percentage' => 'decimal:2',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'is_trending' => 'boolean',
        'is_daily_essential' => 'boolean',
        'in_stock' => 'integer',
        'low_stock_threshold' => 'integer',
        'on_sale' => 'boolean',
        'views_count' => 'integer',
    ];

    protected static function booted(): void
    {
        static::saving(function (Product $product) {
            // Keep original_price, selling_price, price, and discount_percentage consistent
            if ($product->original_price !== null && $product->selling_price !== null && $product->original_price > 0) {
                if ($product->selling_price < $product->original_price) {
                    $discount = (($product->original_price - $product->selling_price) / $product->original_price) * 100;
                    $product->discount_percentage = round($discount, 2);
                    $product->on_sale = true;
                } else {
                    $product->discount_percentage = 0;
                    $product->on_sale = false;
                }
                $product->price = $product->selling_price;
            } elseif ($product->price !== null) {
                $product->original_price = $product->original_price ?? $product->price;
                $product->selling_price = $product->selling_price ?? $product->price;
            }
        });
    }

    // Backward-compatible alias for the legacy `descriptian` column
    public function getDescriptionAttribute(): ?string
    {
        return $this->attributes['descriptian'] ?? null;
    }

    public function setDescriptionAttribute(?string $value): void
    {
        $this->attributes['descriptian'] = $value;
    }

    public function getEffectivePriceAttribute(): float
    {
        if ($this->selling_price !== null && (float) $this->selling_price > 0) {
            return (float) $this->selling_price;
        }

        return (float) $this->price;
    }

    public function getPrimaryImageAttribute(): ?string
    {
        $images = $this->images;

        return is_array($images) && count($images) > 0 ? $images[0] : null;
    }

    public function isLowStock(): bool
    {
        $threshold = $this->low_stock_threshold ?? config('cosmetics.default_low_stock_threshold', 5);

        return $this->in_stock > 0 && $this->in_stock <= $threshold;
    }

    public function isOutOfStock(): bool
    {
        return $this->in_stock <= 0;
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * @deprecated Use orderItems() instead. Kept for backward compatibility.
     */
    public function orderItem(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function approvedReviews(): HasMany
    {
        return $this->hasMany(Review::class)->where('is_approved', true);
    }

    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    public function inventoryLogs(): HasMany
    {
        return $this->hasMany(InventoryLog::class);
    }

    public function concerns(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Concern::class, 'concern_product');
    }

    public function scopeTrending(Builder $query): Builder
    {
        return $query->where('is_trending', true);
    }

    public function scopeDailyEssentials(Builder $query): Builder
    {
        return $query->where('is_daily_essential', true);
    }

    public function getAverageRatingAttribute(): float
    {
        return round((float) $this->approvedReviews()->avg('rating'), 1);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeInStock(Builder $query): Builder
    {
        return $query->where('in_stock', '>', 0);
    }

    public function scopeLowStock(Builder $query): Builder
    {
        return $query->where('in_stock', '>', 0)
            ->whereColumn('in_stock', '<=', 'low_stock_threshold');
    }

    public function scopeOutOfStock(Builder $query): Builder
    {
        return $query->where('in_stock', '<=', 0);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);
        if ($term === '') {
            return $query;
        }

        return $query->where(function (Builder $sub) use ($term) {
            $sub->where('name', 'like', "%{$term}%")
                ->orWhere('sku', 'like', "%{$term}%")
                ->orWhere('barcode', 'like', "%{$term}%")
                ->orWhere('descriptian', 'like', "%{$term}%")
                ->orWhere('ingredients', 'like', "%{$term}%")
                ->orWhereHas('brand', fn (Builder $b) => $b->where('name', 'like', "%{$term}%"))
                ->orWhereHas('category', fn (Builder $c) => $c->where('name', 'like', "%{$term}%"));
        });
    }
}
