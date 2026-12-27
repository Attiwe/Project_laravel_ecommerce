<?php

namespace App\Livewire;

use App\Models\Faq;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('FAQ — Velora')]
class FaqPage extends Component
{
    public string $category = 'all';

    public function render()
    {
        $all = Faq::active()->get();
        $categories = $all->pluck('category')->unique()->values();
        $filtered = $this->category === 'all' ? $all : $all->where('category', $this->category);

        return view('livewire.faq-page', [
            'faqs' => $filtered,
            'categories' => $categories,
        ]);
    }
}
