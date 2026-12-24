@extends('frontend.dashboard')

@section('frontend_title', 'Flash deals | '.$setting('store_name'))
@section('frontend_description', 'Limited-time prices on selected products. Grab them before the timer runs out.')
@section('page', 'flash-deals')

@section('frontend_contents')
    <header class="ph"><h1>Flash deals</h1><p>Limited-time prices on selected products. Grab them before the timer runs out.</p></header>
    <div class="w">
        @forelse ($sections as $section)
            <section class="block" aria-labelledby="h-deal-{{ $section['deal']->id }}">
                <div class="block__head">
                    <h2 id="h-deal-{{ $section['deal']->id }}">{{ $section['deal']->title }}</h2>
                    @if ($section['deal']->show_countdown)
                        @include('frontend.layouts.flash_countdown', ['end' => $section['end']])
                    @endif
                </div>
                <div class="grid-2 plist">
                    @foreach ($section['products'] as $product)
                        @include('frontend.layouts.product_card', ['product' => $product])
                    @endforeach
                </div>
            </section>
        @empty
            <div class="lr-empty"><h2>No flash deals right now</h2><p>New deals drop regularly. Meanwhile, have a look at everything else.</p><a class="btn" href="{{ route('shop') }}">Browse the shop</a></div>
        @endforelse

        @if ($upcoming->isNotEmpty())
            <section class="block">
                <div class="block__head"><h2>Coming up</h2></div>
                <div class="g g3">
                    @foreach ($upcoming as $deal)
                        <div class="box g"><h3>{{ $deal->title }}</h3><p>Starts {{ $deal->nextStart()->format('D, d M · g:i A') }}</p></div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
