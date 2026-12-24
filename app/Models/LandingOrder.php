<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A landing page order. It behaves exactly like a store Order (same statuses, labels, invoice and flow)
 * but lives in its own tables.
 */
#[Fillable([
    'number', 'landing_page_id', 'name', 'phone', 'email', 'division', 'district', 'area', 'address', 'note',
    'zone', 'zone_label', 'delivery_time', 'payment_method', 'payment_status', 'status',
    'subtotal', 'discount', 'coupon_code', 'delivery_fee', 'total',
    'courier', 'tracking_id', 'admin_note', 'ip',
])]
class LandingOrder extends Order
{
    protected $table = 'landing_orders';

    public function landingPage(): BelongsTo
    {
        return $this->belongsTo(LandingPage::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(LandingOrderItem::class, 'landing_order_id')->orderBy('id');
    }

    public function events(): HasMany
    {
        return $this->hasMany(LandingOrderEvent::class, 'landing_order_id')->orderBy('id');
    }

    public function getFullAddressAttribute(): string
    {
        return $this->address;
    }
}
