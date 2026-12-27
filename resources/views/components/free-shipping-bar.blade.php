@props(['subtotal' => 0])

@php
    $threshold = \App\Models\StoreSetting::freeShippingThreshold();
    $subtotal = max(0, (float) $subtotal);
    $remaining = max(0, $threshold - $subtotal);
    $percent = $threshold > 0 ? min(100, (int) round(($subtotal / $threshold) * 100)) : 100;
    $unlocked = $remaining <= 0;
@endphp

<div class="rounded-2xl p-4 border {{ $unlocked ? 'bg-sage-tint border-sage/40' : 'bg-ivory border-beige' }}">
    <div class="flex items-center justify-between gap-3 text-xs mb-2">
        @if ($unlocked)
            <span class="font-semibold text-sage-dark">✦ {{ __('store.free_shipping_unlocked') }}</span>
        @else
            <span class="font-medium text-cocoa">
                {{ __('store.free_shipping_remaining', ['amount' => number_format($remaining, 0)]) }}
            </span>
        @endif
        <span class="font-bold {{ $unlocked ? 'text-sage-dark' : 'text-rosewood' }} shrink-0">{{ $percent }}%</span>
    </div>
    <div class="w-full h-2 rounded-full bg-cream-card border border-beige overflow-hidden">
        <div class="h-full rounded-full transition-all duration-500 {{ $unlocked ? 'bg-gradient-to-r from-sage to-gold' : 'bg-gradient-to-r from-rose to-rosewood' }}"
             style="width: {{ $percent }}%"></div>
    </div>
</div>