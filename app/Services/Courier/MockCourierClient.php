<?php

namespace App\Services\Courier;

use App\Models\Courier;
use App\Models\Order;

class MockCourierClient
{
    /**
     * Simulate calling an external courier's "create shipment" API endpoint.
     */
    public function createShipment(Courier $courier, Order $order): array
    {
        $prefix = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $courier->name).'XXX', 0, 3));
        $trackingId = $prefix.'-'.now()->format('ymd').'-'.str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);

        return [
            'tracking_id' => $trackingId,
            'status' => 'created',
            'raw' => [
                'courier' => $courier->name,
                'order_no' => $order->order_no,
                'requested_at' => now()->toIso8601String(),
            ],
        ];
    }
}
