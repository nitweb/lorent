@extends('frontend.dashboard.dashboard')

@section('frontend_title', 'Page not found | '.$setting('store_name'))
@section('frontend_description', 'The page you are looking for does not exist or has been moved.')
@section('page', '404')

@section('frontend_contents')
    <section class="nf" aria-labelledby="nf-title">
        <div class="nf-card">
            <div class="nf-art" aria-hidden="true">
                <svg class="nf-bag" viewBox="0 0 160 160" fill="none">
                    <path d="M54 62V50a26 26 0 0 1 52 0v12" stroke="#0B3A8C" stroke-width="7" stroke-linecap="round" />
                    <path d="M30 62h100l8 80a8 8 0 0 1-8 8H30a8 8 0 0 1-8-8l8-80z" fill="#0B3A8C" />
                    <path d="M30 62h100l2 20H28l2-20z" fill="#082B69" />
                    <circle cx="56" cy="62" r="5" fill="#fff" />
                    <circle cx="104" cy="62" r="5" fill="#fff" />
                    <text x="80" y="128" text-anchor="middle" font-family="Plus Jakarta Sans,Inter,sans-serif" font-weight="800" font-size="34" fill="#fff">404</text>
                    <path d="M62 100q18 -10 36 0" stroke="#F5A800" stroke-width="5" stroke-linecap="round" fill="none" transform="translate(0 -4)" />
                </svg>
                <span class="nf-tag">Not found</span>
            </div>
            <span class="nf-status">Error 404</span>
            <h1 id="nf-title" class="nf-title">Oops! This page is out of stock</h1>
            <p class="nf-text">The page you are looking for does not exist or has been moved. Keep shopping, great deals are waiting.</p>
            <div class="nf-actions">
                <a href="{{ route('home') }}" class="nf-btn p">Go home</a>
                <a href="{{ route('shop') }}" class="nf-btn s"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 7h12l-1 13H7L6 7z" />
                        <path d="M9 7a3 3 0 0 1 6 0" />
                    </svg>Shop now</a>
            </div>
            <div class="nf-perks"><span>Cash on delivery</span><span>7-day easy returns</span><span>Delivery across Bangladesh</span></div>
        </div>
    </section>
@endsection
