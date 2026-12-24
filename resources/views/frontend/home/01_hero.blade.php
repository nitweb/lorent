@if ($banners->isNotEmpty())
    <section class="hero-grid" aria-label="Featured">
        @foreach (\App\Models\Banner::SLOTS as $slot => $size)
            @continue(! $banner = $banners->get($slot))
            <a class="ban ban--{{ $slot }}" href="{{ $banner->link ?: route('shop') }}" data-dl-promo>
                <img src="{{ $banner->image_url }}" alt="{{ $banner->alt_text }}" width="{{ $size['width'] }}" height="{{ $size['height'] }}" @if ($slot !== 'a') loading="lazy" @else fetchpriority="high" @endif>
                @if ($banner->title)
                    <span class="ban__t">
                        @if ($banner->eyebrow)<small>{{ $banner->eyebrow }}</small>@endif
                        {{ $banner->title }}
                        @if ($banner->button_text && $slot === 'a')<span class="u-link">{{ $banner->button_text }}</span>@endif
                    </span>
                @endif
            </a>
        @endforeach
    </section>
@endif
