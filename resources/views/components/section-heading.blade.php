@props(['eyebrow' => null, 'title', 'href' => null, 'linkLabel' => null])

<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
    <div>
        @if ($eyebrow)
            <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white border border-velora-gold mb-3 shadow-sm">
                <span class="w-2 h-2 rounded-full bg-velora-primary" aria-hidden="true"></span>
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-velora-primary">
                    {{ $eyebrow }}
                </p>
            </div>
        @endif
        <h2 class="font-display text-3xl sm:text-4xl font-bold text-velora-text leading-tight">
            {{ $title }}
        </h2>
    </div>
    @if ($href)
        <a wire:navigate href="{{ $href }}"
           class="group inline-flex items-center gap-2 text-sm font-bold uppercase tracking-[0.14em] text-velora-text border-b-2 border-velora-gold pb-1 hover:text-velora-primary hover:border-velora-primary transition duration-200 self-start sm:self-auto">
            <span>{{ $linkLabel ?? __('store.view_all') }}</span>
            <svg class="w-4 h-4 text-velora-primary transition-transform duration-200 group-hover:translate-x-1 rtl:rotate-180 rtl:group-hover:-translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
            </svg>
        </a>
    @endif
</div>