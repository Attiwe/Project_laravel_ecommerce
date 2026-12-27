<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
    <div class="mb-8 pb-6 border-b border-beige">
        <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-rosewood mb-2">{{ __('store.brand_name') }}</p>
        <h1 class="font-display text-4xl sm:text-5xl font-bold text-cocoa">{{ __('store.build_basket') }}</h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-8 space-y-5">
            <div class="surface-card p-4 grid grid-cols-1 sm:grid-cols-3 gap-3">
                <input type="search" wire:model.live.debounce.300ms="search" placeholder="{{ __('store.search_placeholder') }}" class="input-velora" />
                <select wire:model.live="categoryFilter" class="input-velora">
                    <option value="">{{ __('store.categories') }} (All)</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
                <select wire:model.live="concernFilter" class="input-velora">
                    <option value="">{{ __('store.concerns') }} (All)</option>
                    @foreach ($concerns as $concern)
                        <option value="{{ $concern->id }}">{{ $concern->localized_name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
                @foreach ($products as $product)
                    @php
                        $isSelected = isset($selected[$product->id]);
                        $img = $product->primary_image
                            ? (str_starts_with($product->primary_image, 'http') ? $product->primary_image : asset('storage/' . $product->primary_image))
                            : 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?auto=format&fit=crop&w=500&q=80';
                    @endphp
                    <div wire:key="basket-prod-{{ $product->id }}"
                         class="surface-card overflow-hidden transition {{ $isSelected ? 'ring-2 ring-rosewood border-rosewood' : '' }}">
                        <img src="{{ $img }}" alt="{{ $product->name }}" class="w-full h-44 object-cover bg-ivory" />
                        <div class="p-4">
                            <p class="text-[10px] font-bold uppercase tracking-widest text-rosewood">{{ $product->brand->name ?? '' }}</p>
                            <p class="font-display text-base font-bold text-cocoa leading-snug line-clamp-2 mt-1">{{ $product->name }}</p>
                            <p class="text-sm font-bold text-cocoa mt-2">{{ Number::currency($product->effective_price, 'EGP') }}</p>
                            <button wire:click="toggleProduct({{ $product->id }})" type="button"
                                    class="mt-3 w-full py-2 rounded-full text-xs font-semibold transition {{ $isSelected ? 'bg-cocoa text-cream' : 'border border-rosewood/40 text-rosewood-dark hover:bg-blush-tint' }}">
                                {{ $isSelected ? '✓ Selected' : '+ Add to Basket' }}
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <aside class="lg:col-span-4 lg:sticky lg:top-32 space-y-4">
            <x-free-shipping-bar :subtotal="$basketTotal" />

            <div class="surface-card p-6 space-y-4">
                <h2 class="font-display text-xl font-bold text-cocoa pb-3 border-b border-beige">
                    Your Basket ({{ array_sum($selected) }})
                </h2>

                @if ($selectedProducts->isEmpty())
                    <p class="text-sm text-cocoa-muted py-6 text-center">Select products to build your custom routine.</p>
                @else
                    <div class="space-y-3 max-h-72 overflow-y-auto pe-1">
                        @foreach ($selectedProducts as $item)
                            <div class="flex items-center justify-between gap-2 text-xs pb-2 border-b border-beige/60">
                                <div class="min-w-0">
                                    <p class="font-semibold text-cocoa truncate">{{ $item->name }}</p>
                                    <p class="text-cocoa-light">{{ Number::currency($item->effective_price, 'EGP') }}</p>
                                </div>
                                <div class="inline-flex items-center rounded-full border border-beige-dark shrink-0">
                                    <button wire:click="decrementItem({{ $item->id }})" type="button" class="w-6 h-6">−</button>
                                    <span class="w-6 text-center font-semibold">{{ $selected[$item->id] }}</span>
                                    <button wire:click="incrementItem({{ $item->id }})" type="button" class="w-6 h-6">+</button>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="flex justify-between font-bold text-base pt-2">
                        <span>{{ __('store.total') }}</span>
                        <span class="text-rosewood-dark">{{ Number::currency($basketTotal, 'EGP') }}</span>
                    </div>

                    <button wire:click="addBasketToCart" class="btn-velora w-full !py-3.5">
                        {{ __('store.add_basket_to_cart') }}
                    </button>
                @endif
            </div>
        </aside>
    </div>
</div>
