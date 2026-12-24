@extends('admin.dashboard.dashboard')
@section('admin_title', 'Clear Cache · Nebula Mart Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="font-display font-extrabold text-2xl sm:text-[28px] tracking-tight">Clear Cache</h1>
            <p class="text-ink/55 mt-1">Refresh the website when it still shows old data after a change or update.</p>
        </div>
    </div>

    <style>
        .cc-grid{display:grid;gap:1.25rem}
        @media (min-width:1024px){.cc-grid{grid-template-columns:minmax(0,1.6fr) minmax(0,1fr);align-items:start}}
        .cc-list{list-style:none;margin:0;padding:0}
        .cc-list li{display:flex;align-items:center;gap:14px;padding:14px 22px;border-bottom:1px solid rgb(var(--color-line))}
        .cc-list li:last-child{border-bottom:0}
        .cc-ic{width:36px;height:36px;border-radius:10px;display:grid;place-items:center;flex:none;background:rgb(var(--color-primary)/.1);color:rgb(var(--color-primary))}
        .cc-list b{display:block;font-weight:700;font-size:14px}
        .cc-list small{display:block;color:rgb(var(--color-ink)/.55);font-size:12.5px;margin-top:2px}
        .cc-note{display:flex;gap:12px;padding:14px 16px;border-radius:14px;background:rgb(var(--color-success)/.08);color:rgb(var(--color-success));font-size:13.5px;line-height:1.5}
        .cc-note svg{flex:none;margin-top:2px}
        .cc-note span{color:rgb(var(--color-ink)/.75)}
        .cc-steps{margin:0;padding:0;list-style:none;display:grid;gap:12px;font-size:14px;color:rgb(var(--color-ink)/.75)}
        .cc-steps li{display:flex;gap:10px;align-items:flex-start}
        .cc-steps i{font-style:normal;flex:none;width:22px;height:22px;border-radius:50%;display:grid;place-items:center;font-size:12px;font-weight:800;background:rgb(var(--color-primary)/.1);color:rgb(var(--color-primary))}
    </style>

    <div class="cc-grid">

        <section class="card">
            <div class="card-h">
                <h3>What will be cleared</h3>
                <span class="badge">{{ count($steps) }} caches</span>
            </div>
            <ul class="cc-list">
                @foreach ($steps as $label => $description)
                    <li>
                        <span class="cc-ic"><svg class="ic ic-sm"><use href="#i-check" /></svg></span>
                        <div>
                            <b>{{ $label }}</b>
                            <small>{{ $description }}</small>
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>

        <div class="space-y-5">
            <section class="card">
                <div class="card-h"><h3>Clear everything</h3></div>
                <div class="card-b space-y-4">
                    <p class="cc-note">
                        <svg class="ic ic-sm"><use href="#i-shield" /></svg>
                        <span>Safe to run. No data, images or settings are deleted. The first visit afterwards may load a little slower while the cache rebuilds.</span>
                    </p>

                    @if (auth('admin')->user()->hasPermission('settings:edit'))
                        <form id="cache-form" method="POST" action="{{ route('admin.cache.clear') }}">
                            @csrf
                            <button type="button" id="cache-open" class="btn btn-primary w-full">
                                <svg class="ic ic-sm"><use href="#i-refresh" /></svg>Clear all cache
                            </button>
                        </form>
                    @else
                        <p class="text-ink/55 text-sm">You can view this page, but you need edit permission to clear the cache.</p>
                    @endif
                </div>
            </section>

            <section class="card">
                <div class="card-h"><h3>When to use it</h3></div>
                <div class="card-b">
                    <ul class="cc-steps">
                        <li><i>1</i>After uploading new files or an update to the live server.</li>
                        <li><i>2</i>When a change in the admin panel is not visible on the website.</li>
                        <li><i>3</i>When a page shows old text, prices or images.</li>
                    </ul>
                </div>
            </section>
        </div>
    </div>

    <div id="cache-modal" class="modal">
        <div class="p-7 text-center">
            <span class="w-16 h-16 rounded-2xl bg-primary/10 text-primary grid place-items-center mx-auto mb-4">
                <svg class="ic ic-lg"><use href="#i-refresh" /></svg>
            </span>
            <h3 class="font-display font-extrabold text-xl">Clear all cache?</h3>
            <p class="text-ink/60 mt-2">The website will refresh its stored data. Nothing is deleted from your store.</p>
            <div class="flex gap-3 mt-6">
                <button type="button" class="btn btn-ghost flex-1" data-close>Cancel</button>
                <button type="button" id="cache-confirm" class="btn btn-primary flex-1">Yes, clear cache</button>
            </div>
        </div>
    </div>

    <script>
        (function () {
            var modal = document.getElementById('cache-modal');
            var open = document.getElementById('cache-open');
            var confirmButton = document.getElementById('cache-confirm');
            var form = document.getElementById('cache-form');
            if (!modal || !open || !form) return;
            open.addEventListener('click', function () { modal.classList.add('open'); });
            confirmButton.addEventListener('click', function () {
                confirmButton.disabled = true;
                confirmButton.textContent = 'Clearing…';
                form.submit();
            });
        })();
    </script>

@endsection
