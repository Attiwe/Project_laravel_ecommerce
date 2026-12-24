<?php

namespace App\Livewire;

use App\Helpers\CartManagement;
use App\Livewire\Partials\Navbar;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Shop beauty | VELORA')]
class ProductsPage extends Component
{
    use WithPagination, LivewireAlert;

    #[Url] public array $selected_catagres = [];
    #[Url] public array $select_brand = [];
    #[Url] public array $Selected_featured = [];
    #[Url] public array $selected_sale = [];
    #[Url] public int $price_rang = 500000;
    #[Url(as: 'q')] public string $search = '';
    #[Url] public string $sort = 'latest';

    public function updated(): void
    {
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->reset('selected_catagres', 'select_brand', 'Selected_featured', 'selected_sale', 'price_rang', 'search', 'sort');
        $this->resetPage();
    }

    public function addToCart(int $product_id): void
    {
        $total_count = CartManagement::addItemToCart($product_id);
        $this->dispatch('update-cart-count', total_count: $total_count)->to(Navbar::class);
        $this->alert('success', 'Product added to your cart.', [
            'position' => 'bottom-end', 'timer' => 2500, 'toast' => true,
        ]);
    }

    public function render()
    {
        $productsQuery = Product::query()->with(['brand', 'category'])
            ->where('is_active', true)->where('in_stock', '>', 0);

        if ($this->search !== '') {
            $term = trim($this->search);
            $productsQuery->where(function ($query) use ($term) {
                $query->where('name', 'like', "%{$term}%")
                    ->orWhere('descriptian', 'like', "%{$term}%")
                    ->orWhereHas('brand', fn ($brand) => $brand->where('name', 'like', "%{$term}%"));
            });
        }
        if ($this->selected_catagres !== []) $productsQuery->whereIn('category_id', $this->selected_catagres);
        if ($this->select_brand !== []) $productsQuery->whereIn('brand_id', $this->select_brand);
        if ($this->Selected_featured !== []) $productsQuery->where('is_featured', true);
        if ($this->selected_sale !== []) $productsQuery->where('on_sale', true);
        $productsQuery->whereBetween('price', [0, max(0, $this->price_rang)]);

        match ($this->sort) {
            'price_low' => $productsQuery->orderBy('price'),
            'price_high' => $productsQuery->orderByDesc('price'),
            'name' => $productsQuery->orderBy('name'),
            default => $productsQuery->latest(),
        };

        return view('livewire.products-page', [
            'products' => $productsQuery->paginate(12),
            'category' => Category::query()->where('is_active', true)->orderBy('name')->get(['id', 'name', 'slug']),
            'brands' => Brand::query()->where('is_active', true)->orderBy('name')->get(['id', 'name', 'slug']),
        ]);
    }
}
