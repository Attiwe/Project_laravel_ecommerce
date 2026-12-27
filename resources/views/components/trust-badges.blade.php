@php
    $pillars = [
        [
            'title' => __('store.trust_curated_title'),
            'desc' => __('store.trust_curated_desc'),
            'icon' => 'leaf',
        ],
        [
            'title' => __('store.trust_authentic_title'),
            'desc' => __('store.trust_authentic_desc'),
            'icon' => 'shield',
        ],
        [
            'title' => __('store.trust_delivery_title'),
            'desc' => __('store.trust_delivery_desc'),
            'icon' => 'truck',
        ],
        [
            'title' => __('store.trust_cod_title'),
            'desc' => __('store.trust_cod_desc'),
            'icon' => 'wallet',
        ],
    ];
@endphp

<section class="bg-velora-primary text-white border-y-2 border-velora-gold" aria-label="{{ app()->getLocale() === 'ar' ? 'مميزات التسوق من فيلورا' : 'Velora Trust Pillars' }}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-10">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-5">
            @foreach ($pillars as $pillar)
                <div class="flex items-center gap-3.5 rounded-[18px] bg-velora-primary-hover border border-velora-gold px-4 py-4 shadow-card">
                    <span class="w-12 h-12 rounded-full bg-white border-2 border-velora-gold text-velora-gold flex items-center justify-center shrink-0">
                        @if ($pillar['icon'] === 'leaf')
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21c0-6.5 4.5-11.5 9-13.5-2.5 7.5-7 11-12 11.5m3 2C6.5 20.5 3 16 3 10.5 3 6.5 6 3.5 11 3c0 5-2 9.5-5 12" />
                            </svg>
                        @elseif ($pillar['icon'] === 'shield')
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                            </svg>
                        @elseif ($pillar['icon'] === 'truck')
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                            </svg>
                        @else
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z" />
                            </svg>
                        @endif
                    </span>
                    <div class="min-w-0">
                        <p class="text-base font-bold text-white leading-snug">{{ $pillar['title'] }}</p>
                        <p class="text-sm text-velora-blush leading-snug mt-0.5">{{ $pillar['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
