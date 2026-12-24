@php
    $footerLogo = $setting('logo_footer') ? asset($setting('logo_footer')) : ($setting('logo_header') ? asset($setting('logo_header')) : asset('assets/frontend/images/lorent/logo.png'));
    $phone = $setting('phone');
    $email = $setting('support_email');
    $social = [
        'Facebook' => $setting('facebook'),
        'Instagram' => $setting('instagram'),
        'TikTok' => $setting('tiktok'),
        'YouTube' => $setting('youtube'),
    ];
    $payIcons = ['bkash' => 'bKash', 'nagad' => 'Nagad', 'rocket' => 'Rocket', 'visa' => 'Visa', 'mastercard' => 'Mastercard', 'amex' => 'American Express'];
@endphp
<footer class="footer">
    <div class="f-grid">
        <div class="f-about">
            <a class="logo" href="{{ route('home') }}" aria-label="{{ $setting('store_name') }} home"><img src="{{ $footerLogo }}" alt="{{ $setting('store_name') }}" width="800" height="155"></a>
            <p>{{ $setting('footer_description') ?: 'Wear your legacy, define your style, own your confidence.' }}</p>
            <div class="f-social" aria-label="Follow us">
                @if ($social['Facebook'])<a target="_blank" rel="noopener" href="{{ $social['Facebook'] }}" aria-label="Facebook"><svg class="icon" viewBox="0 0 24 24"><path d="M14 8h3V4h-3a4 4 0 0 0-4 4v3H7v4h3v6h4v-6h3l1-4h-4V8z"/></svg></a>@endif
                @if ($social['Instagram'])<a target="_blank" rel="noopener" href="{{ $social['Instagram'] }}" aria-label="Instagram"><svg class="icon" viewBox="0 0 24 24"><rect x="4" y="4" width="16" height="16" rx="4.5"/><circle cx="12" cy="12" r="3.6"/><circle cx="17" cy="7" r=".6"/></svg></a>@endif
                @if ($social['TikTok'])<a target="_blank" rel="noopener" href="{{ $social['TikTok'] }}" aria-label="TikTok"><svg class="icon" viewBox="0 0 24 24"><path d="M14 4v10.5a3.5 3.5 0 1 1-3.5-3.5"/><path d="M14 4c.3 2.3 1.9 4 4.5 4.2"/></svg></a>@endif
                @if ($social['YouTube'])<a target="_blank" rel="noopener" href="{{ $social['YouTube'] }}" aria-label="YouTube"><svg class="icon" viewBox="0 0 24 24"><rect x="3" y="6" width="18" height="12" rx="3.5"/><path d="m10.5 9.5 4 2.5-4 2.5z"/></svg></a>@endif
            </div>
        </div>
        <div>
            <h4>Legal</h4>
            <ul>
                <li><a href="{{ route('shipping.show') }}">Shipping Policy</a></li>
                <li><a href="{{ route('terms.show') }}">Terms and Conditions</a></li>
                <li><a href="{{ route('privacy.show') }}">Privacy Policy</a></li>
                <li><a href="{{ route('returns.show') }}">Return &amp; Exchange</a></li>
            </ul>
        </div>
        <div>
            <h4>Information</h4>
            <ul>
                <li><a href="{{ route('about.show') }}">About Us</a></li>
                <li><a href="{{ route('contact.show') }}">Contact Us</a></li>
                <li><a href="{{ route('faq.index') }}">FAQ</a></li>
                <li><a href="{{ route('track.show') }}">Track Order</a></li>
            </ul>
        </div>
        <div>
            <h4>Service Center</h4>
            <ul>
                @if ($phone)<li><a href="tel:{{ preg_replace('/[^\d+]/', '', $phone) }}">{{ $phone }}</a></li>@endif
                @if ($email)<li><a href="mailto:{{ $email }}">{{ $email }}</a></li>@endif
                @if ($setting('address'))<li>{{ $setting('address') }}</li>@endif
                @if ($setting('opening_hours'))<li>{{ $setting('opening_hours') }}</li>@endif
            </ul>
        </div>
        <div class="f-pay">
            <h4>You Can Pay By</h4>
            <div class="pay">
                <span class="cod"><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.8"/><path d="M5.5 9.5v.01M18.5 14.5v.01"/></svg>Cash on delivery</span>
            </div>
        </div>
    </div>
    <div class="f-acc">
        @foreach ($menuCategories->take(5) as $root)
            <details class="acc">
                <summary>{{ $root->name }}</summary>
                <ul>
                    <li><a href="{{ $root->url }}">All {{ $root->name }}</a></li>
                    @foreach ($root->children->take(6) as $child)
                        <li><a href="{{ $child->url }}">{{ $child->name }}</a></li>
                    @endforeach
                </ul>
            </details>
        @endforeach
        <details class="acc"><summary>Sale</summary><ul><li><a href="{{ route('shop', ['onsale' => 1]) }}">All Sale</a></li></ul></details>
    </div>
    <div class="f-bottom"><p class="copy">© {{ date('Y') }} {{ strtoupper($setting('store_name')) }}. All rights reserved.</p></div>
</footer>
