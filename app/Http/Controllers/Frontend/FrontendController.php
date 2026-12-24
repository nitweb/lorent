<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Frontend\Concerns\ListsProducts;
use App\Models\AboutPage;
use App\Models\Faq;
use App\Models\FlashDeal;
use App\Models\PrivacyPage;
use App\Models\ReturnsPage;
use App\Models\ShippingPage;
use App\Models\TermsPage;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FrontendController extends Controller
{
    use ListsProducts;

    public function Shop(Request $request): View|JsonResponse
    {
        return $this->ProductListing($request);
    } // End Method

    public function FlashDeals(): View
    {
        $sections = FlashDeal::live()
            ->map(fn (FlashDeal $deal) => [
                'deal' => $deal,
                'end' => $deal->windowAt()[1],
                'products' => $deal->activeProducts(),
            ])
            ->filter(fn (array $section) => $section['products']->isNotEmpty())
            ->values();

        return view('frontend.pages.flash_deals', [
            'sections' => $sections,
            'upcoming' => FlashDeal::upcoming()->take(4),
        ]);
    } // End Method

    public function AboutUs(): View
    {
        return view('frontend.pages.about_us', ['about' => AboutPage::instance()]);
    } // End Method

    public function Faq(): View
    {
        $faqs = Faq::active()->get();

        return view('frontend.pages.faq', [
            'faqs' => $faqs,
            'categories' => collect(Faq::CATEGORIES)->only($faqs->pluck('category')->unique()->all()),
        ]);
    } // End Method

    public function PrivacyPolicy(): View
    {
        return view('frontend.pages.privacy_policy', ['page' => PrivacyPage::instance()]);
    } // End Method

    public function TermsConditions(): View
    {
        return view('frontend.pages.terms_conditions', ['page' => TermsPage::instance()]);
    } // End Method

    public function ReturnExchange(): View
    {
        return view('frontend.pages.return_exchange', ['page' => ReturnsPage::instance()]);
    } // End Method

    public function ShippingPolicy(CartService $cart): View
    {
        $page = ShippingPage::instance();
        $zones = collect($cart->zones())
            ->map(fn (array $zone, string $key) => $zone + $page->zoneArea($key))
            ->values();

        return view('frontend.pages.shipping_policy', ['page' => $page, 'zones' => $zones]);
    } // End Method
}
