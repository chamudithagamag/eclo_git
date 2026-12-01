<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Customer;
use App\Models\DesignVariant;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function __construct(
        private StockManager $stockManager,
        private AutomationRuleEngine $automationRuleEngine,
    ) {
    }

    /**
     * @param  array{
     *     customer: array{name: string, phone: string, address: string, city?: ?string, delivery_address?: ?string, email?: ?string},
     *     items: array<int, array{design_variant_id: int, unit_price: float, quantity: int}>,
     *     notes?: ?string,
     *     created_by?: ?int,
     *     total_weight_kg?: ?float,
     *     courier_id?: ?int,
     * }  $data
     */
    public function create(array $data): Order
    {
        return DB::transaction(function () use ($data) {
            $customer = Customer::updateOrCreate(
                ['phone' => $data['customer']['phone']],
                [
                    'name' => $data['customer']['name'],
                    'address' => $data['customer']['address'],
                    'city' => $data['customer']['city'] ?? null,
                    'delivery_address' => $data['customer']['delivery_address'] ?? null,
                    'email' => $data['customer']['email'] ?? null,
                ]
            );

            $order = Order::create([
                'customer_id' => $customer->id,
                'status' => OrderStatus::Pending,
                'notes' => $data['notes'] ?? null,
                'created_by' => $data['created_by'] ?? null,
                'total_weight_kg' => $data['total_weight_kg'] ?? null,
                'courier_id' => $data['courier_id'] ?? null,
            ]);

            $subtotal = 0;

            foreach ($data['items'] as $item) {
                $variant = DesignVariant::with('design')->findOrFail($item['design_variant_id']);

                $this->stockManager->deduct($variant, (int) $item['quantity']);

                $lineTotal = $item['unit_price'] * $item['quantity'];
                $subtotal += $lineTotal;

                $order->items()->create([
                    'design_id' => $variant->design_id,
                    'design_variant_id' => $variant->id,
                    'size' => $variant->size,
                    'color' => $variant->color,
                    'unit_price' => $item['unit_price'],
                    'quantity' => $item['quantity'],
                    'line_total' => $lineTotal,
                ]);
            }

            $order->update(['subtotal' => $subtotal, 'total' => $subtotal]);

            $this->automationRuleEngine->apply($order);

            return $order->fresh(['items.design', 'customer', 'courier']);
        });
    }

    /**
     * Change an order's status, restoring or re-reserving finished-goods
     * stock as the order moves in and out of the cancelled/returned states.
     *
     * Stock is deducted once, at order creation (it's treated as reserved
     * from that point on). Moving an order to Cancelled/Returned releases
     * that reservation back to sellable stock; moving it back out of those
     * states re-reserves it (and can fail with OutOfStockException if the
     * stock has since been sold elsewhere).
     */
    public function changeStatus(Order $order, OrderStatus $newStatus): Order
    {
        return DB::transaction(function () use ($order, $newStatus) {
            $wasReleased = in_array($order->status, [OrderStatus::Cancelled, OrderStatus::Returned], true);
            $willBeReleased = in_array($newStatus, [OrderStatus::Cancelled, OrderStatus::Returned], true);

            $order->loadMissing('items.variant');

            if (! $wasReleased && $willBeReleased) {
                foreach ($order->items as $item) {
                    $this->stockManager->restock($item->variant, $item->quantity);
                }
            } elseif ($wasReleased && ! $willBeReleased) {
                foreach ($order->items as $item) {
                    $this->stockManager->deduct($item->variant, $item->quantity);
                }
            }

            $order->update(['status' => $newStatus]);

            return $order->fresh();
        });
    }
}
