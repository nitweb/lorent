<div class="rail-wrap">
    <button class="arrow arrow--prev" type="button" data-rail-prev aria-label="Previous">‹</button>
    <div class="rail rail--products" data-rail>
        @foreach ($products as $product)
            @include('frontend.layouts.product_card', ['product' => $product])
        @endforeach
    </div>
    <button class="arrow arrow--next" type="button" data-rail-next aria-label="Next">›</button>
</div>
