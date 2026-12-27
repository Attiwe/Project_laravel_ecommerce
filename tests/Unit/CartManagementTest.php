<?php

namespace Tests\Unit;

use App\Helpers\CartManagement;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_add_item_with_qty_calculates_total_and_handles_null_images(): void
    {
        $category = Category::create(['name' => 'Skincare', 'slug' => 'skincare', 'is_active' => true]);
        $brand = Brand::create(['name' => 'CeraVe', 'slug' => 'cerave', 'is_active' => true]);

        $product = Product::create([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Foaming Cleanser',
            'slug' => 'foaming-cleanser',
            'images' => null,
            'original_price' => 500,
            'selling_price' => 400,
            'price' => 400,
            'in_stock' => 5,
            'is_active' => true,
        ]);

        $count = CartManagement::addItemToCartWithQty($product->id, 3);
        $this->assertEquals(1, $count);

        $queued = cookie()->getQueuedCookies();
        $cartCookie = collect($queued)->first(fn ($c) => $c->getName() === CartManagement::COOKIE_NAME);
        $this->assertNotNull($cartCookie);

        $items = json_decode($cartCookie->getValue(), true);
        $this->assertEquals(3, $items[0]['quantity']);
        $this->assertEquals(400.0, (float) $items[0]['unit_amount']);
        $this->assertEquals(1200.0, (float) $items[0]['total_amount']);
        $this->assertNull($items[0]['image']);
    }
}
