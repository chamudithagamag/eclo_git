@extends('layouts.app')

@section('title', 'New Automation Rule')
@section('page-title', 'New Automation Rule')

@section('content')
    <div class="card" style="max-width: 560px;">
        <div class="card-body">
            <form method="POST" action="{{ route('automation-rules.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Rule Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="e.g. Heavy parcels to Speedy Courier" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <label class="form-label">IF</label>
                <div class="row g-2 mb-3">
                    <div class="col-4">
                        <select name="field" class="form-select">
                            <option value="weight" selected>Order Weight (kg)</option>
                        </select>
                    </div>
                    <div class="col-3">
                        <select name="operator" class="form-select">
                            <option value=">">&gt;</option>
                            <option value=">=">&gt;=</option>
                            <option value="<">&lt;</option>
                            <option value="<=">&lt;=</option>
                            <option value="=">=</option>
                        </select>
                    </div>
                    <div class="col-5">
                        <input type="number" step="0.01" min="0" name="value" value="{{ old('value') }}" class="form-control @error('value') is-invalid @enderror" placeholder="5" required>
                        @error('value') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <label class="form-label">THEN assign courier</label>
                <div class="mb-3">
                    <select name="courier_id" class="form-select @error('courier_id') is-invalid @enderror" required>
                        <option value="">Select courier...</option>
                        @foreach ($couriers as $courier)
                            <option value="{{ $courier->id }}" @selected(old('courier_id') == $courier->id)>{{ $courier->name }}</option>
                        @endforeach
                    </select>
                    @error('courier_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <button class="btn btn-primary">Save Rule</button>
                <a href="{{ route('automation-rules.index') }}" class="btn btn-link">Cancel</a>
            </form>
        </div>
    </div>
@endsection
