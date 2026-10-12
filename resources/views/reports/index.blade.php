@extends('layouts.app')

@section('title', 'Reports')
@section('page-title', 'Design Reports')

@section('content')
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('reports.summary') }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-clipboard-data"></i> Order Summary Report
        </a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Design</th>
                        <th>Produced</th>
                        <th>Orders</th>
                        <th>Returned</th>
                        <th>Cost</th>
                        <th>Revenue</th>
                        <th>Net Profit</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reports as $report)
                        <tr>
                            <td>
                                <span class="badge bg-primary-subtle text-primary">{{ $report['design']->dress_code }}</span>
                                {{ $report['design']->name }}
                            </td>
                            <td>{{ $report['total_produced'] }}</td>
                            <td>{{ $report['total_orders'] }}</td>
                            <td>{{ $report['returned_orders'] }}</td>
                            <td>{{ number_format($report['total_cost'], 2) }}</td>
                            <td>{{ number_format($report['total_revenue'], 2) }}</td>
                            <td class="{{ $report['net_profit'] >= 0 ? 'text-success' : 'text-danger' }} fw-semibold">
                                {{ number_format($report['net_profit'], 2) }}
                            </td>
                            <td class="text-end">
                                <a href="{{ route('reports.show', $report['design']) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">No designs to report on yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
