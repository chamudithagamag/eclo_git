@extends('layouts.app')

@section('title', $order->order_no)
@section('page-title', 'Order '.$order->order_no)

@section('content')
    <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
            <h5 class="fw-bold mb-0">{{ $order->order_no }}</h5>
            @include('partials._status_badge', ['status' => $order->status])
            <span class="text-muted small ms-2">Placed {{ $order->created_at->format('Y-m-d H:i') }}</span>
        </div>
        <a href="{{ route('orders.invoice', $order) }}" target="_blank" class="btn btn-outline-primary btn-sm"><i class="bi bi-file-earmark-pdf"></i> Invoice</a>
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
    </div>

    <div class="row g-3">
        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-header bg-white fw-semibold">Customer</div>
                <div class="card-body small">
                    <div class="fw-semibold">{{ $order->customer->name }}</div>
                    <div>{{ $order->customer->phone }}</div>
                    <div>{{ $order->customer->address }}{{ $order->customer->city ? ', '.$order->customer->city : '' }}</div>
                    @if ($order->customer->delivery_address)
                        <div class="text-muted">Deliver to: {{ $order->customer->delivery_address }}</div>
                    @endif
                    @if ($order->customer->email)
                        <div>{{ $order->customer->email }}</div>
                    @endif
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header bg-white fw-semibold">Update Status</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('orders.status', $order) }}" class="d-flex gap-2">
                        @csrf @method('PUT')
                        <select name="status" class="form-select form-select-sm">
                            @foreach (['pending', 'confirmed', 'processing', 'ready', 'shipped', 'delivered', 'cancelled'] as $status)
                                <option value="{{ $status }}" @selected($order->status->value === $status)>{{ \App\Enums\OrderStatus::from($status)->label() }}</option>
                            @endforeach
                        </select>
                        <button class="btn btn-sm btn-primary">Update</button>
                    </form>
                    @if ($order->status->value !== 'returned' && $order->status->value !== 'cancelled')
                        @if (\Illuminate\Support\Facades\Route::has('returns.create'))
                            <a href="{{ route('returns.create', $order) }}" class="btn btn-sm btn-outline-danger w-100 mt-2">
                                <i class="bi bi-arrow-counterclockwise"></i> Mark as Returned
                            </a>
                        @endif
                    @endif
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header bg-white fw-semibold">Shipping</div>
                <div class="card-body small">
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Courier</span>
                        <span class="fw-semibold">{{ $order->courier?->name ?? 'Not assigned' }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Weight</span>
                        <span>{{ $order->total_weight_kg ? $order->total_weight_kg.' kg' : '—' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Tracking ID</span>
                        <span>{{ $order->tracking_id ?? '—' }}</span>
                    </div>

                    @if ($order->sync_error)
                        <div class="alert alert-danger py-2 px-2 small mb-2">
                            <strong>Last sync failed</strong> ({{ $order->sync_attempted_at?->format('Y-m-d H:i') }}):
                            {{ $order->sync_error }}
                        </div>
                    @endif

                    @if ($order->shipment)
                        <div class="d-flex justify-content-between align-items-center border-top pt-2">
                            <span class="text-muted">Shipment Status</span>
                            @include('partials._status_badge', ['status' => $order->shipment->status])
                        </div>
                        @if ($order->shipment->status->next())
                            <form method="POST" action="{{ route('orders.shipment.advance', $order) }}" class="mt-2">
                                @csrf
                                <button class="btn btn-sm btn-outline-primary w-100">
                                    <i class="bi bi-arrow-repeat"></i> Simulate: Advance to {{ $order->shipment->status->next()->label() }}
                                </button>
                            </form>
                        @endif
                    @elseif ($order->courier)
                        <form method="POST" action="{{ route('orders.ship', $order) }}" class="border-top pt-2">
                            @csrf
                            <button class="btn btn-sm btn-primary w-100" @disabled(! $order->courier->sync_enabled)>
                                <i class="bi bi-send"></i> Send to Courier
                            </button>
                            @unless ($order->courier->sync_enabled)
                                <div class="text-danger small mt-1">Syncing is turned off for {{ $order->courier->name }}.</div>
                            @endunless
                        </form>
                    @else
                        <div class="text-muted border-top pt-2">No courier assigned yet.</div>
                    @endif
                </div>
            </div>

            @if ($order->orderReturn)
                <div class="card mb-3">
                    <div class="card-header bg-white fw-semibold text-danger">Return Details</div>
                    <div class="card-body small">
                        <div class="text-muted">{{ $order->orderReturn->returned_at->format('Y-m-d H:i') }}</div>
                        <div>{{ $order->orderReturn->reason }}</div>
                    </div>
                </div>
            @endif

            @if ($order->notes)
                <div class="card">
                    <div class="card-header bg-white fw-semibold">Notes</div>
                    <div class="card-body small">{{ $order->notes }}</div>
                </div>
            @endif
        </div>

        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-white fw-semibold">Order Items</div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr><th>Dress</th><th>Size</th><th>Color</th><th>Price</th><th>Qty</th><th>Line Total</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($order->items as $item)
                                <tr>
                                    <td>
                                        <span class="badge bg-primary-subtle text-primary">{{ $item->design->dress_code }}</span>
                                        {{ $item->design->name }}
                                    </td>
                                    <td>{{ $item->size }}</td>
                                    <td>{{ $item->color }}</td>
                                    <td>{{ number_format($item->unit_price, 2) }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>{{ number_format($item->line_total, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="5" class="text-end fw-semibold">Total</td>
                                <td class="fw-bold">{{ number_format($order->total, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
