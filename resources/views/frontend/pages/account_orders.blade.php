@extends('frontend.layouts.account')

@section('frontend_title', 'My orders | '.$setting('store_name'))
@section('account_title', 'My orders')
@section('account_sub', 'Every order placed with your mobile number.')

@php
    $tk = fn (float $n) => '৳'.number_format($n, floor($n) == $n ? 0 : 2);
    $filters = ['' => 'All'] + \App\Models\Order::STATUSES;
@endphp

@section('account_body')
    <nav class="acct-chips" aria-label="Filter orders">
        @foreach ($filters as $key => $label)
            <a href="{{ route('account.orders', $key === '' ? [] : ['status' => $key]) }}" @class(['on' => $status === $key])>{{ $label }}</a>
        @endforeach
    </nav>

    @forelse ($orders as $order)
        <article class="box acct-card">
            <div class="acct-head">
                <div><a href="{{ route('account.orders.show', $order->number) }}"><b>{{ $order->number }}</b></a><small>{{ $order->created_at->timezone(\App\Models\Setting::tz())->format('d M Y, h:i A') }}</small></div>
                <span class="acct-badge" data-status="{{ $order->status }}">{{ $order->status_label }}</span>
            </div>
            <ul class="acct-thumbs">
                @foreach ($order->items->take(5) as $item)
                    <li><img src="{{ $item->image }}" alt="{{ $item->name }}" title="{{ $item->name }}" width="56" height="56" loading="lazy"></li>
                @endforeach
                @if ($order->items->count() > 5)<li class="more">+{{ $order->items->count() - 5 }}</li>@endif
            </ul>
            <div class="acct-head">
                <p>{{ $order->items->sum('quantity') }} item(s) · <b>{{ $tk($order->total) }}</b></p>
                <div class="acct-actions">
                    <a class="btn btn--line" href="{{ route('account.orders.show', $order->number) }}">View details</a>
                    <form method="post" action="{{ route('account.orders.reorder', $order->number) }}">@csrf<button class="btn" type="submit">Order again</button></form>
                </div>
            </div>
        </article>
    @empty
        <div class="lr-empty"><h2>No orders found</h2><p>When you place an order it will show up here.</p><a class="btn" href="{{ route('shop') }}">Start shopping</a></div>
    @endforelse

    @if ($orders->hasPages())
        <div class="acct-pager">
            @if ($orders->onFirstPage())<span>Previous</span>@else<a href="{{ $orders->previousPageUrl() }}">Previous</a>@endif
            <b>Page {{ $orders->currentPage() }} of {{ $orders->lastPage() }}</b>
            @if ($orders->hasMorePages())<a href="{{ $orders->nextPageUrl() }}">Next</a>@else<span>Next</span>@endif
        </div>
    @endif
@endsection
