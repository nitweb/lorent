@extends('frontend.dashboard')
@section('frontend_title', $setting('meta_title') ?: $setting('store_name'))
@section('page', 'home')

@section('frontend_contents')
    <h1 class="vh">{{ $setting('store_name') }}: online shopping in Bangladesh</h1>

    @include('frontend.home.01_hero')
    @include('frontend.home.02_category_rails')
    @include('frontend.home.03_flash_deals')
    @include('frontend.home.04_featured_products')
    @include('frontend.home.05_new_arrivals')
    @include('frontend.home.06_category_products')
    @include('frontend.home.07_brand_band')
@endsection
