<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Policy extends Model
{
    protected $fillable = [
        'slug',
        'title',
        'title_ar',
        'content',
        'content_ar',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function getLocalizedTitleAttribute(): string
    {
        return app()->getLocale() === 'ar' && $this->title_ar
            ? $this->title_ar
            : $this->title;
    }

    public function getLocalizedContentAttribute(): string
    {
        return app()->getLocale() === 'ar' && $this->content_ar
            ? $this->content_ar
            : $this->content;
    }
}
