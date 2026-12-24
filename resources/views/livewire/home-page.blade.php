<div class="velora-store">
    <section class="velora-hero">
        <div class="velora-hero__copy">
            <span class="velora-eyebrow">THE BEAUTY EDIT · VELORA</span>
            <h1>Your daily ritual.<br><em>Your kind of beautiful.</em></h1>
            <p>Thoughtfully picked skincare, haircare and beauty essentials to make every day feel a little more you.</p>
            <div class="velora-hero__actions">
                <a href="/products" wire:navigate class="velora-button velora-button--dark">Shop the collection <span aria-hidden="true">↗</span></a>
                <a href="/categories" wire:navigate class="velora-text-link">Explore categories</a>
            </div>
            <div class="velora-hero__note"><span class="velora-note-dot"></span> A considered collection for your everyday routine</div>
        </div>
        <div class="velora-hero__visual">
            <img src="https://images.unsplash.com/photo-1601049541289-9b1b7bbbfe19?auto=format&fit=crop&w=1100&q=85" alt="Elegant skincare and beauty products">
            <div class="velora-hero__stamp"><span>VELORA</span><small>BEAUTY, IN<br>YOUR OWN WAY</small></div>
            <div class="velora-hero__caption">THE EVERYDAY GLOW — 01 / 04</div>
        </div>
    </section>

    <section class="velora-benefits" aria-label="Shopping benefits">
        <div><span>✳</span><p>Beauty worth discovering</p></div>
        <div><span>✳</span><p>Carefully selected essentials</p></div>
        <div><span>✳</span><p>A routine that feels like you</p></div>
    </section>

    @if ($Category->isNotEmpty())
        <section class="velora-section velora-categories">
            <div class="velora-section__heading">
                <div><span class="velora-eyebrow">FIND YOUR FORMULA</span><h2>Shop by <em>category</em></h2></div>
                <a href="/categories" wire:navigate class="velora-text-link">View all categories ↗</a>
            </div>
            <div class="velora-category-grid">
                @foreach ($Category as $Categorys)
                    <a wire:navigate wire:key="velora-category-{{ $Categorys->id }}" href="/products?selected_catagres[0]={{ $Categorys->id }}" class="velora-category-card">
                        <div class="velora-category-card__image">
                            <img src="{{ $Categorys->image }}" alt="{{ $Categorys->name }}" loading="lazy">
                            <span aria-hidden="true">↗</span>
                        </div>
                        <h3>{{ $Categorys->name }}</h3>
                        <p>Explore the edit</p>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    @if ($featuredProducts->isNotEmpty())
        <section class="velora-section velora-products">
            <div class="velora-section__heading">
                <div><span class="velora-eyebrow">THE VELORA SELECTION</span><h2>Beauty <em>favourites</em></h2><p>Everyday essentials, chosen to earn a place on your shelf.</p></div>
                <a href="/products" wire:navigate class="velora-text-link">Shop all products ↗</a>
            </div>
            <div class="velora-product-grid">
                @foreach ($featuredProducts as $product)
                    <article wire:key="velora-product-{{ $product->id }}" class="velora-product-card">
                        <a wire:navigate href="/products/{{ $product->slug }}" class="velora-product-card__image">
                            @if ($product->on_sale)<span class="velora-sale-label">SPECIAL PRICE</span>@endif
                            <img src="{{ $product->images[0] ?? 'https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=700&q=80' }}" alt="{{ $product->name }}" loading="lazy">
                        </a>
                        <div class="velora-product-card__details">
                            <span>{{ $product->brand?->name ?? 'VELORA BEAUTY' }}</span>
                            <h3><a wire:navigate href="/products/{{ $product->slug }}">{{ $product->name }}</a></h3>
                            <strong>{{ Number::currency($product->price, 'EGP') }}</strong>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif


    @if ($saleProducts->isNotEmpty())
        <section class="velora-section velora-deal-section">
            <div class="velora-section__heading">
                <div><span class="velora-eyebrow">A LITTLE SOMETHING EXTRA</span><h2>The beauty <em>offers.</em></h2><p>Discover selected favourites currently marked for special offers.</p></div>
                <a href="/offers" wire:navigate class="velora-text-link">Shop all offers ↗</a>
            </div>
            <div class="velora-product-grid">
                @foreach ($saleProducts as $product)
                    <article wire:key="velora-sale-{{ $product->id }}" class="velora-product-card">
                        <a wire:navigate href="/products/{{ $product->slug }}" class="velora-product-card__image">
                            <span class="velora-sale-label">SPECIAL OFFER</span>
                            <img src="{{ $product->images[0] ?? 'https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=700&q=80' }}" alt="{{ $product->name }}" loading="lazy">
                        </a>
                        <div class="velora-product-card__details"><span>{{ $product->brand?->name ?? 'VELORA BEAUTY' }}</span><h3><a wire:navigate href="/products/{{ $product->slug }}">{{ $product->name }}</a></h3><strong>{{ Number::currency($product->price, 'EGP') }}</strong></div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    @if ($bestSellers->isNotEmpty())
        <section class="velora-section velora-best-sellers">
            <div class="velora-section__heading">
                <div><span class="velora-eyebrow">LOVED BY OUR COMMUNITY</span><h2>Most <em>loved.</em></h2><p>Popular picks from the VELORA collection.</p></div>
                <a href="/products?sort=latest" wire:navigate class="velora-text-link">Explore the collection ↗</a>
            </div>
            <div class="velora-product-grid">
                @foreach ($bestSellers as $product)
                    <article wire:key="velora-best-{{ $product->id }}" class="velora-product-card">
                        <a wire:navigate href="/products/{{ $product->slug }}" class="velora-product-card__image"><img src="{{ $product->images[0] ?? 'https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=700&q=80' }}" alt="{{ $product->name }}" loading="lazy"></a>
                        <div class="velora-product-card__details"><span>{{ $product->brand?->name ?? 'VELORA BEAUTY' }}</span><h3><a wire:navigate href="/products/{{ $product->slug }}">{{ $product->name }}</a></h3><strong>{{ Number::currency($product->price, 'EGP') }}</strong></div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    @if ($newArrivals->isNotEmpty())
        <section class="velora-section velora-new-arrivals">
            <div class="velora-section__heading">
                <div><span class="velora-eyebrow">JUST LANDED</span><h2>Fresh to <em>VELORA.</em></h2><p>New additions to make your daily routine feel special.</p></div>
                <a href="/products" wire:navigate class="velora-text-link">Discover new arrivals ↗</a>
            </div>
            <div class="velora-product-grid">
                @foreach ($newArrivals as $product)
                    <article wire:key="velora-new-{{ $product->id }}" class="velora-product-card">
                        <a wire:navigate href="/products/{{ $product->slug }}" class="velora-product-card__image"><span class="velora-sale-label">NEW</span><img src="{{ $product->images[0] ?? 'https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=700&q=80' }}" alt="{{ $product->name }}" loading="lazy"></a>
                        <div class="velora-product-card__details"><span>{{ $product->brand?->name ?? 'VELORA BEAUTY' }}</span><h3><a wire:navigate href="/products/{{ $product->slug }}">{{ $product->name }}</a></h3><strong>{{ Number::currency($product->price, 'EGP') }}</strong></div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    @if ($brands->isNotEmpty())
        <section class="velora-brand-band">
            <div class="velora-section__heading">
                <div><span class="velora-eyebrow">NAMES TO KNOW</span><h2>Discover the <em>brands</em></h2></div>
                <a href="/products" wire:navigate class="velora-text-link">Explore the store ↗</a>
            </div>
            <div class="velora-brand-grid">
                @foreach ($brands as $brand)
                    <a wire:navigate wire:key="velora-brand-{{ $brand->id }}" href="/products?select_brand[0]={{ $brand->id }}" class="velora-brand-card">
                        @if ($brand->image)<img src="{{ $brand->image }}" alt="{{ $brand->name }}" loading="lazy">@endif
                        <span>{{ $brand->name }}</span><b aria-hidden="true">↗</b>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <section class="velora-editorial">
        <div class="velora-editorial__image">
            <img src="https://images.unsplash.com/photo-1611930022073-b7a4ba5fcccd?auto=format&fit=crop&w=1100&q=85" alt="A calm skincare ritual" loading="lazy">
        </div>
        <div class="velora-editorial__copy">
            <span class="velora-eyebrow">A MOMENT, JUST FOR YOU</span>
            <h2>Make room for<br><em>yourself.</em></h2>
            <p>Good skincare is more than a routine. It is a small pause in a busy day, a little care that belongs entirely to you.</p>
            <a href="/products" wire:navigate class="velora-button velora-button--light">Find your essentials <span aria-hidden="true">↗</span></a>
        </div>
    </section>

    <section class="velora-newsletter">
        <span class="velora-eyebrow">A LITTLE BEAUTY IN YOUR INBOX</span>
        <h2>Stay in the <em>glow.</em></h2>
        <p>Discover new arrivals, thoughtful edits and offers from VELORA.</p>
        <a href="/products" wire:navigate class="velora-button velora-button--dark">Explore VELORA <span aria-hidden="true">↗</span></a>
    </section>
</div>
