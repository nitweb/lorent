<x-mail.layout title="New contact message" :preheader="$contact->name.' · '.$contact->topic" heading="New Message" :badge="$contact->topic">
    @php
        $primary = preg_match('/^#[0-9a-fA-F]{6}$/', (string) \App\Models\Setting::get('color_primary')) ? \App\Models\Setting::get('color_primary') : '#F2561D';
    @endphp
    <h1 style="margin:0 0 14px;font-size:20px">From {{ $contact->name }}</h1>
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #e5e7eb;border-radius:12px;margin-bottom:18px">
        <tr><td style="padding:14px 16px;font-size:14px;line-height:1.7">
            <b>{{ $contact->name }}</b><br>
            @if ($contact->phone)📞 {{ $contact->phone }}<br>@endif
            @if ($contact->email)✉️ {{ $contact->email }}@endif
        </td></tr>
    </table>
    <div style="background:#f9fafb;border-left:4px solid {{ $primary }};border-radius:8px;padding:14px 16px;font-size:14px;white-space:pre-line">{{ $contact->message }}</div>
    <div style="margin-top:24px">
        <x-mail.button :href="route('admin.messages.show', $contact)">Open in admin</x-mail.button>
    </div>
    <p style="margin:12px 0 0;font-size:12px;color:#6b7280">Reply to this email to answer the customer directly.</p>
</x-mail.layout>
