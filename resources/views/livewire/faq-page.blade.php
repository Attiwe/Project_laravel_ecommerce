<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20">
    <div class="text-center mb-12">
        <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-rosewood mb-2">{{ __('store.brand_name') }}</p>
        <h1 class="font-display text-4xl sm:text-5xl font-bold text-cocoa mb-6">{{ __('store.faq') }}</h1>
        <div class="inline-flex flex-wrap justify-center gap-2">
            <button wire:click="$set('category', 'all')" class="px-4 py-1.5 rounded-full text-xs font-semibold transition {{ $category === 'all' ? 'bg-cocoa text-cream' : 'bg-cream-card border border-beige-dark text-cocoa-muted hover:border-rosewood' }}">All</button>
            @foreach ($categories as $cat)
                <button wire:click="$set('category', '{{ $cat }}')" class="px-4 py-1.5 rounded-full text-xs font-semibold transition {{ $category === $cat ? 'bg-cocoa text-cream' : 'bg-cream-card border border-beige-dark text-cocoa-muted hover:border-rosewood' }}">{{ $cat }}</button>
            @endforeach
        </div>
    </div>

    <div class="surface-card divide-y divide-beige px-6 sm:px-8">
        @forelse ($faqs as $faq)
            <details class="py-5 group">
                <summary class="flex items-center justify-between gap-4 cursor-pointer text-base font-semibold text-cocoa">
                    <span>{{ $faq->localized_question }}</span>
                    <span class="text-rosewood text-xl group-open:rotate-45 transition-transform shrink-0">+</span>
                </summary>
                <p class="mt-3 text-sm text-cocoa-muted leading-relaxed">{{ $faq->localized_answer }}</p>
            </details>
        @empty
            <p class="py-12 text-center text-cocoa-muted text-sm">No FAQs published yet.</p>
        @endforelse
    </div>
</div>
