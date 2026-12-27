<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
    <div class="mb-10 pb-6 border-b border-beige">
        <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-rosewood mb-2">{{ __('store.brand_name') }}</p>
        <h1 class="font-display text-4xl sm:text-5xl font-bold text-cocoa">{{ __('store.my_orders') }}</h1>
    </div>

    @if (session()->has('order_success'))
        @php $orderSuccess = session()->pull('order_success'); @endphp
        <div class="mb-8 p-6 rounded-3xl bg-sage-tint border border-sage/40 flex items-start gap-4">
            <span class="w-10 h-10 rounded-full bg-sage text-cream flex items-center justify-center shrink-0">✓</span>
            <div>
                <h2 class="font-display text-xl font-bold text-cocoa">Thank you — Your order is confirmed!</h2>
                <p class="text-sm text-cocoa-muted mt-1">
                    Order <strong>#{{ $orderSuccess['order_id'] }}</strong> has been received. We will reach out on <strong>{{ $orderSuccess['phone'] }}</strong> to confirm delivery.
                </p>
            </div>
        </div>
    @endif

    @if ($orders->isEmpty())
        <div class="surface-card p-16 text-center max-w-xl mx-auto">
            <p class="font-display text-2xl font-bold text-cocoa mb-3">No orders yet</p>
            <p class="text-sm text-cocoa-muted mb-8">{{ __('store.hero_subtitle') }}</p>
            <a wire:navigate href="/products" class="btn-velora">{{ __('store.shop') }}</a>
        </div>
    @else
        <div class="surface-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-beige text-sm">
                    <thead class="bg-ivory">
                        <tr class="text-[11px] uppercase tracking-[0.16em] text-cocoa-light">
                            <th class="px-6 py-4 text-start font-semibold">#</th>
                            <th class="px-6 py-4 text-start font-semibold">Date</th>
                            <th class="px-6 py-4 text-start font-semibold">Status</th>
                            <th class="px-6 py-4 text-start font-semibold">Payment</th>
                            <th class="px-6 py-4 text-start font-semibold">{{ __('store.total') }}</th>
                            <th class="px-6 py-4 text-end font-semibold"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-beige/70">
                        @foreach ($orders as $order)
                            <tr class="hover:bg-ivory/50 transition">
                                <td class="px-6 py-4 font-bold text-cocoa">#{{ $order->id }}</td>
                                <td class="px-6 py-4 text-cocoa-muted">{{ $order->created_at->format('d M Y') }}</td>
                                <td class="px-6 py-4"><x-status-badge :status="$order->status" type="order" /></td>
                                <td class="px-6 py-4"><x-status-badge :status="$order->payment_status" type="payment" /></td>
                                <td class="px-6 py-4 font-bold text-cocoa tabular-nums">{{ Number::currency((float) $order->grand_total, $order->currency ?? 'EGP') }}</td>
                                <td class="px-6 py-4 text-end">
                                    <a wire:navigate href="/my-orders/{{ $order->id }}" class="btn-outline !py-1.5 !px-4 !text-xs">
                                        View
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
