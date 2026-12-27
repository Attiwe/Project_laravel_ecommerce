<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\InventoryLog;
use App\Models\Product;
use App\Models\ShippingZone;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class CheckoutAndOrderServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_service_recomputes_prices_applies_coupon_shipping_and_decrements_stock(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Skincare', 'slug' => 'skincare', 'is_active' => true]);
        $brand = Brand::create(['name' => 'CeraVe', 'slug' => 'cerave', 'is_active' => true]);

        $product = Product::create([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Moisturizing Cream',
            'slug' => 'moisturizing-cream',
            'original_price' => 600,
            'selling_price' => 500,
            'price' => 500,
            'in_stock' => 10,
            'low_stock_threshold' => 5,
            'is_active' => true,
        ]);

        $zone = ShippingZone::create([
            'governorate' => 'Cairo',
            'governorate_ar' => 'القاهرة',
            'shipping_fee' => 50,
            'free_shipping_threshold' => 1500,
            'is_active' => true,
        ]);

        $coupon = Coupon::create([
            'code' => 'SAVE10',
            'type' => 'percentage',
            'value' => 10,
            'min_order_amount' => 300,
            'is_active' => true,
        ]);

        $orderService = app(OrderService::class);

        // Intentionally tamper unit_amount / total_amount to verify server ignores them
        $order = $orderService->placeOrder(
            $user,
            [['product_id' => $product->id, 'quantity' => 2, 'unit_amount' => 1, 'total_amount' => 2]],
            [
                'first_name' => 'Mona',
                'last_name' => 'Ali',
                'phone' => '01012345678',
                'street_address' => '15 Tahrir St',
                'city' => 'Downtown',
                'state' => 'Cairo',
                'zip_code' => '11511',
            ],
            'cod',
            $zone->id,
            'save10',
            'Call before delivery'
        );

        // 2 * 500 = 1000 subtotal, -10% = 900, +50 Cairo shipping = 950 EGP
        $this->assertEquals(1000.00, (float) $order->subtotal);
        $this->assertEquals(100.00, (float) $order->discount_amount);
        $this->assertEquals(50.00, (float) $order->shipping_amount);
        $this->assertEquals(950.00, (float) $order->grand_total);
        $this->assertEquals('EGP', $order->currency);
        $this->assertEquals('cod', $order->payment_method);
        $this->assertEquals('pending', $order->payment_status);

        $product->refresh();
        $this->assertEquals(8, $product->in_stock);

        $coupon->refresh();
        $this->assertEquals(1, $coupon->used_count);

        $this->assertEquals(1, InventoryLog::where('product_id', $product->id)->where('type', 'sale')->count());
        $this->assertDatabaseHas('addresses', ['order_id' => $order->id, 'city' => 'Downtown', 'state' => 'Cairo']);
    }

    public function test_order_service_rejects_insufficient_stock_and_rolls_back(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Haircare', 'slug' => 'haircare', 'is_active' => true]);
        $brand = Brand::create(['name' => 'Garnier', 'slug' => 'garnier', 'is_active' => true]);

        $product = Product::create([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Argan Oil Mask',
            'slug' => 'argan-oil-mask',
            'price' => 300,
            'original_price' => 300,
            'selling_price' => 300,
            'in_stock' => 2,
            'is_active' => true,
        ]);

        $this->expectException(RuntimeException::class);

        app(OrderService::class)->placeOrder(
            $user,
            [['product_id' => $product->id, 'quantity' => 5]],
            [
                'first_name' => 'Sara',
                'last_name' => 'Hassan',
                'phone' => '01112345678',
                'street_address' => 'Alex Road',
                'state' => 'Alexandria',
            ]
        );
    }

    public function test_product_auto_calculates_discount_percentage_and_low_stock(): void
    {
        $category = Category::create(['name' => 'Body Care', 'slug' => 'body-care', 'is_active' => true]);
        $brand = Brand::create(['name' => 'Nivea', 'slug' => 'nivea', 'is_active' => true]);

        $product = Product::create([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Body Lotion',
            'slug' => 'body-lotion',
            'price' => 200,
            'original_price' => 200,
            'selling_price' => 150,
            'in_stock' => 3,
            'low_stock_threshold' => 5,
            'is_active' => true,
        ]);

        $this->assertEquals(25.00, (float) $product->discount_percentage);
        $this->assertTrue($product->on_sale);
        $this->assertEquals(150.00, (float) $product->price);
        $this->assertTrue($product->isLowStock());
        $this->assertEquals(1, Product::lowStock()->count());
    }
}
