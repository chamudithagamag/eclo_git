@php $material = $material ?? null; @endphp

<div class="row">
    <div class="col-md-8 mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="name" value="{{ old('name', $material->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" required>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Material Code</label>
        <input type="text" name="code" value="{{ old('code', $material->code ?? '') }}" class="form-control @error('code') is-invalid @enderror" placeholder="Optional">
        @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Category</label>
        <input type="text" name="category" value="{{ old('category', $material->category ?? '') }}" class="form-control @error('category') is-invalid @enderror" placeholder="Fabric, Trims, Thread...">
        @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Supplier</label>
        <input type="text" name="supplier" value="{{ old('supplier', $material->supplier ?? '') }}" class="form-control @error('supplier') is-invalid @enderror" placeholder="Optional">
        @error('supplier') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">Unit</label>
        <input type="text" name="unit" value="{{ old('unit', $material->unit ?? '') }}" class="form-control @error('unit') is-invalid @enderror" placeholder="meter, piece..." required>
        @error('unit') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Unit Cost</label>
        <input type="number" step="0.01" min="0" name="unit_cost" value="{{ old('unit_cost', $material->unit_cost ?? 0) }}" class="form-control @error('unit_cost') is-invalid @enderror" required>
        @error('unit_cost') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Stock Quantity</label>
        <input type="number" step="0.01" min="0" name="stock_quantity" value="{{ old('stock_quantity', $material->stock_quantity ?? 0) }}" class="form-control @error('stock_quantity') is-invalid @enderror" required>
        @error('stock_quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Reorder Level</label>
        <input type="number" step="0.01" min="0" name="reorder_level" value="{{ old('reorder_level', $material->reorder_level ?? 0) }}" class="form-control @error('reorder_level') is-invalid @enderror" required>
        <div class="form-text">Trigger a low-stock warning when quantity falls to/below this (and above zero).</div>
        @error('reorder_level') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-select @error('status') is-invalid @enderror">
            <option value="active" @selected(old('status', $material->status ?? 'active') === 'active')>Active</option>
            <option value="inactive" @selected(old('status', $material->status ?? '') === 'inactive')>Inactive</option>
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
