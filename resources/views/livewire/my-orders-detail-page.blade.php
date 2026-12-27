<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
    <div class="flex flex-wrap items-end justify-between gap-4 mb-10 pb-6 border-b border-beige">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-rosewood mb-2">{{ __('store.my_orders') }}</p>
            <h1 class="font-display text-4xl font-bold text-cocoa">Order #{{ $order->id }}</h1>
        </div>
        <a wire:navigate href="/my-orders" class="btn-outline !py-2 !px-5 !text-xs">← {{ __('store.my_orders') }}</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">
        <div class="surface-card p-6">
            <p class="text-[11px] uppercase tracking-[0.18em] text-cocoa-light mb-2">Status</p>
            <x-status-badge :status="$order->status" type="order" />
            <p class="text-xs text-cocoa-light mt-3">{{ $order->created_at->format('d M Y, H:i') }}</p>
        </div>

        <div class="surface-card p-6">
            <p class="text-[11px] uppercase tracking-[0.18em] text-cocoa-light mb-2">{{ __('store.payment_method') }}</p>
            <div class="flex items-center gap-2">
                <span class="text-sm font-bold uppercase text-cocoa">{{ $order->payment_method }}</span>
                <x-status-badge :status="$order->payment_status" type="payment" />
            </div>
            @if ($order->payment_reference)
                <p class="text-xs text-cocoa-light mt-3">Ref: {{ $order->payment_reference }}</p>
            @endif
        </div>

        <div class="surface-card p-6">
            <p class="text-[11px] uppercase tracking-[0.18em] text-cocoa-light mb-2">{{ __('store.shipping_address') }}</p>
            @if ($order->address)
                <p class="text-sm font-semibold text-cocoa">{{ $order->address->full_name }}</p>
                <p class="text-xs text-cocoa-muted mt-1">{{ $order->address->street_address }}</p>
                <p class="text-xs text-cocoa-muted">{{ $order->address->city }}, {{ $order->address->state }} {{ $order->address->Zip_code }}</p>
                <p class="text-xs text-rosewood font-semibold mt-1">{{ $order->address->phone }}</p>
            @endif
        </div>
    </div>

    <div class="surface-card p-6 sm:p-8">
        <h2 class="font-display text-2xl font-bold text-cocoa mb-5">Items</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-beige text-sm">
                <thead>
                    <tr class="text-[11px] uppercase tracking-[0.16em] text-cocoa-light">
                        <th class="py-3 text-start">Product</th>
                        <th class="py-3 text-start">Qty</th>
                        <th class="py-3 text-start">Unit</th>
                        <th class="py-3 text-end">{{ __('store.total') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-beige/70">
                    @foreach ($order->items as $item)
                        <tr>
                            <td class="py-4 font-semibold text-cocoa">{{ $item->product->name ?? 'Product' }}</td>
                            <td class="py-4 text-cocoa-muted">{{ $item->quantity }}</td>
                            <td class="py-4 text-cocoa-muted tabular-nums">{{ Number::currency((float) $item->unit_amount, 'EGP') }}</td>
                            <td class="py-4 text-end font-bold text-cocoa tabular-nums">{{ Number::currency((float) $item->total_amount, 'EGP') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6 max-w-xs ms-auto space-y-2 text-sm pt-4 border-t border-beige">
            <div class="flex justify-between text-cocoa-muted">
                <span>{{ __('store.subtotal') }}</span>
                <span class="tabular-nums">{{ Number::currency((float) ($order->subtotal ?: $order->grand_total), 'EGP') }}</span>
            </div>
            @if ((float) $order->discount_amount > 0)
                <div class="flex justify-between text-rosewood font-medium">
                    <span>{{ __('store.discount') }} {{ $order->coupon_code ? "({$order->coupon_code})" : '' }}</span>
                    <span class="tabular-nums">−{{ Number::currency((float) $order->discount_amount, 'EGP') }}</span>
                </div>
            @endif
            <div class="flex justify-between text-cocoa-muted">
                <span>{{ __('store.shipping') }}</span>
                <span class="tabular-nums">{{ Number::currency((float) $order->shipping_amount, 'EGP') }}</span>
            </div>
            <div class="flex justify-between text-base font-bold text-cocoa pt-2 border-t border-beige">
                <span>{{ __('store.total') }}</span>
                <span class="tabular-nums">{{ Number::currency((float) $order->grand_total, $order->currency ?? 'EGP') }}</span>
            </div>
        </div>
    </div>
</div>
