<?php

namespace App\Providers;

use App\Listeners\FlashAuthDataLayerEvent;
use App\Listeners\MergeGuestCart;
use App\Models\Category;
use App\Models\Setting;
use App\Models\User;
use App\Services\AdminNotifier;
use App\Services\CartService;
use App\Support\DataLayer;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Event::listen(Login::class, MergeGuestCart::class);
        Event::listen([Registered::class, Login::class], FlashAuthDataLayerEvent::class);

        User::created(fn (User $user) => AdminNotifier::newCustomer($user));

        View::composer(['frontend.*', 'admin.*', 'auth.*'], function ($view) {
            $view->with('setting', fn (string $key, mixed $default = null) => Setting::get($key, $default));
        });

        View::composer('frontend.layouts.datalayer', function ($view) {
            $view->with('dataLayerPage', DataLayer::page($view->getData()));
        });

        View::composer(['frontend.*', 'auth.*'], function ($view) {
            $view->with('menuCategories', Category::menuTree());
            $view->with('navCategories', Category::navTree());
            $view->with('cartSummary', app(CartService::class)->summary());
            $view->with('wishlistIds', auth()->check() ? auth()->user()->wishlistProductIds() : []);
        });
    }
}
