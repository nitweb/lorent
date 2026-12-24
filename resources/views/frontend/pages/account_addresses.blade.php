@extends('frontend.layouts.account')

@section('frontend_title', 'Saved addresses | '.$setting('store_name'))
@section('account_title', 'Saved addresses')
@section('account_sub', 'Your delivery addresses. The default one is filled in at checkout.')

@push('scripts')
    <script src="{{ asset('assets/frontend/js/pages/address-picker.js') }}?v=4" defer></script>
@endpush

@section('account_body')
    @forelse ($addresses as $address)
        @php $form = 'edit-'.$address->id; @endphp
        <article class="box acct-card">
            <div class="acct-head">
                <div>
                    <p><b>{{ $address->name }}</b> <span class="acct-badge" data-status="info">{{ $address->label }}</span>@if ($address->is_default) <span class="acct-badge" data-status="delivered">Default</span>@endif</p>
                    <p>{{ $address->full_address }}</p>
                    <p>{{ $address->phone }}</p>
                </div>
                <div class="acct-actions">
                    @unless ($address->is_default)
                        <form method="post" action="{{ route('account.addresses.default', $address) }}">@csrf @method('PATCH')<button class="btn btn--line" type="submit">Make default</button></form>
                    @endunless
                    <form method="post" action="{{ route('account.addresses.destroy', $address) }}" onsubmit="return confirm('Remove this address?')">@csrf @method('DELETE')<button class="btn btn--line" type="submit">Remove</button></form>
                </div>
            </div>
            <details @if (old('_form') === $form) open @endif>
                <summary>Edit this address</summary>
                <form class="acct-form" method="post" action="{{ route('account.addresses.update', $address) }}">
                    @csrf @method('PATCH')
                    <input type="hidden" name="_form" value="{{ $form }}">
                    @include('frontend.layouts.address_fields', ['form' => $form, 'saved' => $address])
                    <div class="wide"><button class="btn" type="submit">Save address</button></div>
                </form>
            </details>
        </article>
    @empty
        <div class="lr-empty"><h2>No saved address</h2><p>Add one below, or we will save your address after your first order.</p></div>
    @endforelse

    @if ($addresses->count() < $limit)
        <section class="box acct-card" aria-labelledby="h-add">
            <h2 id="h-add">Add a new address</h2>
            <form class="acct-form" method="post" action="{{ route('account.addresses.store') }}">
                @csrf
                <input type="hidden" name="_form" value="new">
                @include('frontend.layouts.address_fields', ['form' => 'new', 'saved' => null])
                <div class="wide"><button class="btn" type="submit">Save address</button></div>
            </form>
        </section>
    @endif
@endsection
