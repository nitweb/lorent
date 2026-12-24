@extends('frontend.dashboard')

@section('frontend_title', 'Contact us | '.$setting('store_name'))
@section('frontend_description', 'Questions about sizes, orders or returns? Send us a message.')
@section('page', 'contact')

@php
    $phone = (string) $setting('phone');
    $phoneLink = preg_replace('/[^\d+]/', '', $phone);
    $address = trim((string) $setting('address'));
@endphp

@section('frontend_contents')
    <header class="ph"><h1>Contact us</h1><p>Questions about sizes, orders or returns? Send us a message.</p></header>
    <div class="w">
        <div class="cf">
            <aside class="info">
                <h2>Talk to {{ $setting('store_name') }}</h2>
                <p>Call or email us, or send the form. We reply within one working day.</p>
                @if ($phoneLink)
                    <div class="row"><span class="ico"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4h4l2 5-3 2a12 12 0 0 0 5 5l2-3 5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg></span><div><h3>Call us</h3><p><a href="tel:{{ $phoneLink }}">{{ $phone }}</a></p></div></div>
                @endif
                @if ($setting('support_email'))
                    <div class="row"><span class="ico"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18v12H3zM3 7l9 7 9-7"/></svg></span><div><h3>Email</h3><p><a href="mailto:{{ $setting('support_email') }}">{{ $setting('support_email') }}</a></p></div></div>
                @endif
                @if ($setting('opening_hours'))
                    <div class="row"><span class="ico"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span><div><h3>Opening hours</h3><p>{{ $setting('opening_hours') }}</p></div></div>
                @endif
                @if ($address !== '')
                    <div class="row"><span class="ico"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-7-6-7-12a7 7 0 0 1 14 0c0 6-7 12-7 12zM12 7v4M10 9h4"/></svg></span><div><h3>Visit</h3><p><a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($address) }}" target="_blank" rel="noopener">{{ $address }}</a></p></div></div>
                @endif
            </aside>

            <form class="box g" id="contact-form" method="post" action="{{ route('contact.store') }}">
                @csrf
                <h2>Send a message</h2>
                @if (session('contact_success'))<p class="lr-flash is-ok" role="status">{{ session('contact_success') }}</p>@endif
                <div class="g g2">
                    <div class="field"><label for="c-name">Name *</label><input id="c-name" name="name" required maxlength="120" value="{{ old('name', auth()->user()?->name) }}">@error('name')<small class="field__err">{{ $message }}</small>@enderror</div>
                    <div class="field"><label for="c-phone">Phone *</label><input id="c-phone" name="phone" type="tel" required value="{{ old('phone', auth()->user()?->phone) }}">@error('phone')<small class="field__err">{{ $message }}</small>@enderror</div>
                    <div class="field"><label for="c-email">Email *</label><input id="c-email" name="email" type="email" required maxlength="150" value="{{ old('email', auth()->user()?->email) }}">@error('email')<small class="field__err">{{ $message }}</small>@enderror</div>
                    <div class="field"><label for="c-topic">Topic</label>
                        <select id="c-topic" name="topic">@foreach ($topics as $topic)<option value="{{ $topic }}" @selected(old('topic') === $topic)>{{ $topic }}</option>@endforeach</select>
                        @error('topic')<small class="field__err">{{ $message }}</small>@enderror
                    </div>
                </div>
                <div class="field"><label for="c-msg">Message *</label><textarea id="c-msg" name="message" required minlength="10" maxlength="500">{{ old('message') }}</textarea>@error('message')<small class="field__err">{{ $message }}</small>@enderror</div>
                <div class="lr-hp" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>
                <button class="btn" type="submit">Send message</button>
            </form>
        </div>
    </div>
@endsection
