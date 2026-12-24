@if (session('status') || session('error'))
    <div class="lr-flash {{ session('error') ? 'is-err' : 'is-ok' }}" role="{{ session('error') ? 'alert' : 'status' }}">{{ session('error') ?: session('status') }}</div>
@endif
