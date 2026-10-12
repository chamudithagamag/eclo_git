@extends('layouts.app')

@section('title', 'Settings')
@section('page-title', 'Branding Settings')

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header">App Logo</div>
                    <div class="card-body">
                        <p class="text-muted small">Shown in the sidebar brand mark, the browser tab icon, and the login screen.</p>

                        <div class="eclo-settings-preview mb-3">
                            <img src="{{ $logoPath ? asset('storage/'.$logoPath) : asset('images/logo.jpeg') }}" alt="Current logo">
                        </div>

                        <div class="mb-2">
                            <label class="form-label small mb-1">Replace logo</label>
                            <input type="file" name="logo" accept="image/*" class="form-control form-control-sm">
                        </div>

                        @if ($logoPath)
                            <div class="form-check">
                                <input type="checkbox" name="remove_logo" value="1" id="remove_logo" class="form-check-input">
                                <label for="remove_logo" class="form-check-label small text-danger">Remove custom logo (revert to default)</label>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header">Dashboard Banner</div>
                    <div class="card-body">
                        <p class="text-muted small">A wide banner image shown at the top of the Dashboard. Leave empty to hide it.</p>

                        <div class="eclo-settings-preview eclo-settings-preview-wide mb-3">
                            @if ($bannerPath)
                                <img src="{{ asset('storage/'.$bannerPath) }}" alt="Current dashboard banner">
                            @else
                                <div class="eclo-settings-preview-empty">No banner set</div>
                            @endif
                        </div>

                        <div class="mb-2">
                            <label class="form-label small mb-1">Upload banner</label>
                            <input type="file" name="dashboard_banner" accept="image/*" class="form-control form-control-sm">
                            <div class="form-text">Recommended: a wide image (e.g. 1600&times;400) for best results.</div>
                        </div>

                        @if ($bannerPath)
                            <div class="form-check">
                                <input type="checkbox" name="remove_banner" value="1" id="remove_banner" class="form-check-input">
                                <label for="remove_banner" class="form-check-label small text-danger">Remove banner</label>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary mt-3"><i class="bi bi-check-lg"></i> Save Settings</button>
    </form>
@endsection
