<?php

use App\Http\Controllers\Frontend\AccountController;
use App\Http\Controllers\Frontend\AccountOrderController;
use App\Http\Controllers\Frontend\AddressController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\DetailsController;
use App\Http\Controllers\Frontend\FrontendController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\LandingPageController;
use App\Http\Controllers\Frontend\NewsletterController;
use App\Http\Controllers\Frontend\SearchController;
use App\Http\Controllers\Frontend\SitemapController;
use App\Http\Controllers\Frontend\TrackController;
use App\Http\Controllers\Frontend\WishlistController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'Index'])->name('home');

Route::get('/clear-cache', function () {
    Artisan::call('optimize:clear');
    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    Artisan::call('route:clear');
    Artisan::call('view:clear');
    Artisan::call('event:clear');

    return redirect()->route('home');
})->middleware('auth:admin')->name('clear-cache');

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

Route::get('/shop', [FrontendController::class, 'Shop'])->name('shop');
Route::get('/search', [SearchController::class, 'index'])->name('search');
Route::get('/search/suggest', [SearchController::class, 'suggest'])->middleware('throttle:120,1')->name('search.suggest');
Route::get('/flash-deals', [FrontendController::class, 'FlashDeals'])->name('flash-deals');
Route::get('/category/{category:slug}', [DetailsController::class, 'CategoryDetails'])->name('category.show');
Route::get('/product/{product:slug}', [DetailsController::class, 'ProductDetails'])->name('product.show');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::prefix('cart')->as('cart.')->middleware('throttle:120,1')->group(function () {
    Route::get('summary', [CartController::class, 'summary'])->name('summary');
    Route::post('items', [CartController::class, 'store'])->name('items.store');
    Route::patch('items/{key}', [CartController::class, 'update'])->where('key', '\d+-\d+')->name('items.update');
    Route::delete('items/{key}', [CartController::class, 'destroy'])->where('key', '\d+-\d+')->name('items.destroy');
    Route::delete('/', [CartController::class, 'clear'])->name('clear');
    Route::post('coupon', [CartController::class, 'applyCoupon'])->name('coupon.apply');
    Route::delete('coupon', [CartController::class, 'removeCoupon'])->name('coupon.remove');
    Route::put('zone', [CartController::class, 'zone'])->name('zone');
});

Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
Route::post('/checkout', [CheckoutController::class, 'store'])->middleware('throttle:10,1')->name('checkout.store');
Route::get('/order/success/{number}', [CheckoutController::class, 'success'])->where('number', 'NM-\d+')->name('checkout.success');
Route::get('/order/invoice/{number}', [CheckoutController::class, 'invoice'])->where('number', 'NM-\d+')->name('checkout.invoice');

Route::get('/lp/{landingPage:slug}', [LandingPageController::class, 'show'])->name('landing.show');
Route::post('/lp/{landingPage:slug}/order', [LandingPageController::class, 'order'])->middleware('throttle:10,1')->name('landing.order');
Route::get('/lp/{landingPage:slug}/thanks/{number}', [LandingPageController::class, 'success'])->where('number', 'LP-\d+')->name('landing.success');

Route::get('/about', [FrontendController::class, 'AboutUs'])->name('about.show');

Route::get('/contact', [ContactController::class, 'show'])->name('contact.show');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');
Route::post('/newsletter', [NewsletterController::class, 'store'])->middleware('throttle:5,1')->name('newsletter.store');

Route::get('/faq', [FrontendController::class, 'Faq'])->name('faq.index');
Route::get('/privacy', [FrontendController::class, 'PrivacyPolicy'])->name('privacy.show');
Route::get('/returns', [FrontendController::class, 'ReturnExchange'])->name('returns.show');
Route::get('/shipping', [FrontendController::class, 'ShippingPolicy'])->name('shipping.show');
Route::get('/terms', [FrontendController::class, 'TermsConditions'])->name('terms.show');

Route::get('/track', [TrackController::class, 'show'])->name('track.show');
Route::post('/track', [TrackController::class, 'lookup'])->middleware('throttle:10,1')->name('track.lookup');

Route::get('/dashboard', fn () => to_route('account.index'))
    ->middleware('auth')
    ->name('dashboard');

Route::middleware('auth')->prefix('account')->as('account.')->group(function () {
    Route::get('/', [AccountController::class, 'index'])->name('index');

    Route::get('orders', [AccountOrderController::class, 'index'])->name('orders');
    Route::get('orders/{number}', [AccountOrderController::class, 'show'])->where('number', 'NM-\d+')->name('orders.show');
    Route::post('orders/{number}/reorder', [AccountOrderController::class, 'reorder'])->where('number', 'NM-\d+')->name('orders.reorder');

    Route::get('profile', [AccountController::class, 'profile'])->name('profile');
    Route::patch('profile', [AccountController::class, 'updateProfile'])->name('profile.update');
    Route::put('password', [AccountController::class, 'updatePassword'])->name('password.update');

    Route::get('addresses', [AddressController::class, 'index'])->name('addresses');
    Route::post('addresses', [AddressController::class, 'store'])->name('addresses.store');
    Route::patch('addresses/{address}', [AddressController::class, 'update'])->name('addresses.update');
    Route::patch('addresses/{address}/default', [AddressController::class, 'default'])->name('addresses.default');
    Route::delete('addresses/{address}', [AddressController::class, 'destroy'])->name('addresses.destroy');

    Route::get('wishlist', [WishlistController::class, 'index'])->name('wishlist');
    Route::post('wishlist/toggle', [WishlistController::class, 'toggle'])->middleware('throttle:120,1')->name('wishlist.toggle');

});

Route::middleware('auth')->group(function () {
    Route::get('/profile', fn () => to_route('account.profile'))->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
