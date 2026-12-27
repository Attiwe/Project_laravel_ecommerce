<div class="flex items-center me-2">
    <a href="{{ route('lang.switch', app()->getLocale() === 'ar' ? 'en' : 'ar') }}"
       title="{{ app()->getLocale() === 'ar' ? 'Switch to English' : 'التبديل إلى العربية' }}"
       class="inline-flex items-center gap-1.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-1.5 text-xs font-semibold text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
        <span>{{ app()->getLocale() === 'ar' ? 'EN' : 'AR' }}</span>
        <span class="text-gray-400">|</span>
        <span>{{ app()->getLocale() === 'ar' ? 'English' : 'العربية' }}</span>
    </a>
</div>
