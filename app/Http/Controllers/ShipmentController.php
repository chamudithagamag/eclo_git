<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\CourierService;
use App\Services\OrderNotifier;
use Illuminate\Http\RedirectResponse;
use RuntimeException;

class ShipmentController extends Controller
{
    public function __construct(
        private CourierService $courierService,
        private OrderNotifier $orderNotifier,
    ) {
    }

    public function send(Order $order): RedirectResponse
    {
        try {
            $this->courierService->send($order);
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        $this->orderNotifier->notifyStatusChange($order->fresh());

        return back()->with('success', 'Shipment created and sent to courier.');
    }

    public function advance(Order $order): RedirectResponse
    {
        if (! $order->shipment) {
            return back()->with('error', 'This order has no shipment yet.');
        }

        try {
            $this->courierService->advance($order->shipment);
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        if ($order->fresh()->status->value === 'delivered') {
            $this->orderNotifier->notifyStatusChange($order->fresh());
        }

        return back()->with('success', 'Shipment status advanced.');
    }
}
