@extends('layouts.app')

@section('title', 'Add Courier')
@section('page-title', 'Add Courier')

@section('content')
    <div class="card" style="max-width: 560px;">
        <div class="card-body">
            <form method="POST" action="{{ route('couriers.store') }}">
                @csrf
                @include('couriers._form')
                <button class="btn btn-primary">Save Courier</button>
                <a href="{{ route('couriers.index') }}" class="btn btn-link">Cancel</a>
            </form>
        </div>
    </div>
@endsection
