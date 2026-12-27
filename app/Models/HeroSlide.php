<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class HeroSlide extends Model
{
    protected $fillable = [
        'image',
        'image_url',
        'image_alt_en',
        'image_alt_ar',
        'tag_en',
        'tag_ar',
        'offer_en',
        'offer_ar',
        'title_en',
        'title_ar',
        'subtitle_en',
        'subtitle_ar',
        'cta_label_en',
        'cta_label_ar',
        'cta_href',
        'secondary_label_en',
        'secondary_label_ar',
        'secondary_href',
        'badge_eyebrow_en',
        'badge_eyebrow_ar',
        'badge_title_en',
        'badge_title_ar',
        'badge_code',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('velora:active_hero_slides'));
        static::deleted(fn () => Cache::forget('velora:active_hero_slides'));
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    public function getResolvedImageAttribute(): string
    {
        if (filled($this->image)) {
            return str_starts_with($this->image, 'http')
                ? $this->image
                : asset('storage/'.$this->image);
        }

        if (filled($this->image_url)) {
            return $this->image_url;
        }

        return asset('images/velora-placeholder.svg');
    }

    public function localizedField(string $field, ?string $locale = null): string
    {
        $locale ??= app()->getLocale();
        $primary = $locale === 'ar' ? "{$field}_ar" : "{$field}_en";
        $fallback = $locale === 'ar' ? "{$field}_en" : "{$field}_ar";

        return (string) ($this->{$primary} ?: $this->{$fallback} ?: '');
    }

    /**
     * Format slide into the array structure consumed by the storefront hero carousel.
     *
     * @return array<string, string>
     */
    public function toSlideArray(?string $locale = null): array
    {
        return [
            'tag' => $this->localizedField('tag', $locale),
            'offer' => $this->localizedField('offer', $locale),
            'title' => $this->localizedField('title', $locale),
            'subtitle' => $this->localizedField('subtitle', $locale),
            'cta_label' => $this->localizedField('cta_label', $locale) ?: __('store.hero_cta', [], $locale),
            'cta_href' => $this->cta_href ?: '/products',
            'secondary_label' => $this->localizedField('secondary_label', $locale),
            'secondary_href' => (string) ($this->secondary_href ?? ''),
            'badge_eyebrow' => $this->localizedField('badge_eyebrow', $locale),
            'badge_title' => $this->localizedField('badge_title', $locale),
            'badge_code' => (string) ($this->badge_code ?? ''),
            'image' => $this->resolved_image,
            'image_alt' => $this->localizedField('image_alt', $locale) ?: $this->localizedField('title', $locale),
        ];
    }

    public static function getActiveCached(): Collection
    {
        try {
            if (! Schema::hasTable('hero_slides')) {
                return collect();
            }

            return Cache::remember('velora:active_hero_slides', 3600, function () {
                return static::active()->get();
            });
        } catch (\Throwable) {
            return collect();
        }
    }
}
