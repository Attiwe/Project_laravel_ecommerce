<article class="max-w-3xl mx-auto px-4 sm:px-6 py-14 lg:py-20">
    <a wire:navigate href="{{ route('blog.index') }}" class="text-sm font-bold text-velora-primary hover:underline">← {{ app()->getLocale() === 'ar' ? 'العودة للمقالات' : 'Back to journal' }}</a>
    <header class="mt-8 mb-10">
        <p class="text-xs font-bold tracking-[.2em] text-velora-primary">{{ $article['category'] }}</p>
        <h1 class="font-display text-4xl sm:text-5xl font-bold text-velora-text mt-4 leading-tight">{{ $article['title'] }}</h1>
        <p class="text-lg text-cocoa-muted leading-8 mt-6">{{ $article['intro'] }}</p>
    </header>
    <div class="h-56 sm:h-72 rounded-[2rem] bg-gradient-to-br from-velora-blush via-white to-[#ead6bd] flex items-center justify-center mb-10"><span class="font-display text-7xl text-velora-primary">V.</span></div>
    <div class="space-y-8">
        @foreach ($article['sections'] as $section)
            <section><h2 class="font-display text-2xl font-bold text-velora-text mb-3">{{ $section['heading'] }}</h2><p class="text-cocoa-muted leading-8">{{ $section['body'] }}</p></section>
        @endforeach
    </div>
    <div class="mt-12 p-6 rounded-2xl bg-velora-blush/60 text-sm text-cocoa-muted">{{ app()->getLocale() === 'ar' ? 'المحتوى للتثقيف العام ولا يُعد بديلاً عن استشارة طبيب الجلدية.' : 'This article is for general information and is not a substitute for professional dermatological advice.' }}</div>
</article>
