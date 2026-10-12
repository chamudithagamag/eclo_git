@extends('layouts.app')

@section('title', 'Edit Courier')
@section('page-title', 'Edit Courier')

@section('content')
    <div class="card" style="max-width: 560px;">
        <div class="card-body">
            <form method="POST" action="{{ route('couriers.update', $courier) }}">
                @csrf
                @method('PUT')
                @include('couriers._form')
                <button class="btn btn-primary">Update Courier</button>
                <a href="{{ route('couriers.index') }}" class="btn btn-link">Cancel</a>
            </form>
        </div>
    </div>
@endsection
