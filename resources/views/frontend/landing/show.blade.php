<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    @include('frontend.landing._head')
    <title>{{ $page->title }} | {{ $setting('store_name') }}</title>
    <meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags($page->subheadline ?: $page->headline), 155) }}">
    <meta property="og:title" content="{{ $page->title }}">
    <meta property="og:description" content="{{ \Illuminate\Support\Str::limit(strip_tags($page->subheadline ?: $page->headline), 155) }}">
    <meta property="og:image" content="{{ $page->image_url }}">
    <meta property="og:url" content="{{ $page->url }}">
    <link rel="canonical" href="{{ $page->url }}">
</head>

<body class="lp">
    @include('frontend.landing._header')

    <main>
        {{-- Hero --}}
        <section class="lp-hero">
            <div class="lp-wrap lp-hero__in">
                <div class="lp-hero__media">
                    @if ($page->discount_percent)
                        <span class="lp-off">-{{ $page->discount_percent }}%</span>
                    @endif
                    <img src="{{ $page->image_url }}" alt="{{ $page->product_name }}" fetchpriority="high">
                </div>
                <div class="lp-hero__body">
                    <h1>{{ $page->headline }}</h1>
                    @if ($page->subheadline)
                        <p class="lp-sub">{{ $page->subheadline }}</p>
                    @endif
                    <div class="lp-price">
                        <b>৳{{ number_format($page->price) }}</b>
                        @if ($page->compare_price)
                            <s>৳{{ number_format($page->compare_price) }}</s>
                            <span class="lp-save">৳{{ number_format($page->compare_price - $page->price) }} saved</span>
                        @endif
                    </div>
                    <a href="#order" class="lp-btn lp-btn--lg">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/></svg>
                        {{ $page->button_text }}
                    </a>
                    <ul class="lp-trust">
                        <li>100% Original</li>
                        <li>Cash on Delivery</li>
                        <li>Nationwide Delivery</li>
                    </ul>
                </div>
            </div>
        </section>

        {{-- Video --}}
        @if ($page->video_embed_url)
            <section class="lp-sec">
                <div class="lp-wrap lp-narrow">
                    <div class="lp-video lp-reveal">
                        <iframe src="{{ $page->video_embed_url }}" title="{{ $page->product_name }}" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    </div>
                </div>
            </section>
        @endif

        {{-- Benefits --}}
        @if ($page->benefit_list)
            <section class="lp-sec">
                <div class="lp-wrap lp-narrow">
                    <h2 class="lp-h2">{{ $page->benefits_title ?: 'Why choose this product?' }}</h2>
                    <ul class="lp-benefits lp-reveal">
                        @foreach ($page->benefit_list as $benefit)
                            <li>
                                <span class="lp-tick"><svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg></span>
                                {{ $benefit }}
                            </li>
                        @endforeach
                    </ul>
                    <div class="lp-center"><a href="#order" class="lp-btn">{{ $page->button_text }}</a></div>
                </div>
            </section>
        @endif

        {{-- Description --}}
        @if ($page->description)
            <section class="lp-sec lp-sec--soft">
                <div class="lp-wrap lp-narrow">
                    <h2 class="lp-h2">Details</h2>
                    <div class="lp-desc lp-reveal">{!! nl2br(e($page->description)) !!}</div>
                </div>
            </section>
        @endif

        {{-- Certificate --}}
        @if ($page->certificate_image || $page->certificate_title)
            <section class="lp-sec">
                <div class="lp-wrap lp-narrow">
                    <div class="lp-cert lp-reveal">
                        <span class="lp-cert__seal" aria-hidden="true">
                            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="6"/><path d="M15.5 13.5 17 22l-5-3-5 3 1.5-8.5"/></svg>
                        </span>
                        @if ($page->certificate_title)
                            <h2 class="lp-h2">{{ $page->certificate_title }}</h2>
                        @endif
                        @if ($page->certificate_text)
                            <p class="lp-cert__text">{{ $page->certificate_text }}</p>
                        @endif
                        @if ($page->certificate_image)
                            <button type="button" class="lp-cert__img" data-lightbox="{{ asset($page->certificate_image) }}" aria-label="View certificate">
                                <img src="{{ asset($page->certificate_image) }}" alt="{{ $page->certificate_title ?: 'Certificate' }}" loading="lazy">
                                <span class="lp-zoom" aria-hidden="true">Click to enlarge</span>
                            </button>
                        @endif
                    </div>
                </div>
            </section>
        @endif

        {{-- Reviews --}}
        @if ($page->reviews)
            <section class="lp-sec lp-sec--soft">
                <div class="lp-wrap">
                    <h2 class="lp-h2">What our customers say</h2>
                    <div class="lp-stars" aria-label="5 star rating">★★★★★ <span>{{ count($page->reviews) }} reviews</span></div>
                    <div class="lp-slider lp-reveal" id="lp-slider">
                        <button type="button" class="lp-slider__nav lp-slider__nav--prev" aria-label="Previous reviews">‹</button>
                        <div class="lp-slider__track" tabindex="0">
                            @foreach ($page->reviews as $review)
                                <button type="button" class="lp-review" data-lightbox="{{ asset($review) }}" data-gallery="reviews" aria-label="View review {{ $loop->iteration }}">
                                    <img src="{{ asset($review) }}" alt="Customer review {{ $loop->iteration }}" loading="lazy" draggable="false">
                                </button>
                            @endforeach
                        </div>
                        <button type="button" class="lp-slider__nav lp-slider__nav--next" aria-label="Next reviews">›</button>
                        <div class="lp-slider__dots" role="tablist" aria-label="Review slides"></div>
                    </div>
                </div>
            </section>
        @endif

        {{-- Order form --}}
        <section class="lp-sec" id="order">
            <div class="lp-wrap lp-narrow">
                <form method="POST" action="{{ route('landing.order', $page) }}" class="lp-form lp-reveal" id="lp-order"
                    data-price="{{ $page->price }}" data-inside="{{ $page->delivery_inside }}" data-outside="{{ $page->delivery_outside }}">
                    @csrf
                    <h2 class="lp-h2">Fill in the form to place your order</h2>
                    <p class="lp-form__sub">Pay when you receive the product. We will call you to confirm your order.</p>

                    <div class="lp-line">
                        <img src="{{ $page->image_url }}" alt="">
                        <div>
                            <b>{{ $page->product_name }}</b>
                            <p>৳{{ number_format($page->price) }} @if ($page->compare_price)<s>৳{{ number_format($page->compare_price) }}</s>@endif</p>
                        </div>
                        <div class="lp-qty">
                            <button type="button" data-qty="-1" aria-label="Decrease">−</button>
                            <input type="number" name="quantity" id="lp-quantity" value="{{ old('quantity', 1) }}" min="1" max="20" readonly aria-label="Quantity">
                            <button type="button" data-qty="1" aria-label="Increase">+</button>
                        </div>
                    </div>

                    <label class="lp-lbl" for="lp-name">Your name <i>*</i></label>
                    <input class="lp-input" id="lp-name" name="name" type="text" value="{{ old('name') }}" placeholder="Enter your name" autocomplete="name" required>
                    @error('name')<p class="lp-err">{{ $message }}</p>@enderror

                    <label class="lp-lbl" for="lp-phone">Mobile number <i>*</i></label>
                    <input class="lp-input" id="lp-phone" name="phone" type="tel" inputmode="numeric" value="{{ old('phone') }}" placeholder="01XXXXXXXXX" autocomplete="tel" required>
                    @error('phone')<p class="lp-err">{{ $message }}</p>@enderror

                    <label class="lp-lbl" for="lp-address">Full address <i>*</i></label>
                    <textarea class="lp-input" id="lp-address" name="address" rows="3" placeholder="House/road, area, thana, district" autocomplete="street-address" required>{{ old('address') }}</textarea>
                    @error('address')<p class="lp-err">{{ $message }}</p>@enderror

                    <span class="lp-lbl">Delivery area <i>*</i></span>
                    <div class="lp-zones">
                        @foreach (['inside_dhaka' => ['Inside Dhaka', $page->delivery_inside], 'outside_dhaka' => ['Outside Dhaka', $page->delivery_outside]] as $value => [$label, $fee])
                            <label class="lp-zone">
                                <input type="radio" name="zone" value="{{ $value }}" @checked(old('zone', 'inside_dhaka') === $value)>
                                <span><b>{{ $label }}</b><small>৳{{ number_format($fee) }}</small></span>
                            </label>
                        @endforeach
                    </div>
                    @error('zone')<p class="lp-err">{{ $message }}</p>@enderror

                    <label class="lp-lbl" for="lp-note">Anything to tell us? <small>(optional)</small></label>
                    <input class="lp-input" id="lp-note" name="note" type="text" value="{{ old('note') }}">

                    <dl class="lp-sum">
                        <div><dt>Product</dt><dd id="sum-subtotal">৳{{ number_format($page->price) }}</dd></div>
                        <div><dt>Delivery charge</dt><dd id="sum-delivery">৳{{ number_format($page->delivery_inside) }}</dd></div>
                        <div class="lp-sum__total"><dt>Total</dt><dd id="sum-total">৳{{ number_format($page->price + $page->delivery_inside) }}</dd></div>
                    </dl>

                    <button type="submit" class="lp-btn lp-btn--block" id="lp-submit">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        <span>Place order (<b id="btn-total">৳{{ number_format($page->price + $page->delivery_inside) }}</b>)</span>
                    </button>
                    <p class="lp-safe">Cash on delivery · No advance payment</p>
                </form>
            </div>
        </section>

        {{-- FAQ --}}
        @if ($page->faq_list)
            <section class="lp-sec lp-sec--soft">
                <div class="lp-wrap lp-narrow">
                    <h2 class="lp-h2">Frequently asked questions</h2>
                    <div class="lp-faq lp-reveal" id="lp-faq">
                        @foreach ($page->faq_list as $faq)
                            <details class="lp-faq__item" @if ($loop->first) open @endif>
                                <summary>
                                    <span class="lp-faq__no">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                    <span class="lp-faq__q">{{ $faq['q'] }}</span>
                                    <span class="lp-faq__ic" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                                    </span>
                                </summary>
                                <div class="lp-faq__a"><p>{{ $faq['a'] }}</p></div>
                            </details>
                        @endforeach
                    </div>
                    @if ($page->whatsapp || $page->phone)
                        <div class="lp-ask lp-reveal">
                            <div>
                                <b>Still have a question?</b>
                                <span>Our team is happy to help you before you order.</span>
                            </div>
                            <div class="lp-ask__btns">
                                @if ($page->phone)
                                    <a href="tel:{{ preg_replace('/\s+/', '', $page->phone) }}" class="lp-ask__btn">Call us</a>
                                @endif
                                @if ($page->whatsapp)
                                    <a href="https://wa.me/{{ preg_replace('/\D+/', '', $page->whatsapp) }}" target="_blank" rel="noopener" class="lp-ask__btn lp-ask__btn--wa">WhatsApp</a>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </section>
        @endif
    </main>

    <div class="lp-sticky" id="lp-sticky" aria-hidden="true">
        <div><small>{{ $page->product_name }}</small><b>৳{{ number_format($page->price) }}</b></div>
        <a href="#order" class="lp-btn" tabindex="-1">{{ $page->button_text }}</a>
    </div>

    <footer class="lp-foot">
        <div class="lp-wrap">© {{ now()->year }} {{ $setting('store_name') }}</div>
    </footer>

    @if ($page->whatsapp)
        <a href="https://wa.me/{{ preg_replace('/\D+/', '', $page->whatsapp) }}" class="lp-wa" target="_blank" rel="noopener" aria-label="WhatsApp">
            <svg viewBox="0 0 24 24" width="26" height="26" fill="currentColor" aria-hidden="true"><path d="M20.5 3.5A11.8 11.8 0 0 0 12 0C5.4 0 .1 5.3.1 11.9c0 2.1.5 4.1 1.6 5.9L0 24l6.4-1.7a11.9 11.9 0 0 0 5.6 1.4c6.6 0 11.9-5.3 11.9-11.9 0-3.2-1.2-6.2-3.4-8.3zM12 21.7c-1.8 0-3.6-.5-5.1-1.4l-.4-.2-3.8 1 1-3.7-.2-.4a9.8 9.8 0 0 1-1.5-5.2C2.1 6.4 6.5 2 12 2c2.6 0 5.1 1 6.9 2.9a9.7 9.7 0 0 1 2.9 6.9c0 5.4-4.4 9.9-9.8 9.9zm5.4-7.4c-.3-.1-1.8-.9-2-1s-.5-.1-.7.1-.8 1-1 1.2-.4.2-.7.1a8 8 0 0 1-2.4-1.5 9 9 0 0 1-1.7-2.1c-.2-.3 0-.5.1-.6l.5-.5.3-.5c.1-.2 0-.4 0-.5l-.9-2.2c-.2-.6-.5-.5-.7-.5h-.6a1.2 1.2 0 0 0-.9.4 3.7 3.7 0 0 0-1.1 2.7c0 1.6 1.2 3.2 1.3 3.4s2.3 3.5 5.6 4.9c.8.3 1.4.5 1.9.7.8.2 1.5.2 2.1.1.6-.1 1.8-.7 2-1.5s.3-1.4.2-1.5-.3-.2-.6-.3z"/></svg>
        </a>
    @endif

    <div class="lp-lightbox" id="lp-lightbox" hidden role="dialog" aria-modal="true" aria-label="Image preview">
        <button type="button" class="lp-lightbox__close" aria-label="Close">×</button>
        <button type="button" class="lp-lightbox__nav lp-lightbox__nav--prev" aria-label="Previous image">‹</button>
        <img src="" alt="">
        <button type="button" class="lp-lightbox__nav lp-lightbox__nav--next" aria-label="Next image">›</button>
        <span class="lp-lightbox__count" aria-live="polite"></span>
    </div>

    <script src="{{ asset('assets/frontend/js/pages/landing.js') }}?v={{ time() }}" defer></script>
</body>

</html>
