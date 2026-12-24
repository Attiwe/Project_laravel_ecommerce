<div class="velora-page velora-shop-page">
    <div class="velora-shop-hero">
        <div>
            <span class="velora-eyebrow">THE VELORA EDIT</span>
            <h1>Find your <em>everyday essentials.</em></h1>
            <p>Explore skincare, haircare and beauty favourites selected for your routine.</p>
        </div>
        <div class="velora-shop-search">
            <label class="sr-only" for="velora-product-search">Search products</label>
            <input id="velora-product-search" type="search" wire:model.live.debounce.350ms="search" placeholder="Search products, brands..." />
            <span aria-hidden="true">⌕</span>
        </div>
    </div>

    <div class="velora-shop-layout">
        <aside class="velora-filter-panel">
            <div class="velora-filter-heading"><h2>Refine your edit</h2><button type="button" wire:click="clearFilters">Clear all</button></div>
            <section class="velora-filter-group">
                <h3>Categories</h3>
                @foreach ($category as $categorys)
                    <label wire:key="filter-category-{{ $categorys->id }}"><input type="checkbox" wire:model.live="selected_catagres" value="{{ $categorys->id }}"><span>{{ $categorys->name }}</span></label>
                @endforeach
            </section>
            <section class="velora-filter-group">
                <h3>Brands</h3>
                @foreach ($brands as $brand)
                    <label wire:key="filter-brand-{{ $brand->id }}"><input type="checkbox" wire:model.live="select_brand" value="{{ $brand->id }}"><span>{{ $brand->name }}</span></label>
                @endforeach
            </section>
            <section class="velora-filter-group">
                <h3>Discover</h3>
                <label><input type="checkbox" wire:model.live="Selected_featured" value="1"><span>Featured products</span></label>
                <label><input type="checkbox" wire:model.live="selected_sale" value="1"><span>Special offers</span></label>
            </section>
            <section class="velora-filter-group">
                <h3>Maximum price</h3>
                <strong>{{ Number::currency($price_rang, 'EGP') }}</strong>
                <input class="velora-price-range" type="range" min="100" max="500000" step="100" wire:model.live="price_rang">
                <div class="velora-price-labels"><span>100 EGP</span><span>500,000 EGP</span></div>
            </section>
        </aside>

        <section class="velora-shop-results">
            <div class="velora-shop-toolbar">
                <p><strong>{{ $products->total() }}</strong> products to explore</p>
                <label>Sort by
                    <select wire:model.live="sort">
                        <option value="latest">Newest arrivals</option>
                        <option value="price_low">Price: low to high</option>
                        <option value="price_high">Price: high to low</option>
                        <option value="name">Name: A to Z</option>
                    </select>
                </label>
            </div>

            @if ($products->isNotEmpty())
                <div class="velora-product-grid velora-shop-grid">
                    @foreach ($products as $product)
                        <article wire:key="shop-product-{{ $product->id }}" class="velora-product-card">
                            <a wire:navigate href="/products/{{ $product->slug }}" class="velora-product-card__image">
                                @if ($product->on_sale)<span class="velora-sale-label">SPECIAL PRICE</span>@endif
                                <img src="{{ $product->images[0] ?? 'https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=700&q=80' }}" alt="{{ $product->name }}" loading="lazy">
                            </a>
                            <div class="velora-product-card__details">
                                <span>{{ $product->brand?->name ?? 'VELORA BEAUTY' }}</span>
                                <h3><a wire:navigate href="/products/{{ $product->slug }}">{{ $product->name }}</a></h3>
                                <div class="velora-shop-product-meta"><strong>{{ Number::currency($product->price, 'EGP') }}</strong><span>{{ $product->in_stock }} in stock</span></div>
                                <button type="button" class="velora-add-button" wire:click="addToCart({{ $product->id }})" wire:loading.attr="disabled" wire:target="addToCart({{ $product->id }})">
                                    <span wire:loading.remove wire:target="addToCart({{ $product->id }})">Add to bag</span>
                                    <span wire:loading wire:target="addToCart({{ $product->id }})">Adding...</span>
                                </button>
                            </div>
                        </article>
                    @endforeach
                </div>
                <div class="velora-pagination">{{ $products->links() }}</div>
            @else
                <div class="velora-empty-state"><span>✳</span><h2>No products found</h2><p>Try changing your search or filters to discover more from VELORA.</p><button type="button" wire:click="clearFilters">Clear filters</button></div>
            @endif
        </section>
    </div>
</div>
