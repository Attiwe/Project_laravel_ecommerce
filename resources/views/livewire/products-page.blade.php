<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16" x-data="{ filtersOpen: false }">
    <!-- Page Header -->
    <div class="mb-10 pb-8 border-b border-beige">
        <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-rosewood mb-2">
            {{ __('store.brand_tagline') }}
        </p>
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <h1 class="font-display text-4xl sm:text-5xl font-bold text-cocoa">
                {{ __('store.shop') }}
            </h1>
            <div class="flex items-center gap-3">
                <button @click="filtersOpen = !filtersOpen" type="button"
                        class="lg:hidden btn-outline !py-2 !px-4 !text-xs">
                    <span x-text="filtersOpen ? '✕ {{ __('store.filters') }}' : '⚙ {{ __('store.filters') }}'"></span>
                </button>
                <p class="text-sm text-cocoa-muted tabular-nums">
                    {{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }} / {{ $products->total() }}
                </p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Sidebar Filters -->
        <aside class="lg:col-span-3 space-y-5 lg:sticky lg:top-32" :class="filtersOpen ? 'block' : 'hidden lg:block'">
            <div class="surface-card p-5">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="font-display text-lg font-bold text-cocoa">{{ __('store.filters') }}</h2>
                    <button wire:click="clearFilters" type="button"
                            class="text-[11px] font-semibold uppercase tracking-wider text-rosewood hover:text-rosewood-dark underline">
                        {{ __('store.reset_all') }}
                    </button>
                </div>
                <input type="search"
                       wire:model.live.debounce.300ms="search"
                       placeholder="{{ __('store.search_placeholder') }}"
                       class="input-velora" />
            </div>

            <!-- Categories -->
            <div class="surface-card p-5">
                <h3 class="text-xs font-bold uppercase tracking-[0.18em] text-gold-dark mb-4">
                    {{ __('store.categories') }}
                </h3>
                <ul class="space-y-2.5">
                    @foreach ($category as $cat)
                        <li wire:key="cat-{{ $cat->id }}">
                            <label for="cat-{{ $cat->slug }}" class="flex items-center gap-2.5 cursor-pointer text-sm text-cocoa-muted hover:text-cocoa">
                                <input type="checkbox" id="cat-{{ $cat->slug }}" wire:model.live="selected_catagres"
                                       value="{{ $cat->id }}"
                                       class="w-4 h-4 rounded border-beige-dark text-rosewood focus:ring-rosewood/30" />
                                <span>{{ $cat->name }}</span>
                            </label>
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- Brand -->
            <div class="surface-card p-5">
                <h3 class="text-xs font-bold uppercase tracking-[0.18em] text-gold-dark mb-4">
                    {{ __('store.brand') }}
                </h3>
                <ul class="space-y-2.5 max-h-52 overflow-y-auto pe-1">
                    @foreach ($brands as $brand)
                        <li wire:key="brand-{{ $brand->id }}">
                            <label for="brand-{{ $brand->slug }}" class="flex items-center gap-2.5 cursor-pointer text-sm text-cocoa-muted hover:text-cocoa">
                                <input type="checkbox" id="brand-{{ $brand->slug }}" wire:model.live="select_brand"
                                       value="{{ $brand->id }}"
                                       class="w-4 h-4 rounded border-beige-dark text-rosewood focus:ring-rosewood/30" />
                                <span>{{ $brand->name }}</span>
                            </label>
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- Skin Type -->
            <div class="surface-card p-5">
                <h3 class="text-xs font-bold uppercase tracking-[0.18em] text-gold-dark mb-4">
                    {{ __('store.skin_type') }}
                </h3>
                <ul class="space-y-2.5">
                    @foreach ($skinTypes as $key => $label)
                        <li wire:key="skin-{{ $key }}">
                            <label for="skin-{{ $key }}" class="flex items-center gap-2.5 cursor-pointer text-sm text-cocoa-muted hover:text-cocoa">
                                <input type="checkbox" id="skin-{{ $key }}" wire:model.live="selected_skin_types"
                                       value="{{ $key }}"
                                       class="w-4 h-4 rounded border-beige-dark text-rosewood focus:ring-rosewood/30" />
                                <span>{{ $label }}</span>
                            </label>
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- Hair Type -->
            <div class="surface-card p-5">
                <h3 class="text-xs font-bold uppercase tracking-[0.18em] text-gold-dark mb-4">
                    {{ __('store.hair_type') }}
                </h3>
                <ul class="space-y-2.5">
                    @foreach ($hairTypes as $key => $label)
                        <li wire:key="hair-{{ $key }}">
                            <label for="hair-{{ $key }}" class="flex items-center gap-2.5 cursor-pointer text-sm text-cocoa-muted hover:text-cocoa">
                                <input type="checkbox" id="hair-{{ $key }}" wire:model.live="selected_hair_types"
                                       value="{{ $key }}"
                                       class="w-4 h-4 rounded border-beige-dark text-rosewood focus:ring-rosewood/30" />
                                <span>{{ $label }}</span>
                            </label>
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- Availability & Price -->
            <div class="surface-card p-5 space-y-5">
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-[0.18em] text-gold-dark mb-3">
                        {{ __('store.availability') }}
                    </h3>
                    <ul class="space-y-2.5 text-sm text-cocoa-muted">
                        <li>
                            <label class="flex items-center gap-2.5 cursor-pointer">
                                <input type="checkbox" wire:model.live="Selected_featured" value="1" class="w-4 h-4 rounded border-beige-dark text-rosewood focus:ring-rosewood/30" />
                                <span>{{ __('store.featured_only') }}</span>
                            </label>
                        </li>
                        <li>
                            <label class="flex items-center gap-2.5 cursor-pointer">
                                <input type="checkbox" wire:model.live="selected_sale" value="1" class="w-4 h-4 rounded border-beige-dark text-rosewood focus:ring-rosewood/30" />
                                <span>{{ __('store.on_sale') }}</span>
                            </label>
                        </li>
                        <li>
                            <label class="flex items-center gap-2.5 cursor-pointer">
                                <input type="checkbox" wire:model.live="in_stock_only" class="w-4 h-4 rounded border-beige-dark text-rosewood focus:ring-rosewood/30" />
                                <span>{{ __('store.in_stock_only') }}</span>
                            </label>
                        </li>
                        <li>
                            <label class="flex items-center gap-2.5 cursor-pointer">
                                <input type="checkbox" wire:model.live="daily_essentials" class="w-4 h-4 rounded border-beige-dark text-rosewood focus:ring-rosewood/30" />
                                <span>{{ __('store.daily_essentials_only') }}</span>
                            </label>
                        </li>
                    </ul>
                </div>

                <div class="pt-4 border-t border-beige">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold uppercase tracking-[0.16em] text-gold-dark">{{ __('store.price_range') }}</span>
                        <span class="text-xs font-bold text-cocoa tabular-nums">{{ Number::currency((float) $price_rang, 'EGP') }}</span>
                    </div>
                    <input type="range" wire:model.live="price_rang" min="50" max="50000" step="50"
                           class="w-full accent-rosewood cursor-pointer" />
                </div>
            </div>
        </aside>

        <!-- Product Grid -->
        <div class="lg:col-span-9">
            <div class="surface-card px-5 py-3.5 mb-6 flex flex-wrap items-center justify-between gap-4">
                <span class="text-xs text-cocoa-muted">
                    {{ __('store.shop') }}: <strong class="text-cocoa">{{ $products->total() }}</strong>
                </span>
                <select wire:model.live="sort"
                        class="rounded-full border border-beige-dark bg-cream px-4 py-1.5 text-xs font-semibold text-cocoa focus:border-rosewood focus:outline-none">
                    <option value="latest">{{ __('store.sort_latest') }}</option>
                    <option value="price_asc">{{ __('store.sort_price_asc') }}</option>
                    <option value="price_desc">{{ __('store.sort_price_desc') }}</option>
                    <option value="rating">{{ __('store.sort_rating') }}</option>
                    <option value="popular">{{ __('store.sort_popular') }}</option>
                    <option value="name_asc">{{ __('store.sort_name') }}</option>
                </select>
            </div>

            @if ($products->isEmpty())
                <div class="surface-card p-16 text-center">
                    <p class="font-display text-2xl font-bold text-cocoa mb-3">{{ __('store.no_products') }}</p>
                    <button wire:click="clearFilters" type="button" class="btn-velora mt-2">
                        {{ __('store.reset_all') }}
                    </button>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                    @foreach ($products as $product)
                        <div wire:key="product-{{ $product->id }}">
                            <x-product-card :product="$product" :wishlisted="in_array($product->id, $wishlistIds)" :compared="in_array($product->id, $compareIds)" />
                        </div>
                    @endforeach
                </div>

                <div class="mt-10 flex justify-center">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
