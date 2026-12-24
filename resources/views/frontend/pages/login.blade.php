@extends('frontend.dashboard')

@section('frontend_title', 'Sign in | '.$setting('store_name'))
@section('page', 'login')

@section('frontend_contents')
    <div class="w">
        <div class="box auth">
            <div class="auth__art"><img src="{{ asset('assets/frontend/images/lorent/hero-3.svg') }}" alt=""><div><h2>Wear your legacy.</h2><p>Track orders, save favourites and checkout faster.</p></div></div>
            <form method="post" action="{{ route('login') }}" id="auth-form">
                @csrf
                <h1>Welcome back</h1>
                <p>Login to view orders and check out faster.</p>
                @if (session('status'))<p class="lr-flash is-ok" role="status">{{ session('status') }}</p>@endif
                <div class="field">
                    <label for="l-phone">Mobile number <em>*</em></label>
                    <input id="l-phone" name="phone" type="tel" inputmode="numeric" autocomplete="username" placeholder="01XXXXXXXXX" required maxlength="18" value="{{ old('phone') }}" autofocus>
                    @error('phone')<small class="field__err">{{ $message }}</small>@enderror
                </div>
                <div class="field">
                    <label for="l-pw">Password <em>*</em></label>
                    <div class="pw"><input id="l-pw" name="password" type="password" autocomplete="current-password" required><button type="button" data-eye="l-pw" aria-label="Show password"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg></button></div>
                    @error('password')<small class="field__err">{{ $message }}</small>@enderror
                </div>
                <label class="agree"><input type="checkbox" name="remember" value="1" @checked(old('remember'))><span>Keep me signed in</span></label>
                <button class="btn" type="submit">Login</button>
                <p class="alt"><a class="link" href="{{ route('password.request') }}">Forgot password?</a></p>
                <p class="alt">New to {{ $setting('store_name') }}? <a class="link" href="{{ route('register') }}">Create account</a></p>
            </form>
        </div>
    </div>
@endsection
