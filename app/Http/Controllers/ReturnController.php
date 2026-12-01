<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\OrderReturn;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReturnController extends Controller
{
    public function __construct(private OrderService $orderService)
    {
    }

    public function index(Request $request): View
    {
        $returns = OrderReturn::query()
            ->with('order.customer')
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = '%'.$request->string('search').'%';
                $q->whereHas('order', fn ($q) => $q->where('order_no', 'like', $term));
            })
            ->orderByDesc('returned_at')
            ->paginate(15)
            ->withQueryString();

        return view('returns.index', compact('returns'));
    }

    public function create(Order $order): View
    {
        return view('returns.create', compact('order'));
    }

    public function store(Request $request, Order $order): RedirectResponse
    {
        if (in_array($order->status, [OrderStatus::Returned, OrderStatus::Cancelled], true)) {
            return back()->with('error', 'This order cannot be marked as returned.');
        }

        $data = $request->validate([
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($order, $data) {
            OrderReturn::create([
                'order_id' => $order->id,
                'quantity' => $order->items->sum('quantity'),
                'reason' => $data['reason'],
                'returned_at' => now(),
            ]);

            $this->orderService->changeStatus($order, OrderStatus::Returned);
        });

        return redirect()->route('orders.show', $order)->with('success', 'Order marked as returned and stock restored.');
    }
}
