<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20">
    <div class="surface-card p-8 sm:p-12">
        <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-rosewood mb-2">{{ __('store.brand_name') }}</p>
        <h1 class="font-display text-4xl font-bold text-cocoa mb-6 pb-4 border-b border-beige">
            {{ $policy->localized_title }}
        </h1>
        <div class="prose max-w-none text-cocoa-muted leading-relaxed">
            {!! Str::markdown($policy->localized_content) !!}
        </div>
    </div>
</div>
