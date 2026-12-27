<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    protected $fillable = [
        'category',
        'question',
        'question_ar',
        'answer',
        'answer_ar',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function getLocalizedQuestionAttribute(): string
    {
        return app()->getLocale() === 'ar' && $this->question_ar
            ? $this->question_ar
            : $this->question;
    }

    public function getLocalizedAnswerAttribute(): string
    {
        return app()->getLocale() === 'ar' && $this->answer_ar
            ? $this->answer_ar
            : $this->answer;
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }
}
