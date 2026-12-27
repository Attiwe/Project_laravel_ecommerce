@props(['align' => 'center'])

<div {{ $attributes->merge(['class' => 'flex items-center gap-3 ' . ($align === 'center' ? 'justify-center' : 'justify-start')]) }} aria-hidden="true">
    @if ($align === 'center')
        <span class="h-[2px] w-14 sm:w-24 bg-velora-gold"></span>
    @endif
    <svg class="w-10 h-5 text-velora-gold shrink-0" viewBox="0 0 64 28" fill="none" stroke="currentColor" stroke-width="1.5">
        <path stroke-linecap="round" stroke-linejoin="round" d="M32 14c-4.5-6-11.5-8.5-18-5 4 5.5 11.5 7 18 5Z" />
        <path stroke-linecap="round" stroke-linejoin="round" d="M32 14c4.5-6 11.5-8.5 18-5-4 5.5-11.5 7-18 5Z" />
        <path stroke-linecap="round" stroke-linejoin="round" d="M32 14c-3 4.5-9 7.5-15 6.5M32 14c3 4.5 9 7.5 15 6.5" />
        <circle cx="32" cy="14" r="2.4" class="fill-velora-primary" stroke="currentColor" stroke-width="1.2" />
    </svg>
    <span class="h-[2px] w-14 sm:w-24 bg-velora-gold"></span>
</div>
