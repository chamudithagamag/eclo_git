@extends('layouts.app')

@section('title', 'Couriers')
@section('page-title', 'Courier Services')

@section('content')
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('couriers.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg"></i> Add Courier
        </a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>API Endpoint (mock)</th>
                        <th>Active</th>
                        <th>Sync</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($couriers as $courier)
                        <tr>
                            <td class="fw-semibold">{{ $courier->name }}</td>
                            <td class="text-muted small">{{ $courier->api_base_url ?: '—' }}</td>
                            <td>
                                <span class="badge {{ $courier->is_active ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $courier->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('couriers.toggle-sync', $courier) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn btn-sm {{ $courier->sync_enabled ? 'btn-success' : 'btn-outline-secondary' }}">
                                        <i class="bi {{ $courier->sync_enabled ? 'bi-toggle-on' : 'bi-toggle-off' }}"></i>
                                        {{ $courier->sync_enabled ? 'ON' : 'OFF' }}
                                    </button>
                                </form>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('couriers.edit', $courier) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('couriers.destroy', $courier) }}" method="POST" class="d-inline" onsubmit="return confirm('Remove this courier?');">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">No couriers configured yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
