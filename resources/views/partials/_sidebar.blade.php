@php
    $navItem = function (string $routeName, string $icon, string $label) {
        if (! \Illuminate\Support\Facades\Route::has($routeName)) {
            return '';
        }
        $active = request()->routeIs($routeName.'*') ? 'active' : '';
        return sprintf(
            '<a href="%s" class="nav-link %s"><i class="bi %s"></i> %s</a>',
            route($routeName), $active, $icon, $label
        );
    };
@endphp

<aside class="eclo-sidebar" id="eclo-sidebar">
    <div class="eclo-brand">
        <span class="eclo-brand-mark">
            <img src="{{ $brandLogoUrl }}" alt="ECLO">
        </span>
        <span>ECLO</span>
    </div>

    <nav class="nav flex-column py-2">
        <div class="nav-section-title">Overview</div>
        {!! $navItem('dashboard', 'bi-speedometer2', 'Dashboard') !!}
        {!! $navItem('notifications.index', 'bi-bell', 'Notifications') !!}

        <div class="nav-section-title">Catalog</div>
        {!! $navItem('designs.index', 'bi-scissors', 'Designs') !!}
        {!! $navItem('production-batches.index', 'bi-box-seam', 'Production') !!}

        <div class="nav-section-title">Sales</div>
        {!! $navItem('orders.index', 'bi-cart3', 'Orders') !!}
        {!! $navItem('returns.index', 'bi-arrow-counterclockwise', 'Returns') !!}

        <div class="nav-section-title">Insights</div>
        {!! $navItem('reports.index', 'bi-graph-up', 'Design Reports') !!}
        {!! $navItem('reports.summary', 'bi-clipboard-data', 'Order Summary') !!}

        @if (auth()->user()?->isAdmin())
            <div class="nav-section-title">Settings</div>
            {!! $navItem('materials.index', 'bi-boxes', 'Materials') !!}
            {!! $navItem('couriers.index', 'bi-truck', 'Couriers') !!}
            {!! $navItem('automation-rules.index', 'bi-diagram-3', 'Automation Rules') !!}
            {!! $navItem('api-tokens.index', 'bi-key', 'API Tokens') !!}
            {!! $navItem('settings.edit', 'bi-image', 'Branding') !!}
        @endif
    </nav>
</aside>
