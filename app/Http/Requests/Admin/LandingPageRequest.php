<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LandingPageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $page = $this->route('landing_page');
        $creating = $this->isMethod('post');

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:120', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('landing_pages', 'slug')->ignore($page)],
            'headline' => ['required', 'string', 'max:255'],
            'subheadline' => ['nullable', 'string', 'max:1000'],
            'product_name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'compare_price' => ['nullable', 'numeric', 'min:0'],
            'button_text' => ['required', 'string', 'max:60'],
            'video_url' => ['nullable', 'url', 'max:255'],
            'benefits_title' => ['nullable', 'string', 'max:255'],
            'benefits' => ['nullable', 'string', 'max:4000'],
            'description' => ['nullable', 'string', 'max:10000'],
            'certificate_title' => ['nullable', 'string', 'max:255'],
            'certificate_text' => ['nullable', 'string', 'max:2000'],
            'faqs' => ['nullable', 'string', 'max:8000'],
            'delivery_inside' => ['required', 'numeric', 'min:0'],
            'delivery_outside' => ['required', 'numeric', 'min:0'],
            'phone' => ['nullable', 'string', 'max:30'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'is_active' => ['required', 'boolean'],
            'image' => [$creating ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'certificate_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'reviews' => ['nullable', 'array', 'max:20'],
            'reviews.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_reviews' => ['nullable', 'array'],
            'remove_reviews.*' => ['string'],
        ];
    }
}
