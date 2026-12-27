@props(['subtotal' => 0])

@php
    $threshold = \App\Models\StoreSetting::freeShippingThreshold();
    $subtotal = max(0, (float) $subtotal);
    $remaining = max(0, $threshold - $subtotal);
    $percent = $threshold > 0 ? min(100, (int) round(($subtotal / $threshold) * 100)) : 100;
    $unlocked = $remaining <= 0;
@endphp

<div class="rounded-2xl p-4 border {{ $unlocked ? 'bg-[#FDE7EF] border-[#E5316E]/30' : 'bg-[#FDF9FB] border-[#F3E4EA]' }}">
    <div class="flex items-center justify-between gap-3 text-xs mb-2">
        @if ($unlocked)
            <span class="font-bold text-[#E5316E]">✦ {{ __('store.free_shipping_unlocked') }}</span>
        @else
            <span class="font-semibold text-[#14142B]">
                {{ __('store.free_shipping_remaining', ['amount' => number_format($remaining, 0)]) }}
            </span>
        @endif
        <span class="font-bold text-[#E5316E] shrink-0 tabular-nums">{{ $percent }}%</span>
    </div>
    <div class="w-full h-2 rounded-full bg-white border border-[#F3E4EA] overflow-hidden">
        <div class="h-full rounded-full transition-all duration-500 bg-gradient-to-r from-[#E5316E] to-[#C4205A]"
             style="width: {{ $percent }}%"></div>
    </div>
</div>
