<div class="grid lg:grid-cols-3 gap-6 items-start">
    <div class="lg:col-span-2 space-y-6">

        <section class="card">
            <div class="card-h">
                <h3>Banner content</h3>
            </div>
            <div class="card-b">
                <div class="grid sm:grid-cols-2 gap-5">
                    <div class="sm:col-span-2">
                        <label class="lbl" for="slot">Position on home page</label>
                        <select class="select" id="slot" name="slot">
                            @foreach (\App\Models\Banner::SLOTS as $key => $slot)
                                <option value="{{ $key }}" data-w="{{ $slot['width'] }}" data-h="{{ $slot['height'] }}" @selected(old('slot', $banner?->slot ?? 'a') === $key)>{{ $slot['label'] }} · {{ $slot['width'] }}×{{ $slot['height'] }}</option>
                            @endforeach
                        </select>
                        <p class="text-xs text-ink/50 mt-1">One banner per position. If you add more, only the first active one is shown.</p>
                        @error('slot')
                            <p class="text-danger text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label class="lbl" for="alt_text">Alt name</label>
                        <input class="input" id="alt_text" name="alt_text" type="text" value="{{ old('alt_text', $banner?->alt_text) }}">
                        @error('alt_text')
                            <p class="text-danger text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="lbl" for="eyebrow">Small label (optional)</label>
                        <input class="input" id="eyebrow" name="eyebrow" type="text" maxlength="60" value="{{ old('eyebrow', $banner?->eyebrow) }}" placeholder="New arrivals">
                        @error('eyebrow')
                            <p class="text-danger text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="lbl" for="title">Headline (optional)</label>
                        <input class="input" id="title" name="title" type="text" maxlength="120" value="{{ old('title', $banner?->title) }}" placeholder="Winter '26 Collection">
                        @error('title')
                            <p class="text-danger text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label class="lbl" for="button_text">Button text (main position only, optional)</label>
                        <input class="input" id="button_text" name="button_text" type="text" maxlength="40" value="{{ old('button_text', $banner?->button_text) }}" placeholder="Shop now">
                        @error('button_text')
                            <p class="text-danger text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="lbl" for="link">Link</label>
                        <input class="input" id="link" name="link" type="text" value="{{ old('link', $banner?->link) }}" placeholder="/shop">
                        @error('link')
                            <p class="text-danger text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="lbl" for="sort_order">Display order</label>
                        <input class="input" id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $banner?->sort_order ?? 1) }}">
                        @error('sort_order')
                            <p class="text-danger text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </section>

        <section class="card">
            <div class="card-h">
                <h3>Image</h3>
            </div>
            <div class="card-b">
                <label class="drop block">
                    <input type="file" name="image" class="hidden" accept="image/*" data-preview="#bimg">
                    <img id="bimg" src="{{ $banner ? $banner->image_url : asset('assets/admin/img/no-image.svg') }}" class="w-full max-h-64 object-cover rounded-2xl mb-3" style="aspect-ratio: {{ $banner ? $banner->slot_size['width'].' / '.$banner->slot_size['height'] : '900 / 1000' }}" alt="">
                    <p class="font-bold">Upload banner image</p>
                    <p class="text-xs text-ink/50 mt-1">Auto cropped to <b id="slot-size">{{ $banner ? $banner->slot_size['width'].'×'.$banner->slot_size['height'] : '900×1000' }}</b> · WEBP</p>
                </label>
                @error('image')
                    <p class="text-danger text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>
        </section>

    </div>

    <div class="space-y-6">
        <section class="card">
            <div class="card-h">
                <h3>Visibility</h3>
            </div>
            <div class="card-b">
                <label class="lbl" for="is_active">Status</label>
                <select class="select" id="is_active" name="is_active">
                    <option value="1" @selected(old('is_active', $banner?->is_active ?? true) == 1)>Active</option>
                    <option value="0" @selected(old('is_active', $banner?->is_active ?? true) == 0)>Draft</option>
                </select>
            </div>
        </section>
    </div>
</div>

<div class="savebar mt-6">
    <a href="{{ route('admin.banners.index') }}" class="btn btn-ghost">Cancel</a>
    <button type="submit" class="btn btn-primary">
        <svg class="ic ic-sm">
            <use href="#i-check" />
        </svg>Save banner
    </button>
</div>

<script>
    (function () {
        var slot = document.getElementById('slot'), img = document.getElementById('bimg'), label = document.getElementById('slot-size');
        if (!slot) return;
        function sync() {
            var o = slot.options[slot.selectedIndex];
            label.textContent = o.dataset.w + '×' + o.dataset.h;
            img.style.aspectRatio = o.dataset.w + ' / ' + o.dataset.h;
        }
        slot.addEventListener('change', sync);
    })();
</script>
