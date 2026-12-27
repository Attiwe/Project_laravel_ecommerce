<div x-data="{ open: @entangle('isOpen') }"
     @keydown.escape.window="open = false">
    <!-- Backdrop -->
    <div x-show="open"
         x-transition:enter="transition ease-out duration-250"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         x-cloak
         @click="open = false"
         class="fixed inset-0 z-[70] bg-[#14142B]/45 backdrop-blur-[2px]"></div>

    <!-- Slide-over Cart Panel -->
    <aside x-show="open"
           x-transition:enter="transition ease-out duration-300"
           x-transition:enter-start="translate-x-full rtl:-translate-x-full"
           x-transition:enter-end="translate-x-0"
           x-transition:leave="transition ease-in duration-200"
           x-transition:leave-start="translate-x-0"
           x-transition:leave-end="translate-x-full rtl:-translate-x-full"
           x-cloak
           role="dialog"
           aria-modal="true"
           aria-label="{{ __('store.cart_drawer_title') }}"
           class="fixed inset-y-0 end-0 z-[80] w-full max-w-md bg-white shadow-2xl flex flex-col border-s border-[#FDE7EF]">

        <!-- Drawer Header -->
        <div class="px-6 py-4 border-b border-[#F3E4EA] flex items-center justify-between bg-white">
            <div class="flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-full bg-[#FDE7EF] text-[#E5316E] flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z" />
                    </svg>
                </span>
                <div>
                    <h2 class="text-lg font-extrabold text-[#14142B] leading-tight">{{ __('store.cart_drawer_title') }}</h2>
                    <p class="text-xs text-[#14142B]/60">{{ count($cart_items) }} {{ __('store.cart_drawer_items') }}</p>
                </div>
            </div>
            <button type="button"
                    @click="open = false"
                    aria-label="{{ __('store.close_menu') }}"
                    class="w-9 h-9 rounded-full border border-[#F3E4EA] text-[#14142B] hover:bg-[#FDE7EF] hover:text-[#E5316E] flex items-center justify-center transition">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Free Shipping Progress -->
        @if (!empty($cart_items))
            <div class="px-6 pt-4">
                <x-free-shipping-bar :subtotal="$grand_total" />
            </div>
        @endif

        <!-- Items List -->
        <div class="flex-1 overflow-y-auto px-6 py-4 space-y-3">
            @php $placeholderImg = asset('images/velora-placeholder.svg'); @endphp
            @forelse ($cart_items as $item)
                @php
                    $img = !empty($item['image'])
                        ? (str_starts_with($item['image'], 'http') ? $item['image'] : asset('storage/' . $item['image']))
                        : $placeholderImg;
                @endphp
                <div wire:key="drawer-item-{{ $item['product_id'] }}"
                     class="flex items-center gap-3.5 p-3 rounded-2xl border border-[#F3E4EA] bg-white hover:border-[#F8C9D9] transition">
                    <a wire:navigate href="/products/{{ $item['slug'] ?? '' }}" @click="open = false"
                       class="w-16 h-16 rounded-xl overflow-hidden bg-[#FDE7EF]/50 shrink-0 border border-[#F3E4EA]">
                        <img src="{{ $img }}"
                             alt="{{ $item['name'] }}"
                             onerror="this.onerror=null;this.src='{{ $placeholderImg }}';"
                             class="w-full h-full object-cover" />
                    </a>
                    <div class="flex-1 min-w-0">
                        <a wire:navigate href="/products/{{ $item['slug'] ?? '' }}" @click="open = false"
                           class="text-sm font-bold text-[#14142B] hover:text-[#E5316E] transition line-clamp-1">
                            {{ $item['name'] }}
                        </a>
                        <p class="text-xs font-semibold text-[#E5316E] mt-0.5 tabular-nums">
                            {{ Number::currency((float) $item['unit_amount'], 'EGP') }}
                        </p>
                        <div class="flex items-center justify-between gap-2 mt-2">
                            <div class="inline-flex items-center rounded-full border border-[#F3E4EA] bg-[#FDF9FB]">
                                <button wire:click="decreaseQty({{ $item['product_id'] }})" type="button"
                                        aria-label="Decrease quantity"
                                        class="w-7 h-7 text-sm font-bold text-[#14142B] hover:text-[#E5316E] transition">−</button>
                                <span class="w-7 text-center text-xs font-bold tabular-nums text-[#14142B]">{{ $item['quantity'] }}</span>
                                <button wire:click="increaseQty({{ $item['product_id'] }})" type="button"
                                        aria-label="Increase quantity"
                                        class="w-7 h-7 text-sm font-bold text-[#14142B] hover:text-[#E5316E] transition">+</button>
                            </div>
                            <button wire:click="removeItem({{ $item['product_id'] }})" type="button"
                                    class="text-xs font-semibold text-[#14142B]/60 hover:text-[#E5316E] transition">
                                {{ __('store.remove') }}
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="py-16 text-center">
                    <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-[#FDE7EF] text-[#E5316E] flex items-center justify-center">
                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z" />
                        </svg>
                    </div>
                    <p class="text-base font-bold text-[#14142B] mb-2">{{ __('store.empty_bag') }}</p>
                    <a wire:navigate href="/products" @click="open = false" class="btn-velora mt-3 !py-2.5 !px-6 !text-sm">
                        {{ __('store.continue_shopping') }}
                    </a>
                </div>
            @endforelse
        </div>

        <!-- Drawer Footer -->
        @if (!empty($cart_items))
            <div class="p-6 border-t border-[#F3E4EA] bg-[#FDF9FB] space-y-3">
                <div class="flex items-center justify-between text-base">
                    <span class="font-semibold text-[#14142B]/80">{{ __('store.subtotal') }}</span>
                    <span class="text-lg font-extrabold text-[#14142B] tabular-nums">{{ Number::currency($grand_total, 'EGP') }}</span>
                </div>
                <div class="grid grid-cols-2 gap-2.5">
                    <a wire:navigate href="/cart" @click="open = false" class="btn-outline !py-3 !text-xs sm:!text-sm w-full">
                        {{ __('store.view_cart') }}
                    </a>
                    <a wire:navigate href="/checkout" @click="open = false" class="btn-velora !py-3 !text-xs sm:!text-sm w-full">
                        {{ __('store.proceed_checkout') }}
                    </a>
                </div>
            </div>
        @endif
    </aside>
</div>
