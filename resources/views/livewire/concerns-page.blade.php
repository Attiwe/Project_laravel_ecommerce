<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20">
    <div class="text-center max-w-2xl mx-auto mb-12">
        <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-rosewood mb-2">{{ __('store.concern_eyebrow') }}</p>
        <h1 class="font-display text-4xl sm:text-5xl font-bold text-cocoa mb-4">{{ __('store.shop_by_concern') }}</h1>
        <div class="inline-flex flex-wrap justify-center gap-2 mt-4">
            @foreach (['all' => 'All', 'skin' => 'Skin', 'hair' => 'Hair', 'body' => 'Body'] as $key => $label)
                <button wire:click="$set('group', '{{ $key }}')" type="button"
                        class="px-5 py-2 rounded-full text-xs font-semibold uppercase tracking-wider transition {{ $group === $key ? 'bg-cocoa text-cream' : 'bg-cream-card border border-beige-dark text-cocoa-muted hover:border-rosewood' }}">
                    {{ $label }}
                </button>
            @endforeach
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @foreach ($concerns as $concern)
            <a wire:navigate href="/concerns/{{ $concern->slug }}"
               class="group surface-card p-6 hover:border-rosewood hover:shadow-hover transition-all duration-300 flex flex-col justify-between">
                <div>
                    <span class="inline-block px-2.5 py-0.5 rounded-full bg-sage-tint text-sage-dark text-[10px] font-bold uppercase tracking-widest mb-4">
                        {{ $concern->group }}
                    </span>
                    <h2 class="font-display text-xl font-bold text-cocoa group-hover:text-rosewood transition mb-2">
                        {{ $concern->localized_name }}
                    </h2>
                    @if ($concern->description)
                        <p class="text-xs text-cocoa-muted leading-relaxed line-clamp-2">{{ $concern->description }}</p>
                    @endif
                </div>
                <p class="mt-5 pt-3 border-t border-beige text-xs font-semibold text-gold-dark flex items-center justify-between">
                    <span>{{ $concern->products_count }} products</span>
                    <span class="group-hover:translate-x-1 rtl:group-hover:-translate-x-1 transition-transform">→</span>
                </p>
            </a>
        @endforeach
    </div>
</div>
