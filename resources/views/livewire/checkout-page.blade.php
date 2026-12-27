<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
    <div class="mb-10 pb-6 border-b border-beige">
        <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-rosewood mb-2">{{ __('store.brand_name') }}</p>
        <h1 class="font-display text-4xl sm:text-5xl font-bold text-cocoa">{{ __('store.checkout') }}</h1>
    </div>

    @error('order')
        <div class="mb-6 p-4 rounded-2xl bg-rosewood-tint border border-rosewood/30 text-rosewood-dark text-sm font-medium">
            {{ $message }}
        </div>
    @enderror

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-8 space-y-6">
            <div class="surface-card p-6 sm:p-8 space-y-5">
                <h2 class="font-display text-xl font-bold text-cocoa pb-3 border-b border-beige">
                    {{ __('store.shipping_address') }}
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-cocoa-muted mb-1.5" for="first_name">First Name *</label>
                        <input wire:model="first_name" id="first_name" type="text" class="input-velora @error('first_name') !border-rosewood @enderror" />
                        @error('first_name') <p class="text-xs text-rosewood-dark mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-cocoa-muted mb-1.5" for="last_name">Last Name *</label>
                        <input wire:model="last_name" id="last_name" type="text" class="input-velora @error('last_name') !border-rosewood @enderror" />
                        @error('last_name') <p class="text-xs text-rosewood-dark mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-cocoa-muted mb-1.5" for="phone">Phone / WhatsApp *</label>
                    <input wire:model="phone" id="phone" type="tel" placeholder="01012345678" class="input-velora @error('phone') !border-rosewood @enderror" />
                    @error('phone') <p class="text-xs text-rosewood-dark mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-cocoa-muted mb-1.5" for="shipping_zone_id">Governorate *</label>
                        @if ($shippingZones->isNotEmpty())
                            <select wire:model.live="shipping_zone_id" id="shipping_zone_id" class="input-velora">
                                @foreach ($shippingZones as $zone)
                                    <option value="{{ $zone->id }}">
                                        {{ $zone->display_name }} — {{ number_format((float) $zone->shipping_fee, 0) }} EGP
                                        @if ($zone->estimated_days) ({{ $zone->estimated_days }}) @endif
                                    </option>
                                @endforeach
                            </select>
                        @else
                            <input wire:model="state" id="state" type="text" class="input-velora" />
                        @endif
                        @error('state') <p class="text-xs text-rosewood-dark mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-cocoa-muted mb-1.5" for="city">City / Area</label>
                        <input wire:model="city" id="city" type="text" class="input-velora" />
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-cocoa-muted mb-1.5" for="street_address">Street Address *</label>
                    <input wire:model="street_address" id="street_address" type="text" class="input-velora @error('street_address') !border-rosewood @enderror" />
                    @error('street_address') <p class="text-xs text-rosewood-dark mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-cocoa-muted mb-1.5" for="zip_code">Postal Code</label>
                        <input wire:model="zip_code" id="zip_code" type="text" class="input-velora" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-cocoa-muted mb-1.5" for="notes">Delivery Notes</label>
                        <input wire:model="notes" id="notes" type="text" class="input-velora" />
                    </div>
                </div>
            </div>

            <div class="surface-card p-6 sm:p-8 space-y-4">
                <h2 class="font-display text-xl font-bold text-cocoa pb-3 border-b border-beige">
                    {{ __('store.payment_method') }}
                </h2>
                <div class="grid gap-3">
                    @foreach ($paymentMethods as $key => $method)
                        <label class="flex items-start gap-3 p-4 rounded-2xl border-2 cursor-pointer transition {{ $payment_method === $key ? 'border-rosewood bg-blush-tint' : 'border-beige hover:border-beige-dark' }}">
                            <input wire:model.live="payment_method" type="radio" value="{{ $key }}" class="mt-1 text-rosewood focus:ring-rosewood" />
                            <div>
                                <p class="text-sm font-semibold text-cocoa">{{ $method['label'] }}</p>
                                @if (($method['fee'] ?? 0) > 0)
                                    <p class="text-xs text-cocoa-muted mt-0.5">+ {{ Number::currency((float) $method['fee'], 'EGP') }}</p>
                                @endif
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>
        </div>

        <aside class="lg:col-span-4 space-y-5 lg:sticky lg:top-32">
            <x-free-shipping-bar :subtotal="max(0, $subtotal - $discount_amount)" />

            <div class="surface-card p-5">
                <h3 class="text-xs font-bold uppercase tracking-[0.18em] text-gold-dark mb-3">{{ __('store.coupon_code') }}</h3>
                @if ($applied_coupon_code)
                    <div class="flex items-center justify-between px-4 py-2.5 rounded-xl bg-sage-tint border border-sage/40 text-sage-dark text-sm">
                        <span class="font-semibold">{{ $applied_coupon_code }} (−{{ Number::currency($discount_amount, 'EGP') }})</span>
                        <button wire:click="removeCoupon" type="button" class="text-xs underline">{{ __('store.remove') }}</button>
                    </div>
                @else
                    <div class="flex gap-2">
                        <input wire:model="coupon_code" type="text" placeholder="WELCOME10" class="input-velora !py-2 uppercase" />
                        <button wire:click="applyCoupon" type="button" class="btn-outline !py-2 !px-4 !text-xs shrink-0">
                            {{ __('store.apply') }}
                        </button>
                    </div>
                @endif
                @if ($coupon_error) <p class="text-xs text-rosewood-dark mt-2">{{ $coupon_error }}</p> @endif
                @if ($coupon_success) <p class="text-xs text-sage-dark mt-2">{{ $coupon_success }}</p> @endif
            </div>

            <div class="surface-card p-6 space-y-3">
                <h2 class="font-display text-xl font-bold text-cocoa pb-3 border-b border-beige">
                    {{ __('store.order_summary') }}
                </h2>

                <div class="space-y-2.5 max-h-56 overflow-y-auto pb-3 border-b border-beige">
                    @foreach ($cart_items as $item)
                        <div class="flex items-center justify-between gap-3 text-xs">
                            <span class="text-cocoa truncate">{{ $item['quantity'] }}× {{ $item['name'] }}</span>
                            <span class="font-semibold text-cocoa shrink-0 tabular-nums">{{ Number::currency((float) $item['total_amount'], 'EGP') }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="flex justify-between text-sm text-cocoa-muted">
                    <span>{{ __('store.subtotal') }}</span>
                    <span class="tabular-nums">{{ Number::currency($subtotal, 'EGP') }}</span>
                </div>
                @if ($discount_amount > 0)
                    <div class="flex justify-between text-sm text-rosewood font-medium">
                        <span>{{ __('store.discount') }}</span>
                        <span class="tabular-nums">−{{ Number::currency($discount_amount, 'EGP') }}</span>
                    </div>
                @endif
                <div class="flex justify-between text-sm text-cocoa-muted">
                    <span>{{ __('store.shipping') }}</span>
                    <span class="tabular-nums">{{ $shipping_amount > 0 ? Number::currency($shipping_amount, 'EGP') : __('store.free') }}</span>
                </div>
                <div class="pt-3 border-t border-beige flex justify-between items-baseline">
                    <span class="font-semibold text-cocoa">{{ __('store.total') }}</span>
                    <span class="text-2xl font-bold text-cocoa tabular-nums">{{ Number::currency($grand_total, 'EGP') }}</span>
                </div>

                <button wire:click="placeOrder" wire:loading.attr="disabled" class="btn-velora w-full !py-3.5 mt-3">
                    <span wire:loading.remove wire:target="placeOrder">{{ __('store.place_order') }}</span>
                    <span wire:loading wire:target="placeOrder">{{ __('store.adding') }}</span>
                </button>
            </div>
        </aside>
    </div>
</div>
