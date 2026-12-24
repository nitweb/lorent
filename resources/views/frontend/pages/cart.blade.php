@extends('frontend.dashboard')

@section('frontend_title', 'Shopping Cart | '.$setting('store_name'))
@section('frontend_description', 'Review your items, pick a delivery area and apply a coupon.')
@section('page', 'cart')
@section('main_class', 'co')

@section('frontend_contents')
    <header class="ph"><h1>Shopping Cart</h1><p>Review your items, pick a delivery area and apply a coupon.</p></header>
    <div class="co-wrap">
        <ol class="co-steps"><li class="is-on" data-step="1"><i>1</i>Cart</li><li data-step="2"><i>2</i>Checkout</li><li data-step="3"><i>3</i>Done</li></ol>
        <div class="co-head"><h2>Your items <small data-co-count></small></h2><a href="{{ route('shop') }}">Continue shopping</a></div>
        <div class="co-grid">
            <div class="co-items" data-co-items><noscript><p>Please turn on JavaScript to manage your cart.</p></noscript></div>
            <aside class="co-card co-sum">
                <h2>Order summary</h2>
                <fieldset>
                    <legend>Delivery area</legend>
                    @foreach ($cartSummary['zones'] as $zone)
                        <label class="co-zone"><input type="radio" name="zone" value="{{ $zone['key'] }}" @checked($cartSummary['shipping']['zone'] === $zone['key'])><span><b>{{ $zone['label'] }}</b>@if ($zone['time'])<small>Arrives in {{ $zone['time'] }}</small>@endif</span><em>৳{{ number_format($zone['fee']) }}</em></label>
                    @endforeach
                </fieldset>
                <div class="co-coupon">
                    <label for="coupon">Coupon code</label>
                    <div><input id="coupon" placeholder="ENTER COUPON CODE" autocomplete="off"><button type="button" id="applyCoupon">Apply</button></div>
                    <small id="couponMsg" aria-live="polite"></small>
                </div>
                <hr>
                <div class="co-row"><span>Subtotal</span><b data-co="sub"></b></div>
                <div class="co-row is-save" data-co-row="save"><span>Product discounts</span><b data-co="save"></b></div>
                <div class="co-row is-save" data-co-row="coupon"><span>Coupon</span><b data-co="coupon"></b></div>
                <div class="co-row"><span>Delivery</span><b data-co="fee"></b></div>
                <hr>
                <div class="co-row co-total"><span>Total</span><b data-co="total"></b></div>
                <p class="co-free" data-co="free"></p>
                <a class="co-btn" data-co-go href="{{ $cartSummary['checkout_url'] }}">Proceed to checkout</a>
            </aside>
        </div>

        @if ($recommended->isNotEmpty())
            <h2 class="co-title co-also">You may also like</h2>
            <div class="co-products">
                @foreach ($recommended as $product)
                    @include('frontend.layouts.product_card', ['product' => $product, 'withActions' => true])
                @endforeach
            </div>
        @endif
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/frontend/js/lorent/checkout.js') }}?v=4" defer></script>
@endpush
