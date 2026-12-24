@php
    $placed = $order->created_at->timezone(\App\Models\Setting::tz());
@endphp
<x-mail.layout :title="'New order #'.$order->number" :preheader="'New order from '.$order->name.' · ৳'.number_format($order->total)" heading="New Order" :badge="$order->number" :meta="['Date' => $placed->format('d M Y'), 'Time' => $placed->format('h:i A'), 'Total' => '৳'.number_format($order->total), 'Payment' => $order->payment_label]">
    @php
        $primary = preg_match('/^#[0-9a-fA-F]{6}$/', (string) \App\Models\Setting::get('color_primary')) ? \App\Models\Setting::get('color_primary') : '#F2561D';
    @endphp
    <h1 style="margin:18px 0 14px;font-size:20px">Customer details</h1>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #e5e7eb;border-radius:12px;margin-bottom:22px">
        <tr><td style="padding:14px 16px;font-size:14px;line-height:1.7">
            <b>{{ $order->name }}</b><br>
            📞 {{ $order->phone }}@if ($order->email)<br>✉️ {{ $order->email }}@endif<br>
            📍 {{ $order->full_address }}<br>
            💵 {{ $order->payment_label }}
            @if ($order->note)<br><b>Note:</b> {{ $order->note }}@endif
        </td></tr>
    </table>

    <x-mail.order-summary :order="$order" />

    <div style="margin-top:24px">
        <x-mail.button :href="route('admin.orders.show', $order)">Open in admin</x-mail.button>
    </div>
</x-mail.layout>
