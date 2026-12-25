@extends('frontend.dashboard')

@section('frontend_title', 'Confirm password | '.$setting('store_name'))
@section('page', 'login')

@section('frontend_contents')
    <div class="w">
        <div class="box auth auth--single">
            <form method="post" action="{{ route('password.confirm') }}">
                @csrf
                <h1>Confirm your password</h1>
                <p>Please enter your password to continue.</p>
                @if (session('status'))<p class="lr-flash is-ok" role="status">{{ session('status') }}</p>@endif
                <div class="field">
                    <label for="c-pw">Password <em>*</em></label>
                    <input id="c-pw" name="password" type="password" required autocomplete="current-password">
                    @error('password')<small class="field__err">{{ $message }}</small>@enderror
                </div>
                <button class="btn" type="submit">Confirm</button>
            </form>
        </div>
    </div>
@endsection
