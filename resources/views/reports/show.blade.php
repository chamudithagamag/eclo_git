@extends('layouts.app')

@section('title', 'Report: '.$report['design']->name)
@section('page-title', 'Design Report')

@section('content')
    <div class="d-flex justify-content-between align-items-start mb-3 d-print-none">
        <div>
            <span class="badge bg-primary-subtle text-primary mb-1">{{ $report['design']->dress_code }}</span>
            <h4 class="fw-bold mb-0">{{ $report['design']->name }}</h4>
        </div>
        <div>
            <a href="{{ route('reports.pdf', $report['design']) }}" target="_blank" class="btn btn-outline-primary btn-sm"><i class="bi bi-file-earmark-pdf"></i> Download PDF</a>
            <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-3">
            <div class="card eclo-stat-card"><div class="card-body">
                <div class="text-muted small">Production Start</div>
                <div class="fs-5 fw-semibold">{{ $report['production_start']?->format('Y-m-d') ?? '—' }}</div>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card eclo-stat-card"><div class="card-body">
                <div class="text-muted small">Production End</div>
                <div class="fs-5 fw-semibold">{{ $report['production_end']?->format('Y-m-d') ?? '—' }}</div>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card eclo-stat-card"><div class="card-body">
                <div class="text-muted small">Total Produced</div>
                <div class="fs-4 fw-bold">{{ $report['total_produced'] }}</div>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card eclo-stat-card"><div class="card-body">
                <div class="text-muted small">Units Sold</div>
                <div class="fs-4 fw-bold">{{ $report['total_units_sold'] }}</div>
            </div></div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-3">
            <div class="card eclo-stat-card"><div class="card-body">
                <div class="text-muted small">Total Orders</div>
                <div class="fs-4 fw-bold">{{ $report['total_orders'] }}</div>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card eclo-stat-card"><div class="card-body">
                <div class="text-muted small">Returned Orders</div>
                <div class="fs-4 fw-bold text-danger">{{ $report['returned_orders'] }}</div>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card eclo-stat-card"><div class="card-body">
                <div class="text-muted small">Current Stock</div>
                <div class="fs-4 fw-bold">{{ $report['current_stock'] }}</div>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card eclo-stat-card"><div class="card-body">
                <div class="text-muted small">Production Capacity</div>
                <div class="fs-4 fw-bold">{{ $report['production_capacity'] }}</div>
            </div></div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-3">
            <div class="card eclo-stat-card"><div class="card-body">
                <div class="text-muted small">Best-Selling Size</div>
                <div class="fs-4 fw-bold">{{ $report['best_selling_size'] ?? '—' }}</div>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card eclo-stat-card"><div class="card-body">
                <div class="text-muted small">Best-Selling Color</div>
                <div class="fs-4 fw-bold">{{ $report['best_selling_color'] ?? '—' }}</div>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card eclo-stat-card"><div class="card-body">
                <div class="text-muted small">Total Cost</div>
                <div class="fs-4 fw-bold">{{ number_format($report['total_cost'], 2) }}</div>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card eclo-stat-card"><div class="card-body">
                <div class="text-muted small">Total Revenue</div>
                <div class="fs-4 fw-bold">{{ number_format($report['total_revenue'], 2) }}</div>
            </div></div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body d-flex justify-content-between align-items-center">
            <span class="fw-semibold">Net Profit</span>
            <span class="fs-3 fw-bold {{ $report['net_profit'] >= 0 ? 'text-success' : 'text-danger' }}">
                {{ number_format($report['net_profit'], 2) }}
            </span>
        </div>
    </div>

    @if ($report['material_consumption']->isNotEmpty())
        <div class="card">
            <div class="card-header bg-white fw-semibold">Raw Material Consumption (Total Produced)</div>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead><tr><th>Material</th><th class="text-end">Consumed</th></tr></thead>
                    <tbody>
                        @foreach ($report['material_consumption'] as $row)
                            <tr>
                                <td>{{ $row['material']->name }}</td>
                                <td class="text-end">{{ rtrim(rtrim(number_format($row['consumed'], 2), '0'), '.') }} {{ $row['material']->unit }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
