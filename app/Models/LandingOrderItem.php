<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'landing_order_id', 'landing_page_id', 'product_id', 'name', 'variant_label', 'sku', 'image',
    'unit_price', 'old_price', 'cost_price', 'quantity', 'line_total',
])]
class LandingOrderItem extends OrderItem
{
    protected $table = 'landing_order_items';

    public function order(): BelongsTo
    {
        return $this->belongsTo(LandingOrder::class, 'landing_order_id');
    }
}
