<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
@if ($setting('favicon'))
    <link rel="icon" href="{{ asset($setting('favicon')) }}">
@else
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/frontend/images/favicon.svg') }}">
@endif
<meta name="theme-color" content="{{ $setting('color_primary') }}">
<link rel="stylesheet" href="{{ asset('assets/frontend/css/variables.css') }}?v={{ time() }}">
@include('frontend.layouts.theme')
<link rel="stylesheet" href="{{ asset('assets/frontend/css/style.css') }}?v={{ time() }}">
<link rel="stylesheet" href="{{ asset('assets/frontend/css/pages/landing.css') }}?v={{ time() }}">
