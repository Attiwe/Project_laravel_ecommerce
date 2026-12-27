@props(['eyebrow' => null, 'title', 'href' => null, 'linkLabel' => null])

<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
    <div>
        @if ($eyebrow)
            <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-[#FDE7EF] text-[#E5316E] text-xs font-bold mb-2.5">
                <span class="w-1.5 h-1.5 rounded-full bg-[#E5316E]" aria-hidden="true"></span>
                <span>{{ $eyebrow }}</span>
            </span>
        @endif
        <h2 class="text-2xl sm:text-3xl font-extrabold text-[#14142B] leading-tight">
            {{ $title }}
        </h2>
    </div>
    @if ($href)
        <a wire:navigate href="{{ $href }}"
           class="group inline-flex items-center gap-1.5 text-sm font-bold text-[#E5316E] hover:text-[#C4205A] transition duration-200 self-start sm:self-auto">
            <span>{{ $linkLabel ?? __('store.view_all') }}</span>
            <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1 rtl:rotate-180 rtl:group-hover:-translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
            </svg>
        </a>
    @endif
</div>
