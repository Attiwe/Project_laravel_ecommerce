<?php

use App\Livewire\AboutPage;
use App\Livewire\Auth\ForgotPasswordPage;
use App\Livewire\Auth\LoginPage;
use App\Livewire\Auth\RegisterPage;
use App\Livewire\Auth\ResetPasswordPage;
use App\Livewire\BlogPage;
use App\Livewire\BlogPostPage;
use App\Livewire\BrandDetailPage;
use App\Livewire\BrandsPage;
use App\Livewire\BuildBasketPage;
use App\Livewire\BundlesPage;
use App\Livewire\CancelPage;
use App\Livewire\CartPage;
use App\Livewire\CategoriesPage;
use App\Livewire\CheckoutPage;
use App\Livewire\ComparePage;
use App\Livewire\ConcernDetailPage;
use App\Livewire\ConcernsPage;
use App\Livewire\ContactPage;
use App\Livewire\FaqPage;
use App\Livewire\HomePage;
use App\Livewire\MyOrdersDetailPage;
use App\Livewire\MyOrdersPage;
use App\Livewire\OffersPage;
use App\Livewire\PolicyPage;
use App\Livewire\ProductDetailPage;
use App\Livewire\ProductsPage;
use App\Livewire\SuccessPage;
use App\Livewire\WishlistPage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/lang/{locale}', function (string $locale) {
    if (in_array($locale, ['en', 'ar'], true)) {
        session(['locale' => $locale]);
    }

    return back();
})->name('lang.switch');

// Storefront pages
Route::get('/', HomePage::class)->name('home');
Route::get('/about', AboutPage::class)->name('about');
Route::get('/blog', BlogPage::class)->name('blog.index');
Route::get('/blog/{slug}', BlogPostPage::class)->name('blog.show');
Route::get('/contact', ContactPage::class)->name('contact');
Route::get('/offers', OffersPage::class)->name('offers.index');

Route::get('/categories', CategoriesPage::class)->name('categories.index');
Route::get('/products', ProductsPage::class)->name('products.index');
Route::get('/products/{slug}', ProductDetailPage::class)->name('products.show');
Route::get('/brands', BrandsPage::class)->name('brands.index');
Route::get('/brands/{slug}', BrandDetailPage::class)->name('brands.show');
Route::get('/concerns', ConcernsPage::class)->name('concerns.index');
Route::get('/concerns/{slug}', ConcernDetailPage::class)->name('concerns.show');
Route::get('/bundles', BundlesPage::class)->name('bundles.index');
Route::get('/build-your-basket', BuildBasketPage::class)->name('basket.builder');
Route::get('/compare', ComparePage::class)->name('compare.index');
Route::get('/faq', FaqPage::class)->name('faq.index');
Route::get('/policies/{slug}', PolicyPage::class)->name('policies.show');
Route::get('/cart', CartPage::class)->name('cart.index');

Route::middleware('guest')->group(function () {
    Route::get('/login', LoginPage::class)->name('login');
    Route::get('/register', RegisterPage::class)->name('register');
    Route::get('/forgot', ForgotPasswordPage::class)->name('password.request');
    Route::get('/reset', ResetPasswordPage::class)->name('password.reset');
});

Route::middleware('auth')->group(function () {
    Route::get('/checkout', CheckoutPage::class)->name('checkout');
    Route::get('/my-orders', MyOrdersPage::class)->name('orders.index');
    Route::get('/my-orders/{order}', MyOrdersDetailPage::class)->name('orders.show');
    Route::get('/wishlist', WishlistPage::class)->name('wishlist.index');

    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect('/');
    })->name('logout');
});

Route::get('/cancel', CancelPage::class)->name('checkout.cancel');
Route::get('/Success', SuccessPage::class)->name('checkout.success.legacy');
Route::get('/success', SuccessPage::class)->name('checkout.success');
