@extends('frontend.dashboard')

@section('frontend_title', 'My Wishlist | '.$setting('store_name'))
@section('page', 'wishlist')

@section('frontend_contents')
    <header class="ph"><h1>My Wishlist</h1><p><span data-wl-count>{{ $products->count() }}</span> {{ \Illuminate\Support\Str::plural('item', $products->count()) }} saved</p></header>
    <div class="w">
        @if ($products->isNotEmpty())
            <div class="grid-2 plist" data-wishlist-grid>
                @include('frontend.layouts.product_items', ['products' => $products])
            </div>
        @endif
        <div class="lr-empty" data-wl-empty @if ($products->isNotEmpty()) hidden @endif>
            <h2>Your wishlist is empty</h2>
            <p>Tap the heart on any product to save it here.</p>
            <a class="btn" href="{{ route('shop') }}">Start shopping</a>
        </div>
    </div>
@endsection
