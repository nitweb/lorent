@php
    $whatsapp = preg_replace('/\D+/', '', (string) $setting('chat_whatsapp'));
@endphp
@if ($setting('chat_show') === '1' && $whatsapp)
    <a class="chat" href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener" aria-label="Chat with us on WhatsApp"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3.3a8.6 8.6 0 0 0-7.4 13l-1.1 4.2 4.3-1.1A8.6 8.6 0 1 0 12 3.3z"/><path d="M9.2 8.3c.3-.5.8-.5 1-.1l.7 1.5c.1.3 0 .6-.3.9l-.4.4c.6 1.2 1.6 2.2 2.8 2.8l.4-.4c.3-.3.6-.3.9-.2l1.5.7c.4.2.4.7 0 1.1-.8.8-1.8 1-2.9.6-2.5-.9-4.2-2.6-5.1-5.1-.3-1 0-1.9.9-2.2z"/></svg></a>
@endif
<button class="totop" type="button" aria-label="Back to top" data-totop><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 19V6M6 11.5 12 5.5l6 6"/></svg></button>
<nav class="tabbar" aria-label="App">
    <a class="tab {{ request()->routeIs('home') ? 'is-active' : '' }}" href="{{ route('home') }}"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 11 12 4l8 7v9h-5v-6H9v6H4v-9z"/></svg><span>Home</span></a>
    <a class="tab {{ request()->routeIs('contact.*') ? 'is-active' : '' }}" href="{{ route('contact.show') }}"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18v12H3zM3 7l9 7 9-7"/></svg><span>Contact</span></a>
    <a class="tab {{ request()->routeIs('cart.*') ? 'is-active' : '' }}" href="{{ route('cart.index') }}"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 8h12l1 12H5L6 8z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/></svg><span class="badge" data-bag-count hidden>0</span><span>Shopping Bag</span></a>
    <a class="tab {{ request()->routeIs('account.*', 'login', 'register') ? 'is-active' : '' }}" href="{{ auth()->check() ? route('account.index') : route('login') }}"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.2 3.6-7 8-7s8 2.8 8 7"/></svg><span>Account</span></a>
</nav>
