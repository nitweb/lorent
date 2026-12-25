@extends('frontend.dashboard')

@section('frontend_title', 'Forgot password | '.$setting('store_name'))
@section('page', 'login')

@section('frontend_contents')
    <div class="w">
        <div class="box auth auth--single">
            <form method="post" action="{{ route('password.email') }}">
                @csrf
                <h1>Forgot your password?</h1>
                <p>Enter your email address and we will send you a link to set a new password.</p>
                @if (session('status'))<p class="lr-flash is-ok" role="status">{{ session('status') }}</p>@endif
                <div class="field">
                    <label for="f-email">Email address <em>*</em></label>
                    <input id="f-email" name="email" type="email" required autocomplete="email" value="{{ old('email') }}">
                    @error('email')<small class="field__err">{{ $message }}</small>@enderror
                </div>
                <button class="btn" type="submit">Send reset link</button>
                <p class="alt"><a class="link" href="{{ route('login') }}">Back to sign in</a></p>
            </form>
        </div>
    </div>
@endsection
