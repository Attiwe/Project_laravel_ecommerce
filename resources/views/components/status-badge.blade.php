@props(['status', 'type' => 'order'])

@php
    $map = $type === 'payment'
        ? [
            'pending' => ['label' => app()->getLocale() === 'ar' ? 'قيد الانتظار' : 'Pending', 'class' => 'bg-gold-tint text-gold-dark border border-gold/35'],
            'paid'    => ['label' => app()->getLocale() === 'ar' ? 'مدفوع' : 'Paid', 'class' => 'bg-sage-tint text-sage-dark border border-sage/40'],
            'failed'  => ['label' => app()->getLocale() === 'ar' ? 'فشل' : 'Failed', 'class' => 'bg-rosewood-tint text-rosewood-dark border border-rosewood/30'],
        ]
        : [
            'new'        => ['label' => app()->getLocale() === 'ar' ? 'جديد' : 'New', 'class' => 'bg-blush text-cocoa'],
            'processing' => ['label' => app()->getLocale() === 'ar' ? 'قيد التجهيز' : 'Processing', 'class' => 'bg-gold-tint text-gold-dark border border-gold/35'],
            'shipped'    => ['label' => app()->getLocale() === 'ar' ? 'تم الشحن' : 'Shipped', 'class' => 'bg-blush-tint text-rosewood-dark border border-rose/40'],
            'deliverd'   => ['label' => app()->getLocale() === 'ar' ? 'تم التسليم' : 'Delivered', 'class' => 'bg-sage-tint text-sage-dark border border-sage/40'],
            'canceled'   => ['label' => app()->getLocale() === 'ar' ? 'ملغي' : 'Canceled', 'class' => 'bg-ivory text-cocoa-muted border border-beige'],
        ];

    $meta = $map[$status] ?? ['label' => ucfirst((string) $status), 'class' => 'bg-ivory text-cocoa'];
@endphp

<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $meta['class'] }}">
    {{ $meta['label'] }}
</span>
