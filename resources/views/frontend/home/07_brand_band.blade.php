<section class="brands">
    <h2>Why {{ $setting('store_name') }}</h2>
    <div class="rail rail--brands" data-rail>
        <article class="brand-card"><span class="logo"><img src="{{ $setting('logo_header') ? asset($setting('logo_header')) : asset('assets/frontend/images/lorent/logo.png') }}" alt="{{ $setting('store_name') }}" width="800" height="155"></span><p>{{ $setting('meta_description') ?: 'Fashion and lifestyle essentials, delivered across Bangladesh.' }}</p><b><a href="{{ route('about.show') }}">Our Story</a></b></article>
        <article class="brand-card"><span class="logo">DELIVERY</span><p>Delivery across Bangladesh with clear charges at checkout.</p><b><a href="{{ route('shipping.show') }}">Shipping Policy</a></b></article>
        <article class="brand-card"><span class="logo">RETURNS</span><p>Easy return and exchange if something is not right.</p><b><a href="{{ route('returns.show') }}">Return &amp; Exchange</a></b></article>
        <article class="brand-card"><span class="logo">PAY ON DELIVERY</span><p>Pay in cash when your order arrives at your door.</p><b><a href="{{ route('faq.index') }}">Read FAQ</a></b></article>
    </div>
</section>
