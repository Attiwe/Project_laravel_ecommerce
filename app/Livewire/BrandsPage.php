<?php

namespace App\Livewire;

use App\Models\Brand;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Shop by Brand — Velora')]
class BrandsPage extends Component
{
    public string $search = '';

    public function render()
    {
        $query = Brand::where('is_active', true)->withCount(['products' => fn ($q) => $q->active()]);

        if (trim($this->search) !== '') {
            $query->where('name', 'like', '%'.trim($this->search).'%');
        }

        return view('livewire.brands-page', [
            'brands' => $query->orderBy('name')->get(),
        ]);
    }
}
