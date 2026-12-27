<div class="velora-home">
    @php
        $placeholderImg = asset('images/velora-placeholder.svg');
        $categoryImages = [
            'skincare' => 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?auto=format&fit=crop&w=700&q=80',
            'haircare' => 'https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&w=700&q=80',
            'makeup' => 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?auto=format&fit=crop&w=700&q=80',
            'body-care' => 'https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=700&q=80',
            'fragrance' => 'https://images.unsplash.com/photo-1541643600914-78b084683601?auto=format&fit=crop&w=700&q=80',
            'personal-care' => 'https://images.unsplash.com/photo-1556228578-8c89e6adf883?auto=format&fit=crop&w=700&q=80',
            'beauty-tools' => 'https://images.unsplash.com/photo-1512496015851-a90fb38ba796?auto=format&fit=crop&w=700&q=80',
        ];
        $isRtl = app()->getLocale() === 'ar';
        $heroSlides = $heroSlides ?? trans('store.hero_slides');
        $hero = $heroSlides[0] ?? [];
    @endphp

    {{-- Campaign hero: image-led, with Velora's existing palette --}}
    <section
        x-data="{ active: 0, total: {{ count($heroSlides) }}, paused: false, timer: null, start(){ if(!window.matchMedia('(prefers-reduced-motion: reduce)').matches){ this.timer=setInterval(()=>{ if(!this.paused && this.total>1) this.active=(this.active+1)%this.total },6500) } }, next(){ this.active=(this.active+1)%this.total }, prev(){ this.active=(this.active-1+this.total)%this.total } }"
        x-init="start()"
        @mouseenter="paused=true" @mouseleave="paused=false"
        class="relative overflow-hidden bg-velora-blush">
        @foreach ($heroSlides as $idx => $slide)
            <div x-show="active === {{ $idx }}" @if($idx > 0) x-cloak @endif
                 x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                 class="relative min-h-[500px] lg:min-h-[590px] flex items-center">
                <img src="{{ $slide['image'] ?? $placeholderImg }}" alt="{{ $slide['image_alt'] ?? '' }}"
                     onerror="this.onerror=null;this.src='{{ $placeholderImg }}';"
                     class="absolute inset-0 w-full h-full object-cover object-center" />
                <div class="absolute inset-0 bg-gradient-to-r from-velora-text/85 via-velora-text/45 to-transparent rtl:bg-gradient-to-l"></div>
                <div class="relative z-10 w-full max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 py-16">
                    <div class="max-w-xl text-white">
                        @if(!empty($slide['tag']))
                            <span class="inline-flex items-center rounded-full bg-white/95 text-velora-primary px-4 py-2 text-xs font-extrabold tracking-[.16em] mb-6">{{ $slide['tag'] }}</span>
                        @endif
                        <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold leading-[1.12] mb-5">{{ $slide['title'] ?? __('store.brand_name') }}</h1>
                        @if(!empty($slide['offer']))
                            <p class="inline-flex rounded-full bg-velora-primary text-white border border-velora-gold px-5 py-2.5 font-bold mb-5">{{ $slide['offer'] }}</p>
                        @endif
                        @if(!empty($slide['subtitle']))
                            <p class="text-base sm:text-lg leading-8 text-white/95 max-w-lg mb-8">{{ $slide['subtitle'] }}</p>
                        @endif
                        <div class="flex flex-wrap gap-3">
                            @if(!empty($slide['cta_href']) && !empty($slide['cta_label']))
                                <a wire:navigate href="{{ $slide['cta_href'] }}" class="btn-hero-contrast">{{ $slide['cta_label'] }}</a>
                            @endif
                            @if(!empty($slide['secondary_href']) && !empty($slide['secondary_label']))
                                <a wire:navigate href="{{ $slide['secondary_href'] }}" class="inline-flex items-center justify-center rounded-full border border-white px-7 py-3.5 text-white font-bold hover:bg-white hover:text-velora-text transition">{{ $slide['secondary_label'] }}</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
        @if(count($heroSlides) > 1)
            <div class="absolute bottom-5 inset-x-0 z-20 flex justify-center items-center gap-2">
                @foreach($heroSlides as $idx => $slide)
                    <button type="button" @click="active={{ $idx }}" aria-label="{{ __('store.go_to_slide',['number'=>$idx+1]) }}"
                            :class="active === {{ $idx }} ? 'w-9 bg-white' : 'w-2.5 bg-white/60'"
                            class="h-2.5 rounded-full transition-all"></button>
                @endforeach
            </div>
            <button type="button" @click="prev()" aria-label="{{ __('store.prev_slide') }}" class="absolute start-4 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full bg-white/90 text-velora-text flex items-center justify-center shadow-lg">‹</button>
            <button type="button" @click="next()" aria-label="{{ __('store.next_slide') }}" class="absolute end-4 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full bg-white/90 text-velora-text flex items-center justify-center shadow-lg">›</button>
        @endif
    </section>

    <x-trust-badges />

    {{-- Shop by category --}}
    @if($categories->isNotEmpty())
        <section class="py-14 lg:py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <x-section-heading :eyebrow="__('store.curated_categories')" :title="__('store.shop_by_category')" href="/categories" />
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4 lg:gap-5">
                    @foreach($categories as $cat)
                        @php $catImg = $cat->image ? (str_starts_with($cat->image,'http') ? $cat->image : asset('storage/'.$cat->image)) : ($categoryImages[$cat->slug] ?? $placeholderImg); @endphp
                        <a wire:navigate href="/products?selected_catagres[0]={{ $cat->id }}" class="group relative overflow-hidden rounded-2xl bg-velora-blush aspect-[4/5]">
                            <img src="{{ $catImg }}" alt="{{ $cat->name }}" onerror="this.onerror=null;this.src='{{ $placeholderImg }}';" loading="lazy" class="w-full h-full object-cover transition duration-500 group-hover:scale-105" />
                            <div class="absolute inset-x-0 bottom-0 p-4 pt-12 bg-gradient-to-t from-velora-text/85 to-transparent">
                                <h3 class="font-display text-lg sm:text-xl font-bold text-white">{{ $cat->name }}</h3>
                                <span class="text-xs text-white/90">{{ __('store.view_all') }} <span aria-hidden="true">→</span></span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Reusable horizontal product rails --}}
    @if($bestSellers->isNotEmpty())
        <section class="py-14 lg:py-20 bg-velora-blush">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <x-section-heading :eyebrow="__('store.best_sellers_eyebrow')" :title="__('store.best_sellers')" href="/products?sort=popular" />
                <div class="velora-product-rail">
                    @foreach($bestSellers as $product)
                        <div class="velora-product-rail__item"><x-product-card :product="$product" :wishlisted="in_array($product->id,$wishlistIds)" :compared="in_array($product->id,$compareIds)" /></div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Brand / offer campaign panels --}}
    <section class="py-10 lg:py-14 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid md:grid-cols-2 gap-5">
            <a wire:navigate href="/offers" class="group relative overflow-hidden rounded-2xl bg-velora-text min-h-[230px] flex items-center p-8 sm:p-10">
                <div class="absolute inset-0 opacity-20 bg-[radial-gradient(circle_at_80%_20%,#F281AC,transparent_45%)]"></div>
                <div class="relative max-w-sm">
                    <span class="text-xs uppercase tracking-[.18em] text-velora-blush font-bold">{{ __('store.offers') }}</span>
                    <h2 class="font-display text-3xl sm:text-4xl text-white font-bold mt-3 mb-4">{{ $isRtl ? 'اكتشفي عروض الجمال' : 'Discover beauty offers' }}</h2>
                    <p class="text-white/80 mb-5">{{ $isRtl ? 'اختيارات مميزة وأسعار تستحق التجربة.' : 'Curated beauty picks at special prices.' }}</p>
                    <span class="inline-flex rounded-full bg-velora-primary text-white px-5 py-2.5 font-bold group-hover:bg-velora-primary-hover transition">{{ __('store.view_all') }} →</span>
                </div>
            </a>
            <a wire:navigate href="/bundles" class="group relative overflow-hidden rounded-2xl bg-velora-blush min-h-[230px] flex items-center p-8 sm:p-10 border border-velora-gold">
                <div class="relative max-w-sm">
                    <span class="text-xs uppercase tracking-[.18em] text-velora-primary font-bold">{{ __('store.bundles') }}</span>
                    <h2 class="font-display text-3xl sm:text-4xl text-velora-text font-bold mt-3 mb-4">{{ $isRtl ? 'روتينك الجمالي في مجموعة واحدة' : 'Your beauty routine, bundled' }}</h2>
                    <p class="text-velora-text/80 mb-5">{{ $isRtl ? 'نسّقي منتجاتك المفضلة في باقة واحدة.' : 'Build a routine with products that work together.' }}</p>
                    <span class="inline-flex rounded-full bg-velora-primary text-white px-5 py-2.5 font-bold group-hover:bg-velora-primary-hover transition">{{ __('store.view_all') }} →</span>
                </div>
                <span class="absolute -end-8 -bottom-12 w-48 h-48 rounded-full border-[22px] border-velora-primary/10"></span>
            </a>
        </div>
    </section>

    @if($featuredProducts->isNotEmpty())
        <section class="py-14 lg:py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <x-section-heading :eyebrow="__('store.featured_eyebrow')" :title="__('store.featured_products')" href="/products?featured=1" />
                <div class="velora-product-rail">
                    @foreach($featuredProducts as $product)
                        <div class="velora-product-rail__item"><x-product-card :product="$product" :wishlisted="in_array($product->id,$wishlistIds)" :compared="in_array($product->id,$compareIds)" /></div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if($onSaleCount > 0)
        <section class="py-14 lg:py-20 bg-velora-peach/30">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <x-section-heading :eyebrow="__('store.offers')" :title="__('store.beauty_offers')" href="/offers" />
                <div class="rounded-2xl bg-velora-primary text-white px-7 py-9 sm:px-12 sm:py-12 flex flex-col md:flex-row items-center justify-between gap-6">
                    <div><p class="text-sm font-bold text-white/90 mb-2">{{ __('store.offers') }}</p><h2 class="font-display text-3xl sm:text-4xl font-bold">{{ $isRtl ? 'وقت التجديد والتوفير' : 'A little treat for your routine' }}</h2></div>
                    <a wire:navigate href="/offers" class="rounded-full bg-white text-velora-primary px-7 py-3 font-bold hover:bg-velora-text hover:text-white transition">{{ __('store.view_all') }} →</a>
                </div>
            </div>
        </section>
    @endif

    @if($newArrivals->isNotEmpty())
        <section class="py-14 lg:py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <x-section-heading :eyebrow="__('store.new_arrivals_eyebrow')" :title="__('store.new_arrivals')" href="/products?sort=latest" />
                <div class="velora-product-rail">
                    @foreach($newArrivals as $product)
                        <div class="velora-product-rail__item"><x-product-card :product="$product" :wishlisted="in_array($product->id,$wishlistIds)" :compared="in_array($product->id,$compareIds)" /></div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if($trendingProducts->isNotEmpty())
        <section class="py-14 lg:py-20 bg-velora-blush">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <x-section-heading :eyebrow="__('store.trending_eyebrow')" :title="__('store.trending_now')" href="/products?sort=popular" />
                <div class="velora-product-rail">
                    @foreach($trendingProducts as $product)
                        <div class="velora-product-rail__item"><x-product-card :product="$product" :wishlisted="in_array($product->id,$wishlistIds)" :compared="in_array($product->id,$compareIds)" /></div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if($bundles->isNotEmpty())
        <section class="py-14 lg:py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <x-section-heading :eyebrow="__('store.bundles')" :title="__('store.bundles_title')" href="/bundles" />
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach($bundles as $bundle)
                        <article class="rounded-2xl border border-velora-gold bg-white overflow-hidden shadow-sm flex flex-col">
                            @if($bundle->image)
                                <img src="{{ str_starts_with($bundle->image,'http') ? $bundle->image : asset('storage/'.$bundle->image) }}" alt="{{ $bundle->localized_name }}" loading="lazy" class="w-full aspect-[16/9] object-cover" />
                            @else
                                <div class="aspect-[16/9] bg-velora-blush flex items-center justify-center text-velora-primary text-5xl">✦</div>
                            @endif
                            <div class="p-5 flex flex-col flex-1">
                                <h3 class="font-display text-xl font-bold text-velora-text mb-2">{{ $bundle->localized_name }}</h3>
                                <p class="text-sm text-velora-text/75 leading-7 mb-5">{{ $bundle->localized_description }}</p>
                                <div class="mt-auto flex items-center justify-between gap-3">
                                    <div><strong class="text-lg text-velora-text">{{ Number::currency((float)$bundle->bundle_price,'EGP') }}</strong><span class="block text-xs text-velora-text/60 line-through">{{ Number::currency((float)$bundle->original_price,'EGP') }}</span></div>
                                    <button wire:click="addBundleToCart({{ $bundle->id }})" type="button" class="btn-velora !px-5 !py-2.5 !text-sm">{{ __('store.add_bundle_to_cart') }}</button>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if($dailyEssentials->isNotEmpty())
        <section class="py-14 lg:py-20 bg-velora-blush">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <x-section-heading :eyebrow="__('store.daily_eyebrow')" :title="__('store.daily_essentials')" href="/products?daily_essentials=1" />
                <div class="velora-product-rail">
                    @foreach($dailyEssentials as $product)
                        <div class="velora-product-rail__item"><x-product-card :product="$product" :wishlisted="in_array($product->id,$wishlistIds)" :compared="in_array($product->id,$compareIds)" /></div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if($concerns->isNotEmpty())
        <section class="py-14 lg:py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <x-section-heading :eyebrow="__('store.shop_by_concern')" :title="__('store.shop_by_concern')" href="/concerns" />
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    @foreach($concerns as $concern)
                        <a wire:navigate href="/concerns/{{ $concern->slug }}" class="rounded-xl border border-velora-gold bg-velora-blush/50 hover:bg-velora-blush px-4 py-5 text-center font-bold text-velora-text hover:text-velora-primary transition">{{ $concern->localized_name }}</a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if($brands->isNotEmpty())
        <section class="py-14 lg:py-20 bg-velora-blush">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <x-section-heading :eyebrow="__('store.our_brands')" :title="__('store.our_brands')" href="/brands" />
                <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-3">
                    @foreach($brands as $brand)
                        <a wire:navigate href="/brands/{{ $brand->slug }}" class="min-h-20 flex items-center justify-center rounded-xl border border-velora-gold bg-white px-3 py-4 text-center font-display text-base font-bold text-velora-text hover:text-velora-primary hover:border-velora-primary transition">{{ $brand->name }}</a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</div>