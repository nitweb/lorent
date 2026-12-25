<!doctype html>
<html lang="en">
<head>
@php
    // Sections passed as strings are already escaped, so decode them before {{ }} escapes them again.
    $section = fn (string $name): string => html_entity_decode(trim($__env->yieldContent($name)), ENT_QUOTES | ENT_HTML5);
    $siteTitle = $section('frontend_title') ?: $setting('meta_title');
    $siteDescription = $section('frontend_description') ?: $setting('meta_description');
    $siteBase = rtrim($setting('canonical_domain') ?: url('/'), '/');
    $pageNumber = (int) request()->query('page', 1);
    $canonicalUrl = $siteBase.request()->getPathInfo().($pageNumber > 1 ? '?page='.$pageNumber : '');
    // Private, personal and search-result pages stay out of search engines, as does any error page.
    $noIndex = isset($exception) || request()->routeIs('account.*', 'cart.*', 'checkout.*', 'login', 'register', 'password.*', 'verification.*', 'search', 'track.*');
    $storeName = $setting('store_name');
    $logoUrl = $setting('logo_header') ? asset($setting('logo_header')) : asset('assets/frontend/images/lorent/logo.png');
    $faviconUrl = $setting('favicon') ? asset($setting('favicon')) : asset('assets/frontend/images/lorent/favicon.png');
    $ogImageUrl = $setting('og_image') ? asset($setting('og_image')) : null;
    $shareImage = trim($__env->yieldContent('frontend_image')) ?: ($ogImageUrl ?: $logoUrl);
    $sameAs = array_values(array_filter([$setting('facebook'), $setting('instagram'), $setting('youtube'), $setting('tiktok')]));
    $organization = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => $storeName,
        'url' => $siteBase.'/',
        'logo' => $logoUrl,
        'sameAs' => $sameAs ?: null,
    ]);
    $website = [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => $storeName,
        'url' => $siteBase.'/',
        'potentialAction' => [
            '@type' => 'SearchAction',
            'target' => $siteBase.'/search?q={search_term_string}',
            'query-input' => 'required name=search_term_string',
        ],
    ];
    $jsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE;
@endphp
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $siteTitle }}</title>
<meta name="description" content="{{ $siteDescription }}">
<link rel="canonical" href="{{ $canonicalUrl }}">
<meta name="robots" content="{{ $noIndex ? 'noindex,follow' : 'index,follow,max-image-preview:large' }}">
<meta property="og:site_name" content="{{ $storeName }}">
<meta property="og:type" content="website">
<meta property="og:locale" content="en_BD">
<meta property="og:title" content="{{ $siteTitle }}">
<meta property="og:description" content="{{ $siteDescription }}">
<meta property="og:url" content="{{ $canonicalUrl }}">
<meta property="og:image" content="{{ $shareImage }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="#f3f4f6">
@hasSection('frontend_keywords')
<meta name="keywords" content="{{ trim($__env->yieldContent('frontend_keywords')) }}">
@endif
@if ($setting('gsc_code'))
<meta name="google-site-verification" content="{{ $setting('gsc_code') }}">
@endif
<script type="application/ld+json">{!! json_encode($organization, $jsonFlags) !!}</script>
<script type="application/ld+json">{!! json_encode($website, $jsonFlags) !!}</script>
@stack('jsonld')
<link rel="icon" href="{{ $faviconUrl }}">
<link rel="apple-touch-icon" href="{{ $faviconUrl }}">
<link rel="stylesheet" href="{{ asset('assets/frontend/css/lorent/fonts.css') }}?v=4">
<link rel="stylesheet" href="{{ asset('assets/frontend/css/lorent/style.css') }}?v=9">
<link rel="stylesheet" href="{{ asset('assets/frontend/css/lorent/pages.css') }}?v=4">
<link rel="stylesheet" href="{{ asset('assets/frontend/css/lorent/checkout.css') }}?v=7">
<link rel="stylesheet" href="{{ asset('assets/frontend/css/lorent/app.css') }}?v=8">
@stack('styles')
@if ($setting('ga_id'))
<script async src="https://www.googletagmanager.com/gtag/js?id={{ $setting('ga_id') }}"></script>
<script>
window.dataLayer = window.dataLayer || [];
function gtag() { dataLayer.push(arguments); }
gtag('js', new Date());
gtag('config', @json($setting('ga_id')));
</script>
@endif
@if ($setting('pixel_id'))
<script>
!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');
fbq('init', @json($setting('pixel_id')));
fbq('track', 'PageView');
</script>
@endif
@if (trim((string) $setting('custom_header_script')) !== '')
{!! $setting('custom_header_script') !!}
@endif
</head>
<body data-page="@yield('page', 'home')">

@include('frontend.layouts.header')
@include('frontend.layouts.drawer')
@include('frontend.layouts.search')

<main id="main" @hasSection('main_class') class="@yield('main_class')" @endif>
@include('frontend.layouts.datalayer')
@include('frontend.layouts.flash')
@yield('frontend_contents')
</main>

@includeWhen(request()->routeIs('home'), 'frontend.layouts.newsletter')
@include('frontend.layouts.footer')
@include('frontend.layouts.tabbar')
@include('frontend.layouts.bag')

<div class="lr-toast" id="lrToast" role="status" aria-live="polite"></div>

<script>
window.PONNO_DL = {
    currency: @json(\App\Support\DataLayer::CURRENCY),
    gtag: @json((bool) $setting('ga_id')),
    fbq: @json((bool) $setting('pixel_id'))
};
window.LORENT = {
    cart: {
        initial: @json($cartSummary),
        add: @json(route('cart.items.store')),
        item: @json(url('/cart/items')),
        coupon: @json(route('cart.coupon.apply')),
        zone: @json(route('cart.zone')),
        page: @json(route('cart.index')),
        checkout: @json(route('checkout.show'))
    },
    wish: {
        toggle: @json(route('account.wishlist.toggle')),
        login: @json(route('login')),
        guest: @json(! auth()->check()),
        ids: @json($wishlistIds)
    },
    suggest: @json(route('search.suggest')),
    searchPage: @json(route('search')),
    districts: @json(\App\Services\CheckoutService::districts()),
    zoneOf: @json(collect(\App\Services\CheckoutService::districts())->mapWithKeys(fn ($d) => [$d => \App\Services\CheckoutService::zoneOf($d)]))
};
</script>
<script src="{{ asset('assets/frontend/js/datalayer.js') }}?v=4" defer></script>
<script src="{{ asset('assets/frontend/js/lorent/main.js') }}?v=9" defer></script>
<script src="{{ asset('assets/frontend/js/lorent/search.js') }}?v=4" defer></script>
@stack('scripts')
@if (trim((string) $setting('custom_footer_script')) !== '')
{!! $setting('custom_footer_script') !!}
@endif
</body>
</html>
