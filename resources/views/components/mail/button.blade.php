@props(['href', 'outline' => false])
@php
    $primary = preg_match('/^#[0-9a-fA-F]{6}$/', (string) \App\Models\Setting::get('color_primary')) ? \App\Models\Setting::get('color_primary') : '#F2561D';
@endphp
<a href="{{ $href }}" style="display:inline-block;padding:12px 26px;margin:0 6px 8px 0;border-radius:10px;font-size:14px;font-weight:700;text-decoration:none;{{ $outline ? "color:{$primary};border:2px solid {$primary};background:#ffffff" : "color:#ffffff;background:{$primary};border:2px solid {$primary}" }}">{{ $slot }}</a>
