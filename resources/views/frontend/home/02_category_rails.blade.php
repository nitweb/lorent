@php
    $railParents = $homeCategories->filter(fn ($c) => $c->children->isNotEmpty())->values();
    $railLoose = $homeCategories->filter(fn ($c) => $c->children->isEmpty())->values();
@endphp
@foreach ($railParents as $parent)
    <section class="block" aria-labelledby="h-cat-{{ $parent->id }}">
        <div class="block__head"><h2 id="h-cat-{{ $parent->id }}">{{ $parent->name }}</h2><a class="u-link" href="{{ $parent->url }}">Explore All</a></div>
        <div class="rail-wrap">
            <button class="arrow arrow--prev" type="button" data-rail-prev aria-label="Previous">‹</button>
            <div class="rail" data-rail>
                @foreach ($parent->children as $child)
                    <a class="cat-card" href="{{ $child->url }}"><img src="{{ $child->image_url ?: asset('assets/frontend/images/placeholder.svg') }}" alt="" width="600" height="750" loading="lazy"><span>{{ $child->name }}</span></a>
                @endforeach
            </div>
            <button class="arrow arrow--next" type="button" data-rail-next aria-label="Next">›</button>
        </div>
    </section>
@endforeach
@if ($railLoose->isNotEmpty())
    <section class="block" aria-labelledby="h-cat-loose">
        <div class="block__head"><h2 id="h-cat-loose">Shop by Category</h2><a class="u-link" href="{{ route('shop') }}">Explore All</a></div>
        <div class="rail-wrap">
            <button class="arrow arrow--prev" type="button" data-rail-prev aria-label="Previous">‹</button>
            <div class="rail" data-rail>
                @foreach ($railLoose as $category)
                    <a class="cat-card" href="{{ $category->url }}"><img src="{{ $category->image_url ?: asset('assets/frontend/images/placeholder.svg') }}" alt="" width="600" height="750" loading="lazy"><span>{{ $category->name }}</span></a>
                @endforeach
            </div>
            <button class="arrow arrow--next" type="button" data-rail-next aria-label="Next">›</button>
        </div>
    </section>
@endif
