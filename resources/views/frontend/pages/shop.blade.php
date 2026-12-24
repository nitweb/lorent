@extends('frontend.dashboard')

@php
    $f = $filters ?? [];
    $isSearch = $isSearch ?? false;
    $sort = $f['sort'] ?? 'new';
    $price = request('price');
    $noFilters = empty(array_diff_key(request()->query(), ['page' => 1]));
    $activeSizes = $f['sizes'] ?? [];
    $total = $products->total();
    $shown = $products->count() + (($products->currentPage() - 1) * $products->perPage());
@endphp

@section('frontend_title', ($category?->meta_title ?: $heading.' | '.$setting('store_name')))
@section('frontend_description', $category?->meta_description ?: ('Shop '.$heading.' at '.$setting('store_name')))
@section('page', 'shop')

@section('frontend_contents')
    <header class="ph">
        <h1>{{ $heading }}</h1>
        <p><span data-count>{{ $total }}</span> {{ \Illuminate\Support\Str::plural('item', $total) }}</p>
        @if (! empty($trail))
            <nav class="lr-crumbs" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a>@foreach ($trail as $node) / @if ($loop->last){{ $node->name }}@else<a href="{{ $node->url }}">{{ $node->name }}</a>@endif @endforeach</nav>
        @endif
    </header>

    @unless ($isSearch)
        <form class="shopbar" id="shop-filters" method="get" action="{{ $baseUrl }}">
            <div class="shopbar__chips">
                <a class="chip {{ $noFilters ? 'is-active' : '' }}" href="{{ $baseUrl }}">All</a>
                <a class="chip {{ ($f['newIn'] ?? false) ? 'is-active' : '' }}" href="{{ $baseUrl }}?new=1">New in</a>
                <a class="chip {{ $sort === 'pop' ? 'is-active' : '' }}" href="{{ $baseUrl }}?sort=pop">Best sellers</a>
                <a class="chip {{ ($f['onSale'] ?? false) ? 'is-active' : '' }}" href="{{ $baseUrl }}?onsale=1">Sale</a>
                <a class="chip {{ $price === 'u2000' ? 'is-active' : '' }}" href="{{ $baseUrl }}?price=u2000">Under ৳2,000</a>
            </div>
            <div class="shopbar__tools">
                <details class="dd"><summary>Filter</summary>
                    <div class="dd__panel">
                        <label><input type="checkbox" name="onsale" value="1" @checked($f['onSale'] ?? false)><span>On sale</span></label>
                        <label><input type="checkbox" name="new" value="1" @checked($f['newIn'] ?? false)><span>New in</span></label>
                        <label><input type="checkbox" name="instock" value="1" @checked($f['inStock'] ?? false)><span>In stock only</span></label>
                        <label><input type="checkbox" name="freedel" value="1" @checked($f['freeDelivery'] ?? false)><span>Free delivery</span></label>
                    </div>
                </details>
                @if ($facetSizes->isNotEmpty())
                    <details class="dd dd--hm"><summary>Size</summary>
                        <div class="dd__panel dd__panel--chips">
                            @foreach ($facetSizes as $size)
                                <label class="chip {{ in_array($size, $activeSizes, true) ? 'is-active' : '' }}"><input type="checkbox" name="size[]" value="{{ $size }}" hidden @checked(in_array($size, $activeSizes, true))>{{ $size }}</label>
                            @endforeach
                        </div>
                    </details>
                @endif
                <details class="dd dd--hm"><summary>Price</summary>
                    <div class="dd__panel">
                        <label><input type="radio" name="price" value="" @checked(! $price)><span>Any price</span></label>
                        <label><input type="radio" name="price" value="u2000" @checked($price === 'u2000')><span>Under ৳2,000</span></label>
                        <label><input type="radio" name="price" value="m2000" @checked($price === 'm2000')><span>৳2,000 – ৳5,000</span></label>
                        <label><input type="radio" name="price" value="o5000" @checked($price === 'o5000')><span>Over ৳5,000</span></label>
                    </div>
                </details>
                <details class="dd"><summary>Sort</summary>
                    <div class="dd__panel">
                        <label><input type="radio" name="sort" value="new" @checked($sort === 'new')><span>Newest</span></label>
                        <label><input type="radio" name="sort" value="pop" @checked($sort === 'pop')><span>Best selling</span></label>
                        <label><input type="radio" name="sort" value="lo" @checked($sort === 'lo')><span>Price: low to high</span></label>
                        <label><input type="radio" name="sort" value="hi" @checked($sort === 'hi')><span>Price: high to low</span></label>
                    </div>
                </details>
            </div>
            @if (! empty($f['search']))<input type="hidden" name="q" value="{{ $f['search'] }}">@endif
            <noscript><button class="btn btn--sm" type="submit">Apply</button></noscript>
        </form>
    @endunless

    <div id="shop-results">
        @if ($products->isNotEmpty())
            <div class="grid-2 plist" id="shop-grid">
                @include('frontend.layouts.product_items', ['products' => $products])
            </div>
            <div class="pager pager--col" data-infinite data-total="{{ $total }}" data-shown="{{ $shown }}" @if ($products->hasMorePages()) data-next="{{ $products->nextPageUrl() }}" @endif>
                <p class="count">Showing 1 – {{ $shown }} of {{ $total }} items</p>
                <span class="count-bar"><i style="width:{{ $total ? round($shown / $total * 100) : 100 }}%"></i></span>
                <span class="spin" aria-hidden="true"></span>
                @if ($products->hasMorePages())
                    <a class="btn btn--ghost" href="{{ $products->nextPageUrl() }}" data-more>Load more</a>
                @endif
            </div>
        @else
            <div class="lr-empty">
                <h2>Nothing matches your search</h2>
                <p>Try removing a filter or searching for something else.</p>
                <a class="btn" href="{{ $baseUrl }}">{{ $isSearch ? 'Browse all products' : 'Clear filters' }}</a>
            </div>
        @endif
    </div>
@endsection
