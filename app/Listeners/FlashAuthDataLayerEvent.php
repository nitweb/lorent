<?php

namespace App\Listeners;

use App\Support\DataLayer;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Registered;

class FlashAuthDataLayerEvent
{
    public function handle(Login|Registered $event): void
    {
        if ($event instanceof Registered) {
            DataLayer::flash('sign_up', ['method' => 'website']);

            return;
        }

        if ($event->guard !== 'web' || ! request()->isMethod('POST') || DataLayer::isQueued('sign_up')) {
            return;
        }

        DataLayer::flash('login', ['method' => 'website']);
    }
}
