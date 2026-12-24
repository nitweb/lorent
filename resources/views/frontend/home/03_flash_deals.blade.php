@if ($flashDeal && $flashProducts->isNotEmpty())
    <section class="block" aria-labelledby="h-flash">
        <div class="block__head">
            <h2 id="h-flash">Flash Deals</h2>
            <span class="lr-head-side">
                @if ($flashDeal->show_countdown)
                    @include('frontend.layouts.flash_countdown', ['end' => $flashDeal->windowAt()[1]])
                @endif
                <a class="u-link" href="{{ route('flash-deals') }}">View all</a>
            </span>
        </div>
        @include('frontend.home.product_rail', ['products' => $flashProducts])
    </section>
@endif
