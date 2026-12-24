<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\LandingOrderRequest;
use App\Models\LandingOrder;
use App\Models\LandingOrderEvent;
use App\Models\LandingPage;
use App\Services\AdminNotifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LandingPageController extends Controller
{
    public function show(LandingPage $landingPage): View
    {
        abort_unless($landingPage->is_active, 404);

        return view('frontend.landing.show', ['page' => $landingPage]);
    }

    public function order(LandingOrderRequest $request, LandingPage $landingPage): RedirectResponse
    {
        abort_unless($landingPage->is_active, 404);

        $data = $request->validated();
        $quantity = (int) $data['quantity'];
        $subtotal = $landingPage->price * $quantity;
        $deliveryFee = $landingPage->deliveryFor($data['zone']);
        $zoneLabel = $data['zone'] === 'inside_dhaka' ? 'Inside Dhaka' : 'Outside Dhaka';

        $order = DB::transaction(function () use ($data, $landingPage, $quantity, $subtotal, $deliveryFee, $zoneLabel, $request) {
            $order = LandingOrder::create([
                'landing_page_id' => $landingPage->id,
                'name' => $data['name'],
                'phone' => $data['phone'],
                'address' => $data['address'],
                'note' => $data['note'] ?? null,
                'zone' => $data['zone'],
                'zone_label' => $zoneLabel,
                'payment_method' => 'cod',
                'payment_status' => 'unpaid',
                'status' => 'pending',
                'subtotal' => $subtotal,
                'discount' => 0,
                'delivery_fee' => $deliveryFee,
                'total' => $subtotal + $deliveryFee,
                'ip' => $request->ip(),
            ]);

            $order->update(['number' => 'LP-'.(10000 + $order->id)]);

            $order->items()->create([
                'landing_page_id' => $landingPage->id,
                'name' => $landingPage->product_name,
                'image' => $landingPage->image_url,
                'unit_price' => $landingPage->price,
                'old_price' => $landingPage->compare_price,
                'quantity' => $quantity,
                'line_total' => $subtotal,
            ]);

            LandingOrderEvent::create(['landing_order_id' => $order->id, 'status' => 'pending', 'note' => 'Order placed']);

            return $order;
        });

        session()->push('landing_orders', $order->number);

        AdminNotifier::newLandingOrder($order);

        return to_route('landing.success', [$landingPage, $order->number]);
    }

    public function success(LandingPage $landingPage, string $number): View
    {
        $order = LandingOrder::query()
            ->with('items')
            ->where('landing_page_id', $landingPage->id)
            ->where('number', $number)
            ->firstOrFail();

        abort_unless(in_array($order->number, (array) session('landing_orders', []), true), 404);

        return view('frontend.landing.success', ['page' => $landingPage, 'order' => $order]);
    }
}
