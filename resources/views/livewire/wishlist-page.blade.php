<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
    <div class="mb-10 pb-6 border-b border-beige">
        <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-rosewood mb-2">{{ __('store.brand_name') }}</p>
        <h1 class="font-display text-4xl sm:text-5xl font-bold text-cocoa">{{ __('store.wishlist') }}</h1>
    </div>

    @if ($items->isEmpty())
        <div class="surface-card p-16 text-center max-w-xl mx-auto">
            <p class="font-display text-2xl font-bold text-cocoa mb-3">Your wishlist is empty</p>
            <p class="text-sm text-cocoa-muted mb-8">{{ __('store.hero_subtitle') }}</p>
            <a wire:navigate href="/products" class="btn-velora">{{ __('store.shop') }}</a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ($items as $item)
                @if ($item->product)
                    @php
                        $product = $item->product;
                        $img = $product->primary_image
                            ? (str_starts_with($product->primary_image, 'http') ? $product->primary_image : asset('storage/' . $product->primary_image))
                            : 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?auto=format&fit=crop&w=700&q=80';
                    @endphp
                    <div class="surface-card overflow-hidden flex flex-col hover:border-rose/70 hover:shadow-hover transition">
                        <a wire:navigate href="/products/{{ $product->slug }}" class="aspect-[4/5] bg-ivory overflow-hidden">
                            <img src="{{ $img }}" alt="{{ $product->name }}" class="w-full h-full object-cover hover:scale-105 transition duration-500" />
                        </a>
                        <div class="p-5 flex-1 flex flex-col">
                            @if ($product->brand)
                                <p class="text-[11px] uppercase tracking-[0.16em] text-rosewood font-bold">{{ $product->brand->name }}</p>
                            @endif
                            <a wire:navigate href="/products/{{ $product->slug }}" class="font-display text-lg font-bold text-cocoa mt-1 line-clamp-2">{{ $product->name }}</a>
                            <p class="text-sm font-bold text-cocoa mt-2 tabular-nums">{{ Number::currency($product->effective_price, 'EGP') }}</p>
                            <div class="mt-auto pt-4 flex gap-2">
                                <button wire:click="addToCart({{ $product->id }})" class="btn-velora flex-1 !py-2 !px-3 !text-xs">{{ __('store.add_to_cart') }}</button>
                                <button wire:click="remove({{ $product->id }})" class="btn-outline !py-2 !px-3 !text-xs !border-rosewood/40 !text-rosewood-dark">✕</button>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    @endif
</div>
