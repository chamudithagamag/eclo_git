@extends('layouts.app')

@section('title', 'Mark Order as Returned')
@section('page-title', 'Mark Order as Returned')

@section('content')
    <div class="card" style="max-width: 560px;">
        <div class="card-body">
            <p class="text-muted small">Order <strong>{{ $order->order_no }}</strong> for {{ $order->customer->name }}.</p>

            <form method="POST" action="{{ route('returns.store', $order) }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Return Reason</label>
                    <textarea name="reason" class="form-control @error('reason') is-invalid @enderror" rows="3" required>{{ old('reason') }}</textarea>
                    @error('reason') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <button class="btn btn-danger"><i class="bi bi-arrow-counterclockwise"></i> Confirm Return</button>
                <a href="{{ route('orders.show', $order) }}" class="btn btn-link">Cancel</a>
            </form>
        </div>
    </div>
@endsection
