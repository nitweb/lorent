@if ($featuredProducts->isNotEmpty())
    <section class="block" aria-labelledby="h-featured">
        <div class="block__head"><h2 id="h-featured">Featured Products</h2><a class="u-link" href="{{ route('shop') }}">Explore All</a></div>
        @include('frontend.home.product_rail', ['products' => $featuredProducts])
    </section>
@endif
