@extends('frontend.dashboard')

@section('frontend_title', 'Create account | '.$setting('store_name'))
@section('page', 'register')

@section('frontend_contents')
    <div class="w">
        <div class="box auth">
            <div class="auth__art"><img src="{{ asset('assets/frontend/images/lorent/hero-3.svg') }}" alt=""><div><h2>Wear your legacy.</h2><p>Track orders, save favourites and checkout faster.</p></div></div>
            <form method="post" action="{{ route('register') }}" id="auth-form">
                @csrf
                <h1>Create account</h1>
                <p>Join {{ $setting('store_name') }} to save your wishlist and track every order.</p>
                <div class="two">
                    <div class="field"><label for="r-name">Full name <em>*</em></label><input id="r-name" name="name" type="text" maxlength="100" placeholder="Your name" autocomplete="name" required value="{{ old('name') }}">@error('name')<small class="field__err">{{ $message }}</small>@enderror</div>
                    <div class="field"><label for="r-phone">Mobile number <em>*</em></label><input id="r-phone" name="phone" type="tel" inputmode="numeric" placeholder="01XXXXXXXXX" autocomplete="tel-national" required value="{{ old('phone') }}">@error('phone')<small class="field__err">{{ $message }} @if (str_contains($message, 'already has an account'))<a class="link" href="{{ route('login') }}">Sign in</a>@endif</small>@enderror</div>
                </div>
                <div class="field"><label for="r-email">Email <em>*</em></label><input id="r-email" name="email" type="email" maxlength="150" placeholder="you@example.com" autocomplete="email" required value="{{ old('email') }}">@error('email')<small class="field__err">{{ $message }}</small>@enderror</div>
                <div class="field">
                    <label for="r-pw">Password <em>*</em></label>
                    <div class="pw"><input id="r-pw" name="password" type="password" autocomplete="new-password" required minlength="8"><button type="button" data-eye="r-pw" aria-label="Show password"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg></button></div>
                    <small>At least 8 characters.</small>
                    @error('password')<small class="field__err">{{ $message }}</small>@enderror
                </div>
                <label class="agree"><input type="checkbox" name="terms" value="1" required @checked(old('terms'))><span>I agree to the <a class="link" href="{{ route('terms.show') }}">terms</a> and <a class="link" href="{{ route('privacy.show') }}">privacy policy</a>.</span></label>
                @error('terms')<small class="field__err">{{ $message }}</small>@enderror
                <button class="btn" type="submit">Create account</button>
                <p class="alt">Already have an account? <a class="link" href="{{ route('login') }}">Login</a></p>
            </form>
        </div>
    </div>
@endsection
