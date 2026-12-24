@php
    $drawerLogo = $setting('logo_header') ? asset($setting('logo_header')) : asset('assets/frontend/images/lorent/logo.png');
@endphp
<div class="overlay" id="overlay"></div>
<aside class="drawer" id="drawer" aria-label="Menu">
    <div class="drawer__head">
        <a class="logo" href="{{ route('home') }}"><img src="{{ $drawerLogo }}" alt="{{ $setting('store_name') }}" width="800" height="155"></a>
        <button class="icon-btn" type="button" data-close aria-label="Close menu"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg></button>
    </div>
    <div class="drawer__body">
        @foreach ($menuCategories as $root)
            @if ($root->children->isNotEmpty())
                <details class="acc">
                    <summary>{{ $root->name }}</summary>
                    <ul>
                        <li><a href="{{ $root->url }}"><b>All {{ $root->name }}</b></a></li>
                        @foreach ($root->children as $child)
                            <li><a href="{{ $child->url }}">{{ $child->name }}</a></li>
                        @endforeach
                    </ul>
                </details>
            @else
                <details class="acc"><summary>{{ $root->name }}</summary><ul><li><a href="{{ $root->url }}"><b>All {{ $root->name }}</b></a></li></ul></details>
            @endif
        @endforeach
        <div class="drawer__links">
            <a href="{{ route('shop', ['onsale' => 1]) }}">Sale</a>
            <a href="{{ route('about.show') }}">About</a>
            <a href="{{ route('contact.show') }}">Contact</a>
            <a href="{{ route('track.show') }}">Track order</a>
            @auth
                <a href="{{ route('account.index') }}">My account</a>
            @else
                <a href="{{ route('login') }}">Login</a>
            @endauth
        </div>
    </div>
</aside>
