<?php

namespace Tests\Feature;

use App\Livewire\ProductDetailPage;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ReviewsAndWishlistTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_toggle_wishlist_and_submit_review(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Fragrance', 'slug' => 'fragrance', 'is_active' => true]);
        $brand = Brand::create(['name' => 'BBW', 'slug' => 'bbw', 'is_active' => true]);

        $product = Product::create([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Vanilla Mist',
            'slug' => 'vanilla-mist',
            'price' => 700,
            'original_price' => 700,
            'selling_price' => 700,
            'in_stock' => 10,
            'is_active' => true,
        ]);

        $this->actingAs($user);

        Livewire::test(ProductDetailPage::class, ['slug' => $product->slug])
            ->call('toggleWishlist', $product->id);

        $this->assertDatabaseHas('wishlists', ['user_id' => $user->id, 'product_id' => $product->id]);

        Livewire::test(ProductDetailPage::class, ['slug' => $product->slug])
            ->set('rating', 5)
            ->set('review_title', 'Lovely scent')
            ->set('review_comment', 'Lasts all day and smells amazing.')
            ->call('submitReview');

        $this->assertDatabaseHas('reviews', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'rating' => 5,
            'title' => 'Lovely scent',
        ]);

        $this->assertEquals(5.0, $product->fresh()->average_rating);
        $this->assertEquals(1, Wishlist::where('user_id', $user->id)->count());
        $this->assertEquals(1, Review::where('product_id', $product->id)->count());
    }
}
