<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Address extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'first_name',
        'last_name',
        'phone',
        'street_address',
        'city',
        'state',
        'Zip_code',
        'zip_code',
    ];

    // Alias lowercase zip_code -> legacy Zip_code column
    public function getZipCodeAttribute(): ?string
    {
        return $this->attributes['Zip_code'] ?? null;
    }

    public function setZipCodeAttribute(?string $value): void
    {
        $this->attributes['Zip_code'] = $value;
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }
}
