@extends('layouts.app')

@section('title', 'Edit Material')
@section('page-title', 'Edit Material')

@section('content')
    <div class="card" style="max-width: 560px;">
        <div class="card-body">
            <form method="POST" action="{{ route('materials.update', $material) }}">
                @csrf
                @method('PUT')
                @include('materials._form')
                <button class="btn btn-primary">Update Material</button>
                <a href="{{ route('materials.index') }}" class="btn btn-link">Cancel</a>
            </form>
        </div>
    </div>
@endsection
