<header class="velora-header">
    <div class="velora-announcement">A LITTLE MORE BEAUTY IN EVERY DAY <span>✳</span> WELCOME TO VELORA</div>
    <nav class="velora-nav" aria-label="Main navigation">
        <a wire:navigate href="/" class="velora-wordmark" aria-label="VELORA home">VELORA<span>®</span></a>
        <div class="velora-nav__links">
            <a wire:navigate href="/" class="{{ request()->is('/') ? 'is-active' : '' }}">Home</a>
            <a wire:navigate href="/categories" class="{{ request()->is('categories') ? 'is-active' : '' }}">Categories</a>
            <a wire:navigate href="/products" class="{{ request()->is('products') ? 'is-active' : '' }}">Shop all</a>
            <a wire:navigate href="/offers" class="{{ request()->is('offers') ? 'is-active' : '' }}">Offers</a>
        </div>
        <div class="velora-nav__actions">
            <a wire:navigate href="/login" class="velora-nav__account">Account</a>
            <a wire:navigate href="/cart" class="velora-nav__cart" aria-label="Shopping cart">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 4h2l2.1 11.1a2 2 0 0 0 2 1.6h8.8a2 2 0 0 0 1.9-1.4L22 8H6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><circle cx="10" cy="20" r="1" fill="currentColor"/><circle cx="18" cy="20" r="1" fill="currentColor"/></svg>
                <span>Bag</span><b>{{ $total_count }}</b>
            </a>
        </div>
        <details class="velora-mobile-menu">
            <summary aria-label="Open navigation menu"><span></span><span></span></summary>
            <div class="velora-mobile-menu__panel">
                <a wire:navigate href="/">Home</a><a wire:navigate href="/categories">Categories</a><a wire:navigate href="/products">Shop all</a><a wire:navigate href="/offers">Offers</a><a wire:navigate href="/login">Account</a><a wire:navigate href="/cart">Shopping bag ({{ $total_count }})</a>
            </div>
        </details>
    </nav>
</header>