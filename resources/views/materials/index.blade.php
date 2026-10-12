@extends('layouts.app')

@section('title', 'Materials')
@section('page-title', 'Raw Materials')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <form method="GET" class="d-flex gap-2 flex-wrap">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Search name or code..." style="width:200px;">
            <select name="category" class="form-select form-select-sm" style="width:160px;">
                <option value="">All Categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                @endforeach
            </select>
            <select name="stock_status" class="form-select form-select-sm" style="width:150px;">
                <option value="">All Stock</option>
                <option value="in_stock" @selected(request('stock_status') === 'in_stock')>In Stock</option>
                <option value="low_stock" @selected(request('stock_status') === 'low_stock')>Low Stock</option>
                <option value="out_of_stock" @selected(request('stock_status') === 'out_of_stock')>Out of Stock</option>
            </select>
            <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-funnel"></i> Filter</button>
        </form>
        <a href="{{ route('materials.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg"></i> Add Material
        </a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Unit</th>
                        <th>Unit Cost</th>
                        <th>Stock</th>
                        <th>Reorder Level</th>
                        <th>Supplier</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($materials as $material)
                        <tr>
                            <td class="text-muted small">{{ $material->code ?? '—' }}</td>
                            <td class="fw-semibold">{{ $material->name }}</td>
                            <td>{{ $material->category ?? '—' }}</td>
                            <td>{{ $material->unit }}</td>
                            <td>{{ number_format($material->unit_cost, 2) }}</td>
                            <td>{{ rtrim(rtrim(number_format($material->stock_quantity, 2), '0'), '.') }}</td>
                            <td>{{ rtrim(rtrim(number_format($material->reorder_level, 2), '0'), '.') }}</td>
                            <td>{{ $material->supplier ?? '—' }}</td>
                            <td>
                                @if ($material->isOutOfStock())
                                    <span class="badge bg-danger">Out of Stock</span>
                                @elseif ($material->isLowStock())
                                    <span class="badge bg-warning text-dark">Low Stock</span>
                                @else
                                    <span class="badge bg-success">In Stock</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('materials.edit', $material) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('materials.destroy', $material) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this material?');">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="10" class="text-center text-muted py-4">No materials yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $materials->links() }}</div>
@endsection
