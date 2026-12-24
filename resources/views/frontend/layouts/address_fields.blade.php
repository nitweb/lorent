@php
    $val = fn (string $key, mixed $default = '') => old('_form') === $form ? old($key) : ($saved?->{$key} ?? $default);
    $err = fn (string $key) => old('_form') === $form ? $errors->first($key) : '';
    $id = $form.'-';
@endphp
<div class="field wide"><label for="{{ $id }}label">Address name *</label><input id="{{ $id }}label" name="label" required maxlength="30" placeholder="Home, Office…" value="{{ $val('label', 'Home') }}">@if ($err('label'))<small class="field__err">{{ $err('label') }}</small>@endif</div>
<div class="field"><label for="{{ $id }}name">Full name *</label><input id="{{ $id }}name" name="name" required maxlength="100" autocomplete="name" value="{{ $val('name', auth()->user()->name) }}">@if ($err('name'))<small class="field__err">{{ $err('name') }}</small>@endif</div>
<div class="field"><label for="{{ $id }}phone">Mobile number *</label><input id="{{ $id }}phone" name="phone" type="tel" required inputmode="numeric" maxlength="11" pattern="01[3-9][0-9]{8}" placeholder="01XXXXXXXXX" value="{{ $val('phone', auth()->user()->phone) }}">@if ($err('phone'))<small class="field__err">{{ $err('phone') }}</small>@endif</div>
<div class="wide acct-form acct-form--flat" data-ap>
    <div class="field ap-wrap"><label for="{{ $id }}district">District *</label><input id="{{ $id }}district" name="district" required autocomplete="off" role="combobox" aria-autocomplete="list" aria-expanded="false" data-ap-district placeholder="Search or select district" value="{{ $val('district') }}"><ul class="ap-list" role="listbox" data-ap-district-list hidden></ul>@if ($err('district'))<small class="field__err">{{ $err('district') }}</small>@endif</div>
    <div class="field ap-wrap"><label for="{{ $id }}area">Area / Thana *</label><input id="{{ $id }}area" name="area" required autocomplete="off" maxlength="120" aria-autocomplete="list" data-ap-area @disabled(! $val('district')) placeholder="{{ $val('district') ? 'Select or type thana / upazila' : 'Select district first' }}" value="{{ $val('area') }}"><ul class="ap-list" role="listbox" data-ap-area-list hidden></ul>@if ($err('area'))<small class="field__err">{{ $err('area') }}</small>@endif</div>
</div>
<div class="field wide"><label for="{{ $id }}address">Full address *</label><textarea id="{{ $id }}address" name="address" rows="2" required maxlength="500" placeholder="House, road, block, landmark">{{ $val('address') }}</textarea>@if ($err('address'))<small class="field__err">{{ $err('address') }}</small>@endif</div>
<label class="wide acct-check"><input type="checkbox" name="is_default" value="1" @checked(old('_form') === $form ? old('is_default') : ($saved?->is_default ?? false))> Use as my default address</label>
