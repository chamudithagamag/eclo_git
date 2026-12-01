@extends('layouts.app')

@section('title', 'Production Batch')
@section('page-title', 'Production Batch #'.$batch->id)

@section('content')
    <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
            <h5 class="fw-bold mb-0">{{ $batch->design->dress_code }} &mdash; {{ $batch->design->name }}</h5>
            @include('partials._status_badge', ['status' => $batch->status])
        </div>
        <a href="{{ route('production-batches.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-3">
            <div class="card eclo-stat-card"><div class="card-body">
                <div class="text-muted small">Planned Quantity</div>
                <div class="fs-4 fw-bold">{{ $batch->planned_quantity }}</div>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card eclo-stat-card"><div class="card-body">
                <div class="text-muted small">Produced (Allocated)</div>
                <div class="fs-4 fw-bold">{{ $batch->items->sum('quantity') }}</div>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card eclo-stat-card"><div class="card-body">
                <div class="text-muted small">Start Date</div>
                <div class="fs-5 fw-semibold">{{ $batch->start_date->format('Y-m-d') }}</div>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card eclo-stat-card"><div class="card-body">
                <div class="text-muted small">End Date</div>
                <div class="fs-5 fw-semibold">{{ $batch->end_date?->format('Y-m-d') ?? 'In progress' }}</div>
            </div></div>
        </div>
    </div>

    @if ($batch->notes)
        <div class="alert alert-secondary small">{{ $batch->notes }}</div>
    @endif

    <div class="card mb-3">
        <div class="card-header bg-white fw-semibold">Size / Color Allocation</div>
        <div class="card-body">
            <table class="table table-sm align-middle mb-3">
                <thead><tr><th>Size</th><th>Color</th><th>Quantity</th>@unless($batch->status === App\Enums\ProductionStatus::Completed)<th class="text-end">Actions</th>@endunless</tr></thead>
                <tbody>
                    @forelse ($batch->items as $item)
                        <tr>
                            <td>{{ $item->size }}</td>
                            <td>{{ $item->color }}</td>
                            <td>{{ $item->quantity }}</td>
                            @unless ($batch->status === App\Enums\ProductionStatus::Completed)
                                <td class="text-end">
                                    <form method="POST" action="{{ route('production-batches.items.destroy', [$batch, $item]) }}" onsubmit="return confirm('Remove this allocation?');">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            @endunless
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">No allocations yet.</td></tr>
                    @endforelse
                </tbody>
            </table>

            @if ($batch->status !== App\Enums\ProductionStatus::Completed)
                @if ($insufficientMaterials->isNotEmpty())
                    <div class="alert alert-warning small mb-3">
                        <strong>Insufficient raw material stock to complete this batch:</strong>
                        <ul class="mb-0 mt-1">
                            @foreach ($insufficientMaterials as $row)
                                <li>
                                    {{ $row['material']->name }} &mdash;
                                    Required: {{ rtrim(rtrim(number_format($row['required'], 2), '0'), '.') }} {{ $row['material']->unit }},
                                    Available: {{ rtrim(rtrim(number_format($row['available'], 2), '0'), '.') }} {{ $row['material']->unit }}
                                    (short by {{ rtrim(rtrim(number_format($row['shortfall'], 2), '0'), '.') }} {{ $row['material']->unit }})
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('production-batches.items.store', $batch) }}" class="row g-2 align-items-end border-top pt-3">
                    @csrf
                    <div class="col-auto">
                        <label class="form-label small mb-0">Size</label>
                        <input type="text" name="size" class="form-control form-control-sm" style="width:90px;" required>
                    </div>
                    <div class="col-auto">
                        <label class="form-label small mb-0">Color</label>
                        <input type="text" name="color" class="form-control form-control-sm" style="width:120px;" required>
                    </div>
                    <div class="col-auto">
                        <label class="form-label small mb-0">Quantity</label>
                        <input type="number" name="quantity" min="1" class="form-control form-control-sm" style="width:100px;" required>
                    </div>
                    <div class="col-auto">
                        <button class="btn btn-outline-primary btn-sm"><i class="bi bi-plus-lg"></i> Add Allocation</button>
                    </div>
                </form>

                <form method="POST" action="{{ route('production-batches.complete', $batch) }}" class="mt-3" onsubmit="return confirm('Complete this batch and add allocated quantities to stock?');">
                    @csrf
                    <button class="btn btn-success btn-sm" @disabled($insufficientMaterials->isNotEmpty())>
                        <i class="bi bi-check2-circle"></i> Complete Batch &amp; Update Stock
                    </button>
                    @if ($insufficientMaterials->isNotEmpty())
                        <span class="text-danger small ms-2">Resolve the material shortage above first.</span>
                    @endif
                </form>
            @else
                <div class="alert alert-success small mb-0">This batch is completed. Stock has been updated.</div>
            @endif
        </div>
    </div>
@endsection
