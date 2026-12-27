<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20">
    <div class="grid md:grid-cols-2 rounded-3xl overflow-hidden border border-beige bg-cream-card shadow-soft">
        <div class="hidden md:block relative min-h-[500px] bg-ivory">
            <img src="https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=900&q=85"
                 alt="Velora skincare"
                 class="w-full h-full object-cover" />
            <div class="absolute inset-0 bg-gradient-to-t from-cocoa/75 via-cocoa/15 to-transparent flex items-end p-8">
                <div class="text-cream">
                    <p class="font-display text-3xl font-bold leading-tight">{{ __('store.brand_name') }}</p>
                    <p class="text-xs uppercase tracking-[0.2em] text-gold-light mt-1">{{ __('store.brand_tagline') }}</p>
                </div>
            </div>
        </div>

        <div class="p-8 sm:p-12 flex flex-col justify-center">
            <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-rosewood mb-2">{{ __('store.brand_name') }}</p>
            <h1 class="font-display text-3xl sm:text-4xl font-bold text-cocoa mb-2">{{ __('store.login') }}</h1>
            <p class="text-sm text-cocoa-muted mb-8">
                New here?
                <a wire:navigate href="/register" class="text-rosewood font-semibold underline">{{ __('store.register') }}</a>
            </p>

            <form wire:submit.prevent="save" class="space-y-4">
                <div>
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-cocoa-muted mb-1.5">Email</label>
                    <input wire:model="email" id="email" type="email" autocomplete="email" class="input-velora @error('email') !border-rosewood @enderror" />
                    @error('email') <p class="text-xs text-rosewood-dark mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-cocoa-muted">Password</label>
                        <a wire:navigate href="/forgot" class="text-xs text-rosewood hover:underline">Forgot?</a>
                    </div>
                    <input wire:model="password" id="password" type="password" autocomplete="current-password" class="input-velora @error('password') !border-rosewood @enderror" />
                    @error('password') <p class="text-xs text-rosewood-dark mt-1">{{ $message }}</p> @enderror
                </div>

                <label class="inline-flex items-center gap-2 text-xs text-cocoa-muted cursor-pointer">
                    <input wire:model="remember" type="checkbox" class="rounded border-beige-dark text-rosewood focus:ring-rosewood/30" />
                    <span>Keep me signed in</span>
                </label>

                <button type="submit" class="btn-velora w-full !py-3.5 mt-2">
                    {{ __('store.login') }}
                </button>
            </form>
        </div>
    </div>
</div>
