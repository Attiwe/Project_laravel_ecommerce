<?php

namespace App\Livewire;

use App\Helpers\CartManagement;
use App\Helpers\CompareManagement;
use App\Livewire\Partials\Navbar;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Product Detail — Velora')]
class ProductDetailPage extends Component
{
    use LivewireAlert;

    public string $slug;

    public int $quantity = 1;

    public int $rating = 5;

    public string $review_title = '';

    public string $review_comment = '';

    public function mount(string $slug): void
    {
        $this->slug = $slug;
        Product::where('slug', $slug)->increment('views_count');
    }

    public function toggleCompare(int $product_id): void
    {
        $result = CompareManagement::toggle($product_id);
        $this->dispatch('update-compare-count', total_count: count($result['ids']))->to(Navbar::class);
    }

    public function increaseQty(): void
    {
        $product = Product::where('slug', $this->slug)->first();
        $max = $product ? max(1, (int) $product->in_stock) : 1;

        if ($this->quantity < $max) {
            $this->quantity++;
        }
    }

    public function decreaseQty(): void
    {
        if ($this->quantity > 1) {
            $this->quantity--;
        }
    }

    public function addToCart(int $product_id): void
    {
        $product = Product::active()->find($product_id);
        if (! $product || $product->isOutOfStock()) {
            $this->alert('error', 'This product is currently out of stock.', [
                'position' => 'bottom-end',
                'timer' => 3000,
                'toast' => true,
            ]);

            return;
        }

        $total_count = CartManagement::addItemToCartWithQty($product_id, $this->quantity);
        $this->dispatch('update-cart-count', total_count: $total_count)->to(Navbar::class);

        $this->alert('success', 'Product added to the cart successfully!', [
            'position' => 'bottom-end',
            'timer' => 3000,
            'toast' => true,
        ]);
    }

    public function toggleWishlist(int $product_id): void
    {
        if (! Auth::check()) {
            $this->redirect('/login');

            return;
        }

        $existing = Wishlist::where('user_id', Auth::id())
            ->where('product_id', $product_id)
            ->first();

        if ($existing) {
            $existing->delete();
            $this->alert('info', 'Removed from wishlist.', ['position' => 'bottom-end', 'timer' => 2500, 'toast' => true]);
        } else {
            Wishlist::create(['user_id' => Auth::id(), 'product_id' => $product_id]);
            $this->alert('success', 'Added to wishlist!', ['position' => 'bottom-end', 'timer' => 2500, 'toast' => true]);
        }
    }

    public function submitReview(): void
    {
        if (! Auth::check()) {
            $this->redirect('/login');

            return;
        }

        $this->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review_title' => 'nullable|string|max:150',
            'review_comment' => 'required|string|min:5|max:1000',
        ]);

        $product = Product::where('slug', $this->slug)->firstOrFail();

        $isVerifiedPurchase = OrderItem::where('product_id', $product->id)
            ->whereHas('order', fn ($q) => $q->where('user_id', Auth::id()))
            ->exists();

        Review::updateOrCreate(
            ['product_id' => $product->id, 'user_id' => Auth::id()],
            [
                'rating' => $this->rating,
                'title' => $this->review_title ?: null,
                'comment' => $this->review_comment,
                'is_verified_purchase' => $isVerifiedPurchase,
                'is_approved' => true,
            ]
        );

        $this->reset(['review_title', 'review_comment']);
        $this->rating = 5;

        $this->alert('success', 'Thank you for your review!', [
            'position' => 'bottom-end',
            'timer' => 3000,
            'toast' => true,
        ]);
    }

    public function render()
    {
        $product = Product::with(['brand', 'category', 'approvedReviews.user'])
            ->where('slug', $this->slug)
            ->firstOrFail();

        $inWishlist = Auth::check() && Wishlist::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->exists();

        $relatedProducts = Product::active()
            ->where('id', '!=', $product->id)
            ->where(function ($q) use ($product) {
                $q->where('category_id', $product->category_id)
                    ->orWhere('brand_id', $product->brand_id);
            })
            ->with(['brand:id,name,slug', 'category:id,name,slug'])
            ->withAvg('approvedReviews', 'rating')
            ->withCount('approvedReviews')
            ->take(4)
            ->get();

        $wishlistIds = Auth::check()
            ? Wishlist::where('user_id', Auth::id())->pluck('product_id')->all()
            : [];

        return view('livewire.product-detail-page', [
            'product' => $product,
            'inWishlist' => $inWishlist,
            'relatedProducts' => $relatedProducts,
            'wishlistIds' => $wishlistIds,
        ]);
    }
}
