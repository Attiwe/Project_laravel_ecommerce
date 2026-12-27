<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
    <div class="mb-10 pb-6 border-b border-beige flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <a wire:navigate href="/concerns" class="text-[11px] font-bold uppercase tracking-[0.2em] text-rosewood hover:underline">← {{ __('store.concerns') }}</a>
            <h1 class="font-display text-4xl sm:text-5xl font-bold text-cocoa mt-2">{{ $concern->localized_name }}</h1>
            @if ($concern->description)
                <p class="text-sm text-cocoa-muted mt-2 max-w-2xl">{{ $concern->description }}</p>
            @endif
        </div>
        <select wire:model.live="sort" class="rounded-full border border-beige-dark bg-cream-card px-4 py-2 text-xs font-semibold text-cocoa focus:border-rosewood focus:outline-none">
            <option value="latest">{{ __('store.sort_latest') }}</option>
            <option value="price_asc">{{ __('store.sort_price_asc') }}</option>
            <option value="price_desc">{{ __('store.sort_price_desc') }}</option>
            <option value="rating">{{ __('store.sort_rating') }}</option>
        </select>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse ($products as $product)
            <x-product-card :product="$product" :wishlisted="in_array($product->id, $wishlistIds)" :compared="in_array($product->id, $compareIds)" />
        @empty
            <div class="col-span-full surface-card p-12 text-center text-cocoa-muted">{{ __('store.no_products') }}</div>
        @endforelse
    </div>

    <div class="mt-10 flex justify-center">{{ $products->links() }}</div>
</div>
