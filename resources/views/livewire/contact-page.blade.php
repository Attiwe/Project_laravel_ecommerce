<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20">
    <header class="text-center max-w-2xl mx-auto mb-10">
        <p class="text-xs uppercase tracking-[.22em] text-velora-primary font-bold">We are here to help</p>
        <h1 class="font-display text-4xl sm:text-5xl font-bold text-velora-text mt-3">{{ app()->getLocale() === 'ar' ? 'تواصلي معنا' : 'Let’s talk' }}</h1>
        <p class="text-cocoa-muted mt-4 leading-7">{{ app()->getLocale() === 'ar' ? 'ابعتي لنا رسالتك وسنراجعها في أقرب وقت.' : 'Send us a message and our team will get back to you as soon as possible.' }}</p>
    </header>
    <div class="max-w-2xl mx-auto surface-card p-6 sm:p-9">
        @if ($sent)
            <div role="status" class="rounded-xl bg-green-50 border border-green-200 text-green-800 p-4 mb-6">{{ app()->getLocale() === 'ar' ? 'تم استلام رسالتك بنجاح. شكرًا لتواصلك معنا.' : 'Your message has been received. Thank you for contacting us.' }}</div>
        @endif
        <form wire:submit="submit" class="space-y-5">
            <div class="grid sm:grid-cols-2 gap-5">
                <label class="block text-sm font-semibold text-velora-text">{{ app()->getLocale() === 'ar' ? 'الاسم' : 'Name' }}<input wire:model="name" type="text" class="input-velora mt-2" autocomplete="name">@error('name')<span class="text-red-600 text-xs">{{ $message }}</span>@enderror</label>
                <label class="block text-sm font-semibold text-velora-text">{{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني' : 'Email' }}<input wire:model="email" type="email" class="input-velora mt-2" autocomplete="email">@error('email')<span class="text-red-600 text-xs">{{ $message }}</span>@enderror</label>
            </div>
            <div class="grid sm:grid-cols-2 gap-5">
                <label class="block text-sm font-semibold text-velora-text">{{ app()->getLocale() === 'ar' ? 'رقم الهاتف (اختياري)' : 'Phone (optional)' }}<input wire:model="phone" type="tel" class="input-velora mt-2" autocomplete="tel">@error('phone')<span class="text-red-600 text-xs">{{ $message }}</span>@enderror</label>
                <label class="block text-sm font-semibold text-velora-text">{{ app()->getLocale() === 'ar' ? 'الموضوع' : 'Subject' }}<input wire:model="subject" type="text" class="input-velora mt-2">@error('subject')<span class="text-red-600 text-xs">{{ $message }}</span>@enderror</label>
            </div>
            <label class="block text-sm font-semibold text-velora-text">{{ app()->getLocale() === 'ar' ? 'الرسالة' : 'Message' }}<textarea wire:model="message" rows="6" class="input-velora mt-2 resize-y"></textarea>@error('message')<span class="text-red-600 text-xs">{{ $message }}</span>@enderror</label>
            <button type="submit" wire:loading.attr="disabled" wire:target="submit" class="btn-velora w-full sm:w-auto"><span wire:loading.remove wire:target="submit">{{ app()->getLocale() === 'ar' ? 'إرسال الرسالة' : 'Send message' }}</span><span wire:loading wire:target="submit">...</span></button>
        </form>
    </div>
</div>
