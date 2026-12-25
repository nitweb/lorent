@extends('frontend.dashboard')

@section('frontend_title', 'Page not found | '.$setting('store_name'))
@section('page', 'not-found')

@section('frontend_contents')
    <section class="nf">
        <div class="nf__code" role="img" aria-label="404"><span>4</span><i><img src="{{ asset('assets/frontend/images/lorent/logo-o.png') }}" alt=""></i><span>4</span></div>
        <p class="nf__tag">Wear your legacy</p>
        <h1>This page has stepped out of style</h1>
        <p>The page you are looking for is not here. Let us take you back to something beautiful.</p>
        <div class="nf__btns"><a class="btn" href="{{ route('home') }}">Back to home</a><a class="nf__alt" href="{{ route('shop') }}">Explore the collection</a></div>
        <nav aria-label="Popular">
            @foreach ($menuCategories as $category)
                <a href="{{ $category->url }}">{{ $category->name }}</a>
            @endforeach
        </nav>
    </section>
@endsection
