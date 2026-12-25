@extends('frontend.layouts.account')

@section('frontend_title', 'My Wishlist | '.$setting('store_name'))
@section('page', 'wishlist')
@section('account_title', 'My Wishlist')
@section('account_sub')
<span data-wl-count>{{ $products->count() }}</span> {{ \Illuminate\Support\Str::plural('item', $products->count()) }} saved
@endsection

@section('account_body')
    @if ($products->isNotEmpty())
        <div class="grid-2" data-wishlist-grid>
            @include('frontend.layouts.product_items', ['products' => $products])
        </div>
    @endif
    <div class="lr-empty" data-wl-empty @if ($products->isNotEmpty()) hidden @endif>
        <h2>Your wishlist is empty</h2>
        <p>Tap the heart on any product to save it here.</p>
        <a class="btn" href="{{ route('shop') }}">Start shopping</a>
    </div>
@endsection
