@if ($banners->isNotEmpty())
    <section class="hero-grid" aria-label="Featured">
        @foreach ($banners->take(4) as $banner)
            @php $slot = ['a', 'b', 'c', 'd'][$loop->index]; @endphp
            <a class="ban ban--{{ $slot }}" href="{{ $banner->link ?: route('shop') }}" data-dl-promo>
                <img src="{{ $banner->image_url }}" alt="{{ $banner->alt_text }}" width="{{ $slot === 'a' ? 900 : ($slot === 'b' ? 1000 : 500) }}" height="{{ $slot === 'a' ? 1000 : ($slot === 'b' ? 330 : 580) }}" @if (! $loop->first) loading="lazy" @endif>
            </a>
        @endforeach
    </section>
@endif
