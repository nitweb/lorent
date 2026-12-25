@php
    $headerLogo = $setting('logo_header') ? asset($setting('logo_header')) : asset('assets/frontend/images/lorent/logo.png');
@endphp
<div class="topbar">
    <div class="topbar__l">
        <span>English</span>
        @if ($setting('support_email'))<a href="mailto:{{ $setting('support_email') }}">{{ $setting('support_email') }}</a>@endif
        <a href="{{ route('contact.show') }}">Contact</a>
    </div>
    <div class="topbar__r"><span>{{ $setting('announcement') ?: 'Deliver to:' }} @unless ($setting('announcement'))<b>Bangladesh</b>@endunless</span></div>
</div>
<header class="header">
    <div class="header__l">
        <button class="icon-btn" type="button" data-open-drawer aria-label="Open menu"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg></button>
    </div>
    <a class="logo" href="{{ route('home') }}" aria-label="{{ $setting('store_name') }} home"><img src="{{ $headerLogo }}" alt="{{ $setting('store_name') }}" width="800" height="155"></a>
    <nav class="nav-inline" aria-label="Main">
        @foreach ($navCategories as $root)
            @php
                $leaves = $root->children->filter(fn ($c) => $c->children->isEmpty());
                $groups = $root->children->filter(fn ($c) => $c->children->isNotEmpty())->take(2);
                $cards = $root->children->filter(fn ($c) => $c->image_url)->take(2);
            @endphp
            <div class="nv">
                <a href="{{ $root->url }}">{{ $root->name }}</a>
                @if ($root->children->isNotEmpty())
                    <div class="mega"><div class="mega__in">
                        <div class="mega__intro"><h3>{{ $root->name }}</h3><a href="{{ $root->url }}">Shop all {{ \Illuminate\Support\Str::lower($root->name) }}</a></div>
                        @if ($leaves->isNotEmpty())
                            <div><h4>Categories</h4>@foreach ($leaves->take(8) as $leaf)<a href="{{ $leaf->url }}">{{ $leaf->name }}</a>@endforeach</div>
                        @endif
                        @foreach ($groups as $group)
                            <div><h4>{{ $group->name }}</h4>@foreach ($group->children->take(8) as $sub)<a href="{{ $sub->url }}">{{ $sub->name }}</a>@endforeach</div>
                        @endforeach
                        @if ($cards->isNotEmpty())
                            <div class="mega__cards">@foreach ($cards as $card)<a class="mega__card" href="{{ $card->url }}"><img src="{{ $card->image_url }}" alt="" loading="lazy"><span>{{ $card->name }}</span></a>@endforeach</div>
                        @endif
                    </div></div>
                @endif
            </div>
        @endforeach
        <a href="{{ route('shop', ['onsale' => 1]) }}">Sale</a>
    </nav>
    <div class="header__r">
        <button class="icon-btn" type="button" data-open-search aria-label="Search"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6.5"/><path d="m20 20-4.2-4.2"/></svg></button>
        <a class="icon-btn" href="{{ auth()->check() ? route('account.index') : route('login') }}" aria-label="My account">@auth<img class="header-avatar" src="{{ auth()->user()->avatarUrl() }}" alt="" width="30" height="30">@else<svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>@endauth</a>
        <a class="icon-btn desk-only" href="{{ route('account.wishlist') }}" aria-label="Wishlist"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10z"/></svg></a>
        <a class="icon-btn desk-only" href="{{ route('cart.index') }}" aria-label="Shopping bag" data-desk-bag><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 8h12l1 12H5L6 8z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/></svg><span class="badge" data-bag-count hidden>0</span></a>
    </div>
</header>
