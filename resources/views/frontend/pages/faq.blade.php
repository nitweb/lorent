@extends('frontend.dashboard')

@section('frontend_title', 'FAQ | '.$setting('store_name'))
@section('frontend_description', 'Quick answers about orders, delivery, payments and returns.')
@section('page', 'faq')

@push('jsonld')
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $faqs->map(fn ($faq) => [
            '@type' => 'Question',
            'name' => $faq->question,
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags((string) $faq->answer)],
        ])->values()->all(),
    ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endpush

@section('frontend_contents')
    <header class="ph"><h1>Frequently asked questions</h1><p>Quick answers about orders, delivery and returns.</p></header>
    <div class="w fq">
        @forelse ($categories as $key => $label)
            <h2 class="fq__cat">{{ $label }}</h2>
            <div class="faq">
                @foreach ($faqs->where('category', $key) as $faq)
                    <details name="faq-{{ $key }}" @if ($loop->parent->first && $loop->first) open @endif>
                        <summary>{{ $faq->question }}</summary>
                        <p>{!! nl2br(e($faq->answer)) !!}</p>
                    </details>
                @endforeach
            </div>
        @empty
            <div class="lr-empty"><h2>No questions yet</h2><p>Please contact us and we will be happy to help.</p><a class="btn" href="{{ route('contact.show') }}">Contact us</a></div>
        @endforelse
    </div>
@endsection
