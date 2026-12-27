<?php

namespace App\Livewire;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Order Details — Velora')]
class MyOrdersDetailPage extends Component
{
    public Order $order;

    public function mount(Order $order): void
    {
        abort_unless(Auth::check() && Gate::allows('view', $order), 403);

        $this->order = $order->load(['items.product', 'address', 'coupon', 'shippingZone']);
    }

    public function render()
    {
        return view('livewire.my-orders-detail-page', [
            'order' => $this->order,
        ]);
    }
}
