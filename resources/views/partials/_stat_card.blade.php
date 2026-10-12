{{--
    Usage: @include('partials._stat_card', ['label' => 'Total Orders', 'value' => 120, 'icon' => 'bi-cart3', 'color' => 'primary'])
--}}
<div class="col-sm-6 col-xl-3">
    <div class="card eclo-stat-card h-100">
        <div class="card-body d-flex align-items-center gap-3">
            <div class="eclo-stat-icon eclo-icon-{{ $color ?? 'primary' }}">
                <i class="bi {{ $icon ?? 'bi-graph-up' }}"></i>
            </div>
            <div>
                <div class="eclo-stat-label">{{ $label }}</div>
                <div class="eclo-stat-value">{{ $value }}</div>
            </div>
        </div>
    </div>
</div>
