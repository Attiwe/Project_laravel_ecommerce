<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20">
    <div class="text-center max-w-2xl mx-auto mb-12">
        <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-rosewood mb-2">{{ __('store.brand_name') }}</p>
        <h1 class="font-display text-4xl sm:text-5xl font-bold text-cocoa mb-5">{{ __('store.our_brands') }}</h1>
        <input type="search" wire:model.live.debounce.300ms="search" placeholder="Search brand..." class="input-velora max-w-md mx-auto" />
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-5">
        @foreach ($brands as $brand)
            <a wire:navigate href="/brands/{{ $brand->slug }}"
               class="group surface-card p-8 text-center hover:border-rosewood hover:shadow-hover transition-all duration-300">
                <p class="font-display text-2xl font-bold text-cocoa group-hover:text-rosewood transition">{{ $brand->name }}</p>
                <p class="text-xs text-cocoa-light mt-2">{{ $brand->products_count }} products</p>
            </a>
        @endforeach
    </div>
</div>
