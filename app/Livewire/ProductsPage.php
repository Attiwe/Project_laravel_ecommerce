<?php

namespace App\Livewire;

use App\Helpers\CartManagement;
use App\Helpers\CompareManagement;
use App\Livewire\Partials\Navbar;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Shop All — Velora')]
class ProductsPage extends Component
{
    use LivewireAlert;
    use WithPagination;

    #[Url]
    public string $search = '';

    #[Url]
    public array $selected_catagres = [];

    #[Url]
    public array $select_brand = [];

    #[Url]
    public array $Selected_featured = [];

    #[Url]
    public array $selected_sale = [];

    #[Url]
    public array $selected_skin_types = [];

    #[Url]
    public array $selected_hair_types = [];

    #[Url]
    public bool $in_stock_only = false;

    #[Url]
    public bool $daily_essentials = false;

    #[Url]
    public $price_rang = 50000;

    #[Url]
    public string $sort = 'latest';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedCatagres(): void
    {
        $this->resetPage();
    }

    public function updatingSelectBrand(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedFeatured(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedSale(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedSkinTypes(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedHairTypes(): void
    {
        $this->resetPage();
    }

    public function updatingPriceRang(): void
    {
        $this->resetPage();
    }

    public function updatingSort(): void
    {
        $this->resetPage();
    }

    public function updatingInStockOnly(): void
    {
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->reset([
            'search',
            'selected_catagres',
            'select_brand',
            'Selected_featured',
            'selected_sale',
            'selected_skin_types',
            'selected_hair_types',
            'in_stock_only',
            'price_rang',
            'sort',
        ]);
        $this->resetPage();
    }

    public function addToCart(int $product_id): void
    {
        $product = Product::active()->find($product_id);
        if (! $product || $product->isOutOfStock()) {
            $this->alert('error', 'This product is currently out of stock.', [
                'position' => 'bottom-end',
                'timer' => 3000,
                'toast' => true,
            ]);

            return;
        }

        $total_count = CartManagement::addItemToCart($product_id);
        $this->dispatch('update-cart-count', total_count: $total_count)->to(Navbar::class);

        $this->alert('success', 'Product added to the cart successfully!', [
            'position' => 'bottom-end',
            'timer' => 3000,
            'toast' => true,
        ]);
    }

    public function toggleWishlist(int $product_id): void
    {
        if (! Auth::check()) {
            $this->redirect('/login');

            return;
        }

        $existing = Wishlist::where('user_id', Auth::id())
            ->where('product_id', $product_id)
            ->first();

        if ($existing) {
            $existing->delete();
            $this->alert('info', 'Removed from wishlist.', [
                'position' => 'bottom-end',
                'timer' => 2500,
                'toast' => true,
            ]);
        } else {
            Wishlist::create([
                'user_id' => Auth::id(),
                'product_id' => $product_id,
            ]);
            $this->alert('success', 'Added to wishlist!', [
                'position' => 'bottom-end',
                'timer' => 2500,
                'toast' => true,
            ]);
        }
    }

    public function toggleCompare(int $product_id): void
    {
        $result = CompareManagement::toggle($product_id);
        $this->dispatch('update-compare-count', total_count: count($result['ids']))->to(Navbar::class);

        $msg = match ($result['status']) {
            'added' => 'Added to comparison.',
            'removed' => 'Removed from comparison.',
            'full' => 'Maximum 4 products can be compared.',
        };
        $this->alert($result['status'] === 'full' ? 'warning' : 'info', $msg, [
            'position' => 'bottom-end',
            'timer' => 2500,
            'toast' => true,
        ]);
    }

    public function render()
    {
        $productsQuery = Product::query()
            ->active()
            ->with(['category:id,name,slug', 'brand:id,name,slug'])
            ->withAvg('approvedReviews', 'rating')
            ->withCount('approvedReviews');

        if (trim($this->search) !== '') {
            $productsQuery->search($this->search);
        }

        if (! empty($this->selected_catagres)) {
            $productsQuery->whereIn('category_id', $this->selected_catagres);
        }

        if (! empty($this->select_brand)) {
            $productsQuery->whereIn('brand_id', $this->select_brand);
        }

        if (! empty($this->Selected_featured)) {
            $productsQuery->where('is_featured', true);
        }

        if (! empty($this->selected_sale)) {
            $productsQuery->where('on_sale', true);
        }

        if (! empty($this->selected_skin_types)) {
            $productsQuery->whereIn('skin_type', $this->selected_skin_types);
        }

        if (! empty($this->selected_hair_types)) {
            $productsQuery->whereIn('hair_type', $this->selected_hair_types);
        }

        if ($this->in_stock_only) {
            $productsQuery->inStock();
        }

        if ($this->daily_essentials) {
            $productsQuery->dailyEssentials();
        }

        if (is_numeric($this->price_rang) && (float) $this->price_rang > 0) {
            $productsQuery->where('price', '<=', (float) $this->price_rang);
        }

        match ($this->sort) {
            'price_asc' => $productsQuery->orderBy('price', 'asc'),
            'price_desc' => $productsQuery->orderBy('price', 'desc'),
            'name_asc' => $productsQuery->orderBy('name', 'asc'),
            'popular' => $productsQuery->orderByDesc('approved_reviews_count')->latest(),
            'rating' => $productsQuery->orderByDesc('approved_reviews_avg_rating')->latest(),
            default => $productsQuery->latest(),
        };

        $wishlistIds = Auth::check()
            ? Wishlist::where('user_id', Auth::id())->pluck('product_id')->all()
            : [];

        return view('livewire.products-page', [
            'products' => $productsQuery->paginate(9),
            'category' => Category::where('is_active', true)->orderBy('name')->get(['id', 'name', 'slug']),
            'brands' => Brand::where('is_active', true)->orderBy('name')->get(['id', 'name', 'slug']),
            'skinTypes' => config('cosmetics.skin_types', []),
            'hairTypes' => config('cosmetics.hair_types', []),
            'wishlistIds' => $wishlistIds,
            'compareIds' => CompareManagement::getIds(),
        ]);
    }
}
