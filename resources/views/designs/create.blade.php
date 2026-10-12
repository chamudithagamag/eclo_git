@extends('layouts.app')

@section('title', 'New Design')
@section('page-title', 'New Dress Design')

@section('content')
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('designs.store') }}" enctype="multipart/form-data">
                @csrf
                @include('designs._form')
                <button class="btn btn-primary">Save Design</button>
                <a href="{{ route('designs.index') }}" class="btn btn-link">Cancel</a>
            </form>
        </div>
    </div>
@endsection
