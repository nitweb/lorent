@extends('admin.dashboard.dashboard')
@section('admin_title', 'Landing pages · Nebula Mart Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="font-display font-extrabold text-2xl sm:text-[28px] tracking-tight">Landing pages</h1>
            <p class="text-ink/55 mt-1">One-product sales pages with their own order form.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.landing-orders.index') }}" class="btn btn-ghost">View orders</a>
            <a href="{{ route('admin.landing-pages.create') }}" class="btn btn-primary">
                <svg class="ic ic-sm"><use href="#i-plus" /></svg>Create landing page
            </a>
        </div>
    </div>

    <section class="card">
        <div class="overflow-x-auto">
            <table class="tbl" id="tbl">
                <thead>
                    <tr>
                        <th>Page</th>
                        <th>Price</th>
                        <th>Orders</th>
                        <th>Link</th>
                        <th>Active</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pages as $page)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <img src="{{ $page->image_url }}" alt="" class="w-12 h-12 rounded-xl object-cover border border-line">
                                    <div>
                                        <b>{{ $page->title }}</b>
                                        <p class="text-xs text-ink/55">{{ $page->product_name }}</p>
                                    </div>
                                </div>
                            </td>
                            <td><b>৳{{ number_format($page->price) }}</b>@if ($page->compare_price) <s class="text-ink/45 text-xs">৳{{ number_format($page->compare_price) }}</s>@endif</td>
                            <td>{{ $page->orders_count }}</td>
                            <td><a href="{{ $page->url }}" target="_blank" rel="noopener" class="text-primary font-semibold">/lp/{{ $page->slug }}</a></td>
                            <td>
                                <form method="POST" action="{{ route('admin.landing-pages.toggle', $page) }}">
                                    @csrf
                                    @method('PATCH')
                                    <label class="switch"><input type="checkbox" @checked($page->is_active) onchange="this.form.submit()"><i></i></label>
                                </form>
                            </td>
                            <td>
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ $page->url }}" target="_blank" rel="noopener" class="icon-btn" title="View landing page">
                                        <svg class="ic"><use href="#i-eye" /></svg>
                                    </a>
                                    <a href="{{ route('admin.landing-pages.edit', $page) }}" class="icon-btn" title="Edit">
                                        <svg class="ic"><use href="#i-edit" /></svg>
                                    </a>
                                    <form method="POST" action="{{ route('admin.landing-pages.destroy', $page) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="icon-btn danger" data-delete="{{ $page->title }}" title="Delete">
                                            <svg class="ic"><use href="#i-trash" /></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-ink/55">No landing pages yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($pages->hasPages())
            <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4 border-t border-line">
                <p class="text-sm text-ink/55">Showing <b class="text-ink">{{ $pages->firstItem() }}–{{ $pages->lastItem() }}</b> of <b class="text-ink">{{ $pages->total() }}</b> results</p>
                <div class="pg flex items-center gap-1">
                    @if ($pages->onFirstPage())
                        <span class="px-1 text-ink/30" aria-hidden="true">‹</span>
                    @else
                        <a href="{{ $pages->previousPageUrl() }}" aria-label="Previous">‹</a>
                    @endif
                    @foreach ($pages->getUrlRange(1, $pages->lastPage()) as $number => $url)
                        <a href="{{ $url }}" @class(['active' => $number === $pages->currentPage()])>{{ $number }}</a>
                    @endforeach
                    @if ($pages->hasMorePages())
                        <a href="{{ $pages->nextPageUrl() }}" aria-label="Next">›</a>
                    @else
                        <span class="px-1 text-ink/30" aria-hidden="true">›</span>
                    @endif
                </div>
            </div>
        @endif
    </section>

@endsection
