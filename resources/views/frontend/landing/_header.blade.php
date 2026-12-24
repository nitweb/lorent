@php
    $storeName = $setting('store_name');
    $callNumber = $page->phone ?: $setting('phone');
@endphp
<header class="lp-top">
    <div class="lp-wrap lp-top__in">
        <a href="{{ url('/') }}" class="lp-logo" aria-label="{{ $storeName }}">
            @if ($setting('logo_header'))
                <img src="{{ asset($setting('logo_header')) }}" alt="{{ $storeName }}">
            @else
                <span>{{ $storeName }}</span>
            @endif
        </a>
        @if ($callNumber)
            <a href="tel:{{ preg_replace('/\s+/', '', $callNumber) }}" class="lp-call">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.2a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg>
                {{ $callNumber }}
            </a>
        @endif
    </div>
</header>
