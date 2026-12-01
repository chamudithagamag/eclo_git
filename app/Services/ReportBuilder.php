<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\ProductionStatus;
use App\Models\Design;
use App\Models\Order;

class ReportBuilder
{
    public function __construct(private ProductionCalculator $productionCalculator)
    {
    }

    public function buildDesignReport(Design $design): array
    {
        $design->loadMissing(['productionBatches', 'orderItems.order', 'variants', 'materials']);

        $batches = $design->productionBatches;
        $completedBatches = $batches->where('status', ProductionStatus::Completed);

        $productionStart = $batches->min('start_date');
        $productionEnd = $completedBatches->max('end_date');
        $totalProduced = (int) $batches->sum('produced_quantity');

        // "Active" items exclude cancelled orders (never fulfilled) but keep
        // returned ones, since they still represent real demand/production.
        $activeItems = $design->orderItems->reject(fn ($item) => $item->order->status === OrderStatus::Cancelled);
        $returnedItems = $activeItems->filter(fn ($item) => $item->order->status === OrderStatus::Returned);

        // Realized revenue/cost/profit exclude both cancelled AND returned
        // orders, since returned goods were never a completed sale.
        $revenueItems = $activeItems->reject(fn ($item) => $item->order->status === OrderStatus::Returned);

        $totalRevenue = (float) $revenueItems->sum('line_total');
        $totalCost = $totalProduced * (float) $design->cost_per_item;

        $bestSellingSize = $revenueItems->groupBy('size')->map->sum('quantity')->sortDesc()->keys()->first();
        $bestSellingColor = $revenueItems->groupBy('color')->map->sum('quantity')->sortDesc()->keys()->first();

        $materialConsumption = $design->materials->map(fn ($material) => [
            'material' => $material,
            'consumed' => (float) $material->pivot->quantity_required * $totalProduced,
        ]);

        return [
            'design' => $design,
            'production_start' => $productionStart,
            'production_end' => $productionEnd,
            'total_produced' => $totalProduced,
            'total_orders' => $activeItems->pluck('order_id')->unique()->count(),
            'total_units_sold' => (int) $revenueItems->sum('quantity'),
            'returned_orders' => $returnedItems->pluck('order_id')->unique()->count(),
            'total_cost' => $totalCost,
            'total_revenue' => $totalRevenue,
            'net_profit' => $totalRevenue - $totalCost,
            'current_stock' => $design->totalStock(),
            'production_capacity' => $this->productionCalculator->maxProducible($design),
            'material_consumption' => $materialConsumption,
            'best_selling_size' => $bestSellingSize,
            'best_selling_color' => $bestSellingColor,
        ];
    }

    /**
     * Order summary report across all designs, filtered by date range,
     * design, status, customer, size and/or color.
     *
     * @param  array{date_from?: ?string, date_to?: ?string, design_id?: ?int, status?: ?string, customer_id?: ?int, size?: ?string, color?: ?string}  $filters
     */
    public function buildOrderSummary(array $filters): array
    {
        $orders = Order::query()
            ->with(['customer', 'items.design'])
            ->when($filters['date_from'] ?? null, fn ($q, $v) => $q->whereDate('created_at', '>=', $v))
            ->when($filters['date_to'] ?? null, fn ($q, $v) => $q->whereDate('created_at', '<=', $v))
            ->when($filters['status'] ?? null, fn ($q, $v) => $q->where('status', $v))
            ->when($filters['customer_id'] ?? null, fn ($q, $v) => $q->where('customer_id', $v))
            ->when($filters['design_id'] ?? null, fn ($q, $v) => $q->whereHas('items', fn ($q) => $q->where('design_id', $v)))
            ->when($filters['size'] ?? null, fn ($q, $v) => $q->whereHas('items', fn ($q) => $q->where('size', $v)))
            ->when($filters['color'] ?? null, fn ($q, $v) => $q->whereHas('items', fn ($q) => $q->where('color', 'like', '%'.$v.'%')))
            ->orderByDesc('created_at')
            ->get();

        $countByStatus = fn (OrderStatus $status) => $orders->where('status', $status)->count();

        $cancelled = $orders->where('status', OrderStatus::Cancelled);
        $returned = $orders->where('status', OrderStatus::Returned);
        $realizedOrders = $orders->reject(fn (Order $o) => in_array($o->status, [OrderStatus::Cancelled, OrderStatus::Returned], true));

        $totalRevenue = (float) $realizedOrders->sum('total');
        $totalCost = (float) $realizedOrders->sum(fn (Order $order) => $order->items->sum(
            fn ($item) => (float) ($item->design->cost_per_item ?? 0) * $item->quantity
        ));

        return [
            'orders' => $orders,
            'total_orders' => $orders->count(),
            'total_quantity' => (int) $orders->sum(fn (Order $o) => $o->items->sum('quantity')),
            'pending_orders' => $countByStatus(OrderStatus::Pending),
            'waiting_orders' => $orders->whereIn('status', OrderStatus::waiting())->count(),
            'delivered_orders' => $countByStatus(OrderStatus::Delivered),
            'cancelled_orders' => $cancelled->count(),
            'returned_orders' => $returned->count(),
            'total_revenue' => $totalRevenue,
            'total_cost' => $totalCost,
            'net_profit' => $totalRevenue - $totalCost,
        ];
    }
}
