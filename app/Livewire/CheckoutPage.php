<?php

namespace App\Livewire;

use App\Helpers\CartManagement;
use App\Livewire\Partials\Navbar;
use App\Models\Coupon;
use App\Models\ShippingZone;
use App\Services\OrderService;
use App\Services\PaymentService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;
use RuntimeException;

#[Title('Checkout — Velora')]
class CheckoutPage extends Component
{
    // ─── Address fields ───────────────────────────────────────────
    public string $first_name = '';

    public string $last_name = '';

    public string $phone = '';

    public string $street_address = '';

    public string $city = '';

    public string $state = '';

    public string $zip_code = '';

    // ─── Shipping & Coupon ────────────────────────────────────────
    public ?int $shipping_zone_id = null;

    public float $shipping_amount = 0.0;

    public string $coupon_code = '';

    public ?string $applied_coupon_code = null;

    public float $discount_amount = 0.0;

    public ?string $coupon_error = null;

    public ?string $coupon_success = null;

    // ─── Order fields ─────────────────────────────────────────────
    public string $payment_method = 'cod';

    public string $notes = '';

    // ─── Cart data ────────────────────────────────────────────────
    public array $cart_items = [];

    public float $subtotal = 0.0;

    public float $grand_total = 0.0;

    public function mount(PaymentService $paymentService): void
    {
        $this->cart_items = CartManagement::getCartItemsFromCookie();
        if (empty($this->cart_items)) {
            $this->redirect('/cart');

            return;
        }

        $this->payment_method = $paymentService->getDefaultMethod();

        if (Auth::check() && Auth::user()->phone) {
            $this->phone = (string) Auth::user()->phone;
        }

        $firstZone = ShippingZone::where('is_active', true)->orderBy('governorate')->first();
        if ($firstZone) {
            $this->shipping_zone_id = $firstZone->id;
            $this->state = $firstZone->governorate;
        }

        $this->recalculateTotals();
    }

    public function updatedShippingZoneId($value): void
    {
        if ($value) {
            $zone = ShippingZone::whereKey($value)->where('is_active', true)->first();
            if ($zone) {
                $this->state = $zone->governorate;
            }
        }

        $this->recalculateTotals();
    }

    public function applyCoupon(): void
    {
        $this->coupon_error = null;
        $this->coupon_success = null;

        $code = strtoupper(trim($this->coupon_code));
        if ($code === '') {
            $this->coupon_error = 'Please enter a coupon code.';

            return;
        }

        $coupon = Coupon::where('code', $code)->first();
        if (! $coupon) {
            $this->coupon_error = 'Invalid coupon code.';
            $this->applied_coupon_code = null;
            $this->discount_amount = 0.0;
            $this->recalculateTotals();

            return;
        }

        $error = $coupon->validationErrorFor($this->subtotal, Auth::user());
        if ($error !== null) {
            $this->coupon_error = $error;
            $this->applied_coupon_code = null;
            $this->discount_amount = 0.0;
            $this->recalculateTotals();

            return;
        }

        $this->applied_coupon_code = $coupon->code;
        $this->discount_amount = $coupon->calculateDiscount($this->subtotal);
        $this->coupon_success = "Coupon {$coupon->code} applied (-".number_format($this->discount_amount, 2).' EGP).';
        $this->recalculateTotals();
    }

    public function removeCoupon(): void
    {
        $this->coupon_code = '';
        $this->applied_coupon_code = null;
        $this->discount_amount = 0.0;
        $this->coupon_error = null;
        $this->coupon_success = null;
        $this->recalculateTotals();
    }

    protected function recalculateTotals(): void
    {
        $this->subtotal = CartManagement::calculateGrandTotal($this->cart_items);

        $discount = 0.0;
        if ($this->applied_coupon_code) {
            $coupon = Coupon::where('code', $this->applied_coupon_code)->first();
            if ($coupon && $coupon->isValidFor($this->subtotal, Auth::user())) {
                $discount = $coupon->calculateDiscount($this->subtotal);
            } else {
                $this->applied_coupon_code = null;
            }
        }
        $this->discount_amount = $discount;

        $afterDiscount = max(0.0, $this->subtotal - $this->discount_amount);

        $this->shipping_amount = 0.0;
        if ($this->shipping_zone_id) {
            $zone = ShippingZone::whereKey($this->shipping_zone_id)->where('is_active', true)->first();
            if ($zone) {
                $this->shipping_amount = $zone->calculateShippingFee($afterDiscount);
            }
        }

        $codFee = $this->payment_method === 'cod'
            ? (float) config('payment.methods.cod.fee', 0)
            : 0.0;

        $this->grand_total = round($afterDiscount + $this->shipping_amount + $codFee, 2);
    }

    protected function rules(): array
    {
        return [
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'street_address' => 'required|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'required|string|max:100',
            'zip_code' => 'nullable|string|max:20',
            'payment_method' => 'required|string',
            'notes' => 'nullable|string|max:500',
        ];
    }

    protected function messages(): array
    {
        return [
            'first_name.required' => 'الاسم الأول مطلوب.',
            'last_name.required' => 'الاسم الأخير مطلوب.',
            'phone.required' => 'رقم الهاتف مطلوب.',
            'street_address.required' => 'العنوان مطلوب.',
            'state.required' => 'المحافظة / المنطقة مطلوبة.',
        ];
    }

    public function placeOrder(OrderService $orderService)
    {
        if (! Auth::check()) {
            return $this->redirect('/login');
        }

        $this->validate();

        $cart_items = CartManagement::getCartItemsFromCookie();
        if (empty($cart_items)) {
            return $this->redirect('/cart');
        }

        try {
            $order = $orderService->placeOrder(
                Auth::user(),
                $cart_items,
                [
                    'first_name' => $this->first_name,
                    'last_name' => $this->last_name,
                    'phone' => $this->phone,
                    'street_address' => $this->street_address,
                    'city' => $this->city ?: $this->state,
                    'state' => $this->state,
                    'zip_code' => $this->zip_code,
                ],
                $this->payment_method,
                $this->shipping_zone_id,
                $this->applied_coupon_code,
                $this->notes
            );
        } catch (RuntimeException $e) {
            $this->addError('order', $e->getMessage());

            return null;
        }

        CartManagement::clearCartItems();
        $this->dispatch('update-cart-count', total_count: 0)->to(Navbar::class);

        session()->put('order_success', [
            'order_id' => $order->id,
            'phone' => $this->phone,
        ]);

        return redirect('/my-orders');
    }

    public function render(PaymentService $paymentService)
    {
        return view('livewire.checkout-page', [
            'shippingZones' => ShippingZone::where('is_active', true)->orderBy('governorate')->get(),
            'paymentMethods' => $paymentService->getEnabledMethods(),
        ]);
    }
}
