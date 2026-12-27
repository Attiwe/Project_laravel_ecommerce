<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20">
    <header class="rounded-[2rem] bg-velora-primary text-white px-7 py-12 sm:px-12 text-center mb-12">
        <p class="text-xs uppercase tracking-[.22em] text-velora-blush font-bold">Velora special offers</p>
        <h1 class="font-display text-4xl sm:text-5xl font-bold mt-3">{{ app()->getLocale() === 'ar' ? 'عروض مميزة' : 'A little something special' }}</h1>
        <p class="text-white/85 mt-4">{{ app()->getLocale() === 'ar' ? 'اكتشفي المنتجات المتاحة بأسعار مخفضة.' : 'Explore currently available products at special prices.' }}</p>
    </header>
    @if ($products->isNotEmpty())
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach ($products as $product)
                <article wire:key="offer-{{ $product->id }}" class="surface-card overflow-hidden">
                    <a wire:navigate href="{{ route('products.show', $product->slug) }}" class="block">
                        @if ($product->primary_image)
                            <img src="{{ str_starts_with($product->primary_image, 'http') ? $product->primary_image : asset('storage/'.$product->primary_image) }}" alt="{{ $product->name }}" loading="lazy" class="w-full aspect-square object-cover">
                        @else
                            <div class="aspect-square bg-velora-blush flex items-center justify-center font-display text-4xl text-velora-primary">V.</div>
                        @endif
                        <div class="p-4">
                            <p class="text-xs text-cocoa-muted">{{ $product->brand?->name }}</p>
                            <h2 class="font-semibold text-velora-text mt-1">{{ $product->name }}</h2>
                            <div class="flex flex-wrap gap-2 items-center mt-3"><strong class="text-velora-primary">{{ number_format($product->effective_price, 2) }} EGP</strong>@if($product->original_price > $product->effective_price)<del class="text-xs text-cocoa-muted">{{ number_format($product->original_price, 2) }} EGP</del>@endif</div>
                        </div>
                    </a>
                </article>
            @endforeach
        </div>
        <div class="mt-8">{{ $products->links() }}</div>
    @else
        <div class="surface-card text-center py-16 px-6"><h2 class="font-display text-2xl font-bold text-velora-text">{{ app()->getLocale() === 'ar' ? 'لا توجد عروض متاحة حاليًا' : 'No offers available right now' }}</h2><p class="text-cocoa-muted mt-3">{{ app()->getLocale() === 'ar' ? 'تابعي المنتجات الجديدة والعروض القادمة.' : 'Check back soon for new offers.' }}</p><a wire:navigate href="/products" class="btn-velora inline-flex mt-6">{{ __('store.shop') }}</a></div>
    @endif
</div>
