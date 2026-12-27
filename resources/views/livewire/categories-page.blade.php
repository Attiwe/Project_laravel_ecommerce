@php
    $categoryImages = [
        'skincare'      => 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?auto=format&fit=crop&w=800&q=80',
        'haircare'      => 'https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&w=800&q=80',
        'makeup'        => 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?auto=format&fit=crop&w=800&q=80',
        'body-care'     => 'https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=800&q=80',
        'fragrance'     => 'https://images.unsplash.com/photo-1541643600914-78b084683601?auto=format&fit=crop&w=800&q=80',
        'personal-care' => 'https://images.unsplash.com/photo-1556228578-8c89e6adf883?auto=format&fit=crop&w=800&q=80',
        'beauty-tools'  => 'https://images.unsplash.com/photo-1512496015851-a90fb38ba796?auto=format&fit=crop&w=800&q=80',
    ];
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20">
    <div class="text-center max-w-2xl mx-auto mb-14">
        <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-rosewood mb-2">
            {{ __('store.curated_categories') }}
        </p>
        <h1 class="font-display text-4xl sm:text-5xl font-bold text-cocoa mb-4">
            {{ __('store.shop_by_category') }}
        </h1>
        <p class="text-sm sm:text-base text-cocoa-muted">
            {{ __('store.hero_subtitle') }}
        </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($categorys as $cat)
            @php
                $img = $cat->image
                    ? (str_starts_with($cat->image, 'http') ? $cat->image : asset('storage/' . $cat->image))
                    : ($categoryImages[$cat->slug] ?? 'https://images.unsplash.com/photo-1571781926291-c477ebfd024b?auto=format&fit=crop&w=800&q=80');
            @endphp
            <a wire:navigate
               href="/products?selected_catagres[0]={{ $cat->id }}"
               class="group relative rounded-3xl overflow-hidden border border-beige aspect-[4/3] shadow-card bg-ivory hover:border-gold transition-all">
                <img src="{{ $img }}"
                     alt="{{ $cat->name }}"
                     loading="lazy"
                     decoding="async"
                     class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" />
                <div class="absolute inset-0 bg-gradient-to-t from-cocoa/80 via-cocoa/15 to-transparent"></div>
                <div class="absolute bottom-0 inset-x-0 p-6 flex items-end justify-between">
                    <div>
                        <h2 class="font-display text-2xl sm:text-3xl text-cream font-bold">{{ $cat->name }}</h2>
                        <span class="text-xs font-semibold uppercase tracking-[0.16em] text-blush mt-1 inline-block">
                            {{ __('store.view_all') }} →
                        </span>
                    </div>
                </div>
            </a>
        @endforeach
    </div>
</div>
