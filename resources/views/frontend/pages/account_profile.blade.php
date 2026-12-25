@extends('frontend.layouts.account')

@section('frontend_title', 'Profile | '.$setting('store_name'))
@section('account_title', 'Profile & password')
@section('account_sub', 'Keep your details up to date. Your mobile number is what you sign in with.')

@php $pwErrors = $errors->getBag('password'); @endphp

@section('account_body')
    <section class="box acct-card" aria-labelledby="h-info">
        <h2 id="h-info">Your details</h2>
        <form class="acct-form" method="post" action="{{ route('account.profile.update') }}" enctype="multipart/form-data">
            @csrf @method('PATCH')
            <div class="wide avatar-field">
                <img class="avatar-field__img" id="avatarPreview" src="{{ $user->avatarUrl() }}" alt="Your profile photo" width="88" height="88">
                <div>
                    <label class="btn btn--line" for="avatar">Change photo</label>
                    <input class="avatar-field__input" id="avatar" name="avatar" type="file" accept="image/jpeg,image/png,image/webp">
                    <p>JPG, PNG or WEBP, up to 2 MB. Press Save changes to apply.</p>
                    @if ($user->avatar)<label class="avatar-field__remove"><input type="checkbox" name="remove_avatar" value="1"> Remove current photo</label>@endif
                    @error('avatar')<small class="field__err">{{ $message }}</small>@enderror
                </div>
            </div>
            <div class="field wide"><label for="name">Full name *</label><input id="name" name="name" required maxlength="100" autocomplete="name" value="{{ old('name', $user->name) }}">@error('name')<small class="field__err">{{ $message }}</small>@enderror</div>
            <div class="field"><label for="phone">Mobile number *</label><input id="phone" name="phone" type="tel" required inputmode="numeric" maxlength="11" pattern="01[3-9][0-9]{8}" autocomplete="tel" value="{{ old('phone', $user->phone) }}">@error('phone')<small class="field__err">{{ $message }}</small>@enderror</div>
            <div class="field"><label for="email">Email address *</label><input id="email" name="email" type="email" required maxlength="150" autocomplete="email" value="{{ old('email', $user->email) }}">@error('email')<small class="field__err">{{ $message }}</small>@enderror</div>
            <div class="wide"><button class="btn" type="submit">Save changes</button></div>
        </form>
    </section>

    <section class="box acct-card" aria-labelledby="h-pw">
        <h2 id="h-pw">Change password</h2>
        <form class="acct-form" method="post" action="{{ route('account.password.update') }}">
            @csrf @method('PUT')
            <div class="field wide"><label for="current_password">Current password *</label><input id="current_password" name="current_password" type="password" required autocomplete="current-password">@if ($pwErrors->has('current_password'))<small class="field__err">{{ $pwErrors->first('current_password') }}</small>@endif</div>
            <div class="field"><label for="new_password">New password *</label><input id="new_password" name="password" type="password" required minlength="8" autocomplete="new-password">@if ($pwErrors->has('password'))<small class="field__err">{{ $pwErrors->first('password') }}</small>@endif</div>
            <div class="field"><label for="password_confirmation">Confirm new password *</label><input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password"></div>
            <div class="wide"><button class="btn" type="submit">Update password</button></div>
        </form>
    </section>
@endsection

@push('scripts')
<script>
document.getElementById('avatar').addEventListener('change', function () {
    if (this.files[0]) {
        document.getElementById('avatarPreview').src = URL.createObjectURL(this.files[0]);
    }
});
</script>
@endpush
