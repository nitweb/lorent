@extends('frontend.dashboard')

@section('page', 'account')

@php
    $accountNav = [
        ['account.index', 'Overview', 'account.index'],
        ['account.orders', 'My orders', 'account.orders*'],
        ['account.wishlist', 'Wishlist', 'account.wishlist'],
        ['account.addresses', 'Saved addresses', 'account.addresses*'],
        ['account.profile', 'Profile & password', 'account.profile'],
    ];
@endphp

@section('frontend_contents')
    <header class="ph"><h1>@yield('account_title', 'My account')</h1><p>@yield('account_sub', 'Manage your orders, addresses and wishlist.')</p></header>
    <div class="w">
        <div class="acct">
            <nav class="box acct__nav" aria-label="Account">
                @foreach ($accountNav as [$route, $label, $pattern])
                    <a href="{{ route($route) }}" @if (request()->routeIs($pattern)) aria-current="page" class="on" @endif>{{ $label }}</a>
                @endforeach
                <form method="post" action="{{ route('logout') }}">@csrf<button type="submit">Sign out</button></form>
            </nav>
            <div class="acct__main">
                @yield('account_body')
            </div>
        </div>
    </div>
@endsection
