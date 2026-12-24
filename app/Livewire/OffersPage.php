<?php

namespace App\Livewire;

use Livewire\Attributes\Title;

#[Title('Special offers | VELORA')]
class OffersPage extends ProductsPage
{
    public function mount(): void
    {
        $this->selected_sale = [1];
    }
}
