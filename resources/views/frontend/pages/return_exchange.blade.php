@extends('frontend.dashboard')

@section('frontend_title', 'Returns & refunds | '.$setting('store_name'))
@section('frontend_description', $page->hero_subtitle)
@section('page', 'returns')

@php
    $fill = fn (?string $text) => \App\Models\ReturnsPage::replacePlaceholders($text);
    $sections = [];
    $sections[] = ['title' => $fill($page->win_title), 'intro' => $fill($page->win_text), 'items' => $page->win_needs ?: null];
    if (! empty($page->steps)) {
        $sections[] = ['title' => $page->steps_title, 'intro' => $page->steps_text, 'ordered' => true, 'items' => collect($page->steps)->map(fn ($s) => $s['title'].': '.$fill($s['text']))->all()];
    }
    $sections[] = ['title' => $page->nope_title, 'intro' => $page->nope_text, 'items' => $page->nope_items ?: null];
@endphp

@section('frontend_contents')
    @include('frontend.layouts.legal_doc', [
        'title' => $page->hero_title,
        'subtitle' => $page->hero_subtitle,
        'updated' => null,
        'lead' => $page->win_caption,
        'sections' => $sections,
        'cta' => ['title' => $page->help_title, 'text' => $page->help_text],
    ])
@endsection
