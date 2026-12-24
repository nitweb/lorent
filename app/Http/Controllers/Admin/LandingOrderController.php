<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LandingOrder;
use App\Models\LandingOrderEvent;
use App\Models\Order;
use App\Models\Setting;
use App\Services\AdminNotifier;
use App\Services\InvoicePdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LandingOrderController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'status' => ['nullable', Rule::in(array_keys(Order::STATUSES))],
            'payment' => ['nullable', Rule::in(['paid', 'unpaid'])],
            'courier' => ['nullable', Rule::in([...array_keys(Setting::COURIERS), 'none'])],
            'date' => ['nullable', 'date'],
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $orders = LandingOrder::query()
            ->with('items:id,landing_order_id,quantity')
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['payment'] ?? null, fn ($query, $payment) => $query->where('payment_status', $payment))
            ->when($filters['courier'] ?? null, fn ($query, $courier) => $courier === 'none'
                ? $query->whereNull('courier')
                : $query->where('courier', $courier))
            ->when($filters['date'] ?? null, fn ($query, $date) => $query->whereDate('created_at', $date))
            ->when($filters['q'] ?? null, function ($query, $term) {
                $like = '%'.addcslashes(trim($term), '%_\\').'%';

                $query->where(fn ($inner) => $inner
                    ->where('number', 'like', $like)
                    ->orWhere('name', 'like', $like)
                    ->orWhere('phone', 'like', $like));
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.landing-orders.index', [
            'orders' => $orders,
            'filters' => $filters,
            'counts' => LandingOrder::query()->select('status', DB::raw('count(*) as total'))->groupBy('status')->pluck('total', 'status'),
        ]);
    }

    public function show(LandingOrder $landingOrder): View
    {
        $landingOrder->load(['items', 'events', 'landingPage:id,title,slug']);

        return view('admin.landing-orders.show', [
            'order' => $landingOrder,
            'customerOrders' => LandingOrder::query()->where('phone', $landingOrder->phone)->count(),
        ]);
    }

    public function invoice(LandingOrder $landingOrder): View
    {
        $landingOrder->load('items');

        return view('admin.orders.invoice', [
            'order' => $landingOrder,
            'backUrl' => route('admin.landing-orders.show', $landingOrder),
            'backLabel' => 'Back to order',
        ]);
    }

    public function invoicePdf(LandingOrder $landingOrder, InvoicePdf $invoicePdf): Response
    {
        return response($invoicePdf->render($landingOrder), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="invoice-'.$landingOrder->number.'.pdf"',
        ]);
    }

    public function update(Request $request, LandingOrder $landingOrder): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_diff(array_keys(Order::STATUSES), ['returned']))],
            'courier' => ['nullable', Rule::in(array_keys(Setting::COURIERS))],
            'tracking_id' => ['nullable', 'string', 'max:80'],
        ]);

        if ($landingOrder->isFinal()) {
            return back()->with('error', 'This order is '.strtolower($landingOrder->status_label).' and can no longer be changed.');
        }

        $previousStatus = $landingOrder->status;

        DB::transaction(function () use ($landingOrder, $data) {
            $changed = $landingOrder->status !== $data['status'];

            $landingOrder->fill([
                'status' => $data['status'],
                'courier' => $data['courier'] ?? null,
                'tracking_id' => $data['tracking_id'] ?? null,
            ]);

            if ($data['status'] === 'delivered') {
                $landingOrder->payment_status = 'paid';
            }

            $landingOrder->save();

            if ($changed) {
                LandingOrderEvent::create(['landing_order_id' => $landingOrder->id, 'admin_id' => auth('admin')->id(), 'status' => $data['status'], 'note' => null]);
            }
        });

        if ($previousStatus !== $landingOrder->status && $landingOrder->isFinal()) {
            AdminNotifier::orderClosed($landingOrder, auth('admin')->id());
        }

        return back()->with('success', 'Order updated');
    }

    public function note(Request $request, LandingOrder $landingOrder): RedirectResponse
    {
        $data = $request->validate(['admin_note' => ['nullable', 'string', 'max:1000']]);

        $landingOrder->update(['admin_note' => $data['admin_note'] ?? null]);

        return back()->with('success', 'Note saved');
    }
}
