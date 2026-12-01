@php $courier = $courier ?? null; @endphp

<div class="mb-3">
    <label class="form-label">Courier Name</label>
    <input type="text" name="name" value="{{ old('name', $courier->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" required>
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">API Base URL (mock)</label>
    <input type="url" name="api_base_url" value="{{ old('api_base_url', $courier->api_base_url ?? '') }}" class="form-control @error('api_base_url') is-invalid @enderror" placeholder="https://api.example-courier.com">
    @error('api_base_url') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3 form-check form-switch">
    <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" @checked(old('is_active', $courier->is_active ?? true))>
    <label class="form-check-label" for="is_active">Active</label>
</div>
