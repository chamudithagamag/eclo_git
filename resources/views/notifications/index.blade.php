@extends('layouts.app')

@section('title', 'Notifications')
@section('page-title', 'Notifications')

@section('content')
    <div class="d-flex justify-content-end mb-3">
        <form method="POST" action="{{ route('notifications.read-all') }}">
            @csrf
            <button class="btn btn-sm btn-outline-secondary">Mark all as read</button>
        </form>
    </div>

    <div class="card">
        <div class="list-group list-group-flush">
            @forelse ($notifications as $notification)
                <div class="list-group-item d-flex justify-content-between align-items-center {{ $notification->read_at ? '' : 'bg-primary-subtle' }}">
                    <div>
                        <div>{{ $notification->data['message'] ?? 'Notification' }}</div>
                        <div class="text-muted small">{{ $notification->created_at->diffForHumans() }}</div>
                    </div>
                    @unless ($notification->read_at)
                        <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                            @csrf
                            <button class="btn btn-sm btn-link">Mark read</button>
                        </form>
                    @endunless
                </div>
            @empty
                <div class="list-group-item text-center text-muted py-4">No notifications yet.</div>
            @endforelse
        </div>
    </div>

    <div class="mt-3">{{ $notifications->links() }}</div>
@endsection
