@props(['order'])
@php
    $primary = preg_match('/^#[0-9a-fA-F]{6}$/', (string) \App\Models\Setting::get('color_primary')) ? \App\Models\Setting::get('color_primary') : '#F2561D';
    $money = fn ($n) => '৳'.number_format((float) $n);
@endphp
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #e5e7eb;border-radius:12px;border-collapse:separate;border-spacing:0;overflow:hidden">
    @foreach ($order->items as $item)
        <tr>
            <td width="64" style="padding:14px 0 14px 14px;border-bottom:1px solid #eef0f3;vertical-align:top">
                @if ($item->image)
                    <img src="{{ asset($item->image) }}" alt="" width="52" height="52" style="display:block;width:52px;height:52px;object-fit:cover;border-radius:8px;border:1px solid #eef0f3">
                @else
                    <div style="width:52px;height:52px;border-radius:8px;background:#f3f4f7"></div>
                @endif
            </td>
            <td style="padding:14px 10px;border-bottom:1px solid #eef0f3;vertical-align:top;font-size:14px">
                <b>{{ $item->name }}</b>
                @if ($item->variant_label)<br><span style="color:#6b7280;font-size:12px">{{ $item->variant_label }}</span>@endif
                <br><span style="color:#6b7280;font-size:12px">{{ $money($item->unit_price) }} × {{ $item->quantity }}</span>
            </td>
            <td align="right" style="padding:14px 14px 14px 0;border-bottom:1px solid #eef0f3;vertical-align:top;font-size:14px;font-weight:700;white-space:nowrap">{{ $money($item->line_total) }}</td>
        </tr>
    @endforeach
    <tr>
        <td colspan="3" style="padding:14px;background:#fafafb">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:14px">
                <tr><td style="padding:3px 0;color:#6b7280">Subtotal ({{ $order->item_count }} {{ \Illuminate\Support\Str::plural('item', $order->item_count) }})</td><td align="right">{{ $money($order->subtotal) }}</td></tr>
                @if ($order->discount > 0)
                    <tr><td style="padding:3px 0;color:#6b7280">Discount @if ($order->coupon_code)({{ $order->coupon_code }})@endif</td><td align="right" style="color:#0f7a46">−{{ $money($order->discount) }}</td></tr>
                @endif
                <tr><td style="padding:3px 0;color:#6b7280">Delivery @if ($order->zone_label)({{ $order->zone_label }})@endif</td><td align="right">{{ $money($order->delivery_fee) }}</td></tr>
                <tr><td colspan="2" style="border-top:1px dashed #d1d5db;padding-top:8px"></td></tr>
                <tr><td style="font-size:16px;font-weight:800">Total</td><td align="right" style="font-size:18px;font-weight:800;color:{{ $primary }}">{{ $money($order->total) }}</td></tr>
            </table>
        </td>
    </tr>
</table>
