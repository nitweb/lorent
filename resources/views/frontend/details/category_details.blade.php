@extends('frontend.dashboard')

@section('frontend_title', ($category->meta_title ?: $category->name.' | '.$setting('store_name')))
@section('frontend_description', $category->meta_description ?: ($category->description ?: 'Shop '.$category->name.' at '.$setting('store_name')))
@section('page', 'category')
@section('main_class', 'gap-b')
@if ($category->image_url)
    @section('frontend_image', $category->image_url)
@endif

@section('frontend_contents')
    <h1 class="vh">{{ $category->name }}</h1>

    <section class="c-hero {{ $category->image_url ? '' : 'c-hero--plain' }}" aria-label="{{ $category->name }}">
        @if ($category->image_url)
            <img src="{{ $category->image_url }}" alt="" width="1600" height="600">
        @endif
        <div class="c-hero__t">
            <small>{{ $setting('store_name') }}</small>
            <h2 class="c-title">{{ $category->name }}</h2>
            <a class="c-hero__cta" href="{{ route('category.show', ['category' => $category->slug, 'all' => 1]) }}">Shop all</a>
        </div>
    </section>

    <ul class="perks">
        <li>{{ $setting('free_delivery_min') ? 'Free delivery over '.$setting('free_delivery_min').' TK' : 'Delivery across Bangladesh' }}</li>
        <li>Cash on delivery</li>
        <li>Return &amp; Exchange</li>
    </ul>

    <section class="block" aria-labelledby="h-sub">
        <div class="block__head"><h2 id="h-sub">{{ $category->name }}: Shop by Category</h2></div>
        <div class="rail-wrap">
            <button class="arrow arrow--prev" type="button" data-rail-prev aria-label="Previous">‹</button>
            <div class="rail rail--circles" data-rail>
                @foreach ($children as $child)
                    <a class="circ" href="{{ $child->url }}"><span class="circ__img"><img src="{{ $child->image_url ?: asset('assets/frontend/images/placeholder.svg') }}" alt="" width="300" height="300" loading="lazy"></span><span class="circ__t">{{ $child->name }}</span></a>
                @endforeach
            </div>
            <button class="arrow arrow--next" type="button" data-rail-next aria-label="Next">›</button>
        </div>
    </section>

    @if ($newProducts->isNotEmpty())
        <section class="block" aria-labelledby="h-new">
            <div class="block__head"><h2 id="h-new">New Arrivals</h2><a class="u-link" href="{{ route('category.show', ['category' => $category->slug, 'all' => 1]) }}">Explore All</a></div>
            @include('frontend.home.product_rail', ['products' => $newProducts])
        </section>
    @endif

    @if ($trendingProducts->isNotEmpty())
        <section class="block" aria-labelledby="h-trend">
            <div class="block__head"><h2 id="h-trend">Trending Styles</h2><a class="u-link" href="{{ route('category.show', ['category' => $category->slug, 'sort' => 'pop']) }}">Explore All</a></div>
            @include('frontend.home.product_rail', ['products' => $trendingProducts])
        </section>
    @endif
@endsection
