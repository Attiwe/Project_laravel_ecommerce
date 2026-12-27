<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20">
    <header class="max-w-3xl mx-auto text-center mb-12">
        <p class="text-xs uppercase tracking-[.22em] text-velora-primary font-bold mb-3">The Velora journal</p>
        <h1 class="font-display text-4xl sm:text-5xl font-bold text-velora-text">{{ app()->getLocale() === 'ar' ? 'مجلة فيلورا' : 'Beauty, thoughtfully' }}</h1>
        <p class="text-cocoa-muted mt-4 leading-7">{{ app()->getLocale() === 'ar' ? 'أفكار ونصائح بسيطة للعناية والجمال.' : 'Ideas, guides and little rituals for your everyday beauty routine.' }}</p>
    </header>
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($articles as $article)
            <article class="surface-card overflow-hidden flex flex-col">
                <div class="h-44 bg-gradient-to-br from-velora-blush via-white to-[#ead6bd] flex items-center justify-center"><span class="font-display text-5xl text-velora-primary">V.</span></div>
                <div class="p-6 flex-1 flex flex-col">
                    <p class="text-[11px] tracking-[.18em] font-bold text-velora-primary">{{ $article['category'] }} · {{ $article['read_time'] }}</p>
                    <h2 class="font-display text-2xl font-bold text-velora-text mt-3">{{ $article['title'] }}</h2>
                    <p class="text-sm text-cocoa-muted leading-7 mt-3 flex-1">{{ $article['excerpt'] }}</p>
                    <a wire:navigate href="{{ route('blog.show', $article['slug']) }}" class="mt-5 text-sm font-bold text-velora-primary hover:underline">{{ app()->getLocale() === 'ar' ? 'اقرأ المقال' : 'Read article' }} →</a>
                </div>
            </article>
        @endforeach
    </div>
</div>
