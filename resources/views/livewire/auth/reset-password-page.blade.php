<div class="max-w-lg mx-auto px-4 sm:px-6 py-16 lg:py-24">
    <div class="surface-card p-8 sm:p-10 text-center">
        <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-rosewood mb-2">{{ __('store.brand_name') }}</p>
        <h1 class="font-display text-3xl font-bold text-cocoa mb-3">Reset Password</h1>
        <p class="text-sm text-cocoa-muted mb-6">Choose a new password for your account.</p>
        <form onsubmit="event.preventDefault();" class="space-y-4 text-start">
            <input type="password" placeholder="New password" class="input-velora" />
            <input type="password" placeholder="Confirm password" class="input-velora" />
            <button type="submit" class="btn-velora w-full">Update Password</button>
        </form>
    </div>
</div>
