@extends('layouts.app')

@section('title', 'API Tokens')
@section('page-title', 'Public API Tokens')

@section('content')
    <p class="text-muted small">
        Tokens allow external systems to create orders via <code>POST /api/v1/orders</code> using
        <code>Authorization: Bearer &lt;token&gt;</code>.
    </p>

    @if (session('plainTextToken'))
        <div class="alert alert-success">
            <strong>New token generated.</strong> Copy it now — it won't be shown again:
            <div class="mt-2"><code>{{ session('plainTextToken') }}</code></div>
        </div>
    @endif

    <div class="card mb-3" style="max-width: 480px;">
        <div class="card-body">
            <form method="POST" action="{{ route('api-tokens.store') }}" class="d-flex gap-2">
                @csrf
                <input type="text" name="name" class="form-control form-control-sm" placeholder="Token name (e.g. Shopify Integration)" required>
                <button class="btn btn-primary btn-sm text-nowrap"><i class="bi bi-plus-lg"></i> Generate</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Name</th><th>Created</th><th>Last Used</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                    @forelse ($tokens as $token)
                        <tr>
                            <td class="fw-semibold">{{ $token->name }}</td>
                            <td>{{ $token->created_at->format('Y-m-d H:i') }}</td>
                            <td>{{ $token->last_used_at?->diffForHumans() ?? 'Never' }}</td>
                            <td class="text-end">
                                <form action="{{ route('api-tokens.destroy', $token->id) }}" method="POST" onsubmit="return confirm('Revoke this token?');">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Revoke</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">No API tokens yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
