<?php

namespace App\Livewire;

use App\Helpers\CartManagement;
use App\Livewire\Partials\Navbar;
use App\Models\Address;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Checkout - إتمام الطلب')]
class CheckoutPage extends Component
{
    public $first_name = '';
    public $last_name = '';
    public $phone = '';
    public $street_address = '';
    public $state = '';
    public $zip_code = '';
    public $payment_method = 'cod';
    public $notes = '';
    public $cart_items = [];
    public $grand_total = 0;

    public function mount()
    {
        $this->refreshCartSummary();

        if (empty($this->cart_items)) {
            return $this->redirect('/cart');
        }
    }

    protected function rules(): array
    {
        return [
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'street_address' => 'required|string|max:255',
            'state' => 'required|string|max:100',
            'zip_code' => 'nullable|string|max:20',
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

    private function refreshCartSummary(): void
    {
        $this->cart_items = CartManagement::getCartItemsFromCookie();
        $this->grand_total = CartManagement::calculateGrandTotal($this->cart_items);
    }

    public function placeOrder()
    {
        $this->validate();

        if (! auth()->check()) {
            return $this->redirect('/login');
        }

        $cartItems = CartManagement::getCartItemsFromCookie();

        if ($cartItems === []) {
            return $this->redirect('/cart');
        }

        $order = DB::transaction(function () use ($cartItems) {
            $products = Product::query()
                ->whereIn('id', collect($cartItems)->pluck('product_id')->unique())
                ->where('is_active', true)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $orderLines = [];
            $grandTotal = 0;

            foreach ($cartItems as $item) {
                $productId = filter_var($item['product_id'] ?? null, FILTER_VALIDATE_INT);
                $quantity = filter_var($item['quantity'] ?? null, FILTER_VALIDATE_INT);

                if (! $productId || ! $quantity || $quantity < 1 || $quantity > 99) {
                    throw ValidationException::withMessages([
                        'cart' => 'يوجد منتج أو كمية غير صالحة في السلة. راجع سلتك وحاول مرة أخرى.',
                    ]);
                }

                $product = $products->get($productId);

                if (! $product || $product->in_stock < $quantity) {
                    throw ValidationException::withMessages([
                        'cart' => 'أحد المنتجات لم يعد متاحًا بالكمية المطلوبة. حدّث سلتك قبل إتمام الطلب.',
                    ]);
                }

                $unitAmount = (float) $product->price;
                $lineTotal = round($unitAmount * $quantity, 2);
                $grandTotal += $lineTotal;

                $orderLines[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'unit_amount' => $unitAmount,
                    'total_amount' => $lineTotal,
                ];
            }

            $order = Order::create([
                'user_id' => auth()->id(),
                'grand_total' => $grandTotal,
                'payment_method' => 'cod',
                'payment_status' => 'pending',
                'status' => 'new',
                'currency' => 'EGP',
                'shipping_amount' => 0,
                'shiping_method' => 'none',
                'notes' => $this->notes,
            ]);

            foreach ($orderLines as $line) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $line['product']->id,
                    'quantity' => $line['quantity'],
                    'unit_amount' => $line['unit_amount'],
                    'total_amount' => $line['total_amount'],
                ]);

                $line['product']->decrement('in_stock', $line['quantity']);
            }

            Address::create([
                'order_id' => $order->id,
                'first_name' => $this->first_name,
                'last_name' => $this->last_name,
                'phone' => $this->phone,
                'street_address' => $this->street_address,
                'state' => $this->state,
                'Zip_code' => $this->zip_code,
            ]);

            return $order;
        });

        CartManagement::clearCartItems();
        $this->dispatch('update-cart-count', total_count: 0)->to(Navbar::class);

        session()->put('order_success', [
            'order_id' => $order->id,
            'phone' => $this->phone,
        ]);

        return redirect('/my-orders');
    }

    public function render()
    {
        return view('livewire.checkout-page');
    }
}
