<?php

namespace App\Livewire;

use App\Models\Concern;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Shop by Concern — Velora')]
class ConcernsPage extends Component
{
    public string $group = 'all';

    public function render()
    {
        $query = Concern::active()->withCount('products');
        if ($this->group !== 'all') {
            $query->where('group', $this->group);
        }

        return view('livewire.concerns-page', [
            'concerns' => $query->get(),
        ]);
    }
}
