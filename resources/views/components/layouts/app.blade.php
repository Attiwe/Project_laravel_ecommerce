<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="application-name" content="{{ __('store.brand_name') }}">
        <meta name="theme-color" content="#E5316E">
        <meta name="description" content="{{ __('store.hero_subtitle') }}">
        <meta property="og:site_name" content="{{ __('store.brand_name') }}">
        <meta property="og:title" content="{{ $title ?? __('store.brand_name') . ' — ' . __('store.brand_tagline') }}">
        <title>{{ $title ?? __('store.brand_name') . ' — ' . __('store.brand_tagline') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="bg-white text-[#14142B] text-base min-h-screen flex flex-col selection:bg-[#FDE7EF] selection:text-[#14142B]">
        <a href="#main-content"
           class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:start-3 focus:z-[100] focus:px-4 focus:py-2 focus:rounded-full focus:bg-[#E5316E] focus:text-white focus:text-sm focus:font-bold focus:shadow-soft">
            {{ __('store.skip_to_content') }}
        </a>

        @livewire('partials.navbar')

        <main id="main-content" class="flex-1">
            {{ $slot }}
        </main>

        @livewire('partials.footer')

        @livewire('partials.cart-drawer')
        @livewire('partials.quick-view-modal')

        @livewireScripts
        <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <x-livewire-alert::scripts />
    </body>
</html>
