<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CosmeticsCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Skincare',
            'Haircare',
            'Makeup',
            'Body Care',
            'Fragrance',
            'Personal Care',
            'Beauty Tools',
        ];

        foreach ($categories as $name) {
            Category::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'is_active' => true],
            );
        }
    }
}
