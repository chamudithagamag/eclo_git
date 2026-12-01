<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\ShipmentStatus;
use App\Models\Courier;
use App\Models\Order;
use App\Models\Shipment;
use App\Services\Courier\MockCourierClient;
use RuntimeException;
use Throwable;

class CourierService
{
    public function __construct(private MockCourierClient $client)
    {
    }

    public function send(Order $order, ?Courier $courier = null): Shipment
    {
        $courier ??= $order->courier;

        if (! $courier) {
            throw new RuntimeException('No courier assigned to this order.');
        }

        if (! $courier->sync_enabled) {
            throw new RuntimeException("Courier syncing is turned off for {$courier->name}.");
        }

        $order->update(['sync_attempted_at' => now()]);

        try {
            $response = $this->client->createShipment($courier, $order);
        } catch (Throwable $e) {
            $order->update(['sync_error' => $e->getMessage()]);

            throw new RuntimeException("Courier sync failed: {$e->getMessage()}", previous: $e);
        }

        $shipment = Shipment::updateOrCreate(
            ['order_id' => $order->id],
            [
                'courier_id' => $courier->id,
                'tracking_id' => $response['tracking_id'],
                'status' => ShipmentStatus::Created,
                'shipped_at' => now(),
                'meta' => $response['raw'],
            ]
        );

        $order->update([
            'courier_id' => $courier->id,
            'tracking_id' => $response['tracking_id'],
            'status' => OrderStatus::Shipped,
            'sync_error' => null,
        ]);

        return $shipment;
    }

    public function advance(Shipment $shipment): Shipment
    {
        $next = $shipment->status->next();

        if (! $next) {
            throw new RuntimeException('This shipment has already reached its final status.');
        }

        $shipment->update([
            'status' => $next,
            'delivered_at' => $next === ShipmentStatus::Delivered ? now() : $shipment->delivered_at,
        ]);

        if ($next === ShipmentStatus::Delivered) {
            $shipment->order->update(['status' => OrderStatus::Delivered]);
        }

        return $shipment;
    }
}
