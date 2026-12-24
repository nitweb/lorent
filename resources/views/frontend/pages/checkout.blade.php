@extends('frontend.dashboard')

@section('frontend_title', 'Checkout | '.$setting('store_name'))
@section('frontend_description', 'Tell us where to deliver. You pay in cash when it arrives.')
@section('page', 'checkout')
@section('main_class', 'co')

@php
    $field = fn (string $key, $default = '') => old($key, $default);
    $first = $prefill;
@endphp

@section('frontend_contents')
    <header class="ph"><h1>Checkout</h1><p>Tell us where to deliver. You pay in cash when it arrives.</p></header>
    <div class="co-wrap">
        <ol class="co-steps"><li class="is-done" data-step="1"><i>✓</i>Cart</li><li class="is-on" data-step="2"><i>2</i>Checkout</li><li data-step="3"><i>3</i>Done</li></ol>

        @if ($errors->any())
            <div class="lr-flash is-err" role="alert">
                @foreach ($errors->all() as $message)<p>{{ $message }}</p>@endforeach
            </div>
        @endif

        <form class="co-grid" id="coForm" action="{{ route('checkout.store') }}" method="post" novalidate>
            @csrf
            <div class="co-left">
                <section class="co-card">
                    <h2 class="co-title">Delivery details</h2>
                    @if ($addresses->isNotEmpty())
                        <div class="co-field"><label for="saved">Use a saved address</label>
                            <select id="saved" data-saved>
                                <option value="">Enter a new address</option>
                                @foreach ($addresses as $address)
                                    <option value="{{ $address->id }}" data-name="{{ $address->name }}" data-phone="{{ $address->phone }}" data-district="{{ $address->district }}" data-area="{{ $address->area }}" data-address="{{ $address->address }}">{{ $address->label ?: $address->district }}: {{ \Illuminate\Support\Str::limit($address->address, 40) }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                    <div class="co-fields">
                        <div class="co-field half"><label for="name">Full name <span>*</span></label><input id="name" name="name" value="{{ $field('name', $first?->name ?? $user?->name) }}" autocomplete="name" placeholder="e.g. Rahim Uddin" required></div>
                        <div class="co-field half"><label for="phone">Mobile number <span>*</span></label><input id="phone" name="phone" type="tel" inputmode="numeric" value="{{ $field('phone', $first?->phone ?? $user?->phone) }}" autocomplete="tel" placeholder="01XXXXXXXXX" required></div>
                        <div class="co-field"><label for="email">Email address <span>*</span></label><input id="email" name="email" type="email" value="{{ $field('email', $user?->email) }}" autocomplete="email" placeholder="you@example.com" required></div>
                        <div class="co-field combo"><label for="district">District <span>*</span></label><input id="district" name="district" value="{{ $field('district', $first?->district) }}" role="combobox" aria-autocomplete="list" aria-expanded="false" aria-controls="districtList" autocomplete="off" placeholder="Search or select district" required><ul class="combo__list" id="districtList" role="listbox" hidden></ul></div>
                        <div class="co-field combo"><label for="area">Area / Thana <span>*</span></label><input id="area" name="area_txt" value="{{ $field('area_txt', $field('area', $first?->area)) }}" role="combobox" aria-autocomplete="list" aria-expanded="false" aria-controls="areaList" autocomplete="off" placeholder="Select district first" required><ul class="combo__list" id="areaList" role="listbox" hidden></ul></div>
                        <div class="co-field"><label for="address">Full address <span>*</span></label><textarea id="address" name="address" placeholder="House, road, block, landmark" required>{{ $field('address', $first?->address) }}</textarea></div>
                        <div class="co-field"><label for="note">Order note <small>(optional)</small></label><textarea id="note" name="note" placeholder="Anything we should know, for example delivery time or gift wrap">{{ $field('note') }}</textarea></div>
                        <p class="co-note" data-co-note aria-live="polite"></p>
                    </div>
                </section>
                <section class="co-card">
                    <h2 class="co-title">Payment method</h2>
                    <div class="co-pay"><i>COD</i><span><b>Cash on delivery</b><small>Pay in cash when your order arrives</small></span></div>
                    <p class="co-note">Pay <b data-co="total"></b> in cash to our delivery person. Please keep the exact amount ready.</p>
                </section>
            </div>
            <aside class="co-card co-sum">
                <div class="co-head"><h2>Your order</h2><a href="{{ route('cart.index') }}">Edit cart</a></div>
                <div data-co-mini></div>
                <div class="co-coupon">
                    <label for="coupon">Coupon code</label>
                    <div><input id="coupon" placeholder="ENTER COUPON CODE" autocomplete="off"><button type="button" id="applyCoupon">Apply</button></div>
                    <small id="couponMsg" aria-live="polite"></small>
                </div>
                <hr>
                <div class="co-row"><span>Subtotal</span><b data-co="sub"></b></div>
                <div class="co-row is-save" data-co-row="coupon"><span>Coupon</span><b data-co="coupon"></b></div>
                <div class="co-row"><span>Delivery <small data-co="zone"></small></span><b data-co="fee"></b></div>
                <hr>
                <div class="co-row co-total"><span>Total</span><b data-co="total"></b></div>
                <label class="co-terms"><input type="checkbox" name="terms" value="1" required><span>I agree to the <a href="{{ route('terms.show') }}">terms of service</a>, the <a href="{{ route('returns.show') }}">return policy</a> and the <a href="{{ route('privacy.show') }}">privacy policy</a>.</span></label>
                <button class="co-btn" data-co-submit type="submit">Place order</button>
                <p class="co-secure">Your details are used only to deliver your order.</p>
            </aside>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/frontend/js/lorent/bd-geo.js') }}?v=4" defer></script>
    <script src="{{ asset('assets/frontend/js/lorent/checkout.js') }}?v=4" defer></script>
@endpush
