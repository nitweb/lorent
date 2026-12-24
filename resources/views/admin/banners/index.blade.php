@extends('admin.dashboard.dashboard')
@section('admin_title', 'Banners & Sliders · Nebula Mart Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="font-display font-extrabold text-2xl sm:text-[28px] tracking-tight">Banners & Sliders</h1>
            <p class="text-ink/55 mt-1">Home page hero: one image for each position, sized automatically.</p>
        </div>
        <a href="{{ route('admin.banners.create') }}" class="btn btn-primary">
            <svg class="ic ic-sm">
                <use href="#i-plus" />
            </svg>Add banner
        </a>
    </div>

    <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-6">
        @forelse ($banners as $banner)
            <article class="card overflow-hidden group">
                <div class="relative h-64 bg-bg flex items-center justify-center p-3">
                    <img src="{{ $banner->image_url }}" class="max-w-full max-h-full w-auto h-auto object-contain rounded-xl" alt="{{ $banner->alt_text }}">
                    <span class="absolute top-3 left-3">
                        <span class="badge {{ $banner->is_active ? 'b-success' : 'b-muted' }}">{{ $banner->is_active ? 'Active' : 'Draft' }}</span>
                    </span>
                </div>
                <div class="p-5 flex items-center justify-between gap-3">
                    <div>
                        <p class="font-bold">{{ $banner->alt_text }}</p>
                        <p class="text-xs text-ink/50">{{ \App\Models\Banner::SLOTS[$banner->slot]['label'] ?? $banner->slot }} · {{ $banner->slot_size['width'] }}×{{ $banner->slot_size['height'] }}</p>
                        <p class="text-xs text-ink/50">{{ $banner->link ?: 'No link' }}</p>
                    </div>
                    <div class="flex gap-1">
                        <a href="{{ route('admin.banners.edit', $banner) }}" class="icon-btn">
                            <svg class="ic">
                                <use href="#i-edit" />
                            </svg>
                        </a>
                        <form method="POST" action="{{ route('admin.banners.destroy', $banner) }}">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="icon-btn danger" data-delete="{{ $banner->alt_text }}">
                                <svg class="ic">
                                    <use href="#i-trash" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <p class="text-ink/55">No banners yet.</p>
        @endforelse
    </div>

@endsection
