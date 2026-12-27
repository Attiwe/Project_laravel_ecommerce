<div class="max-w-xl mx-auto px-4 sm:px-6 py-20 text-center">
    <div class="surface-card p-10 sm:p-14">
        <span class="w-16 h-16 rounded-full bg-sage-tint border border-sage/40 text-sage-dark inline-flex items-center justify-center text-2xl mb-6">✓</span>
        <h1 class="font-display text-4xl font-bold text-cocoa mb-3">Order Confirmed</h1>
        <p class="text-sm text-cocoa-muted leading-relaxed mb-8">
            Thank you for choosing {{ __('store.brand_name') }}. Your order is being prepared with care and our team will contact you shortly to confirm delivery.
        </p>
        <div class="flex flex-wrap justify-center gap-3">
            <a wire:navigate href="/my-orders" class="btn-velora">{{ __('store.my_orders') }}</a>
            <a wire:navigate href="/products" class="btn-outline">{{ __('store.continue_shopping') }}</a>
        </div>
    </div>
</div>
