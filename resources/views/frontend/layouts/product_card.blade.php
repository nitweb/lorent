@php
    $price = $product->display_price;
    $oldPrice = $product->display_old_price;
    $percentOff = $product->display_discount_percent;
    $wished = in_array($product->id, $wishlistIds ?? [], true);
    $tk = fn ($n) => '৳'.number_format($n, floor($n) == $n ? 0 : 2);
@endphp
<article class="p-card" data-dl-item="{{ json_encode(\App\Support\DataLayer::productItem($product), JSON_UNESCAPED_UNICODE) }}">
    <div class="p-card__img">
        <a href="{{ $product->url }}"><img src="{{ $product->cover_url }}" alt="{{ $product->name }}" width="600" height="800" loading="lazy"></a>
        @if (! $product->in_stock)
            <span class="tag-off">Sold out</span>
        @elseif ($percentOff)
            <span class="tag-off">{{ $product->is_on_flash ? 'Flash' : 'Sale' }}</span>
        @endif
        <button class="wish {{ $wished ? 'is-on' : '' }}" type="button" data-wish data-product-id="{{ $product->id }}" aria-label="Add to wishlist" aria-pressed="{{ $wished ? 'true' : 'false' }}"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10z"/></svg></button>
        @if ($product->in_stock)
            @if ($product->has_variants)
                <a class="p-card__bag" href="{{ $product->url }}" aria-label="Select options"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 8h12l1 12H5L6 8z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/><path d="M12 12v4M10 14h4"/></svg></a>
            @else
                <button class="p-card__bag" type="button" data-quick-bag="{{ $product->id }}" aria-label="Add to bag"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 8h12l1 12H5L6 8z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/><path d="M12 12v4M10 14h4"/></svg></button>
            @endif
        @endif
    </div>
    <div class="p-card__row">
        <h3><a href="{{ $product->url }}">{{ $product->name }}</a></h3>
        @if ($product->sku)<span class="p-code">{{ $product->sku }}</span>@endif
    </div>
    <p class="price"><span>{{ $tk($price) }}</span>@if ($oldPrice)<s>{{ $tk($oldPrice) }}</s><em>{{ $percentOff }}% OFF</em>@endif</p>
    @if (! empty($withActions) && $product->in_stock)
        <div class="co-actions">
            @if ($product->has_variants)
                <a class="co-add" href="{{ $product->url }}">Select options</a>
            @else
                <button type="button" class="co-add" data-quick-bag="{{ $product->id }}">Add to cart</button>
                <button type="button" class="co-buy" data-quick-bag="{{ $product->id }}" data-buy>Buy now</button>
            @endif
        </div>
    @endif
</article>
