@extends('frontend.dashboard')

@section('frontend_title', 'Order placed | '.$setting('store_name'))
@section('frontend_description', 'Your order has been placed.')
@section('page', 'success')
@section('main_class', 'co')

@php
    $tk = fn (float $n) => '৳'.number_format($n, floor($n) == $n ? 0 : 2);
    $closed = $order->isFinal();
@endphp

@section('frontend_contents')
    <header class="ph"><h1>Thank you, {{ \Illuminate\Support\Str::before($order->name, ' ') }}!</h1><p>Your order is placed.</p></header>
    <div class="co-wrap">
        <ol class="co-steps"><li class="is-done"><i>✓</i>Cart</li><li class="is-done"><i>✓</i>Checkout</li><li class="is-on"><i>3</i>Done</li></ol>

        <section class="co-card co-done">
            <h2>Order {{ $order->number }}</h2>
            <p>We sent a confirmation to {{ $order->email }} and will text {{ $order->phone }} when your order ships.</p>
            <button type="button" class="co-add" data-copy="{{ $order->number }}">Copy order number</button>
        </section>

        @if (session('new_account') && ! auth()->check())
            <section class="co-card">
                <h2 class="co-title">Your account is ready</h2>
                <p>Sign in with <b>{{ $order->phone }}</b> and the password <b>{{ \App\Services\CheckoutService::startingPassword($order->phone) }}</b> to see all your orders. You can change it after signing in.</p>
                <a class="co-btn" href="{{ route('login') }}">Sign in</a>
            </section>
        @endif

        <div class="co-grid">
            <div class="co-left">
                <section class="co-card">
                    <h2 class="co-title">Order summary</h2>
                    <div class="co-items">
                        @foreach ($order->items as $item)
                            <div class="co-item">
                                <img src="{{ $item->image }}" alt="{{ $item->name }}" width="96" height="128">
                                <div><b>{{ $item->name }}</b><small>{{ $item->variant_label ? $item->variant_label.' · ' : '' }}Qty {{ $item->quantity }}</small></div>
                                <strong>{{ $tk($item->line_total) }}</strong>
                            </div>
                        @endforeach
                    </div>
                    <div class="co-row"><span>Subtotal</span><b>{{ $tk($order->subtotal) }}</b></div>
                    @if ($order->coupon_code)
                        <div class="co-row is-save"><span>Coupon {{ $order->coupon_code }}</span><b>{{ $order->discount > 0 ? '-'.$tk($order->discount) : 'Free delivery' }}</b></div>
                    @endif
                    <div class="co-row"><span>Delivery</span><b>{{ $order->delivery_fee > 0 ? $tk($order->delivery_fee) : 'Free' }}</b></div>
                    <hr>
                    <div class="co-row co-total"><span>Total</span><b>{{ $tk($order->total) }}</b></div>
                </section>
                @if ($closed)
                    <p class="lr-flash is-err">This order was {{ strtolower($order->status_label) }}.</p>
                @endif
            </div>
            <aside class="co-card co-sum">
                <h2>Delivering to</h2>
                <address class="lr-address"><b>{{ $order->name }}</b><br>{{ $order->address }}, {{ $order->area }}, {{ $order->district }}<br>{{ $order->phone }}</address>
                @if ($order->note)<p class="co-note">Note: {{ $order->note }}</p>@endif
                <p class="co-note"><b>Estimated delivery:</b> {{ $order->zone_label }}@if ($order->delivery_time), within {{ $order->delivery_time }}@endif</p>
                <hr>
                <h2>Payment</h2>
                <p><b>{{ $order->payment_label }}</b></p>
                <p class="co-note">{{ $order->payment_status === 'paid' ? 'Paid in full. Thank you!' : 'Please pay '.$tk($order->total).' in cash on delivery.' }}</p>
                <a class="co-btn" href="{{ route('shop') }}">Continue shopping</a>
                <a class="u-link" href="{{ route('checkout.invoice', $order->number) }}" target="_blank" rel="noopener">View invoice</a>
            </aside>
        </div>
    </div>
@endsection
