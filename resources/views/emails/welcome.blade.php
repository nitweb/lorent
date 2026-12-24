<x-mail.layout :title="'Welcome to '.config('app.name')" preheader="Your account is ready. Start shopping now." heading="Welcome" badge="Account created">
    @php
        $primary = preg_match('/^#[0-9a-fA-F]{6}$/', (string) \App\Models\Setting::get('color_primary')) ? \App\Models\Setting::get('color_primary') : '#F2561D';
        $store = \App\Models\Setting::get('store_name') ?: config('app.name');
    @endphp
    <h1 style="margin:0 0 6px;font-size:24px;line-height:1.25">Welcome to {{ $store }}, {{ \Illuminate\Support\Str::before($user->name, ' ') }}! 👋</h1>
    <p style="margin:0 0 22px;color:#4b5563">Your account is ready. Here is what you can do now:</p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:14px">
        @foreach ([['📦', 'Track your orders', 'See every order and its delivery status in one place.'], ['❤️', 'Save your wishlist', 'Keep products you love and buy them later.'], ['🏠', 'Save addresses', 'Checkout faster with your saved delivery addresses.'], ['↩️', 'Easy returns', 'Request a return or cancellation from your account.']] as [$icon, $heading, $text])
            <tr>
                <td width="44" style="padding:8px 0;vertical-align:top;font-size:22px">{{ $icon }}</td>
                <td style="padding:8px 0"><b>{{ $heading }}</b><br><span style="color:#6b7280">{{ $text }}</span></td>
            </tr>
        @endforeach
    </table>

    <div style="margin-top:26px">
        <x-mail.button :href="route('shop')">Start shopping</x-mail.button>
        <x-mail.button :href="route('account.index')" :outline="true">My account</x-mail.button>
    </div>
</x-mail.layout>
