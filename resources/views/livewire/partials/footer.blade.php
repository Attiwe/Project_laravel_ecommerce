<footer class="bg-[#14142B] text-white relative overflow-hidden">
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 pb-12 border-b border-white/10">
            <!-- Brand & About -->
            <div class="lg:col-span-4">
                <a wire:navigate href="/" class="inline-flex items-center gap-3 mb-4 group">
                    <span dir="ltr" class="w-11 h-11 rounded-full bg-[#E5316E] text-white flex items-center justify-center shadow-sm">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 20c-3.5-2.5-6-6-6-9.5A6 6 0 0 1 12 4.5a6 6 0 0 1 6 6c0 3.5-2.5 7-6 9.5Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 10.5c.8 1.4 2.5 2 2.5 2s1.7-.6 2.5-2" />
                        </svg>
                    </span>
                    <div>
                        <span class="block text-2xl font-extrabold text-white group-hover:text-[#FDE7EF] transition">{{ __('store.brand_name') }}</span>
                        <span class="block text-xs font-semibold text-[#FDE7EF]/80">{{ __('store.brand_tagline') }}</span>
                    </div>
                </a>
                <p class="text-sm text-white/75 leading-relaxed max-w-sm">{{ __('store.footer_about') }}</p>
                <div class="flex flex-wrap items-center gap-2 mt-5 text-xs font-bold">
                    <span class="px-3 py-1 rounded-full bg-white/10 text-white">EGP</span>
                    <span class="px-3 py-1 rounded-full bg-[#E5316E]/25 text-[#FDE7EF] border border-[#E5316E]/40">{{ __('store.trust_cod_title') }}</span>
                </div>
            </div>

            <!-- Shop Links -->
            <div class="lg:col-span-2">
                <h3 class="text-xs font-bold uppercase tracking-wider text-[#FDE7EF] mb-4">{{ __('store.shop') }}</h3>
                <ul class="space-y-2.5 text-sm text-white/80">
                    <li><a wire:navigate href="/products" class="hover:text-[#E5316E] transition">{{ __('store.shop') }}</a></li>
                    <li><a wire:navigate href="/categories" class="hover:text-[#E5316E] transition">{{ __('store.categories') }}</a></li>
                    <li><a wire:navigate href="/brands" class="hover:text-[#E5316E] transition">{{ __('store.brands') }}</a></li>
                    <li><a wire:navigate href="/offers" class="hover:text-[#E5316E] transition">{{ __('store.offers') }}</a></li>
                    <li><a wire:navigate href="/bundles" class="hover:text-[#E5316E] transition">{{ __('store.bundles') }}</a></li>
                    <li><a wire:navigate href="/build-your-basket" class="hover:text-[#E5316E] transition">{{ __('store.build_basket') }}</a></li>
                </ul>
            </div>

            <!-- Info & Policies Links -->
            <div class="lg:col-span-2">
                <h3 class="text-xs font-bold uppercase tracking-wider text-[#FDE7EF] mb-4">{{ __('store.faq') }}</h3>
                <ul class="space-y-2.5 text-sm text-white/80">
                    <li><a wire:navigate href="/about" class="hover:text-[#E5316E] transition">{{ __('store.about') }}</a></li>
                    <li><a wire:navigate href="/blog" class="hover:text-[#E5316E] transition">{{ __('store.blog') }}</a></li>
                    <li><a wire:navigate href="/contact" class="hover:text-[#E5316E] transition">{{ __('store.contact') }}</a></li>
                    <li><a wire:navigate href="/faq" class="hover:text-[#E5316E] transition">{{ __('store.faq') }}</a></li>
                    <li><a wire:navigate href="/policies/shipping" class="hover:text-[#E5316E] transition">{{ __('store.shipping_policy') }}</a></li>
                    <li><a wire:navigate href="/policies/returns" class="hover:text-[#E5316E] transition">{{ __('store.returns_policy') }}</a></li>
                    <li><a wire:navigate href="/policies/privacy" class="hover:text-[#E5316E] transition">{{ __('store.privacy_policy') }}</a></li>
                </ul>
            </div>

            <!-- Newsletter -->
            <div class="lg:col-span-4">
                <div class="rounded-2xl bg-white/5 border border-white/10 p-6">
                    <h3 class="text-xl font-extrabold text-white mb-2">{{ __('store.newsletter_title') }}</h3>
                    <p class="text-sm text-white/75 mb-4">{{ __('store.newsletter_subtitle') }}</p>
                    <form wire:submit.prevent="subscribe" class="flex flex-col sm:flex-row gap-2.5">
                        <input wire:model="email"
                               type="email"
                               aria-label="{{ __('store.email_placeholder') }}"
                               placeholder="{{ __('store.email_placeholder') }}"
                               class="flex-1 rounded-full bg-white px-4 py-2.5 text-sm text-[#14142B] placeholder:text-[#14142B]/50 focus:outline-none focus:ring-2 focus:ring-[#E5316E]" />
                        <button type="submit"
                                class="px-6 py-2.5 rounded-full bg-[#E5316E] text-white text-sm font-bold hover:bg-[#C4205A] transition shadow-sm shrink-0">
                            <span wire:loading.remove wire:target="subscribe">{{ __('store.subscribe') }}</span>
                            <span wire:loading wire:target="subscribe">...</span>
                        </button>
                    </form>
                    @error('email')
                        <p class="text-xs text-[#FDE7EF] mt-2 font-bold" role="alert">{{ $message }}</p>
                    @enderror
                    @if ($subscribedMessage)
                        <div class="mt-3 p-3 rounded-xl bg-[#E5316E]/20 border border-[#E5316E]/40 text-xs text-white font-semibold">
                            <p>{{ $subscribedMessage }}</p>
                            @if ($welcomeCode)
                                <p class="font-extrabold text-[#FDE7EF] tracking-widest mt-1">{{ $welcomeCode }}</p>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs sm:text-sm text-white/65">
            <p>© {{ date('Y') }} {{ __('store.brand_name') }} — {{ __('store.brand_tagline') }}. {{ __('store.rights') }}</p>
            <p class="text-white/90 font-semibold">Velora • Egypt</p>
        </div>
    </div>
</footer>
