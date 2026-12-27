@php
    $isRtl = app()->getLocale() === 'ar';
    $categoryImages = [
        'skincare'      => 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?auto=format&fit=crop&w=400&q=80',
        'haircare'      => 'https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&w=400&q=80',
        'makeup'        => 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?auto=format&fit=crop&w=400&q=80',
        'body-care'     => 'https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=400&q=80',
        'fragrance'     => 'https://images.unsplash.com/photo-1541643600914-78b084683601?auto=format&fit=crop&w=400&q=80',
        'personal-care' => 'https://images.unsplash.com/photo-1556228578-8c89e6adf883?auto=format&fit=crop&w=400&q=80',
        'beauty-tools'  => 'https://images.unsplash.com/photo-1512496015851-a90fb38ba796?auto=format&fit=crop&w=400&q=80',
    ];
    $placeholderImg = asset('images/velora-placeholder.svg');
    $tickerItems = isset($announcements) && $announcements->isNotEmpty()
        ? $announcements->map(fn ($a) => ['text' => $a->localized_text, 'url' => $a->link_url])->all()
        : [['text' => __('store.announcement', ['amount' => number_format($freeShippingThreshold, 0)]), 'url' => '/products']];

    $formatTickerText = function (string $text): string {
        $escaped = e($text);
        return preg_replace(
            '/\b([A-Z]{3,}[0-9]{1,4})\b/',
            '<span class="inline-block bg-white text-velora-primary px-2.5 py-0.5 rounded-full font-extrabold tracking-wider mx-1">$1</span>',
            $escaped
        ) ?? $escaped;
    };
@endphp

<header class="sticky top-0 z-50 w-full"
        x-data="{
            scrolled: false,
            searchOpen: false,
            megaOpen: false,
            brandsOpen: false,
            concernsOpen: false,
            mobileOpen: false,
            tickerPaused: false
        }"
        @scroll.window="scrolled = window.scrollY > 24"
        @keydown.escape.window="searchOpen = false; megaOpen = false; brandsOpen = false; concernsOpen = false; mobileOpen = false">

    <div class="bg-velora-text text-white text-[11px] sm:text-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 min-h-9 flex items-center justify-between gap-3">
            <span class="font-semibold">{{ app()->getLocale() === 'ar' ? 'توصيل لجميع أنحاء مصر' : 'Delivery across Egypt' }}</span>
            <div class="hidden sm:flex items-center gap-5 text-white/90">
                <a wire:navigate href="{{ route('about') }}" class="hover:text-velora-blush transition">{{ app()->getLocale() === 'ar' ? 'من نحن' : 'About us' }}</a>
                <a wire:navigate href="{{ route('contact') }}" class="hover:text-velora-blush transition">{{ app()->getLocale() === 'ar' ? 'تواصل معنا' : 'Contact' }}</a>
                <a wire:navigate href="/my-orders" class="hover:text-velora-blush transition">{{ app()->getLocale() === 'ar' ? 'تتبع الطلب' : 'Track order' }}</a>
            </div>
        </div>
    </div>

    <!-- Main White Navigation Header (VINO FAST Layout Reference) -->
    <nav class="relative bg-white border-b-2 border-velora-gold transition-all duration-200"
         :class="scrolled ? 'shadow-soft' : ''"
         aria-label="Global">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between gap-3 transition-all duration-200"
                 :class="scrolled ? 'h-14 lg:h-16' : 'h-16 lg:h-20'">

                <!-- Mobile Menu Toggle + Logo Lockup -->
                <div class="flex items-center gap-2.5 shrink-0">
                    <button type="button"
                            @click="mobileOpen = !mobileOpen; searchOpen = false"
                            :aria-expanded="mobileOpen.toString()"
                            aria-controls="velora-mobile-nav"
                            aria-label="{{ __('store.open_menu') }}"
                            class="xl:hidden w-10 h-10 rounded-full border border-velora-gold bg-white flex items-center justify-center text-velora-text hover:bg-velora-blush hover:text-velora-primary transition duration-200">
                        <svg x-show="!mobileOpen" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" />
                        </svg>
                        <svg x-show="mobileOpen" x-cloak class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>

                    <!-- Logo (never flipped in RTL) -->
                    <a wire:navigate href="/" class="flex items-center gap-2.5 group shrink-0">
                        <span dir="ltr"
                              class="rounded-full bg-velora-text text-white flex items-center justify-center border-2 border-velora-gold group-hover:bg-velora-primary transition-all duration-200"
                              :class="scrolled ? 'w-9 h-9' : 'w-10 h-10 sm:w-11 sm:h-11'">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 20c-3.5-2.5-6-6-6-9.5A6 6 0 0 1 12 4.5a6 6 0 0 1 6 6c0 3.5-2.5 7-6 9.5Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 10.5c.8 1.4 2.5 2 2.5 2s1.7-.6 2.5-2" />
                            </svg>
                        </span>
                        <div class="leading-none">
                            <span class="block font-display font-bold tracking-[0.14em] text-velora-text group-hover:text-velora-primary transition duration-200"
                                  :class="scrolled ? 'text-lg sm:text-xl' : 'text-xl sm:text-2xl'">
                                {{ __('store.brand_name') }}
                            </span>
                            <span class="block text-[10px] font-bold uppercase tracking-[0.2em] text-velora-primary mt-0.5">
                                {{ __('store.brand_tagline') }}
                            </span>
                        </div>
                    </a>
                </div>

                <!-- Prominent desktop search, like the reference storefront -->
                <form action="/products" method="GET" class="hidden xl:flex flex-1 max-w-xl mx-5 relative">
                    <input type="search" name="search" value="{{ request('search') }}"
                           aria-label="{{ __('store.search_placeholder') }}" placeholder="{{ __('store.search_placeholder') }}"
                           class="w-full rounded-full border border-velora-gold bg-velora-blush/40 ps-5 pe-14 py-3 text-sm text-velora-text placeholder:text-velora-text/60 focus:outline-none focus:ring-2 focus:ring-velora-primary/30 focus:border-velora-primary" />
                    <button type="submit" aria-label="{{ __('store.search') }}" class="absolute end-1.5 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-velora-primary text-white flex items-center justify-center hover:bg-velora-primary-hover transition">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path stroke-linecap="round" d="m16 16 5 5"/></svg>
                    </button>
                </form>

                <!-- Right / End Utility Actions (Labeled Icons + Language Toggle + Compare) -->
                <div class="flex items-center gap-2 sm:gap-4 shrink-0">
                    <!-- Language Toggle -->
                    <a href="{{ route('lang.switch', $isRtl ? 'en' : 'ar') }}"
                       class="inline-flex items-center justify-center px-3 py-1.5 rounded-full border border-velora-gold bg-white text-xs font-bold text-velora-text hover:bg-velora-blush hover:border-velora-primary hover:text-velora-primary transition duration-200">
                        {{ $isRtl ? 'EN' : 'عربي' }}
                    </a>

                    <!-- Account / Log In (Labeled Icon) -->
                    @auth
                        <div class="relative hidden sm:block" x-data="{ open: false }" @click.outside="open = false">
                            <button @click="open = !open" type="button"
                                    :aria-expanded="open.toString()"
                                    class="flex flex-col items-center justify-center gap-0.5 px-1.5 py-1 text-velora-text hover:text-velora-primary transition duration-200">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                </svg>
                                <span class="text-[11px] font-bold tracking-wider max-w-[72px] truncate {{ $isRtl ? '' : 'uppercase' }}">{{ auth()->user()->name }}</span>
                            </button>
                            <div x-show="open" x-transition.duration.200ms x-cloak
                                 class="absolute end-0 mt-2 w-52 bg-white border border-velora-gold rounded-[18px] shadow-soft py-2 z-50">
                                <a wire:navigate href="/my-orders" class="block px-4 py-2 text-sm font-semibold text-velora-text hover:bg-velora-blush hover:text-velora-primary transition">{{ __('store.my_orders') }}</a>
                                <a wire:navigate href="/wishlist" class="block px-4 py-2 text-sm font-semibold text-velora-text hover:bg-velora-blush hover:text-velora-primary transition">{{ __('store.wishlist') }}</a>
                                @if (auth()->user()->is_admin)
                                    <a href="/admin" class="block px-4 py-2 text-sm text-velora-primary font-bold hover:bg-velora-blush transition">{{ __('store.admin_panel') }}</a>
                                @endif
                                <hr class="my-1.5 border-velora-gold/40">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-start px-4 py-2 text-sm text-velora-primary font-bold hover:bg-velora-blush transition">{{ __('store.logout') }}</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a wire:navigate href="/login"
                           class="hidden sm:flex flex-col items-center justify-center gap-0.5 px-1.5 py-1 text-velora-text hover:text-velora-primary transition duration-200">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                            </svg>
                            <span class="text-[11px] font-bold tracking-wider {{ $isRtl ? '' : 'uppercase' }}">{{ __('store.login') }}</span>
                        </a>
                    @endauth

                    <!-- Search (Labeled Icon) -->
                    <button @click="searchOpen = !searchOpen; mobileOpen = false"
                            type="button"
                            :aria-expanded="searchOpen.toString()"
                            aria-label="{{ __('store.search') }}"
                            class="flex flex-col items-center justify-center gap-0.5 px-1.5 py-1 text-velora-text hover:text-velora-primary transition duration-200">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                        <span class="hidden sm:inline text-[11px] font-bold tracking-wider {{ $isRtl ? '' : 'uppercase' }}">{{ __('store.search') }}</span>
                    </button>

                    <!-- Compare (Labeled Icon with Count) -->
                    <a wire:navigate href="/compare"
                       aria-label="{{ __('store.compare') }}"
                       class="relative flex flex-col items-center justify-center gap-0.5 px-1.5 py-1 text-velora-text hover:text-velora-primary transition duration-200">
                        <span class="relative">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5" />
                            </svg>
                            @if ($compare_count > 0)
                                <span class="absolute -top-1.5 -end-2.5 min-w-[18px] h-[18px] px-1 rounded-full bg-velora-primary text-white text-[10px] font-bold flex items-center justify-center">{{ $compare_count }}</span>
                            @endif
                        </span>
                        <span class="hidden sm:inline text-[11px] font-bold tracking-wider {{ $isRtl ? '' : 'uppercase' }}">{{ __('store.compare') }}</span>
                    </a>

                    <!-- Bag / Cart (Labeled Icon with Count) -->
                    <a wire:navigate href="/cart"
                       aria-label="{{ __('store.cart') }}"
                       class="relative flex flex-col items-center justify-center gap-0.5 px-1.5 py-1 text-velora-text hover:text-velora-primary transition duration-200">
                        <span class="relative">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z" />
                            </svg>
                            <span class="absolute -top-1.5 -end-2.5 min-w-[18px] h-[18px] px-1 rounded-full bg-velora-primary text-white text-[10px] font-bold flex items-center justify-center">{{ $total_count }}</span>
                        </span>
                        <span class="hidden sm:inline text-[11px] font-bold tracking-wider {{ $isRtl ? '' : 'uppercase' }}">{{ __('store.cart') }}</span>
                    </a>
                </div>
            </div>

            <div class="hidden xl:flex items-center justify-center gap-8 border-t border-velora-blush py-3 text-sm font-bold text-velora-text">
                <a wire:navigate href="/" class="hover:text-velora-primary transition">{{ __('store.home') }}</a>
                <a wire:navigate href="/products" class="hover:text-velora-primary transition">{{ __('store.shop') }}</a>
                <div class="relative" @mouseenter="megaOpen = true" @mouseleave="megaOpen = false">
                    <button type="button"
                            @click="megaOpen = !megaOpen"
                            :aria-expanded="megaOpen.toString()"
                            class="inline-flex items-center gap-2 hover:text-velora-primary transition {{ request()->is('categories*') ? 'text-velora-primary' : '' }}">
                        {{ __('store.categories') }}
                        <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="megaOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                        </svg>
                    </button>
                </div>
                <div class="relative" @mouseenter="concernsOpen = true" @mouseleave="concernsOpen = false">
                    <button type="button" @click="concernsOpen = !concernsOpen" :aria-expanded="concernsOpen.toString()" class="inline-flex items-center gap-2 hover:text-velora-primary transition {{ request()->is('concerns*') ? 'text-velora-primary' : '' }}">
                        {{ __('store.concerns') }}
                        <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="concernsOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" /></svg>
                    </button>
                </div>
                <div class="relative" @mouseenter="brandsOpen = true" @mouseleave="brandsOpen = false">
                    <button type="button" @click="brandsOpen = !brandsOpen" :aria-expanded="brandsOpen.toString()" class="inline-flex items-center gap-2 hover:text-velora-primary transition {{ request()->is('brands*') ? 'text-velora-primary' : '' }}">
                        {{ __('store.brands') }}
                        <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="brandsOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" /></svg>
                    </button>
                </div>
                <a wire:navigate href="/bundles" class="hover:text-velora-primary transition">{{ __('store.bundles') }}</a>
                <a wire:navigate href="/offers" class="text-velora-primary hover:text-velora-text transition">{{ __('store.offers') }}</a>
            </div>

            <!-- Collapsible Search Bar -->
            <div x-show="searchOpen" x-transition.duration.200ms x-cloak class="pb-4 pt-1 border-t border-velora-blush">
                <form action="/products" method="GET" class="max-w-2xl mx-auto flex items-center gap-2">
                    <div class="relative flex-1">
                        <input type="search"
                               name="search"
                               value="{{ request('search') }}"
                               aria-label="{{ __('store.search_placeholder') }}"
                               placeholder="{{ __('store.search_placeholder') }}"
                               class="input-velora !rounded-full ps-10 pe-4 !py-2.5" />
                        <svg class="w-4 h-4 text-velora-primary absolute start-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                    </div>
                    <button type="submit" class="btn-velora !py-2.5 !px-5 !text-sm shrink-0">
                        {{ __('store.search') }}
                    </button>
                </form>
            </div>
        </div>

        <!-- Desktop Categories Mega Menu with Images -->
        <div x-show="megaOpen"
             x-transition.duration.200ms
             x-cloak
             @mouseenter="megaOpen = true"
             @mouseleave="megaOpen = false"
             @click.outside="megaOpen = false"
             class="hidden xl:block absolute inset-x-0 top-full bg-white border-b-2 border-velora-gold shadow-soft z-40">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                <div class="grid grid-cols-12 gap-6 items-start">
                    <div class="col-span-9">
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-velora-primary mb-4">
                            {{ __('store.mega_menu_featured') }}
                        </p>
                        <div class="grid grid-cols-3 gap-4">
                            @foreach ($navCategories as $cat)
                                @php
                                    $catImg = $cat->image
                                        ? (str_starts_with($cat->image, 'http') ? $cat->image : asset('storage/' . $cat->image))
                                        : ($categoryImages[$cat->slug] ?? $placeholderImg);
                                @endphp
                                <a wire:navigate
                                   href="/products?selected_catagres[0]={{ $cat->id }}"
                                   @click="megaOpen = false"
                                   class="group flex items-center gap-3 p-2.5 rounded-2xl border border-velora-blush bg-white hover:bg-velora-blush hover:border-velora-gold transition duration-200">
                                    <img src="{{ $catImg }}"
                                         alt="{{ $cat->name }}"
                                         onerror="this.onerror=null;this.src='{{ $placeholderImg }}';"
                                         loading="lazy"
                                         class="w-14 h-14 rounded-xl object-cover shrink-0 border border-velora-gold/50" />
                                    <div class="min-w-0">
                                        <span class="block font-display text-base font-bold text-velora-text group-hover:text-velora-primary truncate">{{ $cat->name }}</span>
                                        <span class="text-xs font-semibold text-velora-primary">{{ __('store.view_all') }}</span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-span-3 rounded-[18px] bg-velora-blush border border-velora-gold p-5">
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-velora-primary mb-3">
                            {{ __('store.mega_menu_explore') }}
                        </p>
                        <ul class="space-y-2 text-sm font-bold text-velora-text mb-4">
                            <li><a wire:navigate href="/concerns" @click="megaOpen = false" class="hover:text-velora-primary transition">{{ __('store.shop_by_concern') }}</a></li>
                            <li><a wire:navigate href="/bundles" @click="megaOpen = false" class="hover:text-velora-primary transition">{{ __('store.bundles_title') }}</a></li>
                            <li><a wire:navigate href="/build-your-basket" @click="megaOpen = false" class="hover:text-velora-primary transition">{{ __('store.build_basket') }}</a></li>
                            <li><a wire:navigate href="/products?selected_sale[0]=1" @click="megaOpen = false" class="hover:text-velora-primary transition">{{ __('store.on_sale') }}</a></li>
                        </ul>
                        <a wire:navigate href="/categories" @click="megaOpen = false" class="btn-velora w-full !py-2.5 !text-xs">
                            {{ __('store.mega_menu_cta') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Desktop Shop by Concern Mega Menu -->
        <div x-show="concernsOpen" x-transition.duration.200ms x-cloak
             @mouseenter="concernsOpen = true" @mouseleave="concernsOpen = false"
             @click.outside="concernsOpen = false"
             class="hidden xl:block absolute inset-x-0 top-full bg-white border-b-2 border-velora-gold shadow-soft z-40">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                <div class="flex items-center justify-between gap-6 mb-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-velora-primary">{{ __('store.shop_by_concern') }}</p>
                        <p class="text-xs text-velora-text/60 mt-1">{{ $isRtl ? 'اختاري احتياج بشرتك أو شعرك أو جسمك' : 'Find products tailored to your skin, hair or body needs' }}</p>
                    </div>
                    <a wire:navigate href="/concerns" @click="concernsOpen = false" class="text-xs font-bold text-velora-primary hover:underline">{{ __('store.view_all') }}</a>
                </div>
                <div class="grid grid-cols-4 gap-3">
                    @foreach ($navConcerns as $concern)
                        <a wire:navigate href="/concerns/{{ $concern->slug }}" @click="concernsOpen = false" class="group flex items-center gap-3 rounded-2xl border border-velora-blush bg-white p-3 hover:bg-velora-blush hover:border-velora-gold transition">
                            @if ($concern->image)
                                <img src="{{ str_starts_with($concern->image, 'http') ? $concern->image : asset('storage/' . $concern->image) }}" alt="{{ $concern->localized_name }}" loading="lazy" class="w-12 h-12 rounded-xl object-cover border border-velora-gold/50 shrink-0" />
                            @else
                                <span class="w-12 h-12 rounded-xl bg-velora-blush border border-velora-gold/50 flex items-center justify-center text-velora-primary text-lg shrink-0">✦</span>
                            @endif
                            <span class="min-w-0">
                                <span class="block font-display text-sm font-bold text-velora-text group-hover:text-velora-primary truncate">{{ $concern->localized_name }}</span>
                                <span class="block text-[10px] text-velora-text/60 mt-0.5">{{ $concern->group }}</span>
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Desktop Brands Mega Menu -->
        <div x-show="brandsOpen" x-transition.duration.200ms x-cloak
             @mouseenter="brandsOpen = true" @mouseleave="brandsOpen = false"
             @click.outside="brandsOpen = false"
             class="hidden xl:block absolute inset-x-0 top-full bg-white border-b-2 border-velora-gold shadow-soft z-40">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                <div class="flex items-center justify-between gap-6 mb-4">
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-velora-primary">{{ __('store.our_brands') }}</p>
                    <a wire:navigate href="/brands" @click="brandsOpen = false" class="text-xs font-bold text-velora-primary hover:underline">{{ __('store.view_all') }}</a>
                </div>
                <div class="grid grid-cols-4 gap-3">
                    @foreach ($navBrands as $brand)
                        <a wire:navigate href="/brands/{{ $brand->slug }}" @click="brandsOpen = false" class="group min-h-16 flex items-center justify-center rounded-2xl border border-velora-blush bg-white px-4 py-4 text-center hover:bg-velora-blush hover:border-velora-gold transition">
                            <span class="font-display text-base font-bold text-velora-text group-hover:text-velora-primary">{{ $brand->name }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Mobile Navigation Drawer -->
        <div id="velora-mobile-nav"
             x-show="mobileOpen"
             x-transition.duration.200ms
             x-cloak
             class="xl:hidden bg-white border-t border-velora-gold/50 shadow-soft">
            <div class="max-w-7xl mx-auto px-4 py-4 flex flex-col gap-1.5 text-base font-bold text-velora-text">
                <a wire:navigate href="/" @click="mobileOpen = false" class="py-2.5 px-3 rounded-xl {{ request()->is('/') ? 'bg-velora-blush text-velora-primary' : 'hover:bg-velora-blush' }}">{{ __('store.home') }}</a>
                <a wire:navigate href="/products" @click="mobileOpen = false" class="py-2.5 px-3 rounded-xl {{ request()->is('products*') ? 'bg-velora-blush text-velora-primary' : 'hover:bg-velora-blush' }}">{{ __('store.shop') }}</a>
                <div x-data="{ mobileCategoriesOpen: {{ request()->is('categories*') ? 'true' : 'false' }} }" class="rounded-xl">
                    <button type="button"
                            @click="mobileCategoriesOpen = !mobileCategoriesOpen"
                            :aria-expanded="mobileCategoriesOpen.toString()"
                            class="w-full flex items-center justify-between py-2.5 px-3 rounded-xl {{ request()->is('categories*') ? 'bg-velora-blush text-velora-primary' : 'hover:bg-velora-blush' }}">
                        <span>{{ __('store.categories') }}</span>
                        <svg class="w-4 h-4 transition-transform duration-200" :class="mobileCategoriesOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" /></svg>
                    </button>
                    <div x-show="mobileCategoriesOpen" x-transition.duration.200ms x-cloak class="mt-1 ms-3 ps-3 border-s-2 border-velora-gold flex flex-col gap-1">
                        @foreach ($navCategories as $cat)
                            <a wire:navigate href="/products?selected_catagres[0]={{ $cat->id }}" @click="mobileOpen = false" class="flex items-center gap-3 py-2 px-3 rounded-lg text-sm font-semibold hover:bg-velora-blush transition">
                                @php
                                    $catImg = $cat->image
                                        ? (str_starts_with($cat->image, 'http') ? $cat->image : asset('storage/' . $cat->image))
                                        : ($categoryImages[$cat->slug] ?? $placeholderImg);
                                @endphp
                                <img src="{{ $catImg }}" alt="{{ $cat->name }}" onerror="this.onerror=null;this.src='{{ $placeholderImg }}';" class="w-9 h-9 rounded-lg object-cover border border-velora-gold/50" loading="lazy" />
                                <span>{{ $cat->name }}</span>
                            </a>
                        @endforeach
                        <a wire:navigate href="/categories" @click="mobileOpen = false" class="py-2 px-3 text-xs font-bold text-velora-primary">{{ __('store.view_all') }}</a>
                    </div>
                </div>
                <div x-data="{ mobileConcernsOpen: {{ request()->is('concerns*') ? 'true' : 'false' }} }" class="rounded-xl">
                    <button type="button" @click="mobileConcernsOpen = !mobileConcernsOpen" :aria-expanded="mobileConcernsOpen.toString()" class="w-full flex items-center justify-between py-2.5 px-3 rounded-xl {{ request()->is('concerns*') ? 'bg-velora-blush text-velora-primary' : 'hover:bg-velora-blush' }}">
                        <span>{{ __('store.concerns') }}</span>
                        <svg class="w-4 h-4 transition-transform duration-200" :class="mobileConcernsOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" /></svg>
                    </button>
                    <div x-show="mobileConcernsOpen" x-transition.duration.200ms x-cloak class="mt-1 ms-3 ps-3 border-s-2 border-velora-gold flex flex-col gap-1">
                        @foreach ($navConcerns as $concern)
                            <a wire:navigate href="/concerns/{{ $concern->slug }}" @click="mobileOpen = false" class="flex items-center gap-3 py-2 px-3 rounded-lg text-sm font-semibold hover:bg-velora-blush transition">
                                <span class="w-8 h-8 rounded-lg bg-velora-blush border border-velora-gold/50 flex items-center justify-center text-velora-primary">✦</span>
                                <span>{{ $concern->localized_name }}</span>
                            </a>
                        @endforeach
                        <a wire:navigate href="/concerns" @click="mobileOpen = false" class="py-2 px-3 text-xs font-bold text-velora-primary">{{ __('store.view_all') }}</a>
                    </div>
                </div>
                <div x-data="{ mobileBrandsOpen: {{ request()->is('brands*') ? 'true' : 'false' }} }" class="rounded-xl">
                    <button type="button" @click="mobileBrandsOpen = !mobileBrandsOpen" :aria-expanded="mobileBrandsOpen.toString()" class="w-full flex items-center justify-between py-2.5 px-3 rounded-xl {{ request()->is('brands*') ? 'bg-velora-blush text-velora-primary' : 'hover:bg-velora-blush' }}">
                        <span>{{ __('store.brands') }}</span>
                        <svg class="w-4 h-4 transition-transform duration-200" :class="mobileBrandsOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" /></svg>
                    </button>
                    <div x-show="mobileBrandsOpen" x-transition.duration.200ms x-cloak class="mt-1 ms-3 ps-3 border-s-2 border-velora-gold flex flex-col gap-1">
                        @foreach ($navBrands as $brand)
                            <a wire:navigate href="/brands/{{ $brand->slug }}" @click="mobileOpen = false" class="py-2 px-3 rounded-lg text-sm font-semibold hover:bg-velora-blush transition">{{ $brand->name }}</a>
                        @endforeach
                        <a wire:navigate href="/brands" @click="mobileOpen = false" class="py-2 px-3 text-xs font-bold text-velora-primary">{{ __('store.view_all') }}</a>
                    </div>
                </div>
                <a wire:navigate href="/offers" @click="mobileOpen = false" class="py-2.5 px-3 rounded-xl {{ request()->is('offers*') ? 'bg-velora-blush text-velora-primary' : 'hover:bg-velora-blush' }}">{{ __('store.offers') }}</a>
                <a wire:navigate href="/bundles" @click="mobileOpen = false" class="py-2.5 px-3 rounded-xl {{ request()->is('bundles*') ? 'bg-velora-blush text-velora-primary' : 'hover:bg-velora-blush' }}">{{ __('store.bundles') }}</a>
                <a wire:navigate href="/build-your-basket" @click="mobileOpen = false" class="py-2.5 px-3 rounded-xl {{ request()->is('build-your-basket') ? 'bg-velora-blush text-velora-primary' : 'hover:bg-velora-blush' }}">{{ __('store.build_basket') }}</a>
                <a wire:navigate href="/compare" @click="mobileOpen = false" class="py-2.5 px-3 rounded-xl hover:bg-velora-blush">{{ __('store.compare') }} ({{ $compare_count }})</a>
                <a wire:navigate href="/faq" @click="mobileOpen = false" class="py-2.5 px-3 rounded-xl hover:bg-velora-blush">{{ __('store.faq') }}</a>
                <hr class="my-1.5 border-velora-gold/40">
                @auth
                    <a wire:navigate href="/my-orders" @click="mobileOpen = false" class="py-2.5 px-3 rounded-xl hover:bg-velora-blush">{{ __('store.my_orders') }}</a>
                    <a wire:navigate href="/wishlist" @click="mobileOpen = false" class="py-2.5 px-3 rounded-xl hover:bg-velora-blush">{{ __('store.wishlist') }}</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-start py-2.5 px-3 rounded-xl text-velora-primary font-bold hover:bg-velora-blush">{{ __('store.logout') }}</button>
                    </form>
                @else
                    <a wire:navigate href="/login" @click="mobileOpen = false" class="mt-1 btn-velora w-full">{{ __('store.login') }}</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Announcement Ticker BELOW the Header (Deep Rose #B0305C, White Text, Bold Coupon Codes, Pause on Hover/Tap) -->
    <div class="bg-velora-primary text-white border-b border-velora-gold py-2 text-xs sm:text-sm font-semibold tracking-wide select-none">
        <div class="max-w-full flex items-center">
            <div class="velora-marquee flex-1 cursor-pointer"
                 :class="{ 'is-paused': tickerPaused }"
                 @click="if (!$event.target.closest('a')) tickerPaused = !tickerPaused"
                 role="region"
                 aria-label="{{ __('store.announcements_label') }}">
                <div class="velora-marquee-track items-center">
                    @foreach (range(1, 2) as $copy)
                        <div class="flex items-center shrink-0 {{ $copy === 2 ? 'velora-marquee-duplicate' : '' }}" @if ($copy === 2) aria-hidden="true" @endif>
                            @foreach (range(1, 2) as $repeat)
                                @foreach ($tickerItems as $item)
                                    <span class="inline-flex items-center gap-3 px-6 whitespace-nowrap">
                                        <span class="text-velora-blush text-xs" aria-hidden="true">✦</span>
                                        @if (!empty($item['url']))
                                            <a wire:navigate href="{{ $item['url'] }}" class="text-white hover:text-velora-blush transition underline-offset-4 hover:underline">
                                                {!! $formatTickerText($item['text']) !!}
                                            </a>
                                        @else
                                            <span>{!! $formatTickerText($item['text']) !!}</span>
                                        @endif
                                    </span>
                                @endforeach
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
            <button type="button"
                    @click="tickerPaused = !tickerPaused"
                    :aria-pressed="tickerPaused.toString()"
                    :aria-label="tickerPaused ? '{{ __('store.resume_ticker') }}' : '{{ __('store.pause_ticker') }}'"
                    class="px-3 py-0.5 text-white hover:text-velora-blush shrink-0 border-s border-white/30 transition">
                <svg x-show="!tickerPaused" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25v13.5m-7.5-13.5v13.5" />
                </svg>
                <svg x-show="tickerPaused" x-cloak class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.347a1.125 1.125 0 0 1 0 1.972l-11.54 6.347a1.125 1.125 0 0 1-1.667-.986V5.653Z" />
                </svg>
            </button>
        </div>
    </div>
</header>