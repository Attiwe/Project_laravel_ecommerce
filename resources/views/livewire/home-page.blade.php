<div>
    @php
        $placeholderImg = asset('images/velora-placeholder.svg');
        $categoryImages = [
            'skincare'      => 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?auto=format&fit=crop&w=700&q=80',
            'haircare'      => 'https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&w=700&q=80',
            'makeup'        => 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?auto=format&fit=crop&w=700&q=80',
            'body-care'     => 'https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=700&q=80',
            'fragrance'     => 'https://images.unsplash.com/photo-1541643600914-78b084683601?auto=format&fit=crop&w=700&q=80',
            'personal-care' => 'https://images.unsplash.com/photo-1556228578-8c89e6adf883?auto=format&fit=crop&w=700&q=80',
            'beauty-tools'  => 'https://images.unsplash.com/photo-1512496015851-a90fb38ba796?auto=format&fit=crop&w=700&q=80',
        ];

        $isRtl = app()->getLocale() === 'ar';
        $heroSlides = $heroSlides ?? trans('store.hero_slides');
    @endphp

    <!-- 1. Full-Width Hero Slider (VINO FAST Layout Reference: Offer & Headline Side + Model & Product Side, Arrows & Swipe) -->
    <section
        x-data="{
            active: 0,
            total: {{ count($heroSlides) }},
            paused: false,
            timer: null,
            touchStartX: 0,
            isRtl: {{ $isRtl ? 'true' : 'false' }},
            start() {
                if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                this.timer = setInterval(() => { if (!this.paused) this.next(); }, 6000);
            },
            next() { this.active = (this.active + 1) % this.total; },
            prev() { this.active = (this.active - 1 + this.total) % this.total; },
            handleSwipe(endX) {
                const delta = endX - this.touchStartX;
                if (Math.abs(delta) < 40) return;
                if (this.isRtl) {
                    delta > 0 ? this.next() : this.prev();
                } else {
                    delta < 0 ? this.next() : this.prev();
                }
            }
        }"
        x-init="start()"
        @mouseenter="paused = true"
        @mouseleave="paused = false"
        @touchstart.passive="touchStartX = $event.changedTouches[0].screenX; paused = true"
        @touchend.passive="handleSwipe($event.changedTouches[0].screenX); paused = false"
        aria-roledescription="carousel"
        aria-label="{{ __('store.hero_eyebrow') }}"
        class="relative w-full overflow-hidden bg-velora-blush border-b-2 border-velora-gold select-none"
    >
        <!-- Slides Container -->
        <div class="relative w-full grid lg:grid-cols-12 min-h-[460px] lg:min-h-[540px]">

            <!-- Start Side: Solid Deep Rose Offer & Headline Panel (White Text, >= 4.5:1 Contrast) -->
            <div class="lg:col-span-6 relative bg-velora-primary text-white flex items-center px-6 sm:px-12 lg:ps-16 lg:pe-20 py-12 lg:py-16 z-10">
                <!-- Decorative Gold-Bronze Curved Divider Arc -->
                <svg class="hidden lg:block absolute top-0 end-0 h-full w-16 translate-x-1/2 rtl:-translate-x-1/2 rtl:-scale-x-100 pointer-events-none z-20"
                     viewBox="0 0 64 540" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,0 C48,140 48,400 0,540 L64,540 L64,0 Z" fill="#FFDDD3" />
                    <path d="M2,0 C50,140 50,400 2,540" fill="none" stroke="#C07A45" stroke-width="4" />
                </svg>

                <div class="w-full max-w-xl mx-auto lg:mx-0">
                    @foreach ($heroSlides as $idx => $slide)
                        <div x-show="active === {{ $idx }}"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 translate-y-2"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             @if ($idx > 0) x-cloak @endif
                             class="w-full">

                            <!-- Top Tag Pill -->
                            @if (!empty($slide['tag']))
                                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white text-velora-primary border border-velora-gold text-xs font-extrabold uppercase tracking-[0.16em] mb-5 shadow-sm">
                                    <span class="w-2 h-2 rounded-full bg-velora-primary" aria-hidden="true"></span>
                                    <span>{{ $slide['tag'] }}</span>
                                </div>
                            @endif

                            <!-- Main Headline -->
                            <h1 class="font-display text-4xl sm:text-5xl lg:text-[3.75rem] font-bold text-white leading-[1.08] mb-5">
                                {{ $slide['title'] }}
                            </h1>

                            <!-- Highlighted Offer Pill (VINO FAST Style Callout) -->
                            @if (!empty($slide['offer']))
                                <div class="inline-flex items-center gap-2.5 px-5 py-2.5 rounded-full bg-velora-text border-2 border-velora-gold text-white text-sm sm:text-base font-extrabold tracking-wide mb-5 shadow-card">
                                    <span class="text-velora-blush" aria-hidden="true">✦</span>
                                    <span>{{ $slide['offer'] }}</span>
                                </div>
                            @endif

                            <!-- Subtitle (min 16px, crisp white) -->
                            @if (!empty($slide['subtitle']))
                                <p class="text-base sm:text-lg text-white leading-relaxed mb-8 max-w-lg">
                                    {{ $slide['subtitle'] }}
                                </p>
                            @endif

                            <!-- Primary & Secondary CTA Buttons -->
                            <div class="flex flex-wrap items-center gap-3.5">
                                <a wire:navigate href="{{ $slide['cta_href'] }}" class="btn-hero-contrast">
                                    <span>{{ $slide['cta_label'] }}</span>
                                    <svg class="w-4 h-4 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                    </svg>
                                </a>
                                @if (!empty($slide['secondary_label']) && !empty($slide['secondary_href']))
                                    <a wire:navigate href="{{ $slide['secondary_href'] }}"
                                       class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full border-2 border-white bg-velora-text text-white text-base font-bold hover:bg-white hover:text-velora-primary transition duration-200">
                                        {{ $slide['secondary_label'] }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- End Side: Model with Product Showcase (Solid Peach/Blush Stage, Zero Faded Overlays) -->
            <div class="lg:col-span-6 relative bg-velora-peach min-h-[340px] sm:min-h-[420px] lg:min-h-[540px] overflow-hidden flex items-center justify-center">
                @foreach ($heroSlides as $idx => $slide)
                    <img src="{{ $slide['image'] }}"
                         alt="{{ $slide['image_alt'] }}"
                         onerror="this.onerror=null;this.src='{{ $placeholderImg }}';"
                         x-show="active === {{ $idx }}"
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 scale-105"
                         x-transition:enter-end="opacity-100 scale-100"
                         @if ($idx > 0) x-cloak @endif
                         class="absolute inset-0 w-full h-full object-cover object-center" />
                @endforeach

                <!-- Solid High-Contrast Promo Card (does not obscure model face) -->
                @foreach ($heroSlides as $idx => $slide)
                    @if (!empty($slide['badge_title']) || !empty($slide['badge_code']))
                        <div x-show="active === {{ $idx }}"
                             x-transition.duration.200ms
                             @if ($idx > 0) x-cloak @endif
                             class="hidden sm:flex items-center gap-3.5 bg-white border-2 border-velora-gold rounded-[18px] px-4 py-3 shadow-soft absolute bottom-6 start-6 lg:start-12 z-20 max-w-xs">
                            <span class="w-11 h-11 rounded-full bg-velora-primary text-white flex items-center justify-center shrink-0 border border-velora-gold">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09Z" />
                                </svg>
                            </span>
                            <div>
                                @if (!empty($slide['badge_eyebrow']))
                                    <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-velora-primary">{{ $slide['badge_eyebrow'] }}</p>
                                @endif
                                @if (!empty($slide['badge_title']))
                                    <p class="font-display text-base font-bold text-velora-text leading-tight">{{ $slide['badge_title'] }}</p>
                                @endif
                                @if (!empty($slide['badge_code']))
                                    <p class="text-xs font-extrabold text-velora-primary tracking-wider mt-0.5">{{ $slide['badge_code'] }}</p>
                                @endif
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>

        <!-- Edge Arrow Controls (VINO FAST Style, Mirrored in RTL) -->
        <button @click="prev()"
                type="button"
                aria-label="{{ __('store.prev_slide') }}"
                class="hidden sm:flex items-center justify-center w-11 h-11 rounded-lg bg-white border-2 border-velora-gold text-velora-text hover:bg-velora-primary hover:text-white hover:border-white shadow-soft transition duration-200 absolute top-1/2 -translate-y-1/2 start-3 lg:start-5 z-30">
            <svg class="w-5 h-5 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
        </button>
        <button @click="next()"
                type="button"
                aria-label="{{ __('store.next_slide') }}"
                class="hidden sm:flex items-center justify-center w-11 h-11 rounded-lg bg-white border-2 border-velora-gold text-velora-text hover:bg-velora-primary hover:text-white hover:border-white shadow-soft transition duration-200 absolute top-1/2 -translate-y-1/2 end-3 lg:end-5 z-30">
            <svg class="w-5 h-5 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
            </svg>
        </button>

        <!-- Bottom Slide Indicators + Mobile Arrows -->
        <div class="bg-velora-text border-t border-velora-gold px-4 sm:px-8 py-3 flex items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                @foreach ($heroSlides as $idx => $slide)
                    <button @click="active = {{ $idx }}"
                            type="button"
                            aria-label="{{ __('store.go_to_slide', ['number' => $idx + 1]) }}"
                            :aria-current="active === {{ $idx }} ? 'true' : 'false'"
                            class="h-2.5 rounded-full transition-all duration-200"
                            :class="active === {{ $idx }} ? 'w-10 bg-white border border-velora-gold' : 'w-2.5 bg-velora-peach hover:bg-white'"></button>
                @endforeach
            </div>
            <div class="flex sm:hidden items-center gap-2">
                <button @click="prev()" type="button" aria-label="{{ __('store.prev_slide') }}"
                        class="w-9 h-9 rounded-full bg-white text-velora-text border border-velora-gold flex items-center justify-center">
                    <svg class="w-4 h-4 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                </button>
                <button @click="next()" type="button" aria-label="{{ __('store.next_slide') }}"
                        class="w-9 h-9 rounded-full bg-white text-velora-text border border-velora-gold flex items-center justify-center">
                    <svg class="w-4 h-4 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </button>
            </div>
            <span class="hidden sm:inline text-xs font-bold uppercase tracking-[0.16em] text-velora-blush">
                {{ __('store.brand_name') }} — {{ __('store.brand_tagline') }}
            </span>
        </div>
    </section>

    <!-- 2. Trust Badges Strip (Deep Rose #B0305C, White Text, Gold Icons) -->
    <x-trust-badges />

    <!-- 3. Shop by Category (Main White #FFFFFF Background) -->
    <section class="bg-white py-16 lg:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-section-heading
                :eyebrow="__('store.curated_categories')"
                :title="__('store.shop_by_category')"
                href="/categories"
            />

            @if ($categories->isNotEmpty())
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-5">
                    @foreach ($categories as $index => $cat)
                        @php
                            $catImg = $cat->image
                                ? (str_starts_with($cat->image, 'http') ? $cat->image : asset('storage/' . $cat->image))
                                : ($categoryImages[$cat->slug] ?? $placeholderImg);
                        @endphp
                        <a wire:navigate
                           href="/products?selected_catagres[0]={{ $cat->id }}"
                           class="group flex flex-col rounded-[20px] overflow-hidden border-2 border-velora-gold bg-white shadow-card hover:border-velora-primary hover:shadow-hover transition-all duration-200 {{ $index === 0 ? 'sm:col-span-2 lg:col-span-1' : '' }}">
                            <div class="aspect-[4/3] overflow-hidden bg-velora-blush">
                                <img src="{{ $catImg }}" alt="{{ $cat->name }}"
                                    onerror="this.onerror=null;this.src='{{ $placeholderImg }}';" loading="lazy"
                                    decoding="async"
                                    class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105" />
                            </div>
                            <div class="p-4 bg-white border-t border-velora-gold flex items-center justify-between gap-2">
                                <p class="font-display text-lg sm:text-xl text-velora-text font-bold group-hover:text-velora-primary transition">{{ $cat->name }}</p>
                                <svg class="w-4 h-4 text-velora-primary shrink-0 rtl:rotate-180 transition-transform duration-200 group-hover:translate-x-1 rtl:group-hover:-translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                </svg>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="surface-card p-10 text-center">
                    <p class="text-base text-velora-text">{{ __('store.no_products') }}</p>
                </div>
            @endif
        </div>
    </section>

    <!-- 4. Best Sellers (Blush #FFDDD3 Background) -->
    <section class="bg-velora-blush border-y-2 border-velora-gold py-16 lg:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-section-heading
                :eyebrow="__('store.best_sellers_eyebrow')"
                :title="__('store.best_sellers')"
                href="/products?sort=popular"
            />
            @if ($bestSellers->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ($bestSellers as $product)
                        <x-product-card :product="$product" :wishlisted="in_array($product->id, $wishlistIds)"
                            :compared="in_array($product->id, $compareIds)" />
                    @endforeach
                </div>
            @else
                <div class="surface-card p-10 text-center">
                    <p class="text-base text-velora-text mb-4">{{ __('store.no_products') }}</p>
                    <a wire:navigate href="/products" class="btn-velora">{{ __('store.shop') }}</a>
                </div>
            @endif
        </div>
    </section>

    <!-- 5. Offer Banner (White #FFFFFF Section with Crisp Solid Split Banner) -->
    <section class="bg-white py-16 lg:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-0 rounded-[20px] overflow-hidden border-2 border-velora-gold shadow-soft">
                <div class="p-8 sm:p-12 lg:p-16 bg-velora-primary text-white flex flex-col justify-center">
                    <span class="inline-flex items-center self-start px-4 py-1.5 rounded-full bg-white border border-velora-gold text-velora-primary text-xs font-extrabold uppercase tracking-[0.16em] mb-5">
                        {{ __('store.promo_eyebrow') }}
                    </span>
                    <h2 class="font-display text-3xl sm:text-4xl lg:text-[2.75rem] font-bold text-white leading-tight mb-5">
                        {{ __('store.promo_title') }}
                    </h2>
                    <p class="text-base text-white leading-relaxed mb-8 max-w-md">
                        {{ __('store.promo_subtitle') }}
                    </p>
                    <div class="flex flex-wrap items-center gap-3">
                        <a wire:navigate href="/products?selected_sale[0]=1" class="btn-hero-contrast">
                            <span>{{ __('store.promo_cta') }}</span>
                            <svg class="w-4 h-4 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                        <a wire:navigate href="/build-your-basket"
                           class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full border-2 border-white text-white bg-velora-text text-base font-bold hover:bg-white hover:text-velora-primary transition duration-200">
                            {{ __('store.build_basket') }}
                        </a>
                    </div>
                </div>
                <div class="relative min-h-[300px] lg:min-h-[440px] bg-velora-peach">
                    <img src="https://images.unsplash.com/photo-1611930022073-b7a4ba5fcccd?auto=format&fit=crop&w=1000&q=85"
                         alt="{{ __('store.promo_title') }}"
                         onerror="this.onerror=null;this.src='{{ $placeholderImg }}';"
                         loading="lazy"
                         decoding="async"
                         class="w-full h-full object-cover" />
                </div>
            </div>
        </div>
    </section>

    <!-- 6. Featured Products (Peach #F9C9AA Background) -->
    @if ($featuredProducts->isNotEmpty())
        <section class="bg-velora-peach border-y-2 border-velora-gold py-16 lg:py-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <x-section-heading
                    :eyebrow="__('store.featured_eyebrow')"
                    :title="__('store.featured_products')"
                    href="/products?Selected_featured[0]=1"
                />
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ($featuredProducts as $product)
                        <x-product-card :product="$product" :wishlisted="in_array($product->id, $wishlistIds)" :compared="in_array($product->id, $compareIds)" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- 7. Shop by Concern (White #FFFFFF Background) -->
    @if ($concerns->isNotEmpty())
        <section class="bg-white py-16 lg:py-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <x-section-heading
                    :eyebrow="__('store.concern_eyebrow')"
                    :title="__('store.shop_by_concern')"
                    href="/concerns"
                />
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                    @foreach ($concerns as $concern)
                        <a wire:navigate href="/concerns/{{ $concern->slug }}"
                           class="group surface-card p-5 hover:border-velora-primary hover:bg-velora-blush hover:shadow-hover transition duration-200 flex items-center justify-between gap-2">
                            <div>
                                <span class="inline-block px-2.5 py-0.5 rounded-full bg-velora-peach border border-velora-gold text-velora-text text-xs font-bold uppercase tracking-wider mb-2">{{ $concern->group }}</span>
                                <span class="block font-display text-lg font-bold text-velora-text group-hover:text-velora-primary transition">{{ $concern->localized_name }}</span>
                            </div>
                            <svg class="w-4 h-4 text-velora-primary group-hover:translate-x-1 rtl:rotate-180 rtl:group-hover:-translate-x-1 transition-transform shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- 8. Bundles & Routines (Blush #FFDDD3 Background) -->
    @if ($bundles->isNotEmpty())
        <section class="bg-velora-blush border-y-2 border-velora-gold py-16 lg:py-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <x-section-heading
                    :eyebrow="__('store.bundles_eyebrow')"
                    :title="__('store.bundles_title')"
                    href="/bundles"
                />
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    @foreach ($bundles as $bundle)
                        <div class="surface-card p-6 flex flex-col hover:border-velora-primary hover:shadow-hover transition duration-200">
                            <div class="flex items-start justify-between gap-2 mb-3">
                                <h3 class="font-display text-xl font-bold text-velora-text">{{ $bundle->localized_name }}</h3>
                                @if ((float) $bundle->discount_percentage > 0)
                                    <span class="px-3 py-1 rounded-full bg-velora-primary text-white text-xs font-bold shrink-0">-{{ (int) round((float) $bundle->discount_percentage) }}%</span>
                                @endif
                            </div>
                            <p class="text-base text-velora-text mb-5 leading-relaxed">{{ $bundle->localized_description }}</p>
                            <div class="mt-auto pt-4 border-t border-velora-gold/50 flex items-center justify-between gap-3">
                                <div>
                                    <span class="text-lg font-bold text-velora-text tabular-nums">{{ Number::currency((float) $bundle->bundle_price, 'EGP') }}</span>
                                    <span class="block text-xs font-semibold text-velora-text/75 line-through tabular-nums">{{ Number::currency((float) $bundle->original_price, 'EGP') }}</span>
                                </div>
                                <button wire:click="addBundleToCart({{ $bundle->id }})" type="button" class="btn-velora !py-2.5 !px-5 !text-sm">
                                    {{ __('store.add_bundle_to_cart') }}
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- 9. New Arrivals (White #FFFFFF Background) -->
    @if ($newArrivals->isNotEmpty())
        <section class="bg-white py-16 lg:py-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <x-section-heading
                    :eyebrow="__('store.new_arrivals_eyebrow')"
                    :title="__('store.new_arrivals')"
                    href="/products?sort=latest"
                />
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ($newArrivals as $product)
                        <x-product-card :product="$product" :wishlisted="in_array($product->id, $wishlistIds)" :compared="in_array($product->id, $compareIds)" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- 10. Trending Now (Peach #F9C9AA Background) -->
    @if ($trendingProducts->isNotEmpty())
        <section class="bg-velora-peach border-y-2 border-velora-gold py-16 lg:py-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <x-section-heading
                    :eyebrow="__('store.trending_eyebrow')"
                    :title="__('store.trending_now')"
                    href="/products?sort=popular"
                />
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ($trendingProducts as $product)
                        <x-product-card :product="$product" :wishlisted="in_array($product->id, $wishlistIds)" :compared="in_array($product->id, $compareIds)" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- 11. Daily Essentials (Blush #FFDDD3 Background) -->
    @if ($dailyEssentials->isNotEmpty())
        <section class="bg-velora-blush border-b-2 border-velora-gold py-16 lg:py-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <x-section-heading
                    :eyebrow="__('store.daily_eyebrow')"
                    :title="__('store.daily_essentials')"
                    href="/products?daily_essentials=1"
                />
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ($dailyEssentials as $product)
                        <x-product-card :product="$product" :wishlisted="in_array($product->id, $wishlistIds)" :compared="in_array($product->id, $compareIds)" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- 12. Shop by Brand (White #FFFFFF Background) -->
    @if ($brands->isNotEmpty())
        <section class="bg-white py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <x-floral-divider class="mb-10" />
                <p class="text-center text-xs font-extrabold uppercase tracking-[0.22em] text-velora-primary mb-8">
                    {{ __('store.our_brands') }}
                </p>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    @foreach ($brands as $brand)
                        <a wire:navigate href="/brands/{{ $brand->slug }}"
                           class="flex items-center justify-center h-20 px-6 rounded-[18px] bg-white border-2 border-velora-gold text-velora-text font-display text-lg font-bold tracking-wide hover:border-velora-primary hover:bg-velora-blush hover:text-velora-primary hover:shadow-card transition duration-200">
                            {{ $brand->name }}
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</div>