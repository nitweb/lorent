@foreach ($categorySections as $section)
    <section class="block" aria-labelledby="h-sec-{{ $section['category']->id }}">
        <div class="block__head"><h2 id="h-sec-{{ $section['category']->id }}">{{ $section['category']->name }}</h2><a class="u-link" href="{{ $section['category']->url }}">Explore All</a></div>
        @include('frontend.home.product_rail', ['products' => $section['products']])
    </section>
@endforeach
