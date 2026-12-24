<?php

namespace App\Livewire;

use App\Helpers\CartManagement;
use App\Livewire\Partials\Navbar;
use App\Models\Product;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Beauty Product Details')]
class ProductDetailPage extends Component
{
    use LivewireAlert;

    public $slug;
    public $quantity = 1;

    public function mount($slug): void
    {
        $this->slug = $slug;
        $this->getProduct();
    }

    private function getProduct(): Product
    {
        return Product::query()
            ->where('slug', $this->slug)
            ->where('is_active', true)
            ->where('in_stock', '>', 0)
            ->firstOrFail();
    }

    public function increaseQty(): void
    {
        $product = $this->getProduct();
        $this->quantity = min((int) $this->quantity + 1, (int) $product->in_stock, 99);
    }

    public function decreaseQty(): void
    {
        $this->quantity = max(1, (int) $this->quantity - 1);
    }

    public function addToCart($product_id): void
    {
        $product = $this->getProduct();

        if ((int) $product->id !== (int) $product_id) {
            abort(404);
        }

        CartManagement::addItemToCartWithQty($product->id, $this->quantity);
        $this->dispatch('update-cart-count', total_count: count(CartManagement::getCartItemsFromCookie()))->to(Navbar::class);

        $this->alert('success', 'Product added to your cart.', [
            'position' => 'bottom-end',
            'timer' => 3000,
            'toast' => true,
        ]);
    }

    public function render()
    {
        return view('livewire.product-detail-page', [
            'product' => $this->getProduct(),
        ]);
    }
}
