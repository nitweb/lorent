@extends('admin.dashboard.dashboard')
@section('admin_title', 'Edit landing page · Nebula Mart Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-4">
        <h1 class="font-display font-extrabold text-2xl sm:text-[28px] tracking-tight">Edit landing page</h1>
        <a href="{{ $page->url }}" target="_blank" rel="noopener" class="btn btn-ghost">View page</a>
    </div>

    <form method="POST" action="{{ route('admin.landing-pages.update', $page) }}" enctype="multipart/form-data" class="max-w-5xl">
        @csrf
        @method('PUT')
        @include('admin.landing-pages._form', ['page' => $page])
    </form>

@endsection
