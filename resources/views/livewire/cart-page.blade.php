<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
    <div class="mb-10 pb-6 border-b border-beige">
        <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-rosewood mb-2">{{ __('store.brand_name') }}</p>
        <h1 class="font-display text-4xl sm:text-5xl font-bold text-cocoa">{{ __('store.shopping_bag') }}</h1>
    </div>

    @if (empty($cart_items))
        <div class="surface-card p-16 text-center max-w-xl mx-auto">
            <p class="font-display text-3xl font-bold text-cocoa mb-3">{{ __('store.empty_bag') }}</p>
            <p class="text-sm text-cocoa-muted mb-8">{{ __('store.hero_subtitle') }}</p>
            <a wire:navigate href="/products" class="btn-velora">{{ __('store.continue_shopping') }}</a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-8 space-y-4">
                @foreach ($cart_items as $item)
                    @php
                        $img = !empty($item['image'])
                            ? (str_starts_with($item['image'], 'http') ? $item['image'] : asset('storage/' . $item['image']))
                            : 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?auto=format&fit=crop&w=300&q=80';
                    @endphp
                    <div wire:key="cart-item-{{ $item['product_id'] }}"
                         class="surface-card p-4 sm:p-5 flex flex-col sm:flex-row items-start sm:items-center gap-4">
                        <a wire:navigate href="/products/{{ $item['slug'] ?? '' }}" class="w-24 h-28 rounded-2xl overflow-hidden bg-ivory shrink-0 border border-beige">
                            <img src="{{ $img }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover" />
                        </a>

                        <div class="flex-1 min-w-0">
                            <a wire:navigate href="/products/{{ $item['slug'] ?? '' }}" class="font-display text-lg font-bold text-cocoa hover:text-rosewood transition line-clamp-1">
                                {{ $item['name'] }}
                            </a>
                            <p class="text-sm text-cocoa-muted mt-1 tabular-nums">{{ Number::currency((float) $item['unit_amount'], 'EGP') }}</p>

                            <div class="flex flex-wrap items-center gap-4 mt-3">
                                <div class="inline-flex items-center rounded-full border border-beige-dark bg-cream overflow-hidden">
                                    <button wire:click="decreaseQty({{ $item['product_id'] }})" type="button" class="w-8 h-8 text-base hover:bg-blush-tint transition">−</button>
                                    <span class="w-8 text-center text-xs font-semibold tabular-nums">{{ $item['quantity'] }}</span>
                                    <button wire:click="increaseQty({{ $item['product_id'] }})" type="button" class="w-8 h-8 text-base hover:bg-blush-tint transition">+</button>
                                </div>

                                <button wire:click="removeItem({{ $item['product_id'] }})" type="button"
                                        class="text-xs font-semibold text-rosewood-dark hover:underline">
                                    {{ __('store.remove') }}
                                </button>
                            </div>
                        </div>

                        <div class="text-end shrink-0 self-end sm:self-center">
                            <p class="text-base font-bold text-cocoa tabular-nums">
                                {{ Number::currency((float) $item['total_amount'], 'EGP') }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>

            <aside class="lg:col-span-4 lg:sticky lg:top-32 space-y-4">
                <x-free-shipping-bar :subtotal="$grand_total" />
                <div class="surface-card p-6 space-y-4">
                    <h2 class="font-display text-xl font-bold text-cocoa pb-3 border-b border-beige">
                        {{ __('store.order_summary') }}
                    </h2>

                    <div class="flex justify-between text-sm text-cocoa-muted">
                        <span>{{ __('store.subtotal') }}</span>
                        <span class="font-semibold text-cocoa tabular-nums">{{ Number::currency($grand_total, 'EGP') }}</span>
                    </div>
                    <div class="flex justify-between text-sm text-cocoa-muted">
                        <span>{{ __('store.shipping') }}</span>
                        <span class="text-rosewood font-medium">Calculated at checkout</span>
                    </div>

                    <div class="pt-4 border-t border-beige flex justify-between items-baseline">
                        <span class="font-semibold text-cocoa">{{ __('store.total') }}</span>
                        <span class="text-xl font-bold text-cocoa tabular-nums">{{ Number::currency($grand_total, 'EGP') }}</span>
                    </div>

                    <a wire:navigate href="/checkout" class="btn-velora w-full !py-3.5 mt-2">
                        {{ __('store.proceed_checkout') }} →
                    </a>
                    <a wire:navigate href="/products" class="btn-outline w-full !py-2.5 !text-xs">
                        {{ __('store.continue_shopping') }}
                    </a>
                </div>
            </aside>
        </div>
    @endif
</div>
