<?php

namespace App\Livewire;

use App\Helpers\CartManagement;
use App\Livewire\Partials\Navbar;
use App\Models\Bundle;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Bundles & Routines — Velora')]
class BundlesPage extends Component
{
    use LivewireAlert;

    public function addBundleToCart(int $bundleId): void
    {
        $bundle = Bundle::active()->with('items.product')->findOrFail($bundleId);
        $quantities = [];

        foreach ($bundle->items as $item) {
            if ($item->product && $item->product->is_active && $item->product->in_stock > 0) {
                $quantities[$item->product_id] = $item->quantity;
            }
        }

        if (empty($quantities)) {
            $this->alert('error', __('store.out_of_stock'), ['position' => 'bottom-end', 'timer' => 3000, 'toast' => true]);

            return;
        }

        $totalCount = CartManagement::addMultipleItemsToCart($quantities);
        $this->dispatch('update-cart-count', total_count: $totalCount)->to(Navbar::class);

        $this->alert('success', $bundle->localized_name.' — '.__('store.add_bundle_to_cart'), [
            'position' => 'bottom-end',
            'timer' => 3000,
            'toast' => true,
        ]);
    }

    public function render()
    {
        return view('livewire.bundles-page', [
            'bundles' => Bundle::active()->with('items.product.brand')->get(),
        ]);
    }
}
