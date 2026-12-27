<?php

namespace App\Livewire;

use App\Models\Product;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Special Offers — Velora')]
class OffersPage extends Component
{
    public function render()
    {
        return view('livewire.offers-page', [
            'products' => Product::active()
                ->where('on_sale', true)
                ->where('in_stock', '>', 0)
                ->with(['brand:id,name,slug', 'category:id,name,slug'])
                ->latest()
                ->paginate(12),
        ]);
    }
}
