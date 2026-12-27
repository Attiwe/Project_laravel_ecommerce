<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bundle extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'name_ar',
        'slug',
        'description',
        'description_ar',
        'image',
        'original_price',
        'bundle_price',
        'discount_percentage',
        'is_featured',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'original_price' => 'decimal:2',
        'bundle_price' => 'decimal:2',
        'discount_percentage' => 'decimal:2',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected static function booted(): void
    {
        static::saving(function (Bundle $bundle) {
            if ((float) $bundle->original_price > 0 && (float) $bundle->bundle_price < (float) $bundle->original_price) {
                $bundle->discount_percentage = round(
                    (((float) $bundle->original_price - (float) $bundle->bundle_price) / (float) $bundle->original_price) * 100,
                    2
                );
            } else {
                $bundle->discount_percentage = 0;
            }
        });
    }

    public function items(): HasMany
    {
        return $this->hasMany(BundleItem::class);
    }

    public function getLocalizedNameAttribute(): string
    {
        return app()->getLocale() === 'ar' && $this->name_ar
            ? $this->name_ar
            : $this->name;
    }

    public function getLocalizedDescriptionAttribute(): ?string
    {
        return app()->getLocale() === 'ar' && $this->description_ar
            ? $this->description_ar
            : $this->description;
    }

    public function getSavingsAttribute(): float
    {
        return max(0.0, round((float) $this->original_price - (float) $this->bundle_price, 2));
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }
}
