<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20">
    <div class="text-center max-w-2xl mx-auto mb-14">
        <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-rosewood mb-2">{{ __('store.bundles_eyebrow') }}</p>
        <h1 class="font-display text-4xl sm:text-5xl font-bold text-cocoa">{{ __('store.bundles_title') }}</h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-7">
        @foreach ($bundles as $bundle)
            @php
                $img = $bundle->image
                    ? (str_starts_with($bundle->image, 'http') ? $bundle->image : asset('storage/' . $bundle->image))
                    : 'https://images.unsplash.com/photo-1611930022073-b7a4ba5fcccd?auto=format&fit=crop&w=900&q=80';
            @endphp
            <article class="surface-card overflow-hidden flex flex-col hover:border-rosewood/50 hover:shadow-hover transition">
                <div class="relative aspect-[4/3] bg-ivory overflow-hidden">
                    <img src="{{ $img }}" alt="{{ $bundle->localized_name }}" class="w-full h-full object-cover" />
                    @if ((float) $bundle->discount_percentage > 0)
                        <span class="absolute top-3 start-3 px-3 py-1 rounded-full bg-rosewood text-cream text-xs font-bold shadow-sm">
                            -{{ (int) round((float) $bundle->discount_percentage) }}%
                        </span>
                    @endif
                </div>
                <div class="p-6 flex-1 flex flex-col">
                    <h2 class="font-display text-xl font-bold text-cocoa mb-2">{{ $bundle->localized_name }}</h2>
                    @if ($bundle->localized_description)
                        <p class="text-sm text-cocoa-muted mb-4">{{ $bundle->localized_description }}</p>
                    @endif

                    <ul class="space-y-2 mb-5 text-xs text-cocoa-muted border-t border-beige pt-4">
                        @foreach ($bundle->items as $item)
                            <li class="flex justify-between gap-2">
                                <span class="truncate">{{ $item->quantity }}× {{ $item->product->name ?? 'Product' }}</span>
                                <span class="shrink-0 font-semibold text-cocoa">{{ $item->product ? Number::currency($item->product->effective_price, 'EGP') : '' }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <div class="mt-auto pt-4 border-t border-beige flex items-center justify-between gap-3">
                        <div>
                            <span class="text-xl font-bold text-cocoa">{{ Number::currency((float) $bundle->bundle_price, 'EGP') }}</span>
                            @if ($bundle->savings > 0)
                                <span class="block text-xs text-cocoa-light line-through">{{ Number::currency((float) $bundle->original_price, 'EGP') }}</span>
                            @endif
                        </div>
                        <button wire:click="addBundleToCart({{ $bundle->id }})" class="btn-velora !py-2.5 !px-5 !text-xs">
                            {{ __('store.add_bundle_to_cart') }}
                        </button>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</div>
