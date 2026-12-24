@extends('frontend.dashboard')

@section('frontend_title', 'Shipping info | '.$setting('store_name'))
@section('frontend_description', $page->hero_subtitle)
@section('page', 'shipping')

@php
    $sections = [];
    $sections[] = [
        'title' => $page->zones_title,
        'intro' => $page->zones_text,
        'items' => collect($zones)->map(fn ($z) => $z['label'].': ৳'.number_format($z['fee']).($z['time'] ? ', '.$z['time'] : '').(filled($z['areas']) ? ' ('.$z['areas'].')' : ''))->all(),
    ];
    if (! empty($page->know_items)) {
        $sections[] = ['title' => $page->know_title, 'items' => collect($page->know_items)->map(fn ($i) => $i['title'].': '.$i['text'])->all()];
    }
    if (! empty($page->flow_steps)) {
        $sections[] = ['title' => $page->flow_title, 'intro' => $page->flow_text, 'ordered' => true, 'items' => collect($page->flow_steps)->map(fn ($s) => $s['title'].': '.$s['text'])->all()];
    }
@endphp

@section('frontend_contents')
    @include('frontend.layouts.legal_doc', [
        'title' => $page->hero_title,
        'subtitle' => $page->hero_subtitle,
        'updated' => null,
        'lead' => null,
        'sections' => $sections,
        'cta' => ['title' => $page->cta_title, 'text' => $page->cta_text],
    ])
@endsection
