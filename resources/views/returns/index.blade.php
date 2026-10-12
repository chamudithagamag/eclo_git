@extends('layouts.app')

@section('title', 'Returns')
@section('page-title', 'Returned Orders')

@section('content')
    <form method="GET" class="d-flex gap-2 mb-3">
        <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Order #..." style="width:220px;">
        <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-search"></i></button>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Reason</th>
                        <th>Returned At</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($returns as $return)
                        <tr>
                            <td class="fw-semibold">{{ $return->order->order_no }}</td>
                            <td>{{ $return->order->customer->name }}</td>
                            <td class="text-truncate" style="max-width:280px;">{{ $return->reason }}</td>
                            <td>{{ $return->returned_at->format('Y-m-d H:i') }}</td>
                            <td class="text-end">
                                <a href="{{ route('orders.show', $return->order) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">No returns recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $returns->links() }}</div>
@endsection
