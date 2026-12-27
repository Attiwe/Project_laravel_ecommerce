<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20">
    <div class="grid md:grid-cols-2 rounded-3xl overflow-hidden border border-beige bg-cream-card shadow-soft">
        <div class="hidden md:block relative min-h-[540px] bg-ivory">
            <img src="https://images.unsplash.com/photo-1556228578-8c89e6adf883?auto=format&fit=crop&w=900&q=85"
                 alt="Velora beauty ritual"
                 class="w-full h-full object-cover" />
            <div class="absolute inset-0 bg-gradient-to-t from-cocoa/75 via-cocoa/15 to-transparent flex items-end p-8">
                <div class="text-cream">
                    <p class="font-display text-3xl font-bold leading-tight">Begin Your Ritual</p>
                    <p class="text-xs text-blush mt-1">Track orders, save favorites, and enjoy exclusive offers.</p>
                </div>
            </div>
        </div>

        <div class="p-8 sm:p-12 flex flex-col justify-center">
            <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-rosewood mb-2">{{ __('store.brand_name') }}</p>
            <h1 class="font-display text-3xl sm:text-4xl font-bold text-cocoa mb-2">{{ __('store.register') }}</h1>
            <p class="text-sm text-cocoa-muted mb-8">
                Already have an account?
                <a wire:navigate href="/login" class="text-rosewood font-semibold underline">{{ __('store.login') }}</a>
            </p>

            <form wire:submit.prevent="save" class="space-y-4">
                <div>
                    <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-cocoa-muted mb-1.5">Full Name</label>
                    <input wire:model="name" id="name" type="text" class="input-velora @error('name') !border-rosewood @enderror" />
                    @error('name') <p class="text-xs text-rosewood-dark mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-cocoa-muted mb-1.5">Email</label>
                    <input wire:model="email" id="email" type="email" class="input-velora @error('email') !border-rosewood @enderror" />
                    @error('email') <p class="text-xs text-rosewood-dark mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="phone" class="block text-xs font-semibold uppercase tracking-wider text-cocoa-muted mb-1.5">Phone (optional)</label>
                    <input wire:model="phone" id="phone" type="tel" placeholder="01012345678" class="input-velora" />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-cocoa-muted mb-1.5">Password</label>
                        <input wire:model="password" id="password" type="password" class="input-velora @error('password') !border-rosewood @enderror" />
                        @error('password') <p class="text-xs text-rosewood-dark mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-cocoa-muted mb-1.5">Confirm</label>
                        <input wire:model="password_confirmation" id="password_confirmation" type="password" class="input-velora" />
                    </div>
                </div>

                <button type="submit" class="btn-velora w-full !py-3.5 mt-2">
                    {{ __('store.register') }}
                </button>
            </form>
        </div>
    </div>
</div>
