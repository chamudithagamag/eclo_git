@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    @if ($dashboardBannerUrl)
        <div class="eclo-dashboard-banner">
            <img src="{{ $dashboardBannerUrl }}" alt="Dashboard banner">
        </div>
    @elseif (auth()->user()?->isAdmin())
        <div class="alert alert-light border d-flex align-items-center justify-content-between mb-4">
            <span class="small text-muted"><i class="bi bi-image me-1"></i> No dashboard banner set yet.</span>
            <a href="{{ route('settings.edit') }}" class="btn btn-sm btn-outline-primary">Add a banner</a>
        </div>
    @endif

    {{-- Quick bar: search + shortcuts --}}
    <div class="eclo-quickbar mb-4">
        <form method="GET" action="{{ route('designs.index') }}" class="eclo-quickbar-search">
            <i class="bi bi-search"></i>
            <input type="text" name="search" placeholder="Search designs by name or dress code&hellip;">
        </form>
        <div class="eclo-quickbar-actions">
            <a href="{{ route('production-batches.create') }}" class="btn eclo-btn-outline btn-sm">
                <i class="bi bi-box-seam"></i> New Batch
            </a>
            <a href="{{ route('orders.create') }}" class="btn eclo-btn-solid btn-sm">
                <i class="bi bi-plus-lg"></i> New Order
            </a>
        </div>
    </div>

    <div class="eclo-section-title">Overview</div>
    <div class="row g-3 mb-4">
        @include('partials._stat_card', ['label' => 'Total Orders', 'value' => $totalOrders, 'icon' => 'bi-cart3', 'color' => 'primary'])
        @include('partials._stat_card', ['label' => 'Waiting Orders', 'value' => $waitingOrders, 'icon' => 'bi-hourglass-split', 'color' => 'warning'])
        @include('partials._stat_card', ['label' => 'Delivered Orders', 'value' => $deliveredOrders, 'icon' => 'bi-check-circle', 'color' => 'success'])
        @include('partials._stat_card', ['label' => 'Returned / Cancelled', 'value' => $returnedOrders + $cancelledOrders, 'icon' => 'bi-arrow-counterclockwise', 'color' => 'danger'])
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header">Orders (Last 7 Days)</div>
                <div class="card-body">
                    <div class="eclo-chart-wrap">
                        <canvas id="ordersChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header">Order Status Breakdown</div>
                <div class="card-body">
                    <div class="eclo-chart-wrap">
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        {{-- Main column: catalog, pipeline, recent orders --}}
        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <span>Design Catalog</span>
                    <a href="{{ route('designs.index') }}" class="small text-decoration-none">View all <i class="bi bi-arrow-right"></i></a>
                </div>
                <div class="card-body">
                    <div class="eclo-pill-tabs mb-3" id="catalog-filter-tabs">
                        <button type="button" class="eclo-pill active" data-filter="all">All</button>
                        <button type="button" class="eclo-pill" data-filter="in-stock">In Stock</button>
                        <button type="button" class="eclo-pill" data-filter="low-stock">Low Stock</button>
                        <button type="button" class="eclo-pill" data-filter="out-of-stock">Out of Stock</button>
                    </div>

                    @if ($catalogDesigns->isEmpty())
                        <p class="text-center text-muted py-4 mb-0">No designs yet &mdash; <a href="{{ route('designs.create') }}">add your first design</a>.</p>
                    @else
                        <div class="eclo-catalog-grid" id="catalog-grid">
                            @foreach ($catalogDesigns as $design)
                                @php
                                    $stock = $design->totalStock();
                                    $isLow = $design->variants->contains(fn ($v) => $v->quantity > 0 && $v->quantity <= $v->reorder_level);
                                    $stockState = $stock <= 0 ? 'out-of-stock' : ($isLow ? 'low-stock' : 'in-stock');
                                @endphp
                                <a href="{{ route('designs.show', $design) }}" class="eclo-catalog-card" data-state="{{ $stockState }}">
                                    <div class="eclo-catalog-thumb">
                                        @if ($design->image_path)
                                            <img src="{{ asset('storage/'.$design->image_path) }}" alt="{{ $design->name }}">
                                        @else
                                            <i class="bi bi-scissors"></i>
                                        @endif
                                        <span class="eclo-catalog-stock-badge {{ $stockState }}">
                                            {{ $stockState === 'out-of-stock' ? 'Out' : ($stockState === 'low-stock' ? 'Low' : $stock) }}
                                        </span>
                                    </div>
                                    <div class="eclo-catalog-name">{{ $design->name }}</div>
                                    <div class="eclo-catalog-meta">
                                        <span>{{ $design->dress_code }}</span>
                                        <span class="eclo-catalog-price">${{ number_format($design->cost_per_item, 2) }}</span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">Production Pipeline</div>
                <div class="card-body p-0">
                    @foreach ($productionPipeline as $stage)
                        <a href="{{ route('production-batches.index', ['status' => $stage['status']->value]) }}" class="eclo-pipeline-row">
                            <span class="eclo-pipeline-label">
                                <i class="bi {{ $stage['status'] === \App\Enums\ProductionStatus::Planned ? 'bi-calendar3' : ($stage['status'] === \App\Enums\ProductionStatus::InProgress ? 'bi-gear' : 'bi-check2-circle') }}"></i>
                                {{ $stage['status']->label() }}
                            </span>
                            <span class="d-flex align-items-center gap-2">
                                <span class="badge {{ $stage['status']->badgeClass() }}">{{ $stage['total'] }}</span>
                                <i class="bi bi-chevron-right text-muted small"></i>
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <span>Recent Orders</span>
                    <a href="{{ route('orders.index') }}" class="small text-decoration-none">View all <i class="bi bi-arrow-right"></i></a>
                </div>
                <div class="card-body p-0">
                    @forelse ($recentOrders as $order)
                        <a href="{{ route('orders.show', $order) }}" class="eclo-order-row">
                            <span class="eclo-avatar-circle">{{ strtoupper(substr($order->customer->name ?? '?', 0, 1)) }}</span>
                            <span class="eclo-order-info">
                                <span class="eclo-order-customer">{{ $order->customer->name ?? 'Unknown customer' }}</span>
                                <span class="eclo-order-no text-muted">#{{ $order->order_no }}</span>
                            </span>
                            <span class="eclo-order-items text-muted d-none d-sm-inline">{{ $order->items->sum('quantity') }} items</span>
                            <span class="eclo-order-total">${{ number_format($order->total, 2) }}</span>
                            @include('partials._status_badge', ['status' => $order->status])
                        </a>
                    @empty
                        <p class="text-center text-muted py-4 mb-0">No orders yet.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Side column: alerts + today's snapshot --}}
        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-header">Stock Alerts</div>
                <div class="eclo-alert-list">
                    @forelse ($lowStockVariants as $variant)
                        <div class="eclo-alert-item">
                            <span class="eclo-alert-icon {{ $variant->isOutOfStock() ? 'danger' : 'warning' }}"><i class="bi bi-scissors"></i></span>
                            <span class="eclo-alert-info">
                                <span class="eclo-alert-title">{{ $variant->design->dress_code }}</span>
                                <span class="eclo-alert-sub">{{ $variant->size }} / {{ $variant->color }}</span>
                            </span>
                            <span class="badge {{ $variant->isOutOfStock() ? 'bg-danger' : 'bg-warning text-dark' }}">{{ $variant->quantity }}</span>
                        </div>
                    @empty
                    @endforelse

                    @forelse ($lowStockMaterials as $material)
                        <div class="eclo-alert-item">
                            <span class="eclo-alert-icon warning"><i class="bi bi-boxes"></i></span>
                            <span class="eclo-alert-info">
                                <span class="eclo-alert-title">{{ $material->name }}</span>
                                <span class="eclo-alert-sub">Reorder at {{ rtrim(rtrim(number_format($material->reorder_level, 2), '0'), '.') }}</span>
                            </span>
                            <span class="badge bg-warning text-dark">{{ rtrim(rtrim(number_format($material->stock_quantity, 2), '0'), '.') }}</span>
                        </div>
                    @empty
                    @endforelse

                    @if ($lowStockVariants->isEmpty() && $lowStockMaterials->isEmpty())
                        <div class="text-center text-muted py-4 small">All good &mdash; nothing low on stock.</div>
                    @endif
                </div>
            </div>

            <div class="eclo-snapshot-card">
                <div class="eclo-snapshot-title">Today&rsquo;s Snapshot</div>
                <div class="eclo-snapshot-row">
                    <span>New Orders</span>
                    <span>{{ $ordersToday }}</span>
                </div>
                <div class="eclo-snapshot-row">
                    <span>Revenue Today</span>
                    <span>${{ number_format($revenueToday, 2) }}</span>
                </div>
                <div class="eclo-snapshot-row">
                    <span>Pending Fulfillment</span>
                    <span>{{ $pendingOrders }}</span>
                </div>
                <div class="eclo-snapshot-row">
                    <span>Stock Alerts</span>
                    <span>{{ $lowStockVariants->count() + $lowStockMaterials->count() }}</span>
                </div>
                <div class="eclo-snapshot-row">
                    <span>Materials Out of Stock</span>
                    <span>{{ $outOfStockMaterials }} / {{ $totalMaterials }}</span>
                </div>
                <div class="eclo-snapshot-row eclo-snapshot-total">
                    <span>Designs Out of Stock</span>
                    <span>{{ $outOfStockDesigns }}</span>
                </div>
                <a href="{{ route('orders.index') }}" class="eclo-snapshot-cta">
                    <i class="bi bi-cart3"></i> View All Orders
                </a>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        new Chart(document.getElementById('ordersChart'), {
            type: 'bar',
            data: {
                labels: @json($ordersLast7Days->pluck('label')),
                datasets: [{
                    label: 'Orders',
                    data: @json($ordersLast7Days->pluck('count')),
                    backgroundColor: '#4f46e5',
                    borderRadius: 6,
                    maxBarThickness: 34,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0, color: '#767e8c', font: { size: 11 } },
                        grid: { color: '#f0f1f6' },
                    },
                    x: {
                        ticks: { color: '#767e8c', font: { size: 11 } },
                        grid: { display: false },
                    },
                },
            }
        });

        new Chart(document.getElementById('statusChart'), {
            type: 'doughnut',
            data: {
                labels: ['Pending', 'Confirmed', 'Processing', 'Ready', 'Dispatched', 'Delivered', 'Returned', 'Cancelled'],
                datasets: [{
                    data: [
                        {{ $statusBreakdown['pending'] ?? 0 }},
                        {{ $statusBreakdown['confirmed'] ?? 0 }},
                        {{ $statusBreakdown['processing'] ?? 0 }},
                        {{ $statusBreakdown['ready'] ?? 0 }},
                        {{ $statusBreakdown['shipped'] ?? 0 }},
                        {{ $statusBreakdown['delivered'] ?? 0 }},
                        {{ $statusBreakdown['returned'] ?? 0 }},
                        {{ $statusBreakdown['cancelled'] ?? 0 }},
                    ],
                    backgroundColor: ['#b7913f', '#0dcaf0', '#6f42c1', '#0d6efd', '#4f46e5', '#1f7a5c', '#a83250', '#a3a9b7'],
                    borderWidth: 2,
                    borderColor: '#ffffff',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { usePointStyle: true, pointStyle: 'circle', boxWidth: 8, font: { size: 11 }, color: '#767e8c' },
                    },
                },
            }
        });

        document.getElementById('catalog-filter-tabs')?.addEventListener('click', function (e) {
            const btn = e.target.closest('.eclo-pill');
            if (!btn) return;

            this.querySelectorAll('.eclo-pill').forEach(p => p.classList.remove('active'));
            btn.classList.add('active');

            const filter = btn.dataset.filter;
            document.querySelectorAll('#catalog-grid .eclo-catalog-card').forEach(card => {
                card.style.display = (filter === 'all' || card.dataset.state === filter) ? '' : 'none';
            });
        });
    </script>
    @endpush
@endsection
