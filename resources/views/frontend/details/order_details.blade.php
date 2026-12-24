@extends('frontend.layouts.account')

@section('frontend_title', 'Order '.$order->number.' | '.$setting('store_name'))
@section('account_title', 'Order '.$order->number)
@section('account_sub', 'Placed on '.$order->created_at->timezone(\App\Models\Setting::tz())->format('d M Y, h:i A'))

@php $tk = fn (float $n) => '৳'.number_format($n, floor($n) == $n ? 0 : 2); @endphp

@section('account_body')
    <section class="box acct-card" aria-labelledby="h-status">
        <div class="acct-head"><h2 id="h-status">Status</h2><span class="acct-badge" data-status="{{ $order->status }}">{{ $order->status_label }}</span></div>
        <ol class="acct-events">
            @foreach ($order->events->reverse() as $event)
                <li @class(['now' => $loop->first])>
                    <b>{{ \App\Models\Order::STATUSES[$event->status] ?? ucfirst($event->status) }}</b>
                    <small>{{ \Illuminate\Support\Carbon::parse($event->created_at)->timezone(\App\Models\Setting::tz())->format('d M Y, h:i A') }}@if ($event->note) · {{ $event->note }}@endif</small>
                </li>
            @endforeach
        </ol>
        @if ($order->courier_label || $order->tracking_id)
            <p>Courier: <b>{{ $order->courier_label ?: 'Not assigned yet' }}</b>@if ($order->tracking_id) · Tracking ID: <b>{{ $order->tracking_id }}</b>@endif</p>
        @endif
        <div class="acct-actions">
            <a class="btn btn--line" href="{{ route('track.show') }}">Track this order</a>
            <form method="post" action="{{ route('account.orders.reorder', $order->number) }}">@csrf<button class="btn" type="submit">Order again</button></form>
        </div>
    </section>

    <section class="box acct-card" aria-labelledby="h-items">
        <h2 id="h-items">Items</h2>
        <ul class="acct-lines">
            @foreach ($order->items as $item)
                <li>
                    <img src="{{ $item->image }}" alt="{{ $item->name }}" width="64" height="64" loading="lazy">
                    <div>
                        @if ($item->product)<a href="{{ $item->product->url }}"><b>{{ $item->name }}</b></a>@else<b>{{ $item->name }}</b>@endif
                        <small>{{ $item->variant_label ? $item->variant_label.' · ' : '' }}Qty {{ $item->quantity }} × {{ $tk($item->unit_price) }}</small>
                    </div>
                    <b>{{ $tk($item->line_total) }}</b>
                </li>
            @endforeach
        </ul>
        <dl class="acct-sum">
            <div><dt>Subtotal</dt><dd>{{ $tk($order->subtotal) }}</dd></div>
            @if ($order->discount > 0)<div><dt>Coupon {{ $order->coupon_code }}</dt><dd>-{{ $tk($order->discount) }}</dd></div>@endif
            <div><dt>Delivery ({{ $order->zone_label }})</dt><dd>{{ $order->delivery_fee > 0 ? $tk($order->delivery_fee) : 'Free' }}</dd></div>
            <div class="total"><dt>Total</dt><dd>{{ $tk($order->total) }}</dd></div>
        </dl>
    </section>

    <div class="g g2">
        <section class="box acct-card" aria-labelledby="h-ship">
            <h2 id="h-ship">Delivery address</h2>
            <dl class="acct-info">
                <div><dt>Name</dt><dd>{{ $order->name }}</dd></div>
                <div><dt>Mobile</dt><dd>{{ $order->phone }}</dd></div>
                <div><dt>Address</dt><dd>{{ $order->full_address }}</dd></div>
                @if ($order->note)<div><dt>Note</dt><dd>{{ $order->note }}</dd></div>@endif
            </dl>
        </section>
        <section class="box acct-card" aria-labelledby="h-pay">
            <h2 id="h-pay">Payment</h2>
            <dl class="acct-info">
                <div><dt>Method</dt><dd>{{ $order->payment_label }}</dd></div>
                <div><dt>Status</dt><dd><span class="acct-badge" data-status="{{ $order->payment_status === 'paid' ? 'delivered' : 'pending' }}">{{ ucfirst($order->payment_status) }}</span></dd></div>
                <div><dt>Total</dt><dd>{{ $tk($order->total) }}</dd></div>
            </dl>
        </section>
    </div>
@endsection
