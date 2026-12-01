@extends('layouts.app')

@section('title', 'Orders')
@section('page-title', 'Orders')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <form method="GET" class="d-flex gap-2 flex-wrap">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Order #, customer, phone, tracking, dress code..." style="width:240px;">
            <select name="status" class="form-select form-select-sm" style="width:150px;">
                <option value="">All Status</option>
                @foreach (\App\Enums\OrderStatus::cases() as $status)
                    <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>
                @endforeach
            </select>
            <select name="design_id" class="form-select form-select-sm" style="width:160px;">
                <option value="">All Designs</option>
                @foreach ($designs as $design)
                    <option value="{{ $design->id }}" @selected(request('design_id') == $design->id)>{{ $design->dress_code }}</option>
                @endforeach
            </select>
            <select name="courier_id" class="form-select form-select-sm" style="width:150px;">
                <option value="">All Couriers</option>
                @foreach ($couriers as $courier)
                    <option value="{{ $courier->id }}" @selected(request('courier_id') == $courier->id)>{{ $courier->name }}</option>
                @endforeach
            </select>
            <input type="text" name="size" value="{{ request('size') }}" class="form-control form-control-sm" placeholder="Size" style="width:90px;">
            <input type="text" name="color" value="{{ request('color') }}" class="form-control form-control-sm" placeholder="Color" style="width:110px;">
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control form-control-sm" style="width:150px;">
            <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control form-control-sm" style="width:150px;">
            <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-funnel"></i> Filter</button>
        </form>
        <a href="{{ route('orders.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg"></i> New Order
        </a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td class="fw-semibold">{{ $order->order_no }}</td>
                            <td>{{ $order->customer->name }} <div class="text-muted small">{{ $order->customer->phone }}</div></td>
                            <td>{{ $order->created_at->format('Y-m-d') }}</td>
                            <td>{{ number_format($order->total, 2) }}</td>
                            <td>@include('partials._status_badge', ['status' => $order->status])</td>
                            <td class="text-end">
                                <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">No orders yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $orders->links() }}</div>
@endsection
