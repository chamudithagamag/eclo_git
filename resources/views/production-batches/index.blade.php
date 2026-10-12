@extends('layouts.app')

@section('title', 'Production Batches')
@section('page-title', 'Production Batches')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <form method="GET" class="d-flex gap-2">
            <select name="design_id" class="form-select form-select-sm" style="width:200px;" onchange="this.form.submit()">
                <option value="">All Designs</option>
                @foreach ($designs as $design)
                    <option value="{{ $design->id }}" @selected(request('design_id') == $design->id)>{{ $design->dress_code }} &mdash; {{ $design->name }}</option>
                @endforeach
            </select>
            <select name="status" class="form-select form-select-sm" style="width:160px;" onchange="this.form.submit()">
                <option value="">All Status</option>
                <option value="planned" @selected(request('status') === 'planned')>Planned</option>
                <option value="in_progress" @selected(request('status') === 'in_progress')>In Progress</option>
                <option value="completed" @selected(request('status') === 'completed')>Completed</option>
            </select>
        </form>
        <a href="{{ route('production-batches.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg"></i> New Batch
        </a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Design</th>
                        <th>Planned</th>
                        <th>Produced</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($batches as $batch)
                        <tr>
                            <td>{{ $batch->design->dress_code }} &mdash; {{ $batch->design->name }}</td>
                            <td>{{ $batch->planned_quantity }}</td>
                            <td>{{ $batch->produced_quantity }}</td>
                            <td>{{ $batch->start_date->format('Y-m-d') }}</td>
                            <td>{{ $batch->end_date?->format('Y-m-d') ?? '—' }}</td>
                            <td>@include('partials._status_badge', ['status' => $batch->status])</td>
                            <td class="text-end">
                                <a href="{{ route('production-batches.show', $batch) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">No production batches yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $batches->links() }}</div>
@endsection
