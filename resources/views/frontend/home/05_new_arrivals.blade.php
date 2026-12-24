@if ($newProducts->isNotEmpty())
    <section class="block" aria-labelledby="h-new">
        <div class="block__head"><h2 id="h-new">New Arrivals</h2><a class="u-link" href="{{ route('shop', ['sort' => 'new']) }}">Explore All</a></div>
        @include('frontend.home.product_rail', ['products' => $newProducts])
    </section>
@endif
