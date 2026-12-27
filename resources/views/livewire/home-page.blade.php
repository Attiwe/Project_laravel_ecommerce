<div>
    @php
        $placeholderImg = asset('images/velora-placeholder.svg');
        $categoryImages = [
            'skincare'      => 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?auto=format&fit=crop&w=600&q=80',
            'haircare'      => 'https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&w=600&q=80',
            'makeup'        => 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?auto=format&fit=crop&w=600&q=80',
            'body-care'     => 'https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=600&q=80',
            'fragrance'     => 'https://images.unsplash.com/photo-1541643600914-78b084683601?auto=format&fit=crop&w=600&q=80',
            'personal-care' => 'https://images.unsplash.com/photo-1556228578-8c89e6adf883?auto=format&fit=crop&w=600&q=80',
            'beauty-tools'  => 'https://images.unsplash.com/photo-1512496015851-a90fb38ba796?auto=format&fit=crop&w=600&q=80',
        ];
        $heroImage = !empty($heroSlide['image']) ? $heroSlide['image'] : $placeholderImg;
        $heroAlt = !empty($heroSlide['image_alt']) ? $heroSlide['image_alt'] : __('store.brand_name');

        $benefits = [
            [
                'title' => __('store.benefit_curated_title'),
                'desc' => __('store.benefit_curated_desc'),
                'icon' => 'shield',
            ],
            [
                'title' => __('store.benefit_gentle_title'),
                'desc' => __('store.benefit_gentle_desc'),
                'icon' => 'sparkle',
            ],
            [
                'title' => __('store.benefit_delivery_title'),
                'desc' => __('store.benefit_delivery_desc'),
                'icon' => 'truck',
            ],
            [
                'title' => __('store.benefit_returns_title'),
                'desc' => __('store.benefit_returns_desc'),
                'icon' => 'refresh',
            ],
        ];

        $services = [
            [
                'title' => __('store.service_cod_title'),
                'desc' => __('store.service_cod_desc'),
                'icon' => 'wallet',
            ],
            [
                'title' => __('store.service_offers_title'),
                'desc' => __('store.service_offers_desc'),
                'icon' => 'tag',
            ],
            [
                'title' => __('store.service_support_title'),
                'desc' => __('store.service_support_desc'),
                'icon' => 'headset',
            ],
            [
                'title' => __('store.service_routine_title'),
                'desc' => __('store.service_routine_desc'),
                'icon' => 'gift',
            ],
        ];
    @endphp

    <!-- 2. Hero Banner (Soft Pink Backdrop, Big Headline + 2 CTAs on Start, Model Visual on End) -->
    <section class="relative overflow-hidden bg-gradient-to-br from-[#FFF6F9] via-[#FDE7EF] to-[#FAD3E1] pb-16 lg:pb-24 pt-10 lg:pt-14">
        <!-- Decorative Soft Radial Glows -->
        <div class="pointer-events-none absolute -top-24 -end-24 w-96 h-96 rounded-full bg-[#E5316E]/10 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute bottom-0 start-0 w-72 h-72 rounded-full bg-white/50 blur-2xl" aria-hidden="true"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-8 items-center">

                <!-- Start Column: Eyebrow, Big Headline, Subtitle, Two Buttons -->
                <div class="lg:col-span-6 text-center lg:text-start">
                    <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/95 border border-[#F8C9D9] text-xs font-bold text-[#E5316E] shadow-sm mb-5">
                        <span class="w-2 h-2 rounded-full bg-[#E5316E]" aria-hidden="true"></span>
                        <span>{{ __('store.hero_eyebrow') }}</span>
                    </span>

                    <h1 class="text-4xl sm:text-5xl lg:text-[3.4rem] font-extrabold text-[#14142B] leading-[1.15] mb-5">
                        {{ __('store.hero_title') }}
                        <span class="block text-[#E5316E] mt-1">{{ __('store.hero_title_highlight') }}</span>
                    </h1>

                    <p class="text-base sm:text-lg text-[#14142B]/75 leading-relaxed mb-8 max-w-xl mx-auto lg:mx-0">
                        {{ __('store.hero_subtitle') }}
                    </p>

                    <div class="flex flex-wrap items-center justify-center lg:justify-start gap-3.5">
                        <a wire:navigate href="/products" class="btn-velora !px-7 !py-3.5">
                            <span>{{ __('store.hero_cta') }}</span>
                            <svg class="w-4 h-4 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                        <a wire:navigate href="/categories"
                           class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full bg-white text-[#14142B] border border-[#F3D5E0] text-sm sm:text-base font-bold shadow-sm hover:border-[#E5316E] hover:text-[#E5316E] transition duration-200">
                            <svg class="w-4 h-4 text-[#E5316E]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                            </svg>
                            <span>{{ __('store.hero_secondary') }}</span>
                        </a>
                    </div>
                </div>

                <!-- End Column: Model Showcase Image (Using Velora's own hero image) -->
                <div class="lg:col-span-6 relative flex justify-center lg:justify-end">
                    <div class="relative w-full max-w-lg aspect-[4/3] sm:aspect-[5/4] rounded-[28px] overflow-hidden shadow-soft border-4 border-white/80 bg-[#FDE7EF]">
                        <img src="{{ $heroImage }}"
                             alt="{{ $heroAlt }}"
                             onerror="this.onerror=null;this.src='{{ $placeholderImg }}';"
                             class="w-full h-full object-cover object-center" />
                    </div>

                    <!-- Subtle Velora Badge -->
                    <div class="hidden sm:flex items-center gap-3 bg-white/95 backdrop-blur-sm rounded-2xl px-4 py-3 shadow-soft border border-[#FDE7EF] absolute bottom-4 end-4 lg:end-6">
                        <span class="w-10 h-10 rounded-full bg-[#FDE7EF] text-[#E5316E] flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 20c-3.5-2.5-6-6-6-9.5A6 6 0 0 1 12 4.5a6 6 0 0 1 6 6c0 3.5-2.5 7-6 9.5Z" />
                            </svg>
                        </span>
                        <div>
                            <p class="text-xs font-extrabold text-[#14142B]">{{ __('store.hero_badge_label') }}</p>
                            <p class="text-[11px] font-semibold text-[#E5316E]">{{ __('store.hero_badge_sub') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Overlapping White Benefits Card -->
    <section class="relative z-20 -mt-10 sm:-mt-12 px-4 sm:px-6 lg:px-8" aria-label="{{ __('store.brand_tagline') }}">
        <div class="max-w-6xl mx-auto bg-white rounded-2xl shadow-soft border border-[#FDE7EF] px-5 py-5 sm:px-8 sm:py-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 lg:gap-6">
                @foreach ($benefits as $benefit)
                    <div class="flex items-center gap-3.5">
                        <span class="w-11 h-11 rounded-full bg-[#FDE7EF] text-[#E5316E] flex items-center justify-center shrink-0">
                            @if ($benefit['icon'] === 'shield')
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                                </svg>
                            @elseif ($benefit['icon'] === 'sparkle')
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09Z" />
                                </svg>
                            @elseif ($benefit['icon'] === 'truck')
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                                </svg>
                            @else
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                                </svg>
                            @endif
                        </span>
                        <div class="min-w-0">
                            <p class="text-sm font-extrabold text-[#14142B] leading-snug">{{ $benefit['title'] }}</p>
                            <p class="text-xs text-[#14142B]/60 leading-snug mt-0.5">{{ $benefit['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 4. Shop by Category (5 Cards with Images and Real Product Counts) -->
    <section class="bg-white py-14 lg:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between gap-4 mb-8">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#14142B]">
                    {{ __('store.shop_by_category') }}
                </h2>
                <a wire:navigate href="/categories"
                   class="group inline-flex items-center gap-1.5 text-sm font-bold text-[#E5316E] hover:text-[#C4205A] transition">
                    <span>{{ __('store.view_all_categories') }}</span>
                    <svg class="w-4 h-4 rtl:rotate-180 transition-transform group-hover:translate-x-1 rtl:group-hover:-translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>

            @if ($categories->isNotEmpty())
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 sm:gap-5">
                    @foreach ($categories as $cat)
                        @php
                            $catImg = $cat->image
                                ? (str_starts_with($cat->image, 'http') ? $cat->image : asset('storage/' . $cat->image))
                                : ($categoryImages[$cat->slug] ?? $placeholderImg);
                        @endphp
                        <a wire:navigate
                           href="/products?selected_catagres[0]={{ $cat->id }}"
                           class="group bg-white rounded-2xl border border-[#F3E4EA] overflow-hidden shadow-card hover:shadow-hover hover:-translate-y-1 hover:border-[#F8C9D9] transition-all duration-200 flex flex-col text-center">
                            <div class="aspect-[4/3] bg-[#FDE7EF]/50 overflow-hidden">
                                <img src="{{ $catImg }}"
                                     alt="{{ $cat->name }}"
                                     onerror="this.onerror=null;this.src='{{ $placeholderImg }}';"
                                     loading="lazy"
                                     decoding="async"
                                     class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105" />
                            </div>
                            <div class="p-4">
                                <h3 class="text-base font-extrabold text-[#14142B] group-hover:text-[#E5316E] transition truncate">
                                    {{ $cat->name }}
                                </h3>
                                <p class="text-xs font-semibold text-[#14142B]/55 mt-1 tabular-nums">
                                    {{ $cat->products_count }} {{ __('store.products_count_label') }}
                                </p>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <!-- 5. Pink Offer Banner -->
    <section class="bg-white pb-14 lg:pb-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="relative rounded-3xl overflow-hidden bg-gradient-to-r from-[#E5316E] via-[#D92864] to-[#C4205A] text-white shadow-soft">
                <!-- Subtle Decorative Glows -->
                <div class="pointer-events-none absolute -top-20 -start-20 w-72 h-72 rounded-full bg-white/10 blur-2xl" aria-hidden="true"></div>
                <div class="pointer-events-none absolute -bottom-24 -end-16 w-80 h-80 rounded-full bg-[#FDE7EF]/15 blur-2xl" aria-hidden="true"></div>

                <div class="relative grid grid-cols-1 lg:grid-cols-12 items-center gap-8 px-6 py-8 sm:px-10 sm:py-10 lg:px-14">
                    <div class="lg:col-span-5 flex justify-center">
                        <div class="w-full max-w-sm aspect-[4/3] rounded-2xl overflow-hidden border-2 border-white/25 bg-white/10 shadow-lg">
                            <img src="https://images.unsplash.com/photo-1611930022073-b7a4ba5fcccd?auto=format&fit=crop&w=900&q=85"
                                 alt="{{ __('store.promo_banner_title') }}"
                                 onerror="this.onerror=null;this.src='{{ $placeholderImg }}';"
                                 loading="lazy"
                                 class="w-full h-full object-cover" />
                        </div>
                    </div>

                    <div class="lg:col-span-7 text-center lg:text-start">
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-white/20 text-white text-xs font-bold mb-4">
                            <span>✦</span>
                            <span>{{ __('store.promo_banner_tag') }}</span>
                        </span>

                        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-white leading-tight mb-3">
                            {{ __('store.promo_banner_title') }}
                        </h2>

                        <p class="text-sm sm:text-base text-white/90 leading-relaxed mb-6 max-w-xl mx-auto lg:mx-0">
                            {{ __('store.promo_banner_subtitle') }}
                        </p>

                        <div class="flex flex-wrap items-center justify-center lg:justify-start gap-3">
                            <a wire:navigate href="/offers" class="btn-hero-contrast">
                                <span>{{ __('store.promo_banner_cta') }}</span>
                                <svg class="w-4 h-4 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                </svg>
                            </a>
                            @if ($activeBundlesCount > 0)
                                <a wire:navigate href="/bundles"
                                   class="inline-flex items-center justify-center px-6 py-3.5 rounded-full border border-white/50 text-white text-sm font-bold hover:bg-white/15 transition">
                                    {{ __('store.bundles') }} ({{ $activeBundlesCount }})
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. Best Sellers (5 Products with Price & Add to Cart) -->
    <section class="bg-white pb-14 lg:pb-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between gap-4 mb-8">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#14142B]">
                    {{ __('store.best_sellers') }}
                </h2>
                <a wire:navigate href="/products?sort=popular"
                   class="group inline-flex items-center gap-1.5 text-sm font-bold text-[#E5316E] hover:text-[#C4205A] transition">
                    <span>{{ __('store.view_all_products') }}</span>
                    <svg class="w-4 h-4 rtl:rotate-180 transition-transform group-hover:translate-x-1 rtl:group-hover:-translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>

            @if ($bestSellers->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4 sm:gap-5">
                    @foreach ($bestSellers as $product)
                        <x-product-card :product="$product" :wishlisted="in_array($product->id, $wishlistIds)" :compared="in_array($product->id, $compareIds)" />
                    @endforeach
                </div>
            @else
                <div class="surface-card p-10 text-center">
                    <p class="text-base text-[#14142B]/70 mb-4">{{ __('store.no_products') }}</p>
                    <a wire:navigate href="/products" class="btn-velora">{{ __('store.shop') }}</a>
                </div>
            @endif
        </div>
    </section>

    <!-- 7. Services Strip (Above Footer) -->
    <section class="bg-white pb-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl bg-[#FDE7EF]/70 border border-[#F8C9D9]/60 px-6 py-6 sm:px-8">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ($services as $service)
                        <div class="flex items-center gap-3.5">
                            <span class="w-11 h-11 rounded-xl bg-white text-[#E5316E] flex items-center justify-center shrink-0 shadow-sm">
                                @if ($service['icon'] === 'wallet')
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a2.25 2.25 0 0 0-2.25-2.25H15a3 3 0 1 1-6 0H5.25A2.25 2.25 0 0 0 3 12m18 0v6a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 18v-6m18 0V9M3 12V9m18 0a2.25 2.25 0 0 0-2.25-2.25H5.25A2.25 2.25 0 0 0 3 9m18 0V6a2.25 2.25 0 0 0-2.25-2.25H5.25A2.25 2.25 0 0 0 3 6v3" />
                                    </svg>
                                @elseif ($service['icon'] === 'tag')
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />
                                    </svg>
                                @elseif ($service['icon'] === 'headset')
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 0 0 6-6v-1.5m-6 7.5a6 6 0 0 1-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 0 1-3-3V4.5a3 3 0 1 1 6 0v8.25a3 3 0 0 1-3 3Z" />
                                    </svg>
                                @else
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 11.25v8.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 1 0 9.375 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 1 1 14.625 7.5H12m0 0V21m-8.625-9.75h18c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125h-18c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                                    </svg>
                                @endif
                            </span>
                            <div class="min-w-0">
                                <p class="text-sm font-extrabold text-[#14142B] leading-snug">{{ $service['title'] }}</p>
                                <p class="text-xs text-[#14142B]/65 leading-snug mt-0.5">{{ $service['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</div>
