@php
    $hasOld = session()->hasOldInput();
    $number = fn (?float $n) => $n === null ? '' : rtrim(rtrim(number_format($n, 2, '.', ''), '0'), '.');
    $benefitsText = old('benefits', $page ? implode("\n", $page->benefit_list) : '');
    $faqsText = old('faqs', $page ? collect($page->faq_list)->map(fn ($faq) => $faq['q'].' | '.$faq['a'])->implode("\n") : '');
    $isActive = $hasOld ? (bool) old('is_active') : ($page?->is_active ?? true);
    $field = fn (string $name, mixed $default = null) => old($name, $page?->{$name} ?? $default);
@endphp

<div class="grid lg:grid-cols-3 gap-6 items-start">
    <div class="lg:col-span-2 space-y-6">

        <section class="card">
            <div class="card-h"><h3>Hero section</h3></div>
            <div class="card-b">
                <div class="grid sm:grid-cols-2 gap-5">
                    <div>
                        <label class="lbl" for="title">Page title <span class="text-danger">*</span></label>
                        <input class="input" id="title" name="title" type="text" value="{{ $field('title') }}" required>
                        @error('title')<p class="text-danger text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label class="lbl" for="slug">Page link <span class="text-danger">*</span></label>
                        <div class="addon">
                            <span style="white-space:nowrap;flex:none;font-weight:600;font-size:13px">{{ preg_replace('#^https?://#', '', url('/lp')) }}/</span>
                            <input class="input" id="slug" name="slug" type="text" value="{{ $field('slug') }}" placeholder="your-product-name" autocomplete="off" required>
                        </div>
                        <p class="text-xs text-ink/50 mt-1.5">Lowercase letters, numbers and hyphens only.</p>
                        @error('slug')<p class="text-danger text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label class="lbl" for="headline">Headline <span class="text-danger">*</span></label>
                        <input class="input" id="headline" name="headline" type="text" value="{{ $field('headline') }}" required>
                        @error('headline')<p class="text-danger text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label class="lbl" for="subheadline">Sub headline</label>
                        <textarea class="input" id="subheadline" name="subheadline" rows="2">{{ $field('subheadline') }}</textarea>
                        @error('subheadline')<p class="text-danger text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="lbl" for="product_name">Product name <span class="text-danger">*</span></label>
                        <input class="input" id="product_name" name="product_name" type="text" value="{{ $field('product_name') }}" required>
                        @error('product_name')<p class="text-danger text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="lbl" for="button_text">Order button text <span class="text-danger">*</span></label>
                        <input class="input" id="button_text" name="button_text" type="text" value="{{ $field('button_text', 'Order Now') }}" required>
                        @error('button_text')<p class="text-danger text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="lbl" for="price">Price <span class="text-danger">*</span></label>
                        <div class="addon"><span>৳</span><input class="input" id="price" name="price" type="number" step="0.01" min="0" value="{{ old('price', $number($page?->price)) }}" required></div>
                        @error('price')<p class="text-danger text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="lbl" for="compare_price">Old price</label>
                        <div class="addon"><span>৳</span><input class="input" id="compare_price" name="compare_price" type="number" step="0.01" min="0" value="{{ old('compare_price', $number($page?->compare_price)) }}"></div>
                        @error('compare_price')<p class="text-danger text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label class="lbl" for="video_url">YouTube video link</label>
                        <input class="input" id="video_url" name="video_url" type="url" value="{{ $field('video_url') }}" placeholder="https://www.youtube.com/shorts/…">
                        @error('video_url')<p class="text-danger text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>
        </section>

        <section class="card">
            <div class="card-h"><h3>Benefits &amp; description</h3></div>
            <div class="card-b">
                <div class="grid gap-5">
                    <div>
                        <label class="lbl" for="benefits_title">Benefits heading</label>
                        <input class="input" id="benefits_title" name="benefits_title" type="text" value="{{ $field('benefits_title') }}" placeholder="Why choose this product?">
                    </div>
                    <div>
                        <label class="lbl" for="benefits">Benefits <span class="text-ink/50">(one per line)</span></label>
                        <textarea class="input" id="benefits" name="benefits" rows="7">{{ $benefitsText }}</textarea>
                        @error('benefits')<p class="text-danger text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="lbl" for="description">Description</label>
                        <textarea class="input" id="description" name="description" rows="9">{{ $field('description') }}</textarea>
                        @error('description')<p class="text-danger text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>
        </section>

        <section class="card">
            <div class="card-h"><h3>Certificate</h3></div>
            <div class="card-b">
                <div class="grid sm:grid-cols-2 gap-5">
                    <div class="sm:col-span-2">
                        <label class="lbl" for="certificate_title">Certificate heading</label>
                        <input class="input" id="certificate_title" name="certificate_title" type="text" value="{{ $field('certificate_title') }}">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="lbl" for="certificate_text">Certificate text</label>
                        <textarea class="input" id="certificate_text" name="certificate_text" rows="3">{{ $field('certificate_text') }}</textarea>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="drop block">
                            <input type="file" name="certificate_image" class="hidden" accept="image/*" data-preview="#cimg">
                            <img id="cimg" src="{{ $page?->certificate_image ? asset($page->certificate_image) : asset('assets/admin/img/no-image.svg') }}" class="w-full max-h-64 object-contain rounded-2xl mb-3" alt="">
                            <p class="font-bold">Upload certificate image</p>
                        </label>
                        @error('certificate_image')<p class="text-danger text-xs mt-2">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>
        </section>

        <section class="card">
            <div class="card-h"><h3>Customer reviews</h3></div>
            <div class="card-b">
                @if ($page && $page->reviews)
                    <div class="grid grid-cols-3 sm:grid-cols-4 gap-3 mb-4">
                        @foreach ($page->reviews as $path)
                            <label class="block relative">
                                <img src="{{ asset($path) }}" alt="" class="w-full aspect-[3/4] object-cover rounded-xl border border-line">
                                <span class="flex items-center gap-2 text-xs mt-1"><input type="checkbox" name="remove_reviews[]" value="{{ $path }}"> Remove</span>
                            </label>
                        @endforeach
                    </div>
                @endif
                <label class="lbl" for="reviews">Add review screenshots</label>
                <input class="input" id="reviews" name="reviews[]" type="file" accept="image/*" multiple>
                @error('reviews')<p class="text-danger text-xs mt-1">{{ $message }}</p>@enderror
                @error('reviews.*')<p class="text-danger text-xs mt-1">{{ $message }}</p>@enderror
            </div>
        </section>

        <section class="card">
            <div class="card-h"><h3>FAQ</h3></div>
            <div class="card-b">
                <label class="lbl" for="faqs">Questions <span class="text-ink/50">(one per line: Question | Answer)</span></label>
                <textarea class="input" id="faqs" name="faqs" rows="7">{{ $faqsText }}</textarea>
                @error('faqs')<p class="text-danger text-xs mt-1">{{ $message }}</p>@enderror
            </div>
        </section>
    </div>

    <div class="space-y-6">
        <section class="card">
            <div class="card-h"><h3>Product image</h3></div>
            <div class="card-b">
                <label class="drop block">
                    <input type="file" name="image" class="hidden" accept="image/*" data-preview="#himg">
                    <img id="himg" src="{{ $page ? $page->image_url : asset('assets/admin/img/no-image.svg') }}" class="w-full max-h-64 object-cover rounded-2xl mb-3" alt="">
                    <p class="font-bold">Upload product image</p>
                    <p class="text-xs text-ink/50 mt-1">Auto converted to WEBP</p>
                </label>
                @error('image')<p class="text-danger text-xs mt-2">{{ $message }}</p>@enderror
            </div>
        </section>

        <section class="card">
            <div class="card-h"><h3>Delivery &amp; contact</h3></div>
            <div class="card-b grid gap-5">
                <div>
                    <label class="lbl" for="delivery_inside">Inside Dhaka charge</label>
                    <div class="addon"><span>৳</span><input class="input" id="delivery_inside" name="delivery_inside" type="number" step="0.01" min="0" value="{{ old('delivery_inside', $number($page?->delivery_inside ?? 70)) }}" required></div>
                    @error('delivery_inside')<p class="text-danger text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="lbl" for="delivery_outside">Outside Dhaka charge</label>
                    <div class="addon"><span>৳</span><input class="input" id="delivery_outside" name="delivery_outside" type="number" step="0.01" min="0" value="{{ old('delivery_outside', $number($page?->delivery_outside ?? 150)) }}" required></div>
                    @error('delivery_outside')<p class="text-danger text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="lbl" for="phone">Phone</label>
                    <input class="input" id="phone" name="phone" type="text" value="{{ $field('phone') }}" placeholder="01825739089">
                </div>
                <div>
                    <label class="lbl" for="whatsapp">WhatsApp</label>
                    <input class="input" id="whatsapp" name="whatsapp" type="text" value="{{ $field('whatsapp') }}" placeholder="8801825739089">
                </div>
            </div>
        </section>

        <section class="card">
            <div class="card-h"><h3>Visibility</h3></div>
            <div class="card-b">
                <label class="lbl" for="is_active">Status</label>
                <select class="select" id="is_active" name="is_active">
                    <option value="1" @selected($isActive)>Active</option>
                    <option value="0" @selected(! $isActive)>Draft</option>
                </select>
            </div>
        </section>
    </div>
</div>

<div class="savebar mt-6">
    <a href="{{ route('admin.landing-pages.index') }}" class="btn btn-ghost">Cancel</a>
    <button type="submit" class="btn btn-primary">
        <svg class="ic ic-sm"><use href="#i-check" /></svg>Save landing page
    </button>
</div>

<script>
    (function () {
        var title = document.getElementById('title');
        var slug = document.getElementById('slug');
        if (!title || !slug) return;
        var touched = slug.value !== '';
        var clean = function (v) {
            return v.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
        };
        slug.addEventListener('input', function () { touched = slug.value !== ''; });
        slug.addEventListener('blur', function () { slug.value = clean(slug.value); });
        title.addEventListener('input', function () { if (!touched) slug.value = clean(title.value); });
    })();
</script>
