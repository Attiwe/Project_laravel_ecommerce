<div x-data="{ open: @entangle('isOpen') }"
     @keydown.escape.window="open = false">
    @if ($product)
        @php
            $placeholderImg = asset('images/velora-placeholder.svg');
            $gallery = is_array($product->images) && count($product->images) ? $product->images : [];
            $resolveUrl = fn ($img) => str_starts_with($img, 'http') ? $img : asset('storage/' . $img);
            $images = count($gallery) ? array_map($resolveUrl, $gallery) : [$placeholderImg];
            $avgRating = $product->approved_reviews_avg_rating ?? 0;
            $reviewCount = $product->approved_reviews_count ?? 0;
        @endphp

        <div x-show="open"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             x-cloak
             role="dialog"
             aria-modal="true"
             aria-label="{{ $product->name }}"
             class="fixed inset-0 z-[90] flex items-center justify-center p-4 bg-[#14142B]/55 backdrop-blur-sm">

            <div @click.outside="open = false"
                 x-data="{ activeImg: '{{ $images[0] }}' }"
                 class="relative w-full max-w-3xl bg-white rounded-3xl shadow-2xl overflow-hidden border border-[#FDE7EF] grid grid-cols-1 md:grid-cols-12 max-h-[90vh] overflow-y-auto">

                <button type="button"
                        wire:click="close"
                        aria-label="{{ __('store.close_menu') }}"
                        class="absolute top-4 end-4 z-10 w-9 h-9 rounded-full bg-white/95 border border-[#F3E4EA] text-[#14142B] hover:bg-[#FDE7EF] hover:text-[#E5316E] flex items-center justify-center shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>

                <!-- Product Visual -->
                <div class="md:col-span-5 bg-[#FDF6F8] p-5 flex flex-col justify-center">
                    <div class="aspect-square rounded-2xl overflow-hidden bg-white border border-[#F3E4EA]">
                        <img :src="activeImg"
                             alt="{{ $product->name }}"
                             onerror="this.onerror=null;this.src='{{ $placeholderImg }}';"
                             class="w-full h-full object-cover" />
                    </div>
                    @if (count($images) > 1)
                        <div class="grid grid-cols-4 gap-2 mt-3">
                            @foreach (array_slice($images, 0, 4) as $thumb)
                                <button type="button"
                                        @click="activeImg = '{{ $thumb }}'"
                                        class="aspect-square rounded-xl overflow-hidden border-2 transition"
                                        :class="activeImg === '{{ $thumb }}' ? 'border-[#E5316E]' : 'border-[#F3E4EA]'">
                                    <img src="{{ $thumb }}" alt="{{ $product->name }}" class="w-full h-full object-cover" />
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Product Details -->
                <div class="md:col-span-7 p-6 sm:p-8 flex flex-col">
                    <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#E5316E] mb-2">
                        @if ($product->brand)
                            <span>{{ $product->brand->name }}</span>
                        @endif
                        @if ($product->category)
                            <span class="text-[#14142B]/30">•</span>
                            <span class="text-[#14142B]/65">{{ $product->category->name }}</span>
                        @endif
                    </div>

                    <h3 class="text-2xl font-extrabold text-[#14142B] leading-snug mb-2">
                        {{ $product->name }}
                    </h3>

                    <div class="flex flex-wrap items-center gap-3 text-xs text-[#14142B]/70 mb-4">
                        @if ($product->size)
                            <span class="px-2.5 py-0.5 rounded-full bg-[#FDE7EF] text-[#E5316E] font-bold">{{ $product->size }}</span>
                        @endif
                        @if ($reviewCount > 0)
                            <div class="flex items-center gap-1">
                                <x-rating-stars :rating="$avgRating" />
                                <span>({{ $reviewCount }})</span>
                            </div>
                        @endif
                        <span>
                            @if ($product->isOutOfStock())
                                <strong class="text-red-600">{{ __('store.out_of_stock') }}</strong>
                            @elseif ($product->isLowStock())
                                <strong class="text-[#E5316E]">{{ __('store.low_stock', ['count' => $product->in_stock]) }}</strong>
                            @else
                                <strong class="text-emerald-700">{{ __('store.in_stock') }}</strong>
                            @endif
                        </span>
                    </div>

                    <div class="flex items-baseline gap-3 mb-4">
                        <span class="text-2xl font-extrabold text-[#14142B] tabular-nums">
                            {{ Number::currency($product->effective_price, 'EGP') }}
                        </span>
                        @if ($product->original_price && (float) $product->original_price > $product->effective_price)
                            <span class="text-sm text-[#14142B]/50 line-through tabular-nums">
                                {{ Number::currency((float) $product->original_price, 'EGP') }}
                            </span>
                        @endif
                    </div>

                    @if ($product->descriptian)
                        <p class="text-sm text-[#14142B]/75 leading-relaxed line-clamp-3 mb-6">
                            {{ strip_tags($product->descriptian) }}
                        </p>
                    @endif

                    <div class="mt-auto space-y-3 pt-4 border-t border-[#F3E4EA]">
                        <div class="flex items-center gap-3">
                            <div class="inline-flex items-center rounded-full border border-[#F0D6E0] bg-white">
                                <button wire:click="decrementQty" type="button" class="w-9 h-10 font-bold text-[#14142B] hover:text-[#E5316E] transition">−</button>
                                <span class="w-8 text-center text-sm font-bold tabular-nums">{{ $quantity }}</span>
                                <button wire:click="incrementQty({{ (int) $product->in_stock }})" type="button" class="w-9 h-10 font-bold text-[#14142B] hover:text-[#E5316E] transition">+</button>
                            </div>

                            <button wire:click="addToCart"
                                    type="button"
                                    @disabled($product->isOutOfStock())
                                    class="flex-1 btn-velora !py-2.5">
                                <span wire:loading.remove wire:target="addToCart">{{ __('store.add_to_cart') }}</span>
                                <span wire:loading wire:target="addToCart">{{ __('store.adding') }}</span>
                            </button>

                            <button wire:click="toggleWishlist"
                                    type="button"
                                    aria-label="{{ __('store.wishlist') }}"
                                    class="w-11 h-11 rounded-full border border-[#F0D6E0] flex items-center justify-center transition {{ $wishlisted ? 'bg-[#FDE7EF] text-[#E5316E] border-[#E5316E]' : 'bg-white text-[#14142B] hover:border-[#E5316E] hover:text-[#E5316E]' }}">
                                <svg class="w-5 h-5 {{ $wishlisted ? 'fill-current' : 'fill-transparent' }}" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                                </svg>
                            </button>
                        </div>

                        <a wire:navigate href="/products/{{ $product->slug }}" wire:click="close"
                           class="block text-center text-xs font-bold text-[#E5316E] hover:underline pt-1">
                            {{ __('store.view_full_details') }} →
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
