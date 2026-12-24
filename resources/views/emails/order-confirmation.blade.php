@php
    $placed = $order->created_at->timezone(\App\Models\Setting::tz());
@endphp
<x-mail.layout :title="'Order #'.$order->number" :preheader="'Thank you! We received your order #'.$order->number.' and will confirm it shortly.'" heading="Order Confirmed" :badge="$order->number" :meta="['Date' => $placed->format('d M Y'), 'Time' => $placed->format('h:i A'), 'Status' => $order->status_label, 'Payment' => $order->payment_label]">
    @php
        $primary = preg_match('/^#[0-9a-fA-F]{6}$/', (string) \App\Models\Setting::get('color_primary')) ? \App\Models\Setting::get('color_primary') : '#F2561D';
    @endphp
    <h1 style="margin:18px 0 6px;font-size:26px;line-height:1.25">Thank you, {{ \Illuminate\Support\Str::before($order->name, ' ') }}! 🎉</h1>
    <p style="margin:0 0 20px;color:#4b5563">Your order has been received. Our team will call you shortly to confirm it.</p>


    <h2 style="margin:0 0 10px;font-size:16px">Order summary</h2>
    <x-mail.order-summary :order="$order" />

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-top:22px">
        <tr>
            <td width="50%" valign="top" style="padding-right:8px">
                <div style="background:#f6f7fb;border:1px solid #e6e9f0;border-radius:12px;padding:14px 16px;font-size:13px;line-height:1.7">
                    <div style="font-size:11px;font-weight:800;letter-spacing:.1em;color:{{ $primary }}">BILLED TO</div>
                    <b style="font-size:14px">{{ $order->name }}</b><br>{{ $order->phone }}@if ($order->email)<br>{{ $order->email }}@endif
                </div>
            </td>
            <td width="50%" valign="top" style="padding-left:8px">
                <div style="background:#f6f7fb;border:1px solid #e6e9f0;border-radius:12px;padding:14px 16px;font-size:13px;line-height:1.7">
                    <div style="font-size:11px;font-weight:800;letter-spacing:.1em;color:{{ $primary }}">SHIP TO</div>
                    {{ $order->full_address }}
                    @if ($order->delivery_time)<br><span style="color:#6b7280">{{ $order->delivery_time }}</span>@endif
                </div>
            </td>
        </tr>
    </table>
    @if ($order->note)
        <p style="margin:12px 0 0;font-size:13px;color:#6b7280">Note: {{ $order->note }}</p>
    @endif

    <h2 style="margin:24px 0 10px;font-size:16px">What happens next</h2>
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:14px;color:#4b5563">
        <tr><td width="28" style="padding:4px 0;vertical-align:top"><b style="color:{{ $primary }}">1</b></td><td style="padding:4px 0">We confirm your order by phone.</td></tr>
        <tr><td style="padding:4px 0;vertical-align:top"><b style="color:{{ $primary }}">2</b></td><td style="padding:4px 0">We pack and hand it to our courier.</td></tr>
        <tr><td style="padding:4px 0;vertical-align:top"><b style="color:{{ $primary }}">3</b></td><td style="padding:4px 0">You pay in cash when it arrives at your door.</td></tr>
    </table>

    <div style="margin-top:26px">
        <x-mail.button :href="route('checkout.success', $order->number)">View your order</x-mail.button>
        <x-mail.button :href="route('track.show', ['order' => $order->number])" :outline="true">Track order</x-mail.button>
    </div>
    <p style="margin:16px 0 0;font-size:12px;color:#6b7280">📎 Your invoice is attached to this email as a PDF.</p>
</x-mail.layout>
