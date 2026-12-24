<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'brand_id',
        'name',
        'slug',
        'images',
        'descriptian',
        'price',
        'is_active',
        'is_featured',
        'in_stock',
        'on_sale',
        'sku',
        'barcode',
        'size',
        'skin_type',
        'hair_type',
        'ingredients',
        'usage_instructions',
        'warnings',
        'expiry_date',
    ];

    protected $casts = [
        'images' => 'array',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'on_sale' => 'boolean',
        'in_stock' => 'integer',
        'price' => 'decimal:2',
        'expiry_date' => 'date',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
