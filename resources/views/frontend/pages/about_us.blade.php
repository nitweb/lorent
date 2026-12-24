@extends('frontend.dashboard')

@section('frontend_title', 'About us | '.$setting('store_name'))
@section('frontend_description', $about->hero_subtitle)
@section('page', 'about')

@php
    $paragraphs = preg_split('/\R{2,}/', trim((string) $about->story_text));
    $gallery = collect($about->gallery)->filter(fn ($slot) => ! empty($slot['image']));
@endphp

@section('frontend_contents')
    <header class="ph"><h1>{{ $about->hero_title }}</h1><p>{{ $about->hero_subtitle }}</p></header>
    <div class="w">
        <div class="g g2">
            <img class="pic" src="{{ $about->imageUrl($about->hero_image) }}" alt="{{ $about->hero_caption ?: $about->hero_title }}" width="1000" height="800" fetchpriority="high">
            <div class="g" style="align-content:center;padding:0 12px">
                <h2>{{ $about->story_title }}</h2>
                @foreach ($paragraphs as $paragraph)<p>{{ $paragraph }}</p>@endforeach
                @if (! empty($about->story_points))
                    <ul class="lr-checks">@foreach ($about->story_points as $point)<li>{{ $point }}</li>@endforeach</ul>
                @endif
                <a class="btn" href="{{ route('shop') }}">Shop the collection</a>
            </div>
        </div>

        @if (! empty($about->stats))
            <div class="box stats">
                @foreach ($about->stats as $stat)<p><b>{{ $stat['value'] }}{{ $stat['suffix'] ?? '' }}</b>{{ $stat['label'] }}</p>@endforeach
            </div>
        @endif

        <div class="g g2">
            @if ($about->mission_text)<div class="box g"><h3>Our mission</h3><p>{{ $about->mission_text }}</p></div>@endif
            @if ($about->vision_text)<div class="box g"><h3>Our vision</h3><p>{{ $about->vision_text }}</p></div>@endif
        </div>

        @if (! empty($about->values))
            <h2 class="lr-h2">{{ $about->values_title }}</h2>
            @if ($about->values_subtitle)<p class="lr-sub">{{ $about->values_subtitle }}</p>@endif
            <div class="g g3">
                @foreach ($about->values as $value)
                    <div class="box g"><h3>{{ $value['title'] }}</h3><p>{{ $value['text'] }}</p></div>
                @endforeach
            </div>
        @endif

        @if (! empty($about->steps))
            <h2 class="lr-h2">{{ $about->process_title }}</h2>
            @if ($about->process_subtitle)<p class="lr-sub">{{ $about->process_subtitle }}</p>@endif
            <div class="g g3">
                @foreach ($about->steps as $step)
                    <div class="box g"><h3>{{ $loop->iteration }}. {{ $step['title'] }}</h3><p>{{ $step['text'] }}</p></div>
                @endforeach
            </div>
        @endif

        @if ($gallery->isNotEmpty())
            <h2 class="lr-h2">{{ $about->gallery_title }}</h2>
            <div class="g g3">
                @foreach ($gallery as $slot)
                    <img class="pic" src="{{ $about->imageUrl($slot['image']) }}" alt="{{ $slot['alt'] ?? '' }}" width="600" height="600" loading="lazy">
                @endforeach
            </div>
        @endif

        <div class="box doc__cta">
            <h2>{{ $about->cta_title }}</h2>
            <p>{{ $about->cta_text }}</p>
            <a class="btn" href="{{ route('contact.show') }}">Contact us</a>
        </div>
    </div>
@endsection
