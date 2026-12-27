<?php

namespace Tests\Feature;

use App\Helpers\CompareManagement;
use App\Livewire\BuildBasketPage;
use App\Livewire\BundlesPage;
use App\Livewire\Partials\Footer;
use App\Models\Brand;
use App\Models\Bundle;
use App\Models\BundleItem;
use App\Models\Category;
use App\Models\Concern;
use App\Models\Faq;
use App\Models\Policy;
use App\Models\Product;
use App\Models\StoreSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class VeloraFeaturesTest extends TestCase
{
    use RefreshDatabase;

    protected function makeProduct(array $overrides = []): Product
    {
        $category = Category::firstOrCreate(['slug' => 'skincare'], ['name' => 'Skincare', 'is_active' => true]);
        $brand = Brand::firstOrCreate(['slug' => 'the-ordinary'], ['name' => 'The Ordinary', 'is_active' => true]);

        return Product::create(array_merge([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Hydrating Serum '.uniqid(),
            'slug' => 'hydrating-serum-'.uniqid(),
            'original_price' => 500,
            'selling_price' => 450,
            'price' => 450,
            'in_stock' => 10,
            'is_active' => true,
        ], $overrides));
    }

    public function test_shop_by_concern_and_brand_pages_render(): void
    {
        $product = $this->makeProduct(['name' => 'Blemish Serum']);
        $concern = Concern::create(['name' => 'Acne', 'slug' => 'acne', 'group' => 'skin', 'is_active' => true]);
        $concern->products()->attach($product->id);

        $this->get('/concerns')->assertOk()->assertSee('Acne');
        $this->get('/concerns/acne')->assertOk()->assertSee('Blemish Serum');
        $this->get('/brands')->assertOk()->assertSee('The Ordinary');
        $this->get('/brands/the-ordinary')->assertOk()->assertSee('Blemish Serum');
    }

    public function test_build_your_own_basket_and_bundles_add_to_cart(): void
    {
        $p1 = $this->makeProduct(['name' => 'Cleanser A']);
        $p2 = $this->makeProduct(['name' => 'Serum B']);

        Livewire::test(BuildBasketPage::class)
            ->call('toggleProduct', $p1->id)
            ->call('toggleProduct', $p2->id)
            ->call('incrementItem', $p1->id)
            ->call('addBasketToCart')
            ->assertSet('selected', []);

        $bundle = Bundle::create([
            'name' => 'Glow Set',
            'slug' => 'glow-set',
            'original_price' => 1000,
            'bundle_price' => 800,
            'is_featured' => true,
            'is_active' => true,
        ]);
        BundleItem::create(['bundle_id' => $bundle->id, 'product_id' => $p1->id, 'quantity' => 1]);
        BundleItem::create(['bundle_id' => $bundle->id, 'product_id' => $p2->id, 'quantity' => 1]);

        $this->assertEquals(20.00, (float) $bundle->discount_percentage);
        Livewire::test(BundlesPage::class)->call('addBundleToCart', $bundle->id);
        $this->get('/bundles')->assertOk()->assertSee('Glow Set');
    }

    public function test_product_comparison_tracks_up_to_four_items(): void
    {
        $ids = [];
        for ($i = 0; $i < 5; $i++) {
            $ids[] = $this->makeProduct(['name' => "Item {$i}"])->id;
        }

        for ($i = 0; $i < 4; $i++) {
            $res = CompareManagement::toggle($ids[$i]);
            $this->assertEquals('added', $res['status']);
        }

        $fifth = CompareManagement::toggle($ids[4]);
        $this->assertEquals('full', $fifth['status']);

        $this->get('/compare')->assertOk()->assertSee('Item 0')->assertSee('Item 3');
    }

    public function test_newsletter_subscription_stores_email_and_returns_welcome_coupon(): void
    {
        StoreSetting::create([
            'key' => 'newsletter_welcome_coupon_code',
            'value' => 'VELORA15',
            'group' => 'newsletter',
        ]);

        Livewire::test(Footer::class)
            ->set('email', 'Beauty@Example.com')
            ->call('subscribe')
            ->assertSet('welcomeCode', 'VELORA15');

        $this->assertDatabaseHas('newsletter_subscribers', [
            'email' => 'beauty@example.com',
            'welcome_coupon_code' => 'VELORA15',
        ]);
    }

    public function test_faq_and_policy_pages_and_free_shipping_setting(): void
    {
        StoreSetting::create([
            'key' => 'free_shipping_threshold',
            'value' => '2000',
            'group' => 'shipping',
        ]);
        $this->assertEquals(2000.0, StoreSetting::freeShippingThreshold());

        Faq::create([
            'category' => 'Shipping',
            'question' => 'Do you ship to Alex?',
            'answer' => 'Yes, within 2 days.',
            'is_active' => true,
        ]);
        Policy::create([
            'slug' => 'shipping',
            'title' => 'Shipping Policy',
            'content' => 'Delivery across Egypt.',
            'is_active' => true,
        ]);

        $this->get('/faq')->assertOk()->assertSee('Do you ship to Alex?');
        $this->get('/policies/shipping')->assertOk()->assertSee('Shipping Policy');
    }
}
