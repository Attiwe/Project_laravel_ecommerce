<?php

namespace App\Livewire\Partials;

use App\Helpers\CartManagement;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Attributes\On;
use Livewire\Component;

class CartDrawer extends Component
{
    use LivewireAlert;

    public bool $isOpen = false;

    public array $cart_items = [];

    public float $grand_total = 0.0;

    public function mount(): void
    {
        $this->syncCart();
    }

    #[On('open-cart-drawer')]
    public function openDrawer(): void
    {
        $this->syncCart();
        $this->isOpen = true;
    }

    #[On('cart-synced')]
    public function syncCart(): void
    {
        $this->cart_items = CartManagement::getCartItemsFromCookie();
        $this->grand_total = CartManagement::calculateGrandTotal($this->cart_items);
    }

    public function closeDrawer(): void
    {
        $this->isOpen = false;
    }

    public function increaseQty(int $product_id): void
    {
        $this->cart_items = CartManagement::incrementQuentityToCartItem($product_id);
        $this->grand_total = CartManagement::calculateGrandTotal($this->cart_items);
        $this->dispatch('update-cart-count', total_count: count($this->cart_items))->to(Navbar::class);
    }

    public function decreaseQty(int $product_id): void
    {
        $this->cart_items = CartManagement::decrementQuentityToCartItem($product_id);
        $this->grand_total = CartManagement::calculateGrandTotal($this->cart_items);
        $this->dispatch('update-cart-count', total_count: count($this->cart_items))->to(Navbar::class);
    }

    public function removeItem(int $product_id): void
    {
        $this->cart_items = CartManagement::removeCartItem($product_id);
        $this->grand_total = CartManagement::calculateGrandTotal($this->cart_items);
        $this->dispatch('update-cart-count', total_count: count($this->cart_items))->to(Navbar::class);

        $this->alert('info', __('store.remove'), [
            'position' => 'bottom-end',
            'timer' => 2000,
            'toast' => true,
        ]);
    }

    public function render()
    {
        return view('livewire.partials.cart-drawer');
    }
}
