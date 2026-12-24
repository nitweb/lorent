<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    @include('frontend.landing._head')
    <title>Order placed | {{ $setting('store_name') }}</title>
    <meta name="robots" content="noindex,nofollow">
</head>

<body class="lp">
    @include('frontend.landing._header')

    <main class="lp-sec">
        <div class="lp-wrap lp-narrow">
            <div class="lp-thanks">
                <span class="lp-thanks__tick">
                    <svg viewBox="0 0 24 24" width="34" height="34" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                </span>
                <h1>Thank you, your order has been placed!</h1>
                <p>We will call you shortly to confirm your order.</p>

                <dl class="lp-sum">
                    <div><dt>Order number</dt><dd>{{ $order->number }}</dd></div>
                    <div><dt>Name</dt><dd>{{ $order->name }}</dd></div>
                    <div><dt>Mobile</dt><dd>{{ $order->phone }}</dd></div>
                    <div><dt>Address</dt><dd>{{ $order->address }}</dd></div>
                    <div><dt>Product</dt><dd>{{ $page->product_name }} × {{ $order->item_count }}</dd></div>
                    <div><dt>Delivery charge</dt><dd>৳{{ number_format($order->delivery_fee) }}</dd></div>
                    <div class="lp-sum__total"><dt>Total (cash on delivery)</dt><dd>৳{{ number_format($order->total) }}</dd></div>
                </dl>

                <a href="{{ $page->url }}" class="lp-btn">Back to page</a>
            </div>
        </div>
    </main>

    <footer class="lp-foot">
        <div class="lp-wrap">© {{ now()->year }} {{ $setting('store_name') }}</div>
    </footer>
</body>

</html>
