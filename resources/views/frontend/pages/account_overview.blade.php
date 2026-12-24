@extends('frontend.layouts.account')

@section('frontend_title', 'My account | '.$setting('store_name'))
@section('account_title', 'My account')
@section('account_sub', 'Hello, '.\Illuminate\Support\Str::before($user->name, ' ').'. Here is what is going on with your orders.')

@php $tk = fn (float $n) => '৳'.number_format($n, floor($n) == $n ? 0 : 2); @endphp

@section('account_body')
    <div class="acct-stats">
        <a class="box" href="{{ route('account.orders') }}"><small>Total orders</small><b>{{ $orderCount }}</b></a>
        <a class="box" href="{{ route('account.orders') }}"><small>On the way</small><b>{{ $activeCount }}</b></a>
        <div class="box"><small>Total spent</small><b>{{ $tk($spent) }}</b></div>
        <a class="box" href="{{ route('account.wishlist') }}"><small>Wishlist</small><b>{{ $wishlistCount }}</b></a>
    </div>

    <section class="box acct-card" aria-labelledby="h-recent">
        <div class="acct-head"><h2 id="h-recent">Recent orders</h2>@if ($orderCount)<a href="{{ route('account.orders') }}">View all</a>@endif</div>
        @forelse ($recentOrders as $order)
            <a class="acct-row" href="{{ route('account.orders.show', $order->number) }}">
                <span><b>{{ $order->number }}</b><small>{{ $order->created_at->timezone(\App\Models\Setting::tz())->format('d M Y') }} · {{ $order->items->sum('quantity') }} item(s)</small></span>
                <span><b>{{ $tk($order->total) }}</b> <span class="acct-badge" data-status="{{ $order->status }}">{{ $order->status_label }}</span></span>
            </a>
        @empty
            <p>You have not placed an order with this mobile number yet.</p>
            <a class="btn" href="{{ route('shop') }}">Start shopping</a>
        @endforelse
    </section>

    <div class="g g2">
        <section class="box acct-card" aria-labelledby="h-me">
            <h2 id="h-me">Your details</h2>
            <p><b>{{ $user->name }}</b></p>
            <p>{{ $user->phone ?: 'No mobile number yet' }}</p>
            <p>{{ $user->email ?: 'No email yet' }}</p>
            <a href="{{ route('account.profile') }}">Edit details</a>
        </section>
        <section class="box acct-card" aria-labelledby="h-addr">
            <h2 id="h-addr">Default address</h2>
            @if ($address)
                <p><b>{{ $address->name }}</b> <span class="acct-badge" data-status="info">{{ $address->label }}</span></p>
                <p>{{ $address->full_address }}</p>
                <p>{{ $address->phone }}</p>
            @else
                <p>We save your address after your first order.</p>
            @endif
            <a href="{{ route('account.addresses') }}">Manage addresses</a>
        </section>
    </div>
@endsection
