@php
    $design = $design ?? null;
    $selectedMaterialIds = $design?->materials->pluck('id')->toArray() ?? old('materials', []);
    $quantityFor = fn ($materialId) => old('quantities.'.$materialId, $design?->materials->firstWhere('id', $materialId)?->pivot->quantity_required ?? '');
@endphp

<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">Dress Code</label>
        <input type="text" name="dress_code" value="{{ old('dress_code', $design->dress_code ?? '') }}"
               class="form-control @error('dress_code') is-invalid @enderror" placeholder="Auto-generated if left blank">
        @error('dress_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-5 mb-3">
        <label class="form-label">Dress Name</label>
        <input type="text" name="name" value="{{ old('name', $design->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" required>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-3 mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-select">
            <option value="active" @selected(old('status', $design->status ?? 'active') === 'active')>Active</option>
            <option value="inactive" @selected(old('status', $design->status ?? '') === 'inactive')>Inactive</option>
        </select>
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" class="form-control" rows="2">{{ old('description', $design->description ?? '') }}</textarea>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">Manufacturing Cost / Item</label>
        <input type="number" step="0.01" min="0" name="cost_per_item" value="{{ old('cost_per_item', $design->cost_per_item ?? 0) }}"
               class="form-control @error('cost_per_item') is-invalid @enderror" required>
        @error('cost_per_item') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-8 mb-3">
        <label class="form-label">Design Image</label>
        <input type="file" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror">
        @if (($design->image_path ?? null))
            <div class="form-text">Current image on file — uploading a new one will replace it.</div>
        @endif
        @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<hr class="my-4">

<h6 class="fw-semibold mb-2">Raw Materials (Bill of Materials)</h6>
<p class="text-muted small">Select the materials used to make one unit of this dress, and how much of each is required.</p>

<div class="table-responsive mb-3">
    <table class="table table-sm align-middle">
        <thead>
            <tr>
                <th style="width:40px;"></th>
                <th>Material</th>
                <th style="width:160px;">Qty required / unit</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($materials as $material)
                @php $checked = in_array($material->id, $selectedMaterialIds); @endphp
                <tr>
                    <td>
                        <input type="checkbox" class="form-check-input bom-toggle" name="materials[]" value="{{ $material->id }}"
                               data-target="qty-{{ $material->id }}" @checked($checked)>
                    </td>
                    <td>{{ $material->name }} <span class="text-muted small">({{ $material->unit }})</span></td>
                    <td>
                        <input type="number" step="0.01" min="0" id="qty-{{ $material->id }}" name="quantities[{{ $material->id }}]"
                               value="{{ $quantityFor($material->id) }}" class="form-control form-control-sm" {{ $checked ? '' : 'disabled' }}>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3" class="text-center text-muted py-3">No materials defined yet. <a href="{{ route('materials.create') }}">Add one</a>.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@push('scripts')
<script>
    document.querySelectorAll('.bom-toggle').forEach(function (checkbox) {
        checkbox.addEventListener('change', function () {
            var qtyInput = document.getElementById(this.dataset.target);
            qtyInput.disabled = !this.checked;
            if (!this.checked) { qtyInput.value = ''; }
        });
    });
</script>
@endpush
