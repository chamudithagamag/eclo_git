@extends('layouts.app')

@section('title', 'Edit Design')
@section('page-title', 'Edit Dress Design')

@section('content')
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('designs.update', $design) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('designs._form')
                <button class="btn btn-primary">Update Design</button>
                <a href="{{ route('designs.show', $design) }}" class="btn btn-link">Cancel</a>
            </form>
        </div>
    </div>
@endsection
