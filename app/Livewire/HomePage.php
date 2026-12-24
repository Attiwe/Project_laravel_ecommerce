<?php

namespace App\\Livewire;

use App\\Models\\Brand;
use App\\Models\\Category;
use App\\Models\\Product;
use Livewire\\Component;
use Livewire\\Attributes\\Title;

#[Title('VELORA | Beauty, thoughtfully chosen')]
class HomePage extends Component
{
    public function render()
    {
        return view('livewire.home-page', [
            'brands' => Brand::where('is_active', 1)->orderBy('name')->get(),
            'Category' => Category::where('is_active', 1)->orderBy('name')->get(),
            'featuredProducts' => Product::with('brand')
                ->where('is_active', true)
                ->where('in_stock', '>', 0)
                ->orderByDesc('is_featured')
                ->latest()
                ->take(8)
                ->get(),
        ]);
    }
}
