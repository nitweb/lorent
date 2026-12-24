@extends('frontend.dashboard')

@section('frontend_title', 'Track order | '.$setting('store_name'))
@section('frontend_description', 'Track your order with your order number and mobile number.')
@section('page', 'track')

@php
    $steps = [
        ['Order placed', 'We received your order.'],
        ['Confirmed', 'Your order is confirmed and being packed.'],
        ['Shipped', 'Your package is on the way.'],
        ['Out for delivery', 'Our rider will call you soon.'],
        ['Delivered', 'Package delivered. Enjoy!'],
    ];
    $stepStatus = ['pending', 'processing', 'shipped', 'out_for_delivery', 'delivered'];
    $current = $order ? match ($order->status) {
        'pending' => 0, 'processing' => 1, 'shipped' => 2, 'out_for_delivery' => 3, 'delivered' => 4, default => 0,
    } : 0;
    $closed = $order?->isFinal();
    $stamps = $order ? $order->events->groupBy('status')->map(fn ($events) => $events->first()->created_at) : collect();
@endphp

@section('frontend_contents')
    <header class="ph"><h1>Track order</h1><p>Enter your order number and mobile number to see where your package is.</p></header>
    <div class="w">
        <form id="track-form" class="box g lr-narrow" method="post" action="{{ route('track.lookup') }}">
            @csrf
            <div class="field"><label for="t-no">Order number</label><input id="t-no" name="order_number" required placeholder="e.g. NM-10001" autocomplete="off" value="{{ old('order_number') }}">@error('order_number')<small class="field__err">{{ $message }}</small>@enderror</div>
            <div class="field"><label for="t-phone">Mobile number</label><input id="t-phone" name="phone" type="tel" required placeholder="01XXXXXXXXX" inputmode="numeric" autocomplete="tel" value="{{ old('phone') }}">@error('phone')<small class="field__err">{{ $message }}</small>@enderror</div>
            <button class="btn" type="submit">Track order</button>
        </form>

        @if ($order)
            <section id="track-result" class="box g lr-narrow" aria-live="polite">
                <p class="lr-sub">Order number</p>
                <h2>{{ $order->number }}</h2>
                <p>{{ $order->zone_label }} delivery{{ $order->delivery_time ? ', within '.$order->delivery_time : '' }}.</p>
                <span class="tag">{{ $closed ? $order->status_label : $steps[$current][0] }}</span>
                @if ($closed)
                    <p>This order was {{ strtolower($order->status_label) }}. Please contact support if you need help.</p>
                @else
                    <ol class="lr-steps">
                        @foreach ($steps as $i => [$title, $text])
                            @php
                                $done = $i < $current || $current === 4;
                                $stamp = $stamps->get($stepStatus[$i]);
                            @endphp
                            <li class="{{ $done ? 'is-done' : ($i === $current ? 'is-now' : '') }}">
                                <b>{{ $title }}</b>
                                <span>{{ $text }}@if ($stamp) · {{ $stamp->copy()->timezone(\App\Models\Setting::tz())->format('d M, h:i A') }}@endif</span>
                            </li>
                        @endforeach
                    </ol>
                @endif
                <p>Need help? {{ $setting('phone') }}</p>
            </section>
        @elseif ($searched)
            <section id="track-none" class="box g lr-narrow" aria-live="polite">
                <h2>We could not find that order</h2>
                <p>Check the order number and mobile number and try again, or <a href="{{ route('contact.show') }}">contact support</a>.</p>
            </section>
        @endif
    </div>
@endsection
