<?php

namespace App\Livewire\Partials;

use App\Helpers\CartManagement;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Attributes\On;
use Livewire\Component;

class QuickViewModal extends Component
{
    use LivewireAlert;

    public bool $isOpen = false;

    public ?int $productId = null;

    public int $quantity = 1;

    #[On('open-quick-view')]
    public function open(int $productId): void
    {
        $this->productId = $productId;
        $this->quantity = 1;
        $this->isOpen = true;
    }

    public function close(): void
    {
        $this->isOpen = false;
    }

    public function incrementQty(int $maxStock): void
    {
        if ($this->quantity < max(1, $maxStock)) {
            $this->quantity++;
        }
    }

    public function decrementQty(): void
    {
        if ($this->quantity > 1) {
            $this->quantity--;
        }
    }

    public function addToCart(): void
    {
        if (! $this->productId) {
            return;
        }

        $product = Product::active()->find($this->productId);
        if (! $product || $product->isOutOfStock()) {
            $this->alert('error', __('store.out_of_stock'), [
                'position' => 'bottom-end',
                'timer' => 3000,
                'toast' => true,
            ]);

            return;
        }

        $total_count = CartManagement::addItemToCartWithQty($product->id, $this->quantity);
        $this->dispatch('update-cart-count', total_count: $total_count)->to(Navbar::class);
        $this->isOpen = false;

        $this->alert('success', __('store.added_to_cart_toast'), [
            'position' => 'bottom-end',
            'timer' => 2500,
            'toast' => true,
        ]);
    }

    public function toggleWishlist(): void
    {
        if (! $this->productId) {
            return;
        }

        if (! Auth::check()) {
            $this->isOpen = false;
            $this->redirect('/login');

            return;
        }

        $existing = Wishlist::where('user_id', Auth::id())
            ->where('product_id', $this->productId)
            ->first();

        if ($existing) {
            $existing->delete();
            $this->alert('info', __('store.removed_from_wishlist_toast'), [
                'position' => 'bottom-end',
                'timer' => 2200,
                'toast' => true,
            ]);
        } else {
            Wishlist::create([
                'user_id' => Auth::id(),
                'product_id' => $this->productId,
            ]);
            $this->alert('success', __('store.added_to_wishlist_toast'), [
                'position' => 'bottom-end',
                'timer' => 2200,
                'toast' => true,
            ]);
        }
    }

    public function render()
    {
        $product = $this->productId
            ? Product::active()
                ->with(['brand:id,name,slug', 'category:id,name,slug'])
                ->withAvg('approvedReviews', 'rating')
                ->withCount('approvedReviews')
                ->find($this->productId)
            : null;

        $wishlisted = $product && Auth::check()
            ? Wishlist::where('user_id', Auth::id())->where('product_id', $product->id)->exists()
            : false;

        return view('livewire.partials.quick-view-modal', [
            'product' => $product,
            'wishlisted' => $wishlisted,
        ]);
    }
}
