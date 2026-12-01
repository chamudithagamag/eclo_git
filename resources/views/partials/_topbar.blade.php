@php
    $unreadNotifications = auth()->user()?->unreadNotifications()->latest()->take(6)->get() ?? collect();
@endphp

<header class="eclo-topbar d-flex align-items-center justify-content-between">
    <div class="d-flex align-items-center gap-3">
        <button class="btn btn-sm btn-light d-lg-none" type="button" id="eclo-sidebar-toggle">
            <i class="bi bi-list"></i>
        </button>
        <h5 class="mb-0 fw-semibold text-dark">@yield('page-title', 'Dashboard')</h5>
    </div>

    <div class="d-flex align-items-center gap-2">
        <div class="dropdown">
            <button class="btn btn-light btn-sm position-relative" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-bell"></i>
                @if ($unreadNotifications->count())
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:.6rem;">
                        {{ $unreadNotifications->count() }}
                    </span>
                @endif
            </button>
            <div class="dropdown-menu dropdown-menu-end p-0" style="min-width: 320px;">
                <div class="px-3 py-2 border-bottom fw-semibold small text-uppercase text-muted">Notifications</div>
                @forelse ($unreadNotifications as $notification)
                    <div class="dropdown-item small py-2 border-bottom text-wrap">
                        {{ $notification->data['message'] ?? 'Notification' }}
                        <div class="text-muted" style="font-size:.72rem;">{{ $notification->created_at->diffForHumans() }}</div>
                    </div>
                @empty
                    <div class="px-3 py-3 small text-muted">No new notifications.</div>
                @endforelse
                @if (\Illuminate\Support\Facades\Route::has('notifications.index'))
                    <a href="{{ route('notifications.index') }}" class="dropdown-item text-center small text-primary py-2">View all</a>
                @endif
            </div>
        </div>

        <div class="dropdown">
            <button class="btn btn-light btn-sm d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown">
                <span class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center" style="width:28px;height:28px;font-size:.8rem;">
                    {{ strtoupper(substr(auth()->user()->name ?? '?', 0, 1)) }}
                </span>
                <span class="small d-none d-md-inline">{{ auth()->user()->name }}</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><span class="dropdown-item-text small text-muted">{{ auth()->user()->role->label() }}</span></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item">
                            <i class="bi bi-box-arrow-right me-1"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>
