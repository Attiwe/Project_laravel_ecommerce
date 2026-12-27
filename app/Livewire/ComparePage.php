<?php

namespace App\Livewire;

use App\Helpers\CartManagement;
use App\Helpers\CompareManagement;
use App\Livewire\Partials\Navbar;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Compare Products — Velora')]
class ComparePage extends Component
{
    use LivewireAlert;

    public function remove(int $productId): void
    {
        $ids = CompareManagement::remove($productId);
        $this->dispatch('update-compare-count', total_count: count($ids))->to(Navbar::class);
    }

    public function clearAll(): void
    {
        CompareManagement::clear();
        $this->dispatch('update-compare-count', total_count: 0)->to(Navbar::class);
    }

    public function addToCart(int $productId): void
    {
        $totalCount = CartManagement::addItemToCart($productId);
        $this->dispatch('update-cart-count', total_count: $totalCount)->to(Navbar::class);
        $this->alert('success', __('store.add_to_cart'), ['position' => 'bottom-end', 'timer' => 2500, 'toast' => true]);
    }

    public function render()
    {
        return view('livewire.compare-page', [
            'products' => CompareManagement::getProducts(),
        ]);
    }
}
