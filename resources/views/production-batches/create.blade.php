@extends('layouts.app')

@section('title', 'New Production Batch')
@section('page-title', 'New Production Batch')

@section('content')
    <div class="card" style="max-width: 560px;">
        <div class="card-body">
            <form method="POST" action="{{ route('production-batches.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Design</label>
                    <select name="design_id" class="form-select @error('design_id') is-invalid @enderror" required>
                        <option value="">Select a design...</option>
                        @foreach ($designs as $design)
                            <option value="{{ $design->id }}" @selected(old('design_id') == $design->id)>{{ $design->dress_code }} &mdash; {{ $design->name }}</option>
                        @endforeach
                    </select>
                    @error('design_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Planned Production Quantity</label>
                    <input type="number" min="1" name="planned_quantity" value="{{ old('planned_quantity') }}" class="form-control @error('planned_quantity') is-invalid @enderror" required>
                    <div class="form-text">Check the design page for how many units current raw material stock can support.</div>
                    @error('planned_quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Start Date</label>
                    <input type="date" name="start_date" value="{{ old('start_date', now()->toDateString()) }}" class="form-control @error('start_date') is-invalid @enderror" required>
                    @error('start_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
                </div>

                <button class="btn btn-primary">Create Batch</button>
                <a href="{{ route('production-batches.index') }}" class="btn btn-link">Cancel</a>
            </form>
        </div>
    </div>
@endsection
