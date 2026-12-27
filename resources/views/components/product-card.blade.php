@props(['product', 'wishlisted' => false, 'compared' => false])

@php
    $fallbacks = [
        'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1598440947619-2c35fc9aa908?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1571781926291-c477ebfd024b?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1556228578-8c89e6adf883?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1611930022073-b7a4ba5fcccd?auto=format&fit=crop&w=800&q=80',
    ];
    $placeholderImg = asset('images/velora-placeholder.svg');
    $primary = $product->primary_image;
    $imageUrl = $primary
        ? (str_starts_with($primary, 'http') ? $primary : asset('storage/' . $primary))
        : $fallbacks[$product->id % count($fallbacks)];

    $avgRating = $product->approved_reviews_avg_rating ?? $product->approvedReviews->avg('rating') ?? 0;
    $reviewCount = $product->approved_reviews_count ?? $product->approvedReviews->count() ?? 0;
@endphp

<article class="group flex flex-col h-full bg-white border border-velora-gold rounded-[18px] overflow-hidden shadow-card transition-all duration-200 hover:shadow-hover hover:-translate-y-1">
    <!-- Product Media Frame -->
    <div class="relative aspect-[4/5] overflow-hidden bg-velora-blush">
        <a wire:navigate href="/products/{{ $product->slug }}" class="block w-full h-full focus-visible:outline-none">
            <img src="{{ $imageUrl }}"
                 alt="{{ $product->name }}"
                 onerror="this.onerror=null;this.src='{{ $placeholderImg }}';"
                 loading="lazy"
                 decoding="async"
                 class="w-full h-full object-cover transition-transform duration-300 ease-out group-hover:scale-105" />
        </a>

        <!-- Top Status Badges -->
        <div class="absolute top-3 start-3 flex flex-col gap-1.5">
            @if ((float) $product->discount_percentage > 0)
                <span class="px-3 py-1 rounded-full bg-velora-primary text-white text-xs font-bold tracking-wide shadow-sm">
                    -{{ (int) round((float) $product->discount_percentage) }}%
                </span>
            @endif
            @if ($product->is_featured)
                <span class="px-3 py-1 rounded-full bg-white border border-velora-gold text-velora-text text-[11px] font-bold uppercase tracking-wider shadow-sm">
                    {{ __('store.featured_only') }}
                </span>
            @endif
        </div>

        <!-- Floating Quick Action Buttons -->
        <div class="absolute top-3 end-3 flex flex-col gap-2">
            <button wire:click="toggleWishlist({{ $product->id }})"
                    type="button"
                    aria-label="{{ __('store.wishlist') }}: {{ $product->name }}"
                    aria-pressed="{{ $wishlisted ? 'true' : 'false' }}"
                    class="w-9 h-9 rounded-full bg-white border border-velora-gold flex items-center justify-center transition-all duration-200 hover:border-velora-primary hover:bg-velora-primary hover:text-white {{ $wishlisted ? 'text-velora-primary' : 'text-velora-text' }}">
                <svg class="w-4 h-4 {{ $wishlisted ? 'fill-current' : 'fill-transparent' }}" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                </svg>
            </button>
            <button wire:click="toggleCompare({{ $product->id }})"
                    type="button"
                    title="{{ __('store.compare') }}"
                    aria-label="{{ __('store.compare') }}: {{ $product->name }}"
                    aria-pressed="{{ $compared ? 'true' : 'false' }}"
                    class="w-9 h-9 rounded-full border flex items-center justify-center transition-all duration-200 {{ $compared ? 'bg-velora-primary text-white border-velora-primary' : 'bg-white text-velora-text border-velora-gold hover:border-velora-primary hover:bg-velora-primary hover:text-white' }}">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21L3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5" />
                </svg>
            </button>
        </div>

        <!-- Stock / Ritual Pill -->
        @if ($product->isOutOfStock())
            <span class="absolute bottom-3 start-3 px-3 py-1 rounded-full bg-velora-text text-white text-xs font-bold">
                {{ __('store.out_of_stock') }}
            </span>
        @elseif ($product->isLowStock())
            <span class="absolute bottom-3 start-3 px-3 py-1 rounded-full bg-white border border-velora-primary text-velora-primary text-xs font-bold">
                {{ __('store.low_stock', ['count' => $product->in_stock]) }}
            </span>
        @elseif ($product->is_daily_essential)
            <span class="absolute bottom-3 start-3 px-3 py-1 rounded-full bg-white border border-velora-gold text-velora-text text-[11px] font-bold uppercase tracking-wider">
                {{ __('store.daily_essentials') }}
            </span>
        @endif
    </div>

    <!-- Product Details & CTA -->
    <div class="flex flex-col flex-1 p-5">
        <div class="flex items-center justify-between gap-2 mb-1.5">
            @if ($product->brand)
                <p class="text-xs font-bold uppercase tracking-[0.14em] text-velora-primary truncate">
                    {{ $product->brand->name }}
                </p>
            @endif
            @if ($product->size)
                <span class="text-xs font-bold text-velora-text shrink-0">{{ $product->size }}</span>
            @endif
        </div>

        <a wire:navigate href="/products/{{ $product->slug }}"
           class="font-display text-lg font-bold text-velora-text leading-snug hover:text-velora-primary transition line-clamp-2 mb-2">
            {{ $product->name }}
        </a>

        @if ($reviewCount > 0)
            <div class="flex items-center gap-1.5 mb-3">
                <x-rating-stars :rating="$avgRating" />
                <span class="text-xs font-bold text-velora-text">({{ $reviewCount }})</span>
            </div>
        @endif

        <div class="mt-auto pt-3.5 border-t border-velora-gold/40 flex items-center justify-between gap-3">
            <div class="flex flex-col">
                <span class="text-base font-bold text-velora-text tabular-nums">
                    {{ Number::currency($product->effective_price, 'EGP') }}
                </span>
                @if ($product->original_price && (float) $product->original_price > $product->effective_price)
                    <span class="text-xs font-semibold text-velora-text/75 line-through tabular-nums">
                        {{ Number::currency((float) $product->original_price, 'EGP') }}
                    </span>
                @endif
            </div>

            <button wire:click="addToCart({{ $product->id }})"
                    type="button"
                    @disabled($product->isOutOfStock())
                    class="inline-flex items-center justify-center px-4 py-2 rounded-full text-xs font-bold tracking-wide transition-all duration-200 {{ $product->isOutOfStock() ? 'bg-velora-blush text-velora-text cursor-not-allowed border border-velora-gold' : 'bg-velora-primary text-white hover:bg-velora-primary-hover active:scale-95 shadow-sm' }}">
                <span wire:loading.remove wire:target="addToCart({{ $product->id }})">{{ __('store.add_to_cart') }}</span>
                <span wire:loading wire:target="addToCart({{ $product->id }})">{{ __('store.adding') }}</span>
            </button>
        </div>
    </div>
</article>