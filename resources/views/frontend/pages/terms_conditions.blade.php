@extends('frontend.dashboard')

@section('frontend_title', 'Terms of service | '.$setting('store_name'))
@section('frontend_description', $page->hero_subtitle)
@section('page', 'terms')

@section('frontend_contents')
    @include('frontend.layouts.legal_doc', [
        'title' => $page->hero_title,
        'subtitle' => $page->hero_subtitle,
        'updated' => $page->last_updated?->format('j F Y'),
        'lead' => collect($page->keys)->pluck('text')->filter()->first(),
        'sections' => collect($page->clauses)->map(fn ($clause) => ['title' => $clause['title'], 'html' => \App\Support\PolicyText::render($clause['body'])])->all(),
        'cta' => ['title' => $page->cta_title, 'text' => $page->cta_text],
    ])
@endsection
