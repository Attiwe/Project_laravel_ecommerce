<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20">
    <section class="rounded-[2rem] bg-velora-primary text-white px-7 py-14 sm:px-12 lg:py-20 text-center">
        <p class="text-xs uppercase tracking-[.25em] text-velora-blush font-bold mb-4">Our story</p>
        <h1 class="font-display text-4xl sm:text-6xl font-bold mb-6">{{ app()->getLocale() === 'ar' ? 'الجمال يبدأ بالعناية بنفسك' : 'Beauty begins with caring for yourself' }}</h1>
        <p class="max-w-2xl mx-auto text-white/90 leading-8">{{ app()->getLocale() === 'ar' ? 'في فيلورا، نؤمن أن روتين العناية الجيد يبدأ باختيارات بسيطة ومنتجات تناسب احتياجاتك.' : 'At Velora, we believe a thoughtful beauty routine starts with simple choices and products that fit your needs.' }}</p>
    </section>
    <section class="grid md:grid-cols-3 gap-6 py-14">
        @foreach ([['✦', 'Thoughtful selection', 'Products chosen with care'], ['♡', 'Everyday confidence', 'Beauty that fits real life'], ['◇', 'Customer first', 'A friendly experience from browsing to delivery']] as $item)
            <article class="surface-card p-7 text-center">
                <span class="text-3xl text-velora-primary">{{ $item[0] }}</span>
                <h2 class="font-display text-xl font-bold text-velora-text mt-4">{{ $item[1] }}</h2>
                <p class="text-sm text-cocoa-muted mt-2">{{ $item[2] }}</p>
            </article>
        @endforeach
    </section>
    <div class="text-center"><a href="/products" wire:navigate class="btn-velora inline-flex">{{ __('store.shop') }}</a></div>
</div>
