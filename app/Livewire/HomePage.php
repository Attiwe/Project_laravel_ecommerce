<?php

namespace App\Livewire;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Livewire\Component;
use Livewire\Attributes\Title;

#[Title('VELORA | Beauty, thoughtfully chosen')]
class HomePage extends Component
{
    public function render()
    {
        $available = Product::query()->with('brand')->where('is_active', true)->where('in_stock', '>', 0);

        return view('livewire.home-page', [
            'brands' => Brand::where('is_active', 1)->orderBy('name')->get(),
            'Category' => Category::where('is_active', 1)->orderBy('name')->get(),
            'featuredProducts' => (clone $available)->where('is_featured', true)->latest()->take(8)->get(),
            'saleProducts' => (clone $available)->where('on_sale', true)->latest()->take(8)->get(),
            'newArrivals' => (clone $available)->latest()->take(8)->get(),
            'bestSellers' => Product::query()->with('brand')->withCount('orderItems')
                ->where('is_active', true)->where('in_stock', '>', 0)
                ->orderByDesc('order_items_count')->latest()->take(8)->get(),
        ]);
    }
}
