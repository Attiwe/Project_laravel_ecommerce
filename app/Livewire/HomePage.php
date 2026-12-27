<?php

namespace App\Livewire;

use App\Helpers\CartManagement;
use App\Helpers\CompareManagement;
use App\Livewire\Partials\Navbar;
use App\Models\Announcement;
use App\Models\Brand;
use App\Models\Bundle;
use App\Models\Category;
use App\Models\Concern;
use App\Models\HeroSlide;
use App\Models\Product;
use App\Models\StoreSetting;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Velora — The Art of Beauty')]
class HomePage extends Component
{
    use LivewireAlert;

    public function addToCart(int $product_id): void
    {
        $product = Product::active()->find($product_id);
        if (!$product || $product->isOutOfStock()) {
            $this->alert('error', __('store.out_of_stock'), [
                'position' => 'bottom-end',
                'timer' => 3000,
                'toast' => true,
            ]);

            return;
        }

        $total_count = CartManagement::addItemToCart($product_id);
        $this->dispatch('update-cart-count', total_count: $total_count)->to(Navbar::class);

        $this->alert('success', __('store.added_to_cart_toast'), [
            'position' => 'bottom-end',
            'timer' => 2500,
            'toast' => true,
        ]);
    }

    public function addBundleToCart(int $bundleId): void
    {
        $bundle = Bundle::active()->with('items.product')->findOrFail($bundleId);
        $quantities = [];

        foreach ($bundle->items as $item) {
            if ($item->product && $item->product->is_active && $item->product->in_stock > 0) {
                $quantities[$item->product_id] = $item->quantity;
            }
        }

        if (!empty($quantities)) {
            $totalCount = CartManagement::addMultipleItemsToCart($quantities);
            $this->dispatch('update-cart-count', total_count: $totalCount)->to(Navbar::class);
            $this->alert('success', $bundle->localized_name . ' — ' . __('store.add_bundle_to_cart'), [
                'position' => 'bottom-end',
                'timer' => 3000,
                'toast' => true,
            ]);
        }
    }

    public function toggleWishlist(int $product_id): void
    {
        if (!Auth::check()) {
            $this->redirect('/login');

            return;
        }

        $existing = Wishlist::where('user_id', Auth::id())
            ->where('product_id', $product_id)
            ->first();

        if ($existing) {
            $existing->delete();
            $this->alert('info', __('store.removed_from_wishlist_toast'), [
                'position' => 'bottom-end',
                'timer' => 2200,
                'toast' => true,
            ]);
        } else {
            Wishlist::create([
                'user_id' => Auth::id(),
                'product_id' => $product_id,
            ]);
            $this->alert('success', __('store.added_to_wishlist_toast'), [
                'position' => 'bottom-end',
                'timer' => 2200,
                'toast' => true,
            ]);
        }
    }

    public function toggleCompare(int $product_id): void
    {
        $result = CompareManagement::toggle($product_id);
        $this->dispatch('update-compare-count', total_count: count($result['ids']))->to(Navbar::class);

        $message = match ($result['status']) {
            'added' => app()->getLocale() === 'ar' ? 'تمت الإضافة إلى المقارنة.' : 'Added to comparison.',
            'removed' => app()->getLocale() === 'ar' ? 'تمت الإزالة من المقارنة.' : 'Removed from comparison.',
            'full' => app()->getLocale() === 'ar' ? 'يمكنكِ مقارنة 4 منتجات كحد أقصى.' : 'You can compare up to 4 products at a time.',
        };

        $this->alert($result['status'] === 'full' ? 'warning' : 'info', $message, [
            'position' => 'bottom-end',
            'timer' => 2500,
            'toast' => true,
        ]);
    }

    public function render()
    {
        $baseProductQuery = fn() => Product::active()
            ->with(['brand:id,name,slug', 'category:id,name,slug'])
            ->withAvg('approvedReviews', 'rating')
            ->withCount('approvedReviews');

        $wishlistIds = Auth::check()
            ? Wishlist::where('user_id', Auth::id())->pluck('product_id')->all()
            : [];

        $dbHeroSlides = HeroSlide::getActiveCached();
        $heroSlide = $dbHeroSlides->isNotEmpty()
            ? $dbHeroSlides->first()->toSlideArray()
            : (trans('store.hero_slides')[0] ?? []);

        $categories = Category::where('is_active', true)
            ->withCount(['products' => fn($q) => $q->where('is_active', true)])
            ->orderBy('id')
            ->take(5)
            ->get();

        $bestSellers = $baseProductQuery()
            ->withCount('orderItems')
            ->orderByDesc('order_items_count')
            ->latest()
            ->take(5)
            ->get();

        $featuredProducts = $baseProductQuery()
            ->where('is_featured', true)
            ->latest()
            ->take(8)
            ->get();

        $concerns = Concern::active()->take(8)->get();
        $bundles = Bundle::active()->where('is_featured', true)->with('items.product')->take(3)->get();
        $newArrivals = $baseProductQuery()->latest()->take(8)->get();
        $trendingProducts = $baseProductQuery()->trending()->take(8)->get();
        $dailyEssentials = $baseProductQuery()->dailyEssentials()->latest()->take(8)->get();
        $brands = Brand::where('is_active', true)->orderBy('name')->take(8)->get();

        $onSaleCount = Product::active()->where('on_sale', true)->count();
        $activeBundlesCount = Bundle::active()->count();

        return view('livewire.home-page', [
            'heroSlides' => [$heroSlide],
            'categories' => $categories,
            'bestSellers' => $bestSellers,
            'featuredProducts' => $featuredProducts,
            'concerns' => $concerns,
            'bundles' => $bundles,
            'newArrivals' => $newArrivals,
            'trendingProducts' => $trendingProducts,
            'dailyEssentials' => $dailyEssentials,
            'brands' => $brands,
            'onSaleCount' => $onSaleCount,
            'activeBundlesCount' => $activeBundlesCount,
            'wishlistIds' => $wishlistIds,
            'compareIds' => CompareManagement::getIds(),
        ]);
    }
}
