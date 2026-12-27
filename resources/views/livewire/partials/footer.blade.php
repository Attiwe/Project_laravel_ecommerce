<footer class="bg-velora-text text-white border-t-4 border-velora-gold relative overflow-hidden">
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 pb-12 border-b border-velora-gold/50">
            <div class="lg:col-span-4">
                <a wire:navigate href="/" class="inline-flex items-center gap-3 mb-4 group">
                    <span dir="ltr" class="w-11 h-11 rounded-full bg-velora-primary border-2 border-velora-gold text-white flex items-center justify-center">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 20c-3.5-2.5-6-6-6-9.5A6 6 0 0 1 12 4.5a6 6 0 0 1 6 6c0 3.5-2.5 7-6 9.5Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 10.5c.8 1.4 2.5 2 2.5 2s1.7-.6 2.5-2" />
                        </svg>
                    </span>
                    <div>
                        <span class="block font-display text-2xl tracking-[0.14em] text-white font-bold group-hover:text-velora-blush transition">{{ __('store.brand_name') }}</span>
                        <span class="block text-xs uppercase tracking-[0.2em] text-velora-blush font-bold mt-0.5">{{ __('store.brand_tagline') }}</span>
                    </div>
                </a>
                <p class="text-base text-white leading-relaxed max-w-sm">{{ __('store.footer_about') }}</p>
                <div class="flex flex-wrap items-center gap-2 mt-6 text-xs text-white font-bold">
                    <span class="px-3 py-1 rounded-full border border-velora-gold bg-velora-primary">EGP</span>
                    <span class="px-3 py-1 rounded-full border border-velora-gold bg-velora-primary">{{ __('store.trust_cod_title') }}</span>
                </div>
            </div>

            <div class="lg:col-span-2">
                <h3 class="text-xs font-bold uppercase tracking-[0.18em] text-velora-blush mb-4 font-sans">{{ __('store.shop') }}</h3>
                <ul class="space-y-2.5 text-base text-white">
                    <li><a wire:navigate href="/products" class="hover:text-velora-blush transition">{{ __('store.shop') }}</a></li>
                    <li><a wire:navigate href="/categories" class="hover:text-velora-blush transition">{{ __('store.categories') }}</a></li>
                    <li><a wire:navigate href="/concerns" class="hover:text-velora-blush transition">{{ __('store.concerns') }}</a></li>
                    <li><a wire:navigate href="/brands" class="hover:text-velora-blush transition">{{ __('store.brands') }}</a></li>
                    <li><a wire:navigate href="/bundles" class="hover:text-velora-blush transition">{{ __('store.bundles') }}</a></li>
                    <li><a wire:navigate href="/build-your-basket" class="hover:text-velora-blush transition">{{ __('store.build_basket') }}</a></li>
                    <li><a wire:navigate href="{{ route('offers.index') }}" class="hover:text-velora-blush transition">{{ app()->getLocale() === 'ar' ? 'العروض' : 'Offers' }}</a></li>
                </ul>
            </div>

            <div class="lg:col-span-2">
                <h3 class="text-xs font-bold uppercase tracking-[0.18em] text-velora-blush mb-4 font-sans">{{ __('store.faq') }}</h3>
                <ul class="space-y-2.5 text-base text-white">
                    <li><a wire:navigate href="/faq" class="hover:text-velora-blush transition">{{ __('store.faq') }}</a></li>
                    <li><a wire:navigate href="/policies/shipping" class="hover:text-velora-blush transition">{{ __('store.shipping_policy') }}</a></li>
                    <li><a wire:navigate href="/policies/returns" class="hover:text-velora-blush transition">{{ __('store.returns_policy') }}</a></li>
                    <li><a wire:navigate href="/policies/refunds" class="hover:text-velora-blush transition">{{ __('store.refunds_policy') }}</a></li>
                    <li><a wire:navigate href="/policies/privacy" class="hover:text-velora-blush transition">{{ __('store.privacy_policy') }}</a></li>
                    <li><a wire:navigate href="{{ route('about') }}" class="hover:text-velora-blush transition">{{ app()->getLocale() === 'ar' ? 'من نحن' : 'About us' }}</a></li>
                    <li><a wire:navigate href="{{ route('blog.index') }}" class="hover:text-velora-blush transition">{{ app()->getLocale() === 'ar' ? 'المقالات' : 'Journal' }}</a></li>
                    <li><a wire:navigate href="{{ route('contact') }}" class="hover:text-velora-blush transition">{{ app()->getLocale() === 'ar' ? 'تواصل معنا' : 'Contact' }}</a></li>
                </ul>
            </div>

            <div class="lg:col-span-4">
                <div class="rounded-[20px] bg-velora-text border-2 border-velora-gold p-6 shadow-card">
                    <h3 class="font-display text-2xl font-bold text-white mb-2">{{ __('store.newsletter_title') }}</h3>
                    <p class="text-base text-velora-blush mb-4">{{ __('store.newsletter_subtitle') }}</p>
                    <form wire:submit.prevent="subscribe" class="flex flex-col sm:flex-row gap-2.5">
                        <input wire:model="email"
                               type="email"
                               aria-label="{{ __('store.email_placeholder') }}"
                               placeholder="{{ __('store.email_placeholder') }}"
                               class="flex-1 rounded-full bg-white border-2 border-velora-gold px-4 py-2.5 text-base text-velora-text placeholder:text-velora-text/75 focus:outline-none focus:border-velora-primary" />
                        <button type="submit"
                                class="px-6 py-2.5 rounded-full bg-velora-primary text-white text-sm font-bold uppercase tracking-wider hover:bg-velora-primary-hover border border-velora-gold transition shadow-sm shrink-0">
                            <span wire:loading.remove wire:target="subscribe">{{ __('store.subscribe') }}</span>
                            <span wire:loading wire:target="subscribe">...</span>
                        </button>
                    </form>
                    @error('email')
                        <p class="text-sm text-velora-blush mt-2 font-bold" role="alert">{{ $message }}</p>
                    @enderror
                    @if ($subscribedMessage)
                        <div class="mt-3 p-3 rounded-2xl bg-velora-primary border border-velora-gold text-sm text-white font-semibold">
                            <p>{{ $subscribedMessage }}</p>
                            @if ($welcomeCode)
                                <p class="font-extrabold text-white tracking-widest mt-1">{{ $welcomeCode }}</p>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-velora-blush">
            <p>© {{ date('Y') }} {{ __('store.brand_name') }} — {{ __('store.brand_tagline') }}. {{ __('store.rights') }}</p>
            <p class="text-white font-bold">Velora • Egypt</p>
        </div>
    </div>
</footer>