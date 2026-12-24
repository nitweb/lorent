<table width="100%" cellpadding="6" cellspacing="0" style="border-collapse:collapse;font-size:14px">
    <thead>
        <tr style="background:#f4f4f4;text-align:left">
            <th>Item</th><th style="text-align:center">Qty</th><th style="text-align:right">Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($order->items as $item)
            <tr style="border-bottom:1px solid #eee">
                <td>{{ $item->name }}@if ($item->variant_label) <small>({{ $item->variant_label }})</small>@endif</td>
                <td style="text-align:center">{{ $item->quantity }}</td>
                <td style="text-align:right">৳{{ number_format($item->line_total) }}</td>
            </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr><td colspan="2" align="right">Subtotal</td><td align="right">৳{{ number_format($order->subtotal) }}</td></tr>
        @if ($order->discount > 0)
            <tr><td colspan="2" align="right">Discount</td><td align="right">−৳{{ number_format($order->discount) }}</td></tr>
        @endif
        <tr><td colspan="2" align="right">Delivery</td><td align="right">৳{{ number_format($order->delivery_fee) }}</td></tr>
        <tr><td colspan="2" align="right"><b>Total</b></td><td align="right"><b>৳{{ number_format($order->total) }}</b></td></tr>
    </tfoot>
</table>
