@extends('frontend.dashboard')

@section('frontend_title', 'Verify email | '.$setting('store_name'))
@section('page', 'login')

@section('frontend_contents')
    <div class="w">
        <div class="box auth auth--single">
            <form method="post" action="{{ route('verification.send') }}">
                @csrf
                <h1>Verify your email</h1>
                <p>Open the link we emailed you. If it has not arrived, we can send it again.</p>
                @if (session('status') === 'verification-link-sent')<p class="lr-flash is-ok" role="status">A new link has been sent to your email address.</p>@endif
                <button class="btn" type="submit">Resend email</button>
            </form>
        </div>
    </div>
@endsection
