@extends('frontend.dashboard')

@section('frontend_title', 'Order placed | '.$setting('store_name'))
@section('frontend_description', 'Your order has been placed.')
@section('page', 'success')
@section('main_class', 'co')

@php
    $tk = fn (float $n) => '৳'.number_format($n, floor($n) == $n ? 0 : 2);
    $closed = $order->isFinal();
    $days = (int) \Illuminate\Support\Str::of((string) $order->delivery_time)->matchAll('/\d+/')->last();
    $phone = $setting('phone');
    $steps = [
        ['Order received', 'We have your order and are confirming it.'],
        ['Packed', 'Your items are checked and packed.'],
        ['On the way', 'Our courier is bringing it to you.'],
        ['Delivered', 'Enjoy! Returns are open for 7 days.'],
    ];
@endphp

@section('frontend_contents')
    <header class="ph os-hero">
        <span class="os-check" aria-hidden="true">✓</span>
        <h1>Thank you, {{ \Illuminate\Support\Str::before($order->name, ' ') }}! Your order is placed.</h1>
        <p>We sent a confirmation to {{ $order->email }} and will text {{ $order->phone }}<br>when your order ships.</p>
        <div class="os-number"><span>Order number</span><b>{{ $order->number }}</b><button type="button" data-copy="{{ $order->number }}">Copy</button></div>
    </header>
    <div class="co-wrap">
        <ol class="co-steps"><li class="is-done"><i>✓</i>Cart</li><li class="is-done"><i>✓</i>Checkout</li><li class="is-on"><i>3</i>Done</li></ol>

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
                    @foreach ($order->items as $item)
                        <div class="os-item">
                            <img src="{{ $item->image }}" alt="{{ $item->name }}" width="64" height="64">
                            <div><b>{{ $item->name }}</b><small>{{ $item->variant_label ? $item->variant_label.' · ' : '' }}Qty {{ $item->quantity }}</small></div>
                            <strong>{{ $tk($item->line_total) }}</strong>
                        </div>
                    @endforeach
                    <div class="os-totals">
                        <div class="co-row"><span>Subtotal</span><b>{{ $tk($order->subtotal) }}</b></div>
                        @if ($order->coupon_code)
                            <div class="co-row is-save"><span>Coupon {{ $order->coupon_code }}</span><b>{{ $order->discount > 0 ? '-'.$tk($order->discount) : 'Free delivery' }}</b></div>
                        @endif
                        <div class="co-row"><span>Delivery</span><b>{{ $order->delivery_fee > 0 ? $tk($order->delivery_fee) : 'Free' }}</b></div>
                        <hr>
                        <div class="co-row co-total"><span>Total</span><b>{{ $tk($order->total) }}</b></div>
                    </div>
                </section>
                @if ($closed)
                    <p class="lr-flash is-err">This order was {{ strtolower($order->status_label) }}.</p>
                @else
                    <section class="co-card">
                        <h2 class="co-title">What happens next</h2>
                        <ol class="os-next">
                            @foreach ($steps as [$title, $text])
                                <li @class(['is-on' => $loop->first])><i>{{ $loop->iteration }}</i><span><b>{{ $title }}</b><small>{{ $text }}</small></span></li>
                            @endforeach
                        </ol>
                    </section>
                @endif
            </div>
            <aside class="os-side">
                <section class="co-card">
                    <h2>Delivering to</h2>
                    <address><b>{{ $order->name }}</b><br>{{ $order->address }}, {{ $order->location }}<br>{{ $order->phone }}</address>
                    @if ($order->note)<p class="os-muted">Note: {{ $order->note }}</p>@endif
                    <p class="co-note"><b>Estimated delivery</b><br>{{ $order->zone_label }}@if ($order->delivery_time), within {{ $order->delivery_time }}@endif @if ($days && $order->created_at) (by {{ $order->created_at->addDays($days)->format('D, j M') }})@endif</p>
                </section>
                <section class="co-card">
                    <h2>Payment</h2>
                    <p><b>{{ $order->payment_label }}</b></p>
                    <p class="os-muted">{{ $order->payment_status === 'paid' ? 'Paid in full. Thank you!' : 'Please pay '.$tk($order->total).' in cash on delivery.' }}</p>
                </section>
                <a class="co-btn" href="{{ route('shop') }}">Continue shopping</a>
                <a class="os-invoice" href="{{ route('checkout.invoice', $order->number) }}" target="_blank" rel="noopener">View invoice</a>
                @if ($phone)<p class="os-help">Need help? Call <a href="tel:{{ $phone }}">{{ $phone }}</a>.</p>@endif
            </aside>
        </div>
    </div>
@endsection
