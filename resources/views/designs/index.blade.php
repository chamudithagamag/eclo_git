@extends('layouts.app')

@section('title', 'Designs')
@section('page-title', 'Dress Designs')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Search by name or dress code..." style="width:260px;">
            <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-search"></i></button>
        </form>
        <a href="{{ route('designs.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg"></i> New Design
        </a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Dress Code</th>
                        <th>Name</th>
                        <th>Cost / Item</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($designs as $design)
                        <tr>
                            <td><span class="badge bg-primary-subtle text-primary">{{ $design->dress_code }}</span></td>
                            <td class="fw-semibold">
                                <a href="{{ route('designs.show', $design) }}" class="text-dark">{{ $design->name }}</a>
                            </td>
                            <td>{{ number_format($design->cost_per_item, 2) }}</td>
                            <td>
                                @if (($design->total_stock ?? 0) > 0)
                                    <span class="badge bg-success-subtle text-success">{{ $design->total_stock }} in stock</span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger">Out of Stock</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $design->status === 'active' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($design->status) }}</span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('designs.show', $design) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('designs.edit', $design) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('designs.destroy', $design) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this design?');">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">No designs yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $designs->links() }}</div>
@endsection
