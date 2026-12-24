@props(['title' => '', 'preheader' => '', 'heading' => '', 'badge' => '', 'meta' => []])
@php
    use App\Models\Setting;

    $hexOr = fn ($v, $d) => preg_match('/^#[0-9a-fA-F]{6}$/', (string) $v) ? $v : $d;
    $primary = $hexOr(Setting::get('color_primary'), '#F2561D');
    $accent = $hexOr(Setting::get('color_accent'), '#F5A800');
    $ink = $hexOr(Setting::get('color_text'), '#1A2238');
    $store = Setting::get('store_name') ?: config('app.name');
    $logoSrc = config('mail.logo_url') ?: asset(Setting::get('logo_header') ?: 'assets/frontend/images/logo/logo.png');
    $links = array_filter([
        'Facebook' => Setting::get('facebook'),
        'Instagram' => Setting::get('instagram'),
        'YouTube' => Setting::get('youtube'),
        'TikTok' => Setting::get('tiktok'),
    ]);
    $contactEmail = Setting::get('support_email') ?: config('mail.from.address');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>{{ $title ?: $store }}</title>
</head>
<body style="margin:0;padding:0;background:#eef0f5;font-family:'Segoe UI',Helvetica,Arial,sans-serif;color:{{ $ink }};-webkit-text-size-adjust:100%">
    <div style="display:none;max-height:0;overflow:hidden;opacity:0;color:transparent">{{ $preheader }}</div>
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#eef0f5">
        <tr>
            <td align="center" style="padding:24px 12px">
                <table role="presentation" width="640" cellpadding="0" cellspacing="0" style="width:100%;max-width:640px;background:#ffffff;border-radius:18px;overflow:hidden;box-shadow:0 6px 24px rgba(26,34,56,.08)">
                    {{-- Hero, same look as the invoice --}}
                    <tr>
                        <td bgcolor="{{ $primary }}" style="background-color:{{ $primary }};background-image:linear-gradient(125deg,{{ $primary }} 0%,{{ $primary }} 55%,{{ $accent }} 140%);padding:30px 32px 56px">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td valign="top" align="left">
                                        <a href="{{ url('/') }}" style="text-decoration:none;display:inline-block">
                                            <span style="display:inline-block;background:#ffffff;border-radius:14px;padding:10px 16px">
                                                <img src="{{ $logoSrc }}" alt="{{ $store }}" height="44" style="display:block;height:44px;width:auto;border:0">
                                            </span>
                                        </a>
                                    </td>
                                    <td valign="top" align="right">
                                        @if ($heading)
                                            <div style="font-size:26px;font-weight:800;letter-spacing:.14em;color:#ffffff;text-transform:uppercase;line-height:1.2">{{ $heading }}</div>
                                        @endif
                                        @if ($badge)
                                            <div style="margin-top:10px"><span style="display:inline-block;background:{{ $accent }};color:#1a2238;font-size:13px;font-weight:800;padding:6px 16px;border-radius:999px">{{ $badge }}</span></div>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2" style="padding-top:18px;font-size:12px;line-height:1.7;color:#ffffff;opacity:.92">
                                        @if (Setting::get('address')){{ Setting::get('address') }}<br>@endif
                                        @if (Setting::get('phone')){{ Setting::get('phone') }} · @endif{{ $contactEmail }}
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Info strip overlapping the hero --}}
                    @if ($meta)
                        <tr>
                            <td style="padding:0 24px">
                                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-top:-32px;background:#ffffff;border:1px solid #e6e9f0;border-radius:14px;border-collapse:separate;box-shadow:0 4px 14px rgba(26,34,56,.07)">
                                    <tr>
                                        @foreach ($meta as $label => $value)
                                            <td style="padding:14px 16px;@if (! $loop->first)border-left:1px solid #eceef4;@endif">
                                                <div style="font-size:10px;font-weight:700;letter-spacing:.1em;color:#7a8194;text-transform:uppercase">{{ $label }}</div>
                                                <div style="margin-top:4px;font-size:15px;font-weight:800">{{ $value }}</div>
                                            </td>
                                        @endforeach
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    @endif

                    <tr>
                        <td style="padding:{{ $meta ? '12px' : '28px' }} 32px 34px;font-size:15px;line-height:1.6">
                            {{ $slot }}
                        </td>
                    </tr>
                    <tr>
                        <td style="height:5px;line-height:5px;font-size:0;background-color:{{ $primary }};background-image:linear-gradient(90deg,{{ $primary }},{{ $accent }})">&nbsp;</td>
                    </tr>
                </table>

                <table role="presentation" width="640" cellpadding="0" cellspacing="0" style="width:100%;max-width:640px">
                    <tr>
                        <td align="center" style="padding:22px 16px 6px;font-size:12px;line-height:1.8;color:#6b7280">
                            <b style="color:{{ $ink }};font-size:13px">{{ $store }}</b>
                            @if (Setting::get('tagline'))<br>{{ Setting::get('tagline') }}@endif
                            @if (Setting::get('opening_hours'))<br>{{ Setting::get('opening_hours') }}@endif
                            @if ($links)
                                <br>
                                @foreach ($links as $label => $href)
                                    <a href="{{ $href }}" style="color:{{ $primary }};text-decoration:none;font-weight:700">{{ $label }}</a>@if (! $loop->last) &nbsp;·&nbsp; @endif
                                @endforeach
                            @endif
                            <br><span style="color:#9ca3af">You are receiving this email because of activity on your {{ $store }} account or order.</span>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
