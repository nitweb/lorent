@extends('frontend.dashboard')

@section('frontend_title', 'Reset password | '.$setting('store_name'))
@section('page', 'login')

@section('frontend_contents')
    <div class="w">
        <div class="box auth auth--single">
            <form method="post" action="{{ route('password.store') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $request->route('token') }}">
                <h1>Set a new password</h1>
                <p>Choose a password with at least 8 characters.</p>
                @if (session('status'))<p class="lr-flash is-ok" role="status">{{ session('status') }}</p>@endif
                <div class="field">
                    <label for="r-email">Email address <em>*</em></label>
                    <input id="r-email" name="email" type="email" required autocomplete="username" value="{{ old('email', $request->email) }}">
                    @error('email')<small class="field__err">{{ $message }}</small>@enderror
                </div>
                <div class="field">
                    <label for="r-pw">New password <em>*</em></label>
                    <input id="r-pw" name="password" type="password" required minlength="8" autocomplete="new-password">
                    @error('password')<small class="field__err">{{ $message }}</small>@enderror
                </div>
                <div class="field">
                    <label for="r-pw2">Confirm new password <em>*</em></label>
                    <input id="r-pw2" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password">
                    @error('password_confirmation')<small class="field__err">{{ $message }}</small>@enderror
                </div>
                <button class="btn" type="submit">Reset password</button>
            </form>
        </div>
    </div>
@endsection
