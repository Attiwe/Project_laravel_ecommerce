<?php

namespace App\Livewire;

use App\Helpers\CartManagement;
use App\Livewire\Partials\Navbar;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Wishlist — Velora')]
class WishlistPage extends Component
{
    use LivewireAlert;

    public function remove(int $productId): void
    {
        Wishlist::where('user_id', Auth::id())
            ->where('product_id', $productId)
            ->delete();

        $this->alert('info', 'Removed from wishlist.', [
            'position' => 'bottom-end',
            'timer' => 2500,
            'toast' => true,
        ]);
    }

    public function addToCart(int $productId): void
    {
        $totalCount = CartManagement::addItemToCart($productId);
        $this->dispatch('update-cart-count', total_count: $totalCount)->to(Navbar::class);

        $this->alert('success', 'Product added to the cart successfully!', [
            'position' => 'bottom-end',
            'timer' => 3000,
            'toast' => true,
        ]);
    }

    public function render()
    {
        $items = Wishlist::with('product.brand', 'product.category')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('livewire.wishlist-page', [
            'items' => $items,
        ]);
    }
}
