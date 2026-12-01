<?php

namespace App\Http\Controllers\Api\V1;

use App\Exceptions\OutOfStockException;
use App\Http\Controllers\Controller;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(private OrderService $orderService)
    {
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'customer.name' => ['required', 'string', 'max:255'],
            'customer.phone' => ['required', 'string', 'max:30'],
            'customer.address' => ['required', 'string', 'max:255'],
            'customer.email' => ['nullable', 'email', 'max:255'],
            'notes' => ['nullable', 'string'],
            'total_weight_kg' => ['nullable', 'numeric', 'min:0'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.design_variant_id' => ['required', 'exists:design_variants,id'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        try {
            $order = $this->orderService->create([
                'customer' => $data['customer'],
                'items' => $data['items'],
                'notes' => $data['notes'] ?? null,
                'total_weight_kg' => $data['total_weight_kg'] ?? null,
                'created_by' => $request->user()->id,
            ]);
        } catch (OutOfStockException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json([
            'data' => [
                'order_no' => $order->order_no,
                'status' => $order->status->value,
                'total' => (float) $order->total,
                'courier' => $order->courier?->name,
                'items' => $order->items->map(fn ($item) => [
                    'dress_code' => $item->design->dress_code,
                    'size' => $item->size,
                    'color' => $item->color,
                    'quantity' => $item->quantity,
                    'unit_price' => (float) $item->unit_price,
                    'line_total' => (float) $item->line_total,
                ]),
            ],
        ], 201);
    }
}
