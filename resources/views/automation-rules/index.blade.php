@extends('layouts.app')

@section('title', 'Automation Rules')
@section('page-title', 'Automation Rules')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <p class="text-muted small mb-0">Rules run automatically when a new order is created (unless a courier is picked manually).</p>
        <a href="{{ route('automation-rules.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg"></i> New Rule
        </a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Condition</th>
                        <th>Action</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rules as $rule)
                        <tr>
                            <td class="fw-semibold">{{ $rule->name }}</td>
                            <td><code>{{ $rule->field }} {{ $rule->operator }} {{ rtrim(rtrim(number_format($rule->value, 2), '0'), '.') }}</code></td>
                            <td>Assign courier: <strong>{{ $rule->courier?->name ?? '—' }}</strong></td>
                            <td>
                                <form method="POST" action="{{ route('automation-rules.toggle', $rule) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn btn-sm {{ $rule->is_active ? 'btn-success' : 'btn-outline-secondary' }}">
                                        {{ $rule->is_active ? 'Active' : 'Inactive' }}
                                    </button>
                                </form>
                            </td>
                            <td class="text-end">
                                <form action="{{ route('automation-rules.destroy', $rule) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this rule?');">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">No automation rules yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
