<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="application-name" content="{{ __('store.brand_name') }}">
        <meta name="theme-color" content="#B0305C">
        <meta name="description" content="{{ __('store.hero_subtitle') }}">
        <meta property="og:site_name" content="{{ __('store.brand_name') }}">
        <meta property="og:title" content="{{ $title ?? __('store.brand_name') . ' — ' . __('store.brand_tagline') }}">
        <title>{{ $title ?? __('store.brand_name') . ' — ' . __('store.brand_tagline') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,500;0,600;0,700;0,800;1,400;1,600&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="bg-velora-bg text-velora-text text-base min-h-screen flex flex-col selection:bg-velora-blush selection:text-velora-text">
        <a href="#main-content"
           class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:start-3 focus:z-[100] focus:px-4 focus:py-2 focus:rounded-full focus:bg-velora-primary focus:text-white focus:text-sm focus:font-bold focus:shadow-soft">
            {{ __('store.skip_to_content') }}
        </a>

        @livewire('partials.navbar')

        <main id="main-content" class="flex-1">
            {{ $slot }}
        </main>

        @livewire('partials.footer')

        @livewireScripts
        <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <x-livewire-alert::scripts />
    </body>
</html>