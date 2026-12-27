@php
    $fallbacks = [
        'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?auto=format&fit=crop&w=1000&q=85',
        'https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=1000&q=85',
        'https://images.unsplash.com/photo-1598440947619-2c35fc9aa908?auto=format&fit=crop&w=1000&q=85',
    ];
    $gallery = is_array($product->images) && count($product->images) ? $product->images : [];
    $resolveUrl = fn ($img) => str_starts_with($img, 'http') ? $img : asset('storage/' . $img);
    $images = count($gallery) ? array_map($resolveUrl, $gallery) : [$fallbacks[$product->id % count($fallbacks)]];
    $detailCompareIds = \App\Helpers\CompareManagement::getIds();
    $isCompared = in_array($product->id, $detailCompareIds);
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-16">
    <!-- Breadcrumb -->
    <nav class="text-xs text-cocoa-light mb-8 flex flex-wrap items-center gap-2">
        <a wire:navigate href="/" class="hover:text-rosewood">{{ __('store.home') }}</a>
        <span>/</span>
        <a wire:navigate href="/products" class="hover:text-rosewood">{{ __('store.shop') }}</a>
        @if ($product->category)
            <span>/</span>
            <a wire:navigate href="/products?selected_catagres[0]={{ $product->category->id }}" class="hover:text-rosewood">{{ $product->category->name }}</a>
        @endif
        <span>/</span>
        <span class="text-cocoa font-medium truncate">{{ $product->name }}</span>
    </nav>

    <!-- Main Product Showcase -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 mb-20">
        <!-- Gallery -->
        <div class="lg:col-span-6" x-data="{ activeImage: '{{ $images[0] }}' }">
            <div class="sticky top-32 space-y-4">
                <div class="relative aspect-[4/5] rounded-3xl overflow-hidden border border-beige bg-ivory shadow-card">
                    <img x-bind:src="activeImage" alt="{{ $product->name }}" class="w-full h-full object-cover" />
                    @if ((float) $product->discount_percentage > 0)
                        <span class="absolute top-4 start-4 px-3.5 py-1.5 rounded-full bg-rosewood text-cream text-xs font-bold shadow-sm">
                            -{{ (int) round((float) $product->discount_percentage) }}%
                        </span>
                    @endif
                </div>
                @if (count($images) > 1)
                    <div class="grid grid-cols-4 gap-3">
                        @foreach ($images as $img)
                            <button type="button" @click="activeImage = '{{ $img }}'"
                                    class="aspect-square rounded-2xl overflow-hidden border-2 transition"
                                    :class="activeImage === '{{ $img }}' ? 'border-rosewood ring-2 ring-rosewood/20' : 'border-beige hover:border-beige-dark'">
                                <img src="{{ $img }}" alt="{{ $product->name }}" class="w-full h-full object-cover" />
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Details -->
        <div class="lg:col-span-6">
            <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.2em] text-rosewood mb-3">
                @if ($product->brand)
                    <a wire:navigate href="/brands/{{ $product->brand->slug }}" class="hover:underline">{{ $product->brand->name }}</a>
                @endif
                @if ($product->category)
                    <span class="text-beige-dark">•</span>
                    <span class="text-gold-dark">{{ $product->category->name }}</span>
                @endif
            </div>

            <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold text-cocoa leading-tight mb-4">
                {{ $product->name }}
            </h1>

            <div class="flex flex-wrap items-center gap-4 text-xs text-cocoa-muted mb-6">
                @if ($product->approvedReviews->count() > 0)
                    <div class="flex items-center gap-1.5">
                        <x-rating-stars :rating="$product->average_rating" />
                        <span>{{ number_format($product->average_rating, 1) }} ({{ $product->approvedReviews->count() }})</span>
                    </div>
                @endif
                @if ($product->size)
                    <span class="px-3 py-1 rounded-full bg-ivory border border-beige font-medium">{{ $product->size }}</span>
                @endif
                @if ($product->sku)
                    <span>SKU: <strong class="text-cocoa">{{ $product->sku }}</strong></span>
                @endif
            </div>

            <!-- Price -->
            <div class="flex items-baseline gap-3 mb-5">
                <span class="text-3xl font-bold text-cocoa tabular-nums">
                    {{ Number::currency($product->effective_price, 'EGP') }}
                </span>
                @if ($product->original_price && (float) $product->original_price > $product->effective_price)
                    <span class="text-lg text-cocoa-light line-through tabular-nums">
                        {{ Number::currency((float) $product->original_price, 'EGP') }}
                    </span>
                @endif
            </div>

            <!-- Stock Pill -->
            <div class="mb-6">
                @if ($product->isOutOfStock())
                    <span class="inline-flex px-3.5 py-1 rounded-full bg-rosewood-tint border border-rosewood/30 text-rosewood-dark text-xs font-semibold">
                        {{ __('store.out_of_stock') }}
                    </span>
                @elseif ($product->isLowStock())
                    <span class="inline-flex px-3.5 py-1 rounded-full bg-gold-tint border border-gold/40 text-gold-dark text-xs font-semibold">
                        {{ __('store.low_stock', ['count' => $product->in_stock]) }}
                    </span>
                @else
                    <span class="inline-flex px-3.5 py-1 rounded-full bg-sage-tint border border-sage/40 text-sage-dark text-xs font-semibold">
                        {{ __('store.in_stock') }} ({{ $product->in_stock }})
                    </span>
                @endif
            </div>

            @if ($product->descriptian)
                <div class="text-sm sm:text-base text-cocoa-muted leading-relaxed mb-8 prose max-w-none">
                    {!! Str::markdown($product->descriptian) !!}
                </div>
            @endif

            @if ($product->skin_type || $product->hair_type)
                <div class="grid grid-cols-2 gap-3 mb-8">
                    @if ($product->skin_type)
                        <div class="p-4 rounded-2xl bg-ivory border border-beige">
                            <span class="block text-[10px] uppercase tracking-[0.18em] text-gold-dark font-bold mb-1">{{ __('store.skin_type') }}</span>
                            <span class="text-sm font-semibold text-cocoa">{{ config('cosmetics.skin_types.' . $product->skin_type, ucfirst($product->skin_type)) }}</span>
                        </div>
                    @endif
                    @if ($product->hair_type)
                        <div class="p-4 rounded-2xl bg-ivory border border-beige">
                            <span class="block text-[10px] uppercase tracking-[0.18em] text-gold-dark font-bold mb-1">{{ __('store.hair_type') }}</span>
                            <span class="text-sm font-semibold text-cocoa">{{ config('cosmetics.hair_types.' . $product->hair_type, ucfirst($product->hair_type)) }}</span>
                        </div>
                    @endif
                </div>
            @endif

            <!-- Quantity & Actions -->
            <div class="flex flex-wrap items-center gap-3 mb-10">
                <div class="inline-flex items-center rounded-full border border-beige-dark bg-cream-card overflow-hidden">
                    <button wire:click="decreaseQty" type="button" class="w-11 h-12 text-lg text-cocoa hover:bg-ivory transition">−</button>
                    <input type="number" wire:model="quantity" readonly class="w-12 h-12 text-center text-sm font-semibold bg-transparent border-0 focus:ring-0" />
                    <button wire:click="increaseQty" type="button" class="w-11 h-12 text-lg text-cocoa hover:bg-ivory transition">+</button>
                </div>

                <button wire:click="addToCart({{ $product->id }})"
                        @disabled($product->isOutOfStock())
                        class="btn-velora flex-1 !py-3.5">
                    <span wire:loading.remove wire:target="addToCart({{ $product->id }})">
                        {{ $product->isOutOfStock() ? __('store.out_of_stock') : __('store.add_to_cart') }}
                    </span>
                    <span wire:loading wire:target="addToCart({{ $product->id }})">{{ __('store.adding') }}</span>
                </button>

                <button wire:click="toggleWishlist({{ $product->id }})"
                        type="button"
                        class="w-12 h-12 rounded-full border border-beige-dark bg-cream-card flex items-center justify-center hover:border-rosewood transition"
                        aria-label="Toggle wishlist">
                    <svg class="w-5 h-5 {{ $inWishlist ? 'fill-rosewood text-rosewood' : 'fill-transparent text-cocoa-muted' }}" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                    </svg>
                </button>

                <button wire:click="toggleCompare({{ $product->id }})"
                        type="button"
                        title="{{ __('store.compare') }}"
                        aria-label="Toggle compare"
                        class="w-12 h-12 rounded-full border flex items-center justify-center transition {{ $isCompared ? 'bg-cocoa text-cream border-cocoa' : 'border-beige-dark bg-cream-card text-cocoa-muted hover:border-rosewood' }}">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21L3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5" />
                    </svg>
                </button>
            </div>

            <!-- Accordions -->
            <div class="divide-y divide-beige border-y border-beige">
                @if ($product->ingredients)
                    <details open class="py-4 group">
                        <summary class="flex items-center justify-between cursor-pointer text-sm font-semibold text-cocoa">
                            <span>{{ __('store.ingredients') }}</span>
                            <span class="text-rosewood text-lg group-open:rotate-45 transition-transform">+</span>
                        </summary>
                        <p class="mt-3 text-sm text-cocoa-muted leading-relaxed">{{ $product->ingredients }}</p>
                    </details>
                @endif

                @if ($product->usage_instructions)
                    <details class="py-4 group">
                        <summary class="flex items-center justify-between cursor-pointer text-sm font-semibold text-cocoa">
                            <span>{{ __('store.how_to_use') }}</span>
                            <span class="text-rosewood text-lg group-open:rotate-45 transition-transform">+</span>
                        </summary>
                        <p class="mt-3 text-sm text-cocoa-muted leading-relaxed">{{ $product->usage_instructions }}</p>
                    </details>
                @endif

                @if ($product->warnings)
                    <details class="py-4 group">
                        <summary class="flex items-center justify-between cursor-pointer text-sm font-semibold text-rosewood-dark">
                            <span>{{ __('store.warnings') }}</span>
                            <span class="text-rosewood-dark text-lg group-open:rotate-45 transition-transform">+</span>
                        </summary>
                        <p class="mt-3 text-sm text-cocoa-muted leading-relaxed">{{ $product->warnings }}</p>
                    </details>
                @endif
            </div>
        </div>
    </div>

    <!-- Reviews Section -->
    <section class="border-t border-beige pt-14 mb-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-4">
                <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-rosewood mb-2">{{ __('store.reviews') }}</p>
                <h2 class="font-display text-3xl font-bold text-cocoa mb-3">
                    {{ number_format($product->average_rating, 1) }} / 5.0
                </h2>
                <x-rating-stars :rating="$product->average_rating" size="w-5 h-5" />
                <p class="text-xs text-cocoa-light mt-2 mb-6">{{ $product->approvedReviews->count() }} {{ __('store.reviews') }}</p>

                @auth
                    <form wire:submit.prevent="submitReview" class="surface-card p-5 space-y-4">
                        <h3 class="font-display text-lg font-bold text-cocoa">{{ __('store.write_review') }}</h3>
                        <select wire:model="rating" class="input-velora">
                            <option value="5">★★★★★ (5)</option>
                            <option value="4">★★★★☆ (4)</option>
                            <option value="3">★★★☆☆ (3)</option>
                            <option value="2">★★☆☆☆ (2)</option>
                            <option value="1">★☆☆☆☆ (1)</option>
                        </select>
                        <input type="text" wire:model="review_title" placeholder="Title (optional)" class="input-velora" />
                        <textarea wire:model="review_comment" rows="3" placeholder="Share your experience..." class="input-velora"></textarea>
                        @error('review_comment') <p class="text-xs text-rosewood-dark">{{ $message }}</p> @enderror
                        <button type="submit" class="btn-velora w-full">{{ __('store.submit_review') }}</button>
                    </form>
                @else
                    <a wire:navigate href="/login" class="btn-outline w-full">{{ __('store.login') }}</a>
                @endauth
            </div>

            <div class="lg:col-span-8 space-y-4">
                @forelse ($product->approvedReviews as $review)
                    <div class="surface-card p-6">
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <div class="flex items-center gap-2.5">
                                <span class="font-semibold text-sm text-cocoa">{{ $review->user->name ?? 'Customer' }}</span>
                                @if ($review->is_verified_purchase)
                                    <span class="px-2.5 py-0.5 rounded-full bg-sage-tint text-sage-dark text-[10px] font-bold uppercase tracking-wider">Verified</span>
                                @endif
                            </div>
                            <span class="text-xs text-cocoa-light">{{ $review->created_at->diffForHumans() }}</span>
                        </div>
                        <x-rating-stars :rating="$review->rating" />
                        @if ($review->title)
                            <p class="font-semibold text-cocoa mt-2">{{ $review->title }}</p>
                        @endif
                        <p class="text-sm text-cocoa-muted mt-1 leading-relaxed">{{ $review->comment }}</p>
                    </div>
                @empty
                    <div class="surface-card p-10 text-center text-cocoa-muted text-sm">
                        Be the first to share your experience with this product.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Related Products -->
    @if ($relatedProducts->isNotEmpty())
        <section class="border-t border-beige pt-14">
            <x-section-heading
                :eyebrow="__('store.curated_categories')"
                :title="__('store.related_products')"
                href="/products"
            />
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($relatedProducts as $related)
                    <x-product-card :product="$related" :wishlisted="in_array($related->id, $wishlistIds)" :compared="in_array($related->id, $detailCompareIds)" />
                @endforeach
            </div>
        </section>
    @endif
</div>
