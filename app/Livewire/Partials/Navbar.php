<?php

namespace App\Livewire\Partials;

use App\Helpers\CartManagement;
use App\Helpers\CompareManagement;
use App\Models\Announcement;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Concern;
use App\Models\Product;
use App\Models\StoreSetting;
use Livewire\Attributes\On;
use Livewire\Component;

class Navbar extends Component
{
    public int $total_count = 0;

    public int $compare_count = 0;

    public string $searchQuery = '';

    public function mount(): void
    {
        $this->total_count = count(CartManagement::getCartItemsFromCookie());
        $this->compare_count = count(CompareManagement::getIds());
    }

    #[On('update-cart-count')]
    public function updateCartCount(int $total_count): void
    {
        $this->total_count = $total_count;
        $this->dispatch('cart-synced');
    }

    #[On('update-compare-count')]
    public function updateCompareCount(int $total_count): void
    {
        $this->compare_count = $total_count;
    }

    public function submitSearch()
    {
        $term = trim($this->searchQuery);
        if ($term === '') {
            return $this->redirect('/products', navigate: true);
        }

        return $this->redirect('/products?search=' . urlencode($term), navigate: true);
    }

    public function clearSearch(): void
    {
        $this->searchQuery = '';
    }

    public function render()
    {
        $term = trim($this->searchQuery);
        $searchResults = mb_strlen($term) >= 2
            ? Product::active()
                ->with(['brand:id,name'])
                ->search($term)
                ->take(6)
                ->get(['id', 'name', 'slug', 'images', 'price', 'selling_price', 'brand_id', 'size'])
            : collect();

        return view('livewire.partials.navbar', [
            'searchResults' => $searchResults,
            'navCategories' => Category::where('is_active', true)->orderBy('name')->take(6)->get(),
            'navBrands' => Brand::where('is_active', true)->orderBy('name')->take(12)->get(),\n            'navConcerns' => Concern::active()->take(12)->get(),
            'announcements' => Announcement::getActiveCached(),
            'freeShippingThreshold' => StoreSetting::freeShippingThreshold(),
        ]);
    }
}
