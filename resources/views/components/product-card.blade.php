@props(['product', 'wishlisted' => false, 'compared' => false])

@php
    $placeholderImg = asset('images/velora-placeholder.svg');
    $primary = $product->primary_image;
    $imageUrl = $primary
        ? (str_starts_with($primary, 'http') ? $primary : asset('storage/' . $primary))
        : $placeholderImg;

    $avgRating = $product->approved_reviews_avg_rating ?? $product->approvedReviews->avg('rating') ?? 0;
    $reviewCount = $product->approved_reviews_count ?? $product->approvedReviews->count() ?? 0;
@endphp

<article class="group flex flex-col h-full bg-white border border-[#F3E4EA] rounded-2xl p-3.5 shadow-card transition-all duration-200 hover:shadow-hover hover:-translate-y-1 hover:border-[#F8C9D9]">
    <!-- Product Media Frame -->
    <div class="relative aspect-square rounded-xl overflow-hidden bg-[#FDF6F8] mb-3.5">
        <a wire:navigate href="/products/{{ $product->slug }}" class="block w-full h-full focus-visible:outline-none">
            <img src="{{ $imageUrl }}"
                 alt="{{ $product->name }}"
                 onerror="this.onerror=null;this.src='{{ $placeholderImg }}';"
                 loading="lazy"
                 decoding="async"
                 class="w-full h-full object-cover transition-transform duration-300 ease-out group-hover:scale-105" />
        </a>

        <!-- Top Status Badges (Real DB discount / featured only) -->
        <div class="absolute top-2.5 start-2.5 flex flex-col gap-1">
            @if ((float) $product->discount_percentage > 0)
                <span class="px-2.5 py-0.5 rounded-full bg-[#E5316E] text-white text-[11px] font-bold shadow-sm">
                    -{{ (int) round((float) $product->discount_percentage) }}%
                </span>
            @endif
            @if ($product->isOutOfStock())
                <span class="px-2.5 py-0.5 rounded-full bg-[#14142B] text-white text-[11px] font-bold">
                    {{ __('store.out_of_stock') }}
                </span>
            @elseif ($product->isLowStock())
                <span class="px-2.5 py-0.5 rounded-full bg-white/95 border border-[#E5316E]/30 text-[#E5316E] text-[11px] font-bold">
                    {{ __('store.low_stock', ['count' => $product->in_stock]) }}
                </span>
            @endif
        </div>

        <!-- Floating Quick Action Buttons (Wishlist + Quick View) -->
        <div class="absolute top-2.5 end-2.5 flex flex-col gap-1.5">
            <button wire:click="toggleWishlist({{ $product->id }})"
                    type="button"
                    aria-label="{{ __('store.wishlist') }}: {{ $product->name }}"
                    aria-pressed="{{ $wishlisted ? 'true' : 'false' }}"
                    class="w-8 h-8 rounded-full bg-white/95 border border-[#F3E4EA] flex items-center justify-center shadow-sm transition-all duration-200 hover:border-[#E5316E] hover:bg-[#E5316E] hover:text-white {{ $wishlisted ? 'text-[#E5316E]' : 'text-[#14142B]' }}">
                <svg class="w-4 h-4 {{ $wishlisted ? 'fill-current' : 'fill-transparent' }}" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                </svg>
            </button>
            <button type="button"
                    @click="$dispatch('open-quick-view', { productId: {{ $product->id }} })"
                    title="{{ __('store.quick_view') }}"
                    aria-label="{{ __('store.quick_view') }}: {{ $product->name }}"
                    class="w-8 h-8 rounded-full bg-white/95 border border-[#F3E4EA] text-[#14142B] flex items-center justify-center shadow-sm transition-all duration-200 hover:border-[#E5316E] hover:bg-[#E5316E] hover:text-white">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Product Details -->
    <div class="flex flex-col flex-1">
        <a wire:navigate href="/products/{{ $product->slug }}"
           class="text-sm sm:text-base font-bold text-[#14142B] leading-snug hover:text-[#E5316E] transition line-clamp-2 mb-1">
            {{ $product->name }}
        </a>

        <div class="flex items-center gap-2 text-xs text-[#14142B]/55 mb-2">
            @if ($product->size)
                <span>{{ $product->size }}</span>
            @endif
            @if ($product->brand)
                @if ($product->size) <span>•</span> @endif
                <span class="truncate">{{ $product->brand->name }}</span>
            @endif
        </div>

        @if ($reviewCount > 0)
            <div class="flex items-center gap-1.5 mb-2.5">
                <x-rating-stars :rating="$avgRating" />
                <span class="text-xs font-semibold text-[#14142B]/65">({{ $reviewCount }})</span>
            </div>
        @endif

        <div class="mt-auto pt-2 space-y-2.5">
            <div class="flex items-baseline gap-2">
                <span class="text-base sm:text-lg font-extrabold text-[#14142B] tabular-nums">
                    {{ Number::currency($product->effective_price, 'EGP') }}
                </span>
                @if ($product->original_price && (float) $product->original_price > $product->effective_price)
                    <span class="text-xs font-medium text-[#14142B]/45 line-through tabular-nums">
                        {{ Number::currency((float) $product->original_price, 'EGP') }}
                    </span>
                @endif
            </div>

            <button wire:click="addToCart({{ $product->id }})"
                    type="button"
                    @disabled($product->isOutOfStock())
                    class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all duration-200 {{ $product->isOutOfStock() ? 'bg-[#FDE7EF] text-[#14142B]/50 cursor-not-allowed' : 'bg-[#E5316E] text-white hover:bg-[#C4205A] active:scale-[0.98] shadow-sm' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                </svg>
                <span wire:loading.remove wire:target="addToCart({{ $product->id }})">{{ __('store.add_to_cart') }}</span>
                <span wire:loading wire:target="addToCart({{ $product->id }})">{{ __('store.adding') }}</span>
            </button>
        </div>
    </div>
</article>
