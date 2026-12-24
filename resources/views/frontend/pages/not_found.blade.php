@extends('frontend.dashboard')

@section('frontend_title', 'Page not found | '.$setting('store_name'))
@section('page', 'not-found')

@section('frontend_contents')
    <div class="w">
        <div class="box nf">
            <p class="nf__code">404</p>
            <h1>We can't find that page</h1>
            <p>The link may be old or the page may have moved. Try the shop or go back home.</p>
            <div class="nf__act"><a class="btn" href="{{ route('home') }}">Back to home</a><a class="btn btn--ghost" href="{{ route('shop') }}">Browse products</a></div>
        </div>
    </div>
@endsection
