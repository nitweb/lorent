<x-mail.layout :title="$return->type_label.' request '.$return->number" :preheader="$return->type_label.' request '.$return->number.' for order #'.$return->order->number" :heading="$return->type_label" :badge="$return->number">
    @php
        $label = strtolower($return->type_label);
        [$bg, $fg, $badge, $headline] = match ($return->status) {
            'approved' => ['#e7f8ef', '#0f7a46', 'APPROVED', "Your {$label} request is approved"],
            'rejected' => ['#fdecec', '#b42318', 'NOT APPROVED', "Your {$label} request could not be approved"],
            default => ['#fff3dc', '#9a5b00', 'RECEIVED', "We received your {$label} request"],
        };
    @endphp
    <div style="margin:20px 0 16px">
        <span style="display:inline-block;padding:4px 12px;border-radius:999px;background:{{ $bg }};color:{{ $fg }};font-size:12px;font-weight:800;letter-spacing:.06em">{{ $badge }}</span>
    </div>
    <h1 style="margin:0 0 6px;font-size:24px;line-height:1.3">{{ $headline }}</h1>
    <p style="margin:0 0 20px;color:#4b5563">Hi {{ \Illuminate\Support\Str::before($return->order->name, ' ') }}, here are the details of request <b>{{ $return->number }}</b> for order <b>#{{ $return->order->number }}</b>.</p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #e5e7eb;border-radius:12px;border-collapse:separate;border-spacing:0">
        @foreach ($return->items as $line)
            <tr>
                <td style="padding:12px 16px;font-size:14px;@if (! $loop->last)border-bottom:1px solid #eef0f3 @endif">{{ $line->orderItem?->name }}</td>
                <td align="right" style="padding:12px 16px;font-size:14px;font-weight:700;white-space:nowrap;@if (! $loop->last)border-bottom:1px solid #eef0f3 @endif">× {{ $line->quantity }}</td>
            </tr>
        @endforeach
    </table>

    <p style="margin:18px 0 0;font-size:14px"><b>Reason:</b> {{ \App\Models\OrderReturn::REASONS[$return->reason] ?? $return->reason }}
        @if ($return->details)<br><span style="color:#6b7280">{{ $return->details }}</span>@endif
    </p>
    @if ($return->status === 'rejected' && $return->admin_note)
        <div style="margin-top:14px;background:{{ $bg }};border-radius:8px;padding:12px 16px;font-size:14px;color:{{ $fg }}"><b>Note from our team:</b> {{ $return->admin_note }}</div>
    @endif
    @if ($return->status === 'approved')
        <p style="margin:14px 0 0;font-size:14px;color:#4b5563">Our team will contact you shortly with the next steps.</p>
    @endif

    <div style="margin-top:24px">
        <x-mail.button :href="route('account.returns')">View my requests</x-mail.button>
    </div>
</x-mail.layout>
