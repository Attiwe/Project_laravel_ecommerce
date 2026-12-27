<div class="max-w-xl mx-auto px-4 sm:px-6 py-20 text-center">
    <div class="surface-card p-10 sm:p-14">
        <span class="w-16 h-16 rounded-full bg-rosewood-tint border border-rosewood/30 text-rosewood-dark inline-flex items-center justify-center text-2xl mb-6">✕</span>
        <h1 class="font-display text-4xl font-bold text-cocoa mb-3">Order Canceled</h1>
        <p class="text-sm text-cocoa-muted leading-relaxed mb-8">
            Your payment or checkout session was canceled. No charges were made — your bag is still waiting whenever you are ready.
        </p>
        <div class="flex flex-wrap justify-center gap-3">
            <a wire:navigate href="/cart" class="btn-velora">{{ __('store.cart') }}</a>
            <a wire:navigate href="/products" class="btn-outline">{{ __('store.continue_shopping') }}</a>
        </div>
    </div>
</div>
