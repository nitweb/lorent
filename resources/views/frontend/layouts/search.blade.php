<div class="search" id="search" role="dialog" aria-label="Search">
    <form class="search__row" action="{{ route('search') }}" method="get">
        <input class="search__input" id="searchInput" type="search" name="q" placeholder="Search for products" autocomplete="off">
        <button class="btn btn--sm" type="submit">Search</button>
        <button class="icon-btn" type="button" data-close aria-label="Close search"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg></button>
    </form>
    <h3>Popular</h3>
    <div class="chips">
        @foreach ($menuCategories->take(7) as $root)
            <a class="chip" href="{{ $root->url }}">{{ $root->name }}</a>
        @endforeach
    </div>
</div>
