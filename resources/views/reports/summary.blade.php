@extends('layouts.app')

@section('title', 'Order Summary Report')
@section('page-title', 'Order Summary Report')

@section('content')
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-md-2">
                    <label class="form-label small mb-0">Date From</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control form-control-sm">
                </div>
                <div class="col-md-2">
                    <label class="form-label small mb-0">Date To</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control form-control-sm">
                </div>
                <div class="col-md-2">
                    <label class="form-label small mb-0">Dress Code</label>
                    <select name="design_id" class="form-select form-select-sm">
                        <option value="">All Designs</option>
                        @foreach ($designs as $design)
                            <option value="{{ $design->id }}" @selected(request('design_id') == $design->id)>{{ $design->dress_code }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small mb-0">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">All Status</option>
                        @foreach (\App\Enums\OrderStatus::cases() as $status)
                            <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small mb-0">Customer</label>
                    <select name="customer_id" class="form-select form-select-sm">
                        <option value="">All Customers</option>
                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}" @selected(request('customer_id') == $customer->id)>{{ $customer->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-1">
                    <label class="form-label small mb-0">Size</label>
                    <input type="text" name="size" value="{{ request('size') }}" class="form-control form-control-sm">
                </div>
                <div class="col-md-1">
                    <label class="form-label small mb-0">Color</label>
                    <input type="text" name="color" value="{{ request('color') }}" class="form-control form-control-sm">
                </div>
                <div class="col-12 d-flex gap-2 mt-2">
                    <button class="btn btn-primary btn-sm"><i class="bi bi-funnel"></i> Apply Filters</button>
                    <a href="{{ route('reports.summary') }}" class="btn btn-outline-secondary btn-sm">Clear</a>
                    <a href="{{ route('reports.summary.export', request()->query()) }}" class="btn btn-outline-success btn-sm ms-auto">
                        <i class="bi bi-file-earmark-spreadsheet"></i> Export CSV
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-3">
            <div class="card eclo-stat-card"><div class="card-body">
                <div class="text-muted small">Total Orders</div>
                <div class="fs-4 fw-bold">{{ $summary['total_orders'] }}</div>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card eclo-stat-card"><div class="card-body">
                <div class="text-muted small">Total Quantity</div>
                <div class="fs-4 fw-bold">{{ $summary['total_quantity'] }}</div>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card eclo-stat-card"><div class="card-body">
                <div class="text-muted small">Waiting Orders</div>
                <div class="fs-4 fw-bold text-warning">{{ $summary['waiting_orders'] }}</div>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card eclo-stat-card"><div class="card-body">
                <div class="text-muted small">Delivered Orders</div>
                <div class="fs-4 fw-bold text-success">{{ $summary['delivered_orders'] }}</div>
            </div></div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-3">
            <div class="card eclo-stat-card"><div class="card-body">
                <div class="text-muted small">Cancelled Orders</div>
                <div class="fs-4 fw-bold text-secondary">{{ $summary['cancelled_orders'] }}</div>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card eclo-stat-card"><div class="card-body">
                <div class="text-muted small">Returned Orders</div>
                <div class="fs-4 fw-bold text-danger">{{ $summary['returned_orders'] }}</div>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card eclo-stat-card"><div class="card-body">
                <div class="text-muted small">Total Revenue</div>
                <div class="fs-4 fw-bold">{{ number_format($summary['total_revenue'], 2) }}</div>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card eclo-stat-card"><div class="card-body">
                <div class="text-muted small">Total Cost</div>
                <div class="fs-4 fw-bold">{{ number_format($summary['total_cost'], 2) }}</div>
            </div></div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body d-flex justify-content-between align-items-center">
            <span class="fw-semibold">Net Profit <span class="text-muted small">(delivered/in-progress orders only &mdash; excludes cancelled &amp; returned)</span></span>
            <span class="fs-3 fw-bold {{ $summary['net_profit'] >= 0 ? 'text-success' : 'text-danger' }}">
                {{ number_format($summary['net_profit'], 2) }}
            </span>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Date</th>
                        <th>Customer</th>
                        <th>Status</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($summary['orders'] as $order)
                        <tr>
                            <td class="fw-semibold">{{ $order->order_no }}</td>
                            <td>{{ $order->created_at->format('Y-m-d') }}</td>
                            <td>{{ $order->customer->name }}</td>
                            <td>@include('partials._status_badge', ['status' => $order->status])</td>
                            <td>{{ $order->items->sum('quantity') }}</td>
                            <td>{{ number_format($order->total, 2) }}</td>
                            <td class="text-end">
                                <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">No orders match these filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
