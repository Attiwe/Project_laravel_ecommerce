<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class Announcement extends Model
{
    protected $fillable = [
        'text_en',
        'text_ar',
        'link_url',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('velora:active_announcements'));
        static::deleted(fn () => Cache::forget('velora:active_announcements'));
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    public function getLocalizedTextAttribute(): string
    {
        $text = app()->getLocale() === 'ar'
            ? ($this->text_ar ?: $this->text_en)
            : ($this->text_en ?: $this->text_ar);

        $threshold = number_format(StoreSetting::freeShippingThreshold(), 0);

        return str_replace(':amount', $threshold, (string) $text);
    }

    public static function getActiveCached()
    {
        try {
            if (! Schema::hasTable('announcements')) {
                return collect();
            }

            return Cache::remember('velora:active_announcements', 3600, function () {
                return static::active()->get();
            });
        } catch (\Throwable) {
            return collect();
        }
    }
}
