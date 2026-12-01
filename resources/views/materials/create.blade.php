@extends('layouts.app')

@section('title', 'Add Material')
@section('page-title', 'Add Material')

@section('content')
    <div class="card" style="max-width: 560px;">
        <div class="card-body">
            <form method="POST" action="{{ route('materials.store') }}">
                @csrf
                @include('materials._form')
                <button class="btn btn-primary">Save Material</button>
                <a href="{{ route('materials.index') }}" class="btn btn-link">Cancel</a>
            </form>
        </div>
    </div>
@endsection
