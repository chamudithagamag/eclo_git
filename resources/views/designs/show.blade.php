@extends('layouts.app')

@section('title', $design->name)
@section('page-title', 'Design Details')

@section('content')
    <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
            <span class="badge bg-primary-subtle text-primary mb-1">{{ $design->dress_code }}</span>
            <h4 class="fw-bold mb-0">{{ $design->name }}</h4>
            <span class="badge {{ $design->status === 'active' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($design->status) }}</span>
        </div>
        <div>
            <a href="{{ route('designs.edit', $design) }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-pencil"></i> Edit</a>
            <a href="{{ route('designs.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    @if ($design->image_path)
                        <img src="{{ asset('storage/'.$design->image_path) }}" class="img-fluid rounded mb-3" alt="{{ $design->name }}">
                    @else
                        <div class="bg-light rounded d-flex align-items-center justify-content-center mb-3" style="height:180px;">
                            <i class="bi bi-image text-muted fs-1"></i>
                        </div>
                    @endif
                    <p class="text-muted small text-start">{{ $design->description ?: 'No description provided.' }}</p>
                    <div class="d-flex justify-content-between border-top pt-2">
                        <span class="text-muted small">Manufacturing Cost</span>
                        <span class="fw-semibold">{{ number_format($design->cost_per_item, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between pt-1">
                        <span class="text-muted small">Total Stock</span>
                        <span class="fw-semibold">{{ $design->totalStock() }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-header bg-white fw-semibold">
                    <i class="bi bi-boxes text-primary"></i> Bill of Materials
                </div>
                <div class="card-body">
                    <div class="alert alert-primary py-2 mb-3 small">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <span>Maximum Possible Production: <strong>{{ $maxProducible }}</strong> dress(es)</span>
                            @if ($limitingMaterial)
                                <span class="text-muted">
                                    Limiting Material: <strong>{{ $limitingMaterial['material']->name }}</strong>
                                    &mdash; Available: {{ rtrim(rtrim(number_format($limitingMaterial['available'], 2), '0'), '.') }} {{ $limitingMaterial['material']->unit }},
                                    Required: {{ rtrim(rtrim(number_format($limitingMaterial['required_per_unit'], 2), '0'), '.') }} {{ $limitingMaterial['material']->unit }} / dress
                                </span>
                            @endif
                        </div>
                    </div>
                    <table class="table table-sm mb-0">
                        <thead><tr><th>Material</th><th>Required / Unit</th><th>Available Stock</th></tr></thead>
                        <tbody>
                            @forelse ($design->materials as $material)
                                <tr>
                                    <td>{{ $material->name }}</td>
                                    <td>{{ rtrim(rtrim(number_format($material->pivot->quantity_required, 2), '0'), '.') }} {{ $material->unit }}</td>
                                    <td>{{ rtrim(rtrim(number_format($material->stock_quantity, 2), '0'), '.') }} {{ $material->unit }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted py-3">No materials linked to this design yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-white fw-semibold d-flex justify-content-between align-items-center">
            <span><i class="bi bi-grid text-primary"></i> Stock by Size &amp; Color</span>
        </div>
        <div class="card-body">
            <div class="table-responsive mb-3">
                <table class="table table-sm align-middle">
                    <thead><tr><th>Size</th><th>Color</th><th>Quantity</th><th>Reorder Level</th><th></th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                    <tbody>
                        @forelse ($design->variants as $variant)
                            <tr>
                                <form method="POST" action="{{ route('variants.update', $variant) }}" class="d-contents">
                                    @csrf @method('PUT')
                                    <td>{{ $variant->size }}</td>
                                    <td>{{ $variant->color }}</td>
                                    <td style="width:110px;"><input type="number" min="0" name="quantity" value="{{ $variant->quantity }}" class="form-control form-control-sm"></td>
                                    <td style="width:110px;"><input type="number" min="0" name="reorder_level" value="{{ $variant->reorder_level }}" class="form-control form-control-sm"></td>
                                    <td><button class="btn btn-sm btn-outline-primary"><i class="bi bi-check-lg"></i></button></td>
                                </form>
                                <td>
                                    @if ($variant->isOutOfStock())
                                        <span class="badge bg-danger">Out of Stock</span>
                                    @elseif ($variant->isLowStock())
                                        <span class="badge bg-warning text-dark">Low Stock</span>
                                    @else
                                        <span class="badge bg-success">Available</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <form method="POST" action="{{ route('variants.destroy', $variant) }}" onsubmit="return confirm('Remove this variant?');">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-muted py-3">No stock variants yet. Add one below, or complete a production batch.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <form method="POST" action="{{ route('designs.variants.store', $design) }}" class="row g-2 align-items-end border-top pt-3">
                @csrf
                <div class="col-auto">
                    <label class="form-label small mb-0">Size</label>
                    <input type="text" name="size" class="form-control form-control-sm" style="width:90px;" placeholder="M" required>
                </div>
                <div class="col-auto">
                    <label class="form-label small mb-0">Color</label>
                    <input type="text" name="color" class="form-control form-control-sm" style="width:120px;" placeholder="Red" required>
                </div>
                <div class="col-auto">
                    <label class="form-label small mb-0">Quantity</label>
                    <input type="number" name="quantity" min="0" value="0" class="form-control form-control-sm" style="width:100px;" required>
                </div>
                <div class="col-auto">
                    <label class="form-label small mb-0">Reorder Level</label>
                    <input type="number" name="reorder_level" min="0" value="5" class="form-control form-control-sm" style="width:110px;" required>
                </div>
                <div class="col-auto">
                    <button class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Add Variant</button>
                </div>
            </form>
        </div>
    </div>
@endsection
