<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'slug', 'title', 'headline', 'subheadline', 'product_name', 'price', 'compare_price', 'image', 'video_url',
    'button_text', 'benefits_title', 'benefits', 'description', 'certificate_title', 'certificate_text',
    'certificate_image', 'reviews', 'faqs', 'delivery_inside', 'delivery_outside', 'phone', 'whatsapp', 'is_active',
])]
class LandingPage extends Model
{
    protected function casts(): array
    {
        return [
            'price' => 'float',
            'compare_price' => 'float',
            'delivery_inside' => 'float',
            'delivery_outside' => 'float',
            'benefits' => 'array',
            'reviews' => 'array',
            'faqs' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(LandingOrder::class);
    }

    public function getUrlAttribute(): string
    {
        return route('landing.show', $this->slug);
    }

    public function getImageUrlAttribute(): string
    {
        return asset($this->image);
    }

    public function getDiscountPercentAttribute(): int
    {
        if (! $this->compare_price || $this->compare_price <= $this->price) {
            return 0;
        }

        return (int) round((1 - $this->price / $this->compare_price) * 100);
    }

    public function deliveryFor(string $zone): float
    {
        return $zone === 'inside_dhaka' ? $this->delivery_inside : $this->delivery_outside;
    }

    /** Embeddable YouTube address for a watch, shorts or youtu.be link; null when it is not YouTube. */
    public function getVideoEmbedUrlAttribute(): ?string
    {
        $url = (string) $this->video_url;

        if (preg_match('~(?:youtube\.com/(?:watch\?v=|shorts/|embed/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $url, $match)) {
            return 'https://www.youtube.com/embed/'.$match[1].'?rel=0';
        }

        return null;
    }

    /** @return list<string> */
    public function getBenefitListAttribute(): array
    {
        return array_values(array_filter((array) $this->benefits));
    }

    /** @return list<array{q: string, a: string}> */
    public function getFaqListAttribute(): array
    {
        return array_values(array_filter((array) $this->faqs, fn ($faq) => ! empty($faq['q']) && ! empty($faq['a'])));
    }
}
