<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['landing_order_id', 'admin_id', 'status', 'note'])]
class LandingOrderEvent extends OrderEvent
{
    protected $table = 'landing_order_events';
}
