<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
    <div class="flex flex-wrap items-end justify-between gap-4 mb-10 pb-6 border-b border-beige">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-rosewood mb-2">{{ __('store.brand_name') }}</p>
            <h1 class="font-display text-4xl sm:text-5xl font-bold text-cocoa">{{ __('store.compare_products') }}</h1>
        </div>
        @if ($products->isNotEmpty())
            <button wire:click="clearAll" class="btn-outline !py-2 !px-4 !text-xs">Clear All</button>
        @endif
    </div>

    @if ($products->isEmpty())
        <div class="surface-card p-16 text-center max-w-xl mx-auto">
            <p class="font-display text-2xl font-bold text-cocoa mb-3">{{ __('store.compare_empty') }}</p>
            <a wire:navigate href="/products" class="btn-velora mt-4">{{ __('store.shop') }}</a>
        </div>
    @else
        <div class="surface-card overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="border-b border-beige">
                        <th class="p-5 text-start w-44 text-xs uppercase tracking-wider text-cocoa-light">Feature</th>
                        @foreach ($products as $p)
                            <th class="p-5 text-start align-top min-w-[220px]">
                                @php
                                    $img = $p->primary_image
                                        ? (str_starts_with($p->primary_image, 'http') ? $p->primary_image : asset('storage/' . $p->primary_image))
                                        : 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?auto=format&fit=crop&w=400&q=80';
                                @endphp
                                <div class="relative">
                                    <button wire:click="remove({{ $p->id }})" class="absolute -top-2 -end-2 w-7 h-7 rounded-full bg-cream border border-beige text-rosewood-dark text-xs">✕</button>
                                    <img src="{{ $img }}" alt="{{ $p->name }}" class="w-full h-44 object-cover rounded-2xl mb-3 bg-ivory" />
                                    <a wire:navigate href="/products/{{ $p->slug }}" class="font-display text-lg font-bold text-cocoa hover:text-rosewood">{{ $p->name }}</a>
                                </div>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-beige/70">
                    <tr>
                        <td class="p-4 font-semibold text-cocoa-muted">Price</td>
                        @foreach ($products as $p)
                            <td class="p-4 font-bold text-cocoa">{{ Number::currency($p->effective_price, 'EGP') }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="p-4 font-semibold text-cocoa-muted">Brand</td>
                        @foreach ($products as $p)
                            <td class="p-4">{{ $p->brand->name ?? '—' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="p-4 font-semibold text-cocoa-muted">Category</td>
                        @foreach ($products as $p)
                            <td class="p-4">{{ $p->category->name ?? '—' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="p-4 font-semibold text-cocoa-muted">Rating</td>
                        @foreach ($products as $p)
                            <td class="p-4"><x-rating-stars :rating="$p->approved_reviews_avg_rating ?? 0" /> ({{ $p->approved_reviews_count }})</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="p-4 font-semibold text-cocoa-muted">Size</td>
                        @foreach ($products as $p)
                            <td class="p-4">{{ $p->size ?? '—' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="p-4 font-semibold text-cocoa-muted">Skin Type</td>
                        @foreach ($products as $p)
                            <td class="p-4">{{ $p->skin_type ? config('cosmetics.skin_types.'.$p->skin_type, $p->skin_type) : '—' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="p-4 font-semibold text-cocoa-muted">Hair Type</td>
                        @foreach ($products as $p)
                            <td class="p-4">{{ $p->hair_type ? config('cosmetics.hair_types.'.$p->hair_type, $p->hair_type) : '—' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="p-4 font-semibold text-cocoa-muted">Concerns</td>
                        @foreach ($products as $p)
                            <td class="p-4 text-xs">{{ $p->concerns->pluck('localized_name')->join(', ') ?: '—' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="p-4 font-semibold text-cocoa-muted">Ingredients</td>
                        @foreach ($products as $p)
                            <td class="p-4 text-xs text-cocoa-muted">{{ $p->ingredients ?? '—' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="p-4 font-semibold text-cocoa-muted">Action</td>
                        @foreach ($products as $p)
                            <td class="p-4">
                                <button wire:click="addToCart({{ $p->id }})" class="btn-velora !py-2 !px-4 !text-xs w-full">{{ __('store.add_to_cart') }}</button>
                            </td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>
    @endif
</div>
