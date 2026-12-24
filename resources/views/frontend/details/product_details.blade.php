@extends('frontend.dashboard')

@php
    $fmt = fn ($n) => number_format($n, floor($n) == $n ? 0 : 2);
    $variants = $product->variants;
    $sizes = $variants->pluck('size')->filter()->unique()->values();
    $colors = $variants->pluck('color')->filter()->unique()->values();
    $default = $variants->first(fn ($v) => $v->stock > 0 || ! $product->track_inventory) ?? $variants->first();
    $images = $product->images->isNotEmpty() ? $product->images->map->url->all() : [$product->cover_url];
    $variantData = $variants->map(fn ($v) => ['id' => $v->id, 'size' => $v->size, 'color' => $v->color, 'price' => $v->price, 'stock' => $v->stock])->values();
    $title = $product->meta_title ?: $product->name.' | '.$setting('store_name');
    $description = $product->meta_description ?: ($product->short_description ?: \Illuminate\Support\Str::limit(strip_tags((string) $product->description), 155));
    $inStock = $product->in_stock;
    $stockTotal = $product->stock_total;
    $flashItem = $product->flash_item;
    $flashPercent = $flashItem ? (float) $flashItem->discount_percent : 0;
    $flashEnd = $flashItem?->deal->windowAt()[1];
    $basePrice = (float) ($default?->price ?? $product->price);
    $shownPrice = $product->flashPrice($basePrice);
    $oldPrice = max((float) ($product->compare_price ?? 0), $flashItem ? $basePrice : 0);
    $hasOld = $oldPrice > $shownPrice;
    $badgePercent = $hasOld ? (int) round((1 - $shownPrice / $oldPrice) * 100) : 0;
    $wished = in_array($product->id, $wishlistIds, true);
    $specs = array_filter([
        'Model' => $product->model,
        'SKU' => $product->sku,
        'Category' => $product->category?->name,
        'Weight' => $product->weight ? rtrim(rtrim(number_format($product->weight, 3), '0'), '.').' kg' : null,
        'Sizes' => $sizes->implode(', ') ?: null,
        'Colors' => $colors->implode(', ') ?: null,
        'Tags' => implode(', ', $product->tag_list) ?: null,
    ]);
@endphp

@section('frontend_title', $title)
@section('frontend_description', $description)
@if (filled($product->meta_keywords))
    @section('frontend_keywords', $product->meta_keywords)
@endif
@section('frontend_image', $product->cover_url)
@section('page', 'product')
@section('main_class', 'gap-b')

@push('jsonld')
    <script type="application/ld+json">{!! json_encode(array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        'name' => $product->name,
        'image' => $images ?: null,
        'description' => $description,
        'sku' => $product->sku,
        'offers' => [
            '@type' => 'Offer',
            'url' => $product->url,
            'priceCurrency' => 'BDT',
            'price' => $product->display_price,
            'availability' => $inStock ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
        ],
    ]), JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endpush

@section('frontend_contents')
    <header class="ph ph--slim">
        <nav class="lr-crumbs" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            @foreach ($trail as $node) / <a href="{{ $node->url }}">{{ $node->name }}</a>@endforeach
        </nav>
        <h1>Product Details</h1>
    </header>

    <div class="pdp-wrap" data-pdp data-product-id="{{ $product->id }}" data-track="{{ $product->track_inventory ? 1 : 0 }}" data-low="{{ (int) ($product->getRawOriginal('low_stock') ?? 10) }}" data-flash="{{ $flashPercent }}" data-base-price="{{ (float) $product->price }}" data-base-old="{{ (float) ($product->compare_price ?? 0) }}" data-base-stock="{{ $stockTotal }}">
        <div class="pg" data-pg>
            <div class="pg__stage">
                <div class="pg__track" data-pg-track>
                    @foreach ($images as $src)
                        <img src="{{ $src }}" alt="{{ $product->name }} view {{ $loop->iteration }}" width="600" height="700" @if (! $loop->first) loading="lazy" @endif>
                    @endforeach
                </div>
                @if (count($images) > 1)
                    <button class="pg__nav pg__nav--prev" type="button" data-pg-prev aria-label="Previous image"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg></button>
                    <button class="pg__nav pg__nav--next" type="button" data-pg-next aria-label="Next image"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg></button>
                    <span class="pg__count" data-pg-count>1 | {{ count($images) }}</span>
                @endif
            </div>
            @if (count($images) > 1)
                <div class="pg__bar" aria-hidden="true"><span data-pg-cur>1 / {{ count($images) }}</span><i><b data-pg-prog></b></i></div>
            @endif
        </div>

        <div class="pdp">
            <div class="pdp__head">
                <h2>{{ $product->name }}</h2>
                @if ($product->sku)<p class="pdp__code">Product Code: {{ $product->sku }}</p>@endif
            </div>

            <p class="price"><span id="p-price">৳{{ $fmt($shownPrice) }}</span> <s id="p-old" @if (! $hasOld) hidden @endif>৳{{ $fmt($oldPrice) }}</s> <em id="p-badge" @if (! $hasOld) hidden @endif>{{ $badgePercent }}% OFF</em></p>
            <p class="pdp__stock" id="stock-chip">@if (! $inStock) Out of stock @elseif ($product->is_low_stock) Only {{ $stockTotal }} left @else In stock @endif</p>

            @if ($flashItem)
                <div class="lr-flashbox">
                    <b>Flash deal</b> <span>{{ $flashItem->deal->title }}</span>
                    @if ($flashItem->deal->show_countdown)
                        @include('frontend.layouts.flash_countdown', ['end' => $flashEnd])
                    @endif
                    @if ($flashItem->deal_stock)<small>Only {{ $flashItem->deal_stock }} left at this price</small>@endif
                </div>
            @endif

            @if ($colors->isNotEmpty())
                <div class="pdp__sizes">
                    <div class="size-head"><p>Color: <b data-color-name>{{ $default?->color }}</b></p></div>
                    <div class="sizes" data-opt="color">
                        @foreach ($colors as $color)
                            <button class="size {{ $default && $default->color === $color ? 'is-active' : '' }}" type="button" data-value="{{ $color }}">{{ $color }}</button>
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($sizes->isNotEmpty())
                <div class="pdp__sizes">
                    <div class="size-head"><p>Select Size</p></div>
                    <div class="sizes" data-opt="size">
                        @foreach ($sizes as $size)
                            <button class="size {{ $default && $default->size === $size ? 'is-active' : '' }}" type="button" data-value="{{ $size }}">{{ $size }}</button>
                        @endforeach
                    </div>
                    <p class="size-err" data-size-err hidden>Please select a size</p>
                </div>
            @endif

            <div class="pdp__cta">
                <div class="qty" aria-label="Quantity"><button type="button" data-qty-step="-1" aria-label="Decrease quantity">–</button><span data-qty>1</span><button type="button" data-qty-step="1" aria-label="Increase quantity">+</button></div>
                <button class="btn btn--bag" type="button" id="add-main" data-main-bag data-variant-id="{{ $default?->id ?? 0 }}" @disabled(! $inStock)><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 8h12l1 12H5L6 8z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/></svg><span>{{ $inStock ? 'Add to bag' : 'Out of stock' }}</span></button>
                <button class="btn btn--ghost" type="button" id="buy-now" @disabled(! $inStock)>Buy now</button>
                <button class="wish wish--pdp {{ $wished ? 'is-on' : '' }}" type="button" data-wish data-product-id="{{ $product->id }}" aria-label="Add to wishlist" aria-pressed="{{ $wished ? 'true' : 'false' }}"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10z"/></svg></button>
            </div>

            <ul class="perks perks--pdp">
                <li>{{ $product->is_free_delivery ? 'Free delivery' : 'Delivery across Bangladesh' }}</li>
                @if ($product->is_cod)<li>Cash on delivery</li>@endif
                @if ($product->is_returnable)<li>Return &amp; Exchange</li>@endif
            </ul>

            <div class="share" aria-label="Share this product">
                <a href="#" data-share="https://www.facebook.com/sharer/sharer.php?u={url}" target="_blank" rel="noopener" aria-label="Share on Facebook"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M13.5 20v-7h2.2l.4-2.6h-2.6V8.9c0-.8.3-1.3 1.4-1.3h1.3V5.3c-.3 0-1-.1-1.9-.1-2 0-3.2 1.2-3.2 3.3v1.9H9v2.6h2.1v7"/></svg></a>
                <a href="#" data-share="https://wa.me/?text={url}" target="_blank" rel="noopener" aria-label="Share on WhatsApp"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3.3a8.6 8.6 0 0 0-7.4 13l-1.1 4.2 4.3-1.1A8.6 8.6 0 1 0 12 3.3z"/><path d="M9.2 8.3c.3-.5.8-.5 1-.1l.7 1.5c.1.3 0 .6-.3.9l-.4.4c.6 1.2 1.6 2.2 2.8 2.8l.4-.4c.3-.3.6-.3.9-.2l1.5.7c.4.2.4.7 0 1.1-.8.8-1.8 1-2.9.6-2.5-.9-4.2-2.6-5.1-5.1-.3-1 0-1.9.9-2.2z"/></svg></a>
                <a href="#" data-share="https://twitter.com/intent/tweet?url={url}" target="_blank" rel="noopener" aria-label="Share on X"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4.5 4h3.8l11.2 16h-3.8L4.5 4z"/><path d="M4.8 20l6.2-7M19.2 4l-6 6.8"/></svg></a>
            </div>

            @if ($product->short_description)
                <div class="pdp__desc is-open"><p>{{ $product->short_description }}</p></div>
            @endif

            <div class="pdp__acc">
                <details class="acc" open>
                    <summary>Description</summary>
                    <div class="acc__body">
                        @if (\App\Support\HtmlSanitizer::looksLikeHtml($product->description))
                            <div class="product-rich">{!! \App\Support\HtmlSanitizer::clean($product->description) !!}</div>
                        @else
                            @forelse (preg_split('/\R{2,}/', trim((string) ($product->description ?: $product->short_description))) as $paragraph)
                                @if (trim($paragraph) !== '')<p>{!! nl2br(e(trim($paragraph))) !!}</p>@endif
                            @empty
                                <p>No description yet.</p>
                            @endforelse
                        @endif
                    </div>
                </details>
                @if ($specs)
                    <details class="acc">
                        <summary>Specifications</summary>
                        <div class="acc__body">
                            <ul>@foreach ($specs as $label => $value)<li><b>{{ $label }}:</b> {{ $value }}</li>@endforeach</ul>
                        </div>
                    </details>
                @endif
            </div>
        </div>
    </div>

    @if ($related->isNotEmpty())
        <section class="block block--pdp" aria-labelledby="h-rel">
            <div class="block__head"><h2 id="h-rel">You May Also Like</h2>
                <div class="block__nav"><button class="nav-btn" type="button" data-rail-go="-1" aria-label="Previous"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg></button><button class="nav-btn" type="button" data-rail-go="1" aria-label="Next"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg></button></div>
            </div>
            <div class="rail rail--products rail--pdp" data-pdp-rail>
                @foreach ($related as $item)
                    @include('frontend.layouts.product_card', ['product' => $item])
                @endforeach
            </div>
        </section>
    @endif

    <div class="pdp-sticky" data-sticky><button class="btn btn--bag" type="button" data-sticky-add @disabled(! $inStock)><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 8h12l1 12H5L6 8z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/></svg><span>Add to bag</span></button></div>

    <script type="application/json" id="pdp-variants">@json($variantData)</script>
@endsection
