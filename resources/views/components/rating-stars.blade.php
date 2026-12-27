@props(['rating' => 0, 'size' => 'w-3.5 h-3.5'])

@php
    $rounded = (int) round((float) $rating);
@endphp

<div class="inline-flex items-center gap-0.5 text-amber-400" aria-label="Rating {{ number_format((float) $rating, 1) }} out of 5">
    @for ($i = 1; $i <= 5; $i++)
        <svg class="{{ $size }} {{ $i <= $rounded ? 'fill-amber-400 text-amber-400' : 'fill-transparent text-[#E5E7EB]' }}" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z" />
        </svg>
    @endfor
</div>
