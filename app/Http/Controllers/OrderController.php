<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Exceptions\OutOfStockException;
use App\Models\Courier;
use App\Models\Customer;
use App\Models\Design;
use App\Models\Order;
use App\Services\OrderNotifier;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(
        private OrderService $orderService,
        private OrderNotifier $orderNotifier,
    ) {
    }

    public function index(Request $request): View
    {
        $orders = Order::query()
            ->with('customer', 'courier')
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = '%'.$request->string('search').'%';
                $q->where(function ($q) use ($term) {
                    $q->where('order_no', 'like', $term)
                        ->orWhere('tracking_id', 'like', $term)
                        ->orWhereHas('customer', fn ($q) => $q->where('name', 'like', $term)->orWhere('phone', 'like', $term))
                        ->orWhereHas('items.design', fn ($q) => $q->where('dress_code', 'like', $term));
                });
            })
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('design_id'), fn ($q) => $q->whereHas('items', fn ($q) => $q->where('design_id', $request->integer('design_id'))))
            ->when($request->filled('courier_id'), fn ($q) => $q->where('courier_id', $request->integer('courier_id')))
            ->when($request->filled('size'), fn ($q) => $q->whereHas('items', fn ($q) => $q->where('size', $request->string('size'))))
            ->when($request->filled('color'), fn ($q) => $q->whereHas('items', fn ($q) => $q->where('color', 'like', '%'.$request->string('color').'%')))
            ->when($request->filled('date_from'), fn ($q) => $q->whereDate('created_at', '>=', $request->date('date_from')))
            ->when($request->filled('date_to'), fn ($q) => $q->whereDate('created_at', '<=', $request->date('date_to')))
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $designs = Design::orderBy('name')->get();
        $couriers = Courier::orderBy('name')->get();

        return view('orders.index', compact('orders', 'designs', 'couriers'));
    }

    public function create(): View
    {
        $designs = Design::with(['variants' => fn ($q) => $q->orderBy('size')->orderBy('color')])
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        $designsJson = $designs->keyBy('id')->map(fn (Design $design) => [
            'id' => $design->id,
            'label' => $design->dress_code.' - '.$design->name,
            'variants' => $design->variants->map(fn ($variant) => [
                'id' => $variant->id,
                'size' => $variant->size,
                'color' => $variant->color,
                'quantity' => $variant->quantity,
            ])->values(),
        ]);

        $couriers = Courier::where('is_active', true)->orderBy('name')->get();

        $customers = Customer::orderBy('name')->get();
        $customersJson = $customers->keyBy('id')->map(fn (Customer $customer) => [
            'id' => $customer->id,
            'name' => $customer->name,
            'phone' => $customer->phone,
            'address' => $customer->address,
            'city' => $customer->city,
            'delivery_address' => $customer->delivery_address,
            'email' => $customer->email,
        ]);

        return view('orders.create', compact('designs', 'designsJson', 'couriers', 'customers', 'customersJson'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'customer_address' => ['required', 'string', 'max:255'],
            'customer_city' => ['nullable', 'string', 'max:100'],
            'customer_delivery_address' => ['nullable', 'string', 'max:255'],
            'customer_email' => ['nullable', 'email', 'max:255'],
            'notes' => ['nullable', 'string'],
            'total_weight_kg' => ['nullable', 'numeric', 'min:0'],
            'courier_id' => ['nullable', 'exists:couriers,id'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.design_variant_id' => ['required', 'exists:design_variants,id'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        try {
            $order = $this->orderService->create([
                'customer' => [
                    'name' => $data['customer_name'],
                    'phone' => $data['customer_phone'],
                    'address' => $data['customer_address'],
                    'city' => $data['customer_city'] ?? null,
                    'delivery_address' => $data['customer_delivery_address'] ?? null,
                    'email' => $data['customer_email'] ?? null,
                ],
                'items' => $data['items'],
                'notes' => $data['notes'] ?? null,
                'created_by' => $request->user()->id,
                'total_weight_kg' => $data['total_weight_kg'] ?? null,
                'courier_id' => $data['courier_id'] ?? null,
            ]);
        } catch (OutOfStockException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('orders.show', $order)->with('success', 'Order '.$order->order_no.' created.');
    }

    public function show(Order $order): View
    {
        $order->load(['items.design', 'customer', 'creator', 'orderReturn']);

        return view('orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,confirmed,processing,ready,shipped,delivered,cancelled'],
        ]);

        $newStatus = OrderStatus::from($data['status']);

        try {
            $order = $this->orderService->changeStatus($order, $newStatus);
        } catch (OutOfStockException $e) {
            return back()->with('error', "Can't reactivate this order: {$e->getMessage()}");
        }

        if (in_array($data['status'], ['shipped', 'delivered'], true)) {
            $this->orderNotifier->notifyStatusChange($order);
        }

        return back()->with('success', 'Order status updated to '.$newStatus->label().'.');
    }
}
