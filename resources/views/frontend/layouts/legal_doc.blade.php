{{-- Expects $title, $subtitle, $updated (nullable), $lead (nullable) and $sections: list of [title, intro?, items?, ordered?, html?]. --}}
@php
    $sections = collect($sections)->values()->map(fn ($s, $i) => $s + ['id' => 's'.($i + 1)]);
@endphp
<header class="ph"><h1>{{ $title }}</h1><p>{{ $subtitle }}</p></header>
<div class="w">
    <div class="pol">
        <aside class="box toc">
            <h3>On this page</h3>
            @foreach ($sections as $section)
                <a href="#{{ $section['id'] }}" @if ($loop->first) class="on" @endif>{{ $loop->iteration }}. {{ $section['title'] }}</a>
            @endforeach
        </aside>
        <article class="box doc">
            @if (! empty($updated))<span class="tag">Last updated: {{ $updated }}</span>@endif
            @if (! empty($lead))<p class="lead">{{ $lead }}</p>@endif
            @foreach ($sections as $section)
                <section id="{{ $section['id'] }}">
                    <h2><b>{{ $loop->iteration }}</b>{{ $section['title'] }}</h2>
                    @if (! empty($section['intro']))<p>{{ $section['intro'] }}</p>@endif
                    @if (! empty($section['html']))
                        {{ $section['html'] }}
                    @endif
                    @if (! empty($section['items']))
                        @if (! empty($section['ordered']))
                            <ol>@foreach ($section['items'] as $item)<li>{{ $item }}</li>@endforeach</ol>
                        @else
                            <ul class="two">@foreach ($section['items'] as $item)<li>{{ $item }}</li>@endforeach</ul>
                        @endif
                    @endif
                </section>
            @endforeach
            @if (! empty($cta))
                <section class="doc__cta">
                    <h2>{{ $cta['title'] }}</h2>
                    <p>{{ $cta['text'] }}</p>
                    <a class="btn" href="{{ route('contact.show') }}">Contact us</a>
                </section>
            @endif
        </article>
    </div>
</div>
