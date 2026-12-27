<?php

namespace App\Livewire;

use App\Helpers\CartManagement;
use App\Livewire\Partials\Navbar;
use App\Models\Category;
use App\Models\Concern;
use App\Models\Product;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Build Your Own Basket — Velora')]
class BuildBasketPage extends Component
{
    use LivewireAlert;

    /** @var array<int, int> [product_id => quantity] */
    public array $selected = [];

    public ?int $categoryFilter = null;

    public ?int $concernFilter = null;

    public string $search = '';

    public function toggleProduct(int $productId): void
    {
        if (isset($this->selected[$productId])) {
            unset($this->selected[$productId]);
        } else {
            $product = Product::active()->inStock()->find($productId);
            if ($product) {
                $this->selected[$productId] = 1;
            }
        }
    }

    public function incrementItem(int $productId): void
    {
        if (! isset($this->selected[$productId])) {
            return;
        }

        $product = Product::find($productId);
        if ($product && $this->selected[$productId] < $product->in_stock) {
            $this->selected[$productId]++;
        }
    }

    public function decrementItem(int $productId): void
    {
        if (! isset($this->selected[$productId])) {
            return;
        }

        if ($this->selected[$productId] > 1) {
            $this->selected[$productId]--;
        } else {
            unset($this->selected[$productId]);
        }
    }

    public function addBasketToCart(): void
    {
        if (empty($this->selected)) {
            $this->alert('warning', 'Please select at least one product.', ['position' => 'bottom-end', 'timer' => 2500, 'toast' => true]);

            return;
        }

        $totalCount = CartManagement::addMultipleItemsToCart($this->selected);
        $this->dispatch('update-cart-count', total_count: $totalCount)->to(Navbar::class);
        $this->selected = [];

        $this->alert('success', __('store.add_basket_to_cart'), ['position' => 'bottom-end', 'timer' => 3000, 'toast' => true]);
    }

    public function render()
    {
        $query = Product::active()->inStock()->with(['brand:id,name', 'category:id,name']);

        if ($this->categoryFilter) {
            $query->where('category_id', $this->categoryFilter);
        }

        if ($this->concernFilter) {
            $query->whereHas('concerns', fn ($q) => $q->where('concerns.id', $this->concernFilter));
        }

        if (trim($this->search) !== '') {
            $query->search($this->search);
        }

        $selectedProducts = empty($this->selected)
            ? collect()
            : Product::whereIn('id', array_keys($this->selected))->get();

        $basketTotal = $selectedProducts->sum(function (Product $p) {
            return $p->effective_price * ($this->selected[$p->id] ?? 1);
        });

        return view('livewire.build-basket-page', [
            'products' => $query->orderBy('name')->get(),
            'categories' => Category::where('is_active', true)->orderBy('name')->get(),
            'concerns' => Concern::active()->get(),
            'selectedProducts' => $selectedProducts,
            'basketTotal' => round((float) $basketTotal, 2),
        ]);
    }
}
