<section class="news" id="newsletter">
    <div class="news__card">
        <small>NEWSLETTER</small>
        <h2>Subscribe to Get the Latest Updates</h2>
        <p>New arrivals, private offers and style notes, straight to your inbox.</p>
        <form class="pill" method="POST" action="{{ route('newsletter.store') }}">
            @csrf
            <input type="email" name="newsletter_email" value="{{ old('newsletter_email') }}" placeholder="Enter your email" aria-label="Email address" maxlength="191" required>
            <button type="submit">Subscribe</button>
        </form>
        @if (session('newsletter'))
            <p class="news__msg" role="status">{{ session('newsletter') }}</p>
        @endif
        @error('newsletter_email', 'newsletter')
            <p class="news__msg news__msg--err" role="alert">{{ $message }}</p>
        @enderror
    </div>
</section>
