<?php

namespace App\Livewire\Partials;

use App\Models\NewsletterSubscriber;
use App\Models\StoreSetting;
use Livewire\Component;

class Footer extends Component
{
    public string $email = '';

    public ?string $subscribedMessage = null;

    public ?string $welcomeCode = null;

    public function subscribe(): void
    {
        $this->subscribedMessage = null;
        $this->welcomeCode = null;

        $this->validate([
            'email' => 'required|email|max:255',
        ]);

        $normalized = strtolower(trim($this->email));
        $coupon = StoreSetting::newsletterWelcomeCoupon();

        $existing = NewsletterSubscriber::where('email', $normalized)->first();
        if ($existing) {
            $this->welcomeCode = $existing->welcome_coupon_code ?: $coupon;
            $this->subscribedMessage = app()->getLocale() === 'ar'
                ? 'أنتِ مشتركة بالفعل في مجلة Velora!'
                : 'You are already subscribed to the Velora Journal!';
            $this->email = '';

            return;
        }

        NewsletterSubscriber::create([
            'email' => $normalized,
            'welcome_coupon_code' => $coupon,
            'is_active' => true,
            'subscribed_at' => now(),
        ]);

        $this->welcomeCode = $coupon;
        $this->subscribedMessage = app()->getLocale() === 'ar'
            ? 'شكراً لاشتراككِ! إليكِ كود الخصم الترحيبي الخاص بكِ:'
            : 'Welcome to Velora! Here is your exclusive welcome discount code:';
        $this->email = '';
    }

    public function render()
    {
        return view('livewire.partials.footer');
    }
}
