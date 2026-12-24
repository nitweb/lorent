@extends('admin.dashboard.dashboard')
@section('admin_title', 'Create landing page · Nebula Mart Admin')
@section('admin_contents')

    <h1 class="font-display font-extrabold text-2xl sm:text-[28px] tracking-tight">Create landing page</h1>

    <form method="POST" action="{{ route('admin.landing-pages.store') }}" enctype="multipart/form-data" class="max-w-5xl">
        @csrf
        @include('admin.landing-pages._form', ['page' => null])
    </form>

@endsection
