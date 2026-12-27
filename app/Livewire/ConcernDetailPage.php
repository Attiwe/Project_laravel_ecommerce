<?php

namespace App\Livewire;

use App\Helpers\CartManagement;
use App\Helpers\CompareManagement;
use App\Livewire\Partials\Navbar;
use App\Models\Concern;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class ConcernDetailPage extends Component
{
    use LivewireAlert;
    use WithPagination;

    public Concern $concern;

    public string $sort = 'latest';

    public function mount(string $slug): void
    {
        $this->concern = Concern::where('slug', $slug)->where('is_active', true)->firstOrFail();
    }

    public function addToCart(int $product_id): void
    {
        $count = CartManagement::addItemToCart($product_id);
        $this->dispatch('update-cart-count', total_count: $count)->to(Navbar::class);
        $this->alert('success', __('store.add_to_cart'), ['position' => 'bottom-end', 'timer' => 2500, 'toast' => true]);
    }

    public function toggleWishlist(int $product_id): void
    {
        if (! Auth::check()) {
            $this->redirect('/login');

            return;
        }
        $existing = Wishlist::where('user_id', Auth::id())->where('product_id', $product_id)->first();
        $existing ? $existing->delete() : Wishlist::create(['user_id' => Auth::id(), 'product_id' => $product_id]);
    }

    public function toggleCompare(int $product_id): void
    {
        $result = CompareManagement::toggle($product_id);
        $this->dispatch('update-compare-count', total_count: count($result['ids']))->to(Navbar::class);
    }

    public function render()
    {
        $query = $this->concern->products()->active()
            ->with(['brand:id,name,slug', 'category:id,name,slug'])
            ->withAvg('approvedReviews', 'rating')
            ->withCount('approvedReviews');

        match ($this->sort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'rating' => $query->orderByDesc('approved_reviews_avg_rating'),
            default => $query->latest(),
        };

        return view('livewire.concern-detail-page', [
            'products' => $query->paginate(9),
            'wishlistIds' => Auth::check() ? Wishlist::where('user_id', Auth::id())->pluck('product_id')->all() : [],
            'compareIds' => CompareManagement::getIds(),
        ])->title($this->concern->localized_name.' — VELORA');
    }
}
