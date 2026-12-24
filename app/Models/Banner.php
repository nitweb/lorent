<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['slot', 'alt_text', 'eyebrow', 'title', 'button_text', 'link', 'image', 'sort_order', 'is_active'])]
class Banner extends Model
{
    /**
     * The home page hero layout: one banner per slot, each with its own image size.
     *
     * @var array<string, array{label: string, width: int, height: int}>
     */
    public const SLOTS = [
        'a' => ['label' => 'Main (large, left)', 'width' => 900, 'height' => 1000],
        'b' => ['label' => 'Wide (top right)', 'width' => 1000, 'height' => 330],
        'c' => ['label' => 'Small 1 (bottom)', 'width' => 500, 'height' => 580],
        'd' => ['label' => 'Small 2 (bottom)', 'width' => 500, 'height' => 580],
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    #[Scope]
    protected function active(Builder $query): void
    {
        $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    public function getImageUrlAttribute(): string
    {
        return asset($this->image);
    }

    public function getSlotSizeAttribute(): array
    {
        return self::SLOTS[$this->slot] ?? self::SLOTS['a'];
    }
}
