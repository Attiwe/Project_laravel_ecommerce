@php
    $isRtl = app()->getLocale() === 'ar';
    $placeholderImg = asset('images/velora-placeholder.svg');
    $navLinks = [
        ['label' => __('store.home'), 'href' => '/', 'active' => request()->is('/')],
        ['label' => __('store.categories'), 'href' => '/categories', 'active' => request()->is('categories*')],
        ['label' => __('store.brands'), 'href' => '/brands', 'active' => request()->is('brands*')],
        ['label' => __('store.offers'), 'href' => '/offers', 'active' => request()->is('offers*')],
        ['label' => __('store.about'), 'href' => '/about', 'active' => request()->is('about*')],
        ['label' => __('store.blog'), 'href' => '/blog', 'active' => request()->is('blog*')],
    ];
@endphp

<header class="sticky top-0 z-50 w-full bg-white/95 backdrop-blur-md border-b border-[#F3E4EA] transition-shadow duration-200"
        x-data="{
            scrolled: false,
            mobileOpen: false,
            searchFocused: false
        }"
        :class="scrolled ? 'shadow-soft' : ''"
        @scroll.window="scrolled = window.scrollY > 16"
        @keydown.escape.window="mobileOpen = false; searchFocused = false">

    <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" aria-label="Global">
        <div class="flex items-center justify-between gap-3 h-16 lg:h-20">

            <!-- Start: Mobile Toggle + Velora Logo -->
            <div class="flex items-center gap-2.5 shrink-0">
                <button type="button"
                        @click="mobileOpen = true"
                        aria-label="{{ __('store.open_menu') }}"
                        class="lg:hidden w-10 h-10 rounded-full border border-[#F3E4EA] bg-white flex items-center justify-center text-[#14142B] hover:bg-[#FDE7EF] hover:text-[#E5316E] transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" />
                    </svg>
                </button>

                <a wire:navigate href="/" class="flex items-center gap-2.5 group shrink-0">
                    <span dir="ltr"
                          class="w-10 h-10 rounded-full bg-[#FDE7EF] text-[#E5316E] flex items-center justify-center border border-[#F8C9D9] group-hover:bg-[#E5316E] group-hover:text-white transition duration-200">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 20c-3.5-2.5-6-6-6-9.5A6 6 0 0 1 12 4.5a6 6 0 0 1 6 6c0 3.5-2.5 7-6 9.5Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 10.5c.8 1.4 2.5 2 2.5 2s1.7-.6 2.5-2" />
                        </svg>
                    </span>
                    <div class="leading-none">
                        <span class="block text-xl sm:text-2xl font-extrabold tracking-tight text-[#14142B] group-hover:text-[#E5316E] transition">
                            {{ __('store.brand_name') }}
                        </span>
                        <span class="block text-[10px] font-semibold tracking-wider text-[#14142B]/60 mt-0.5">
                            {{ __('store.brand_tagline') }}
                        </span>
                    </div>
                </a>
            </div>

            <!-- Center: Primary Links with Active Underline -->
            <div class="hidden lg:flex items-center justify-center gap-6 xl:gap-7 text-sm font-bold">
                @foreach ($navLinks as $link)
                    <a wire:navigate href="{{ $link['href'] }}"
                       class="relative py-2 transition-colors duration-200 whitespace-nowrap {{ $link['active'] ? 'text-[#E5316E]' : 'text-[#14142B] hover:text-[#E5316E]' }}">
                        <span>{{ $link['label'] }}</span>
                        @if ($link['active'])
                            <span class="absolute inset-x-0 bottom-0 h-[2.5px] rounded-full bg-[#E5316E]"></span>
                        @endif
                    </a>
                @endforeach
            </div>

            <!-- End: Rounded Instant Search + Language + Account + Cart with Counter -->
            <div class="flex items-center gap-2 sm:gap-3 shrink-0">

                <!-- Desktop Rounded Instant Search -->
                <div class="relative hidden md:block w-52 xl:w-64" @click.outside="searchFocused = false">
                    <form wire:submit.prevent="submitSearch" class="relative">
                        <input type="search"
                               wire:model.live.debounce.250ms="searchQuery"
                               @focus="searchFocused = true"
                               aria-label="{{ __('store.search_short_placeholder') }}"
                               placeholder="{{ __('store.search_short_placeholder') }}"
                               class="w-full rounded-full bg-[#F9F5F7] border border-[#F3E4EA] ps-4 pe-10 py-2 text-xs sm:text-sm text-[#14142B] placeholder:text-[#14142B]/50 focus:bg-white focus:border-[#E5316E] focus:ring-2 focus:ring-[#E5316E]/15 focus:outline-none transition" />
                        <button type="submit"
                                aria-label="{{ __('store.search') }}"
                                class="absolute end-3 top-1/2 -translate-y-1/2 text-[#14142B]/60 hover:text-[#E5316E] transition">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                            </svg>
                        </button>
                    </form>

                    <!-- Instant Search Results Dropdown -->
                    @if (mb_strlen(trim($searchQuery)) >= 2)
                        <div x-show="searchFocused"
                             x-transition.duration.150ms
                             x-cloak
                             class="absolute end-0 mt-2 w-80 bg-white border border-[#F3E4EA] rounded-2xl shadow-soft overflow-hidden z-50">
                            @if ($searchResults->isNotEmpty())
                                <div class="divide-y divide-[#F9F2F5] max-h-80 overflow-y-auto">
                                    @foreach ($searchResults as $item)
                                        @php
                                            $thumb = $item->primary_image
                                                ? (str_starts_with($item->primary_image, 'http') ? $item->primary_image : asset('storage/' . $item->primary_image))
                                                : $placeholderImg;
                                        @endphp
                                        <a wire:navigate
                                           href="/products/{{ $item->slug }}"
                                           @click="searchFocused = false"
                                           wire:click="clearSearch"
                                           class="flex items-center gap-3 p-3 hover:bg-[#FDE7EF]/50 transition">
                                            <img src="{{ $thumb }}"
                                                 alt="{{ $item->name }}"
                                                 onerror="this.onerror=null;this.src='{{ $placeholderImg }}';"
                                                 class="w-11 h-11 rounded-xl object-cover bg-[#FDE7EF]/40 shrink-0 border border-[#F3E4EA]" />
                                            <div class="min-w-0 flex-1">
                                                <p class="text-xs font-bold text-[#14142B] truncate">{{ $item->name }}</p>
                                                <p class="text-[11px] text-[#14142B]/60 truncate">
                                                    {{ $item->brand?->name }} @if ($item->size) • {{ $item->size }} @endif
                                                </p>
                                            </div>
                                            <span class="text-xs font-extrabold text-[#E5316E] shrink-0 tabular-nums">
                                                {{ Number::currency($item->effective_price, 'EGP') }}
                                            </span>
                                        </a>
                                    @endforeach
                                </div>
                                <a wire:navigate
                                   href="/products?search={{ urlencode(trim($searchQuery)) }}"
                                   @click="searchFocused = false"
                                   class="block text-center py-2.5 text-xs font-bold text-[#E5316E] bg-[#FDF9FB] hover:bg-[#FDE7EF] border-t border-[#F3E4EA] transition">
                                    {{ __('store.view_all_results') }} →
                                </a>
                            @else
                                <p class="p-4 text-center text-xs font-semibold text-[#14142B]/60">
                                    {{ __('store.search_no_results') }}
                                </p>
                            @endif
                        </div>
                    @endif
                </div>

                <!-- Language Switcher -->
                <a href="{{ route('lang.switch', $isRtl ? 'en' : 'ar') }}"
                   class="inline-flex items-center justify-center px-3 py-1.5 rounded-full border border-[#F3E4EA] bg-white text-xs font-bold text-[#14142B] hover:bg-[#FDE7EF] hover:border-[#E5316E] hover:text-[#E5316E] transition">
                    {{ $isRtl ? 'EN' : 'عربي' }}
                </a>

                <!-- Account -->
                @auth
                    <div class="relative hidden sm:block" x-data="{ open: false }" @click.outside="open = false">
                        <button @click="open = !open"
                                type="button"
                                :aria-expanded="open.toString()"
                                aria-label="{{ __('store.account') }}"
                                class="w-10 h-10 rounded-full border border-[#F3E4EA] bg-white flex items-center justify-center text-[#14142B] hover:bg-[#FDE7EF] hover:text-[#E5316E] hover:border-[#E5316E]/40 transition">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                            </svg>
                        </button>
                        <div x-show="open" x-transition.duration.150ms x-cloak
                             class="absolute end-0 mt-2 w-52 bg-white border border-[#F3E4EA] rounded-2xl shadow-soft py-2 z-50">
                            <div class="px-4 py-2 border-b border-[#F3E4EA]">
                                <p class="text-xs font-bold text-[#14142B] truncate">{{ auth()->user()->name }}</p>
                            </div>
                            <a wire:navigate href="/my-orders" class="block px-4 py-2 text-sm font-semibold text-[#14142B] hover:bg-[#FDE7EF] hover:text-[#E5316E] transition">{{ __('store.my_orders') }}</a>
                            <a wire:navigate href="/wishlist" class="block px-4 py-2 text-sm font-semibold text-[#14142B] hover:bg-[#FDE7EF] hover:text-[#E5316E] transition">{{ __('store.wishlist') }}</a>
                            <a wire:navigate href="/compare" class="block px-4 py-2 text-sm font-semibold text-[#14142B] hover:bg-[#FDE7EF] hover:text-[#E5316E] transition">{{ __('store.compare') }} ({{ $compare_count }})</a>
                            @if (auth()->user()->is_admin)
                                <a href="/admin" class="block px-4 py-2 text-sm font-bold text-[#E5316E] hover:bg-[#FDE7EF] transition">{{ __('store.admin_panel') }}</a>
                            @endif
                            <hr class="my-1.5 border-[#F3E4EA]">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-start px-4 py-2 text-sm font-bold text-[#E5316E] hover:bg-[#FDE7EF] transition">{{ __('store.logout') }}</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a wire:navigate href="/login"
                       aria-label="{{ __('store.login') }}"
                       class="hidden sm:flex w-10 h-10 rounded-full border border-[#F3E4EA] bg-white items-center justify-center text-[#14142B] hover:bg-[#FDE7EF] hover:text-[#E5316E] hover:border-[#E5316E]/40 transition">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                    </a>
                @endauth

                <!-- Cart Circular Button with Counter (Opens Side Cart Drawer) -->
                <button type="button"
                        @click="$dispatch('open-cart-drawer')"
                        aria-label="{{ __('store.cart') }}"
                        class="relative w-10 h-10 rounded-full bg-[#E5316E] text-white flex items-center justify-center shadow-sm hover:bg-[#C4205A] transition active:scale-95">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z" />
                    </svg>
                    <span class="absolute -top-1 -end-1 min-w-[19px] h-[19px] px-1 rounded-full bg-[#14142B] text-white text-[10px] font-bold flex items-center justify-center border-2 border-white tabular-nums">
                        {{ $total_count }}
                    </span>
                </button>
            </div>
        </div>
    </nav>

    <!-- Mobile Slide-Over Navigation Drawer -->
    <div x-show="mobileOpen" x-cloak class="lg:hidden fixed inset-0 z-[75]">
        <div x-show="mobileOpen"
             x-transition.opacity.duration.200ms
             @click="mobileOpen = false"
             class="fixed inset-0 bg-[#14142B]/45 backdrop-blur-[2px]"></div>

        <aside x-show="mobileOpen"
               x-transition:enter="transition ease-out duration-250"
               x-transition:enter-start="-translate-x-full rtl:translate-x-full"
               x-transition:enter-end="translate-x-0"
               x-transition:leave="transition ease-in duration-200"
               x-transition:leave-start="translate-x-0"
               x-transition:leave-end="-translate-x-full rtl:translate-x-full"
               class="fixed inset-y-0 start-0 w-80 max-w-[85vw] bg-white shadow-2xl flex flex-col z-10">

            <div class="px-5 py-4 border-b border-[#F3E4EA] flex items-center justify-between">
                <span class="text-lg font-extrabold text-[#14142B]">{{ __('store.brand_name') }}</span>
                <button type="button"
                        @click="mobileOpen = false"
                        aria-label="{{ __('store.close_menu') }}"
                        class="w-9 h-9 rounded-full border border-[#F3E4EA] flex items-center justify-center text-[#14142B] hover:bg-[#FDE7EF] hover:text-[#E5316E]">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Mobile Search -->
            <div class="p-4 border-b border-[#F3E4EA]">
                <form wire:submit.prevent="submitSearch" @submit="mobileOpen = false" class="relative">
                    <input type="search"
                           wire:model="searchQuery"
                           placeholder="{{ __('store.search_short_placeholder') }}"
                           class="w-full rounded-full bg-[#F9F5F7] border border-[#F3E4EA] ps-4 pe-10 py-2.5 text-sm text-[#14142B] focus:bg-white focus:border-[#E5316E] focus:outline-none" />
                    <button type="submit" aria-label="{{ __('store.search') }}" class="absolute end-3.5 top-1/2 -translate-y-1/2 text-[#E5316E]">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                    </button>
                </form>
            </div>

            <div class="flex-1 overflow-y-auto px-4 py-4 space-y-1">
                @foreach ($navLinks as $link)
                    <a wire:navigate href="{{ $link['href'] }}" @click="mobileOpen = false"
                       class="block px-4 py-2.5 rounded-xl text-sm font-bold transition {{ $link['active'] ? 'bg-[#FDE7EF] text-[#E5316E]' : 'text-[#14142B] hover:bg-[#FDE7EF]/60 hover:text-[#E5316E]' }}">
                        {{ $link['label'] }}
                    </a>
                @endforeach
                <hr class="my-3 border-[#F3E4EA]">
                <a wire:navigate href="/products" @click="mobileOpen = false" class="block px-4 py-2.5 rounded-xl text-sm font-semibold text-[#14142B]/80 hover:bg-[#FDE7EF]/60">{{ __('store.shop') }}</a>
                <a wire:navigate href="/bundles" @click="mobileOpen = false" class="block px-4 py-2.5 rounded-xl text-sm font-semibold text-[#14142B]/80 hover:bg-[#FDE7EF]/60">{{ __('store.bundles') }}</a>
                <a wire:navigate href="/build-your-basket" @click="mobileOpen = false" class="block px-4 py-2.5 rounded-xl text-sm font-semibold text-[#14142B]/80 hover:bg-[#FDE7EF]/60">{{ __('store.build_basket') }}</a>
                <a wire:navigate href="/compare" @click="mobileOpen = false" class="block px-4 py-2.5 rounded-xl text-sm font-semibold text-[#14142B]/80 hover:bg-[#FDE7EF]/60">{{ __('store.compare') }} ({{ $compare_count }})</a>
                <a wire:navigate href="/cart" @click="mobileOpen = false" class="block px-4 py-2.5 rounded-xl text-sm font-semibold text-[#14142B]/80 hover:bg-[#FDE7EF]/60">{{ __('store.cart') }} ({{ $total_count }})</a>
            </div>

            <div class="p-4 border-t border-[#F3E4EA] space-y-2">
                @auth
                    <a wire:navigate href="/my-orders" @click="mobileOpen = false" class="block w-full text-center btn-outline !py-2.5 !text-sm">{{ __('store.my_orders') }}</a>
                    <a wire:navigate href="/wishlist" @click="mobileOpen = false" class="block w-full text-center btn-outline !py-2.5 !text-sm">{{ __('store.wishlist') }}</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full btn-velora !py-2.5 !text-sm">{{ __('store.logout') }}</button>
                    </form>
                @else
                    <a wire:navigate href="/login" @click="mobileOpen = false" class="w-full btn-velora !py-2.5 !text-sm">{{ __('store.login') }}</a>
                @endauth
            </div>
        </aside>
    </div>
</header>
