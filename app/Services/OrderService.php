<?php

namespace App\Services;

use App\Models\Address;
use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ShippingZone;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class OrderService
{
    public function __construct(
        protected InventoryService $inventoryService,
        protected PaymentService $paymentService
    ) {}

    /**
     * Place an order atomically using authoritative DB prices, stock locking,
     * optional coupon validation, and Egyptian shipping zone fees.
     *
     * @param  array<int, array{product_id: int, quantity: int}>  $cartItems
     * @param  array{first_name: string, last_name: string, phone: string, street_address: string, city?: ?string, state: string, zip_code?: ?string}  $addressData
     */
    public function placeOrder(
        User $user,
        array $cartItems,
        array $addressData,
        string $paymentMethod = 'cod',
        ?int $shippingZoneId = null,
        ?string $couponCode = null,
        ?string $notes = null
    ): Order {
        if (empty($cartItems)) {
            throw new RuntimeException('Cannot place an order with an empty cart.');
        }

        if (! $this->paymentService->isMethodEnabled($paymentMethod)) {
            throw new RuntimeException("Payment method '{$paymentMethod}' is not enabled.");
        }

        return DB::transaction(function () use (
            $user,
            $cartItems,
            $addressData,
            $paymentMethod,
            $shippingZoneId,
            $couponCode,
            $notes
        ) {
            $subtotal = 0.0;
            $preparedItems = [];

            // 1. Re-fetch authoritative product data and lock rows
            foreach ($cartItems as $item) {
                $productId = (int) ($item['product_id'] ?? 0);
                $quantity = (int) ($item['quantity'] ?? 0);

                if ($productId <= 0 || $quantity <= 0) {
                    throw new RuntimeException('Invalid cart item.');
                }

                $product = Product::whereKey($productId)->lockForUpdate()->first();

                if (! $product || ! $product->is_active) {
                    throw new RuntimeException('One of the products in your cart is no longer available.');
                }

                if ($product->in_stock < $quantity) {
                    throw new RuntimeException("Insufficient stock for {$product->name}. Available: {$product->in_stock}.");
                }

                $unitAmount = $product->effective_price;
                $totalAmount = round($unitAmount * $quantity, 2);
                $subtotal += $totalAmount;

                $preparedItems[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'unit_amount' => $unitAmount,
                    'total_amount' => $totalAmount,
                ];
            }

            $subtotal = round($subtotal, 2);

            // 2. Validate and lock coupon if provided
            $coupon = null;
            $discountAmount = 0.0;
            if ($couponCode !== null && trim($couponCode) !== '') {
                $normalizedCode = strtoupper(trim($couponCode));
                $coupon = Coupon::where('code', $normalizedCode)->lockForUpdate()->first();

                if (! $coupon) {
                    throw new RuntimeException('Invalid coupon code.');
                }

                $error = $coupon->validationErrorFor($subtotal, $user);
                if ($error !== null) {
                    throw new RuntimeException($error);
                }

                $discountAmount = $coupon->calculateDiscount($subtotal);
            }

            $afterDiscount = max(0.0, round($subtotal - $discountAmount, 2));

            // 3. Calculate Egyptian shipping fee
            $shippingZone = null;
            $shippingAmount = 0.0;
            $shippingMethodName = 'standard';

            if ($shippingZoneId) {
                $shippingZone = ShippingZone::whereKey($shippingZoneId)
                    ->where('is_active', true)
                    ->first();

                if ($shippingZone) {
                    $shippingAmount = $shippingZone->calculateShippingFee($afterDiscount);
                    $shippingMethodName = $shippingZone->governorate;
                }
            }

            // Add optional COD fee if configured
            $codFee = $paymentMethod === 'cod'
                ? (float) config('payment.methods.cod.fee', 0)
                : 0.0;

            $grandTotal = round($afterDiscount + $shippingAmount + $codFee, 2);

            // 4. Create order
            $order = Order::create([
                'user_id' => $user->id,
                'subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'coupon_id' => $coupon?->id,
                'coupon_code' => $coupon?->code,
                'grand_total' => $grandTotal,
                'payment_method' => $paymentMethod,
                'payment_status' => 'pending',
                'status' => Order::STATUS_NEW,
                'currency' => config('payment.currency', 'EGP'),
                'shipping_amount' => $shippingAmount,
                'shipping_zone_id' => $shippingZone?->id,
                'shiping_method' => $shippingMethodName,
                'notes' => $notes,
            ]);

            // 5. Initiate payment record metadata
            $paymentResult = $this->paymentService->initiatePayment($order, $paymentMethod);
            $order->update([
                'payment_status' => $paymentResult['payment_status'],
                'payment_reference' => $paymentResult['payment_reference'],
                'payment_payload' => $paymentResult['payload'],
            ]);

            // 6. Create order items and decrement stock
            foreach ($preparedItems as $prepared) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $prepared['product']->id,
                    'quantity' => $prepared['quantity'],
                    'unit_amount' => $prepared['unit_amount'],
                    'total_amount' => $prepared['total_amount'],
                ]);

                $this->inventoryService->decrementForOrder(
                    $prepared['product'],
                    $prepared['quantity'],
                    $order,
                    $user
                );
            }

            // 7. Create shipping address
            Address::create([
                'order_id' => $order->id,
                'first_name' => $addressData['first_name'],
                'last_name' => $addressData['last_name'],
                'phone' => $addressData['phone'],
                'street_address' => $addressData['street_address'],
                'city' => $addressData['city'] ?? $addressData['state'],
                'state' => $addressData['state'],
                'Zip_code' => $addressData['zip_code'] ?? null,
            ]);

            // 8. Record coupon usage
            if ($coupon) {
                $coupon->increment('used_count');
                CouponUsage::create([
                    'coupon_id' => $coupon->id,
                    'user_id' => $user->id,
                    'order_id' => $order->id,
                    'discount_amount' => $discountAmount,
                ]);
            }

            return $order->load(['items.product', 'address', 'coupon', 'shippingZone']);
        });
    }
}
