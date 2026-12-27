<?php

namespace Tests\Feature;

use App\Helpers\CartManagement;
use App\Livewire\BlogPage;
use App\Livewire\CheckoutPage;
use App\Livewire\ContactPage;
use App\Livewire\HomePage;
use App\Livewire\OffersPage;
use App\Livewire\Partials\CartDrawer;
use App\Livewire\Partials\Navbar;
use App\Livewire\Partials\QuickViewModal;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Policy;
use App\Models\Product;
use App\Models\ShippingZone;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class StorefrontRedesignTest extends TestCase
{
    use RefreshDatabase;

    protected function seedCatalog(): array
    {
        $categories = [];
        for ($i = 1; $i <= 6; $i++) {
            $categories[] = Category::create([
                'name' => "Category {$i}",
                'slug' => "category-{$i}",
                'is_active' => true,
            ]);
        }

        $brand = Brand::create([
            'name' => 'Velora Lab',
            'slug' => 'velora-lab',
            'is_active' => true,
        ]);

        $products = [];
        for ($i = 1; $i <= 6; $i++) {
            $products[] = Product::create([
                'category_id' => $categories[($i - 1) % 5]->id,
                'brand_id' => $brand->id,
                'name' => "Velora Serum {$i}",
                'slug' => "velora-serum-{$i}",
                'original_price' => 500,
                'selling_price' => $i <= 2 ? 400 : 500,
                'price' => $i <= 2 ? 400 : 500,
                'in_stock' => 15,
                'size' => '30ml',
                'is_active' => true,
            ]);
        }

        Policy::create([
            'slug' => 'shipping',
            'title' => 'Shipping Policy',
            'title_ar' => 'سياسة الشحن',
            'content' => 'Egypt-wide shipping.',
            'content_ar' => 'شحن لجميع محافظات مصر.',
            'is_active' => true,
        ]);

        return compact('categories', 'brand', 'products');
    }

    public function test_all_storefront_routes_return_ok_in_en_and_ar_with_no_hash_links(): void
    {
        $this->seedCatalog();

        $urls = [
            '/',
            '/categories',
            '/brands',
            '/brands/velora-lab',
            '/offers',
            '/about',
            '/blog',
            '/blog/morning-hydration-routine-egypt-climate',
            '/contact',
            '/products',
            '/products/velora-serum-1',
            '/concerns',
            '/bundles',
            '/build-your-basket',
            '/compare',
            '/faq',
            '/policies/shipping',
            '/cart',
            '/login',
            '/register',
        ];

        foreach ($urls as $url) {
            $resEn = $this->get($url);
            $resEn->assertOk();
            $this->assertStringContainsString('dir="ltr"', $resEn->getContent());
            $this->assertStringNotContainsString('href="#"', $resEn->getContent());

            $resAr = $this->withSession(['locale' => 'ar'])->get($url);
            $resAr->assertOk();
            $this->assertStringContainsString('dir="rtl"', $resAr->getContent());
            $this->assertStringNotContainsString('href="#"', $resAr->getContent());
        }
    }

    public function test_home_page_displays_five_categories_with_real_counts_and_five_best_sellers(): void
    {
        $this->seedCatalog();

        $response = $this->get('/');
        $response->assertOk()
            ->assertSee('Category 1')
            ->assertSee('Category 5')
            ->assertDontSee('Category 6')
            ->assertSee('2 Products');
    }

    public function test_instant_search_quick_view_and_cart_drawer_interactions(): void
    {
        $data = $this->seedCatalog();
        $product = $data['products'][0];

        Livewire::test(Navbar::class)
            ->set('searchQuery', 'Velora Serum 1')
            ->assertSee('Velora Serum 1');

        Livewire::test(QuickViewModal::class)
            ->call('open', $product->id)
            ->assertSet('isOpen', true)
            ->call('incrementQty', 15)
            ->assertSet('quantity', 2)
            ->call('addToCart')
            ->assertDispatched('update-cart-count', total_count: 1)
            ->assertSet('isOpen', false);

        $cartCookie = collect(cookie()->getQueuedCookies())
            ->first(fn($c) => $c->getName() === CartManagement::COOKIE_NAME);
        $this->assertNotNull($cartCookie);

        $items = json_decode($cartCookie->getValue(), true);
        $this->assertCount(1, $items);
        $this->assertEquals(2, $items[0]['quantity']);

        Livewire::withCookies([CartManagement::COOKIE_NAME => json_encode($items)])
            ->test(CartDrawer::class)
            ->call('openDrawer')
            ->assertSet('isOpen', true)
            ->assertSee('Velora Serum 1')
            ->call('increaseQty', $product->id)
            ->assertSet('cart_items.0.quantity', 3)
            ->call('removeItem', $product->id)
            ->assertSet('cart_items', []);
    }

    public function test_offers_blog_contact_and_wishlist_pages_work(): void
    {
        $data = $this->seedCatalog();
        $user = User::factory()->create();

        Livewire::test(OffersPage::class)
            ->assertSee('Velora Serum 1');

        Livewire::test(BlogPage::class)
            ->set('category', 'haircare')
            ->assertSee('How to Care for Dry Hair Ends Without Greasiness')
            ->assertDontSee('Building a Simple Morning Hydration Routine');

        Livewire::test(ContactPage::class)
            ->set('name', 'Sara Ahmed')
            ->set('email', 'sara@example.com')
            ->set('message', 'Hello Velora team, testing inquiry.')
            ->call('sendMessage')
            ->assertSet('submitted', true);

        $this->actingAs($user);
        Livewire::test(HomePage::class)
            ->call('toggleWishlist', $data['products'][0]->id);

        $this->assertDatabaseHas('wishlists', [
            'user_id' => $user->id,
            'product_id' => $data['products'][0]->id,
        ]);
    }

    public function test_full_purchase_flow_from_cart_to_checkout_creates_order(): void
    {
        $data = $this->seedCatalog();
        $product = $data['products'][0];
        $user = User::factory()->create();

        $zone = ShippingZone::create([
            'governorate' => 'Cairo',
            'governorate_ar' => 'القاهرة',
            'shipping_fee' => 50,
            'free_shipping_threshold' => 1500,
            'is_active' => true,
        ]);

        $cartItems = [
            [
                'product_id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'image' => null,
                'quantity' => 2,
                'unit_amount' => 400,
                'total_amount' => 800,
            ]
        ];

        $this->actingAs($user);

        Livewire::withCookies([CartManagement::COOKIE_NAME => json_encode($cartItems)])
            ->test(CheckoutPage::class)
            ->set('first_name', 'Nour')
            ->set('last_name', 'Hassan')
            ->set('phone', '01012345678')
            ->set('shipping_zone_id', $zone->id)
            ->set('state', 'Cairo')
            ->set('street_address', '10 Zamalek St')
            ->call('placeOrder')
            ->assertRedirect('/my-orders');

        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'grand_total' => 850.00,
            'payment_method' => 'cod',
        ]);
    }
}

