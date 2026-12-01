<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Report {{ $report['design']->dress_code }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #1a1a1a; font-size: 13px; }
        .header { display: table; width: 100%; margin-bottom: 24px; }
        .header .brand { display: table-cell; vertical-align: middle; }
        .header .brand-name { font-size: 20px; font-weight: bold; color: #0d6efd; }
        .header .meta { display: table-cell; text-align: right; vertical-align: middle; }
        .section-title { font-size: 11px; text-transform: uppercase; color: #6b7688; letter-spacing: .05em; margin-bottom: 4px; margin-top: 18px; }
        table.stats { width: 100%; border-collapse: collapse; }
        table.stats td { padding: 8px; border: 1px solid #e3e8f0; width: 25%; }
        table.stats .label { font-size: 10px; text-transform: uppercase; color: #6b7688; }
        table.stats .value { font-size: 15px; font-weight: bold; }
        table.items { width: 100%; border-collapse: collapse; margin-top: 6px; }
        table.items th { background: #0d6efd; color: #fff; text-align: left; padding: 6px 8px; font-size: 11px; text-transform: uppercase; }
        table.items td { padding: 6px 8px; border-bottom: 1px solid #e3e8f0; }
        .text-end { text-align: right; }
        .profit { font-size: 18px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">
            <div class="brand-name">ECLO</div>
            <div>Design Performance Report</div>
        </div>
        <div class="meta">
            <div class="section-title">Dress Code</div>
            <div><strong>{{ $report['design']->dress_code }}</strong> &mdash; {{ $report['design']->name }}</div>
            <div>Generated {{ now()->format('Y-m-d') }}</div>
        </div>
    </div>

    <div class="section-title">Production &amp; Sales</div>
    <table class="stats">
        <tr>
            <td><div class="label">Production Start</div><div class="value">{{ $report['production_start']?->format('Y-m-d') ?? '—' }}</div></td>
            <td><div class="label">Production End</div><div class="value">{{ $report['production_end']?->format('Y-m-d') ?? '—' }}</div></td>
            <td><div class="label">Total Produced</div><div class="value">{{ $report['total_produced'] }}</div></td>
            <td><div class="label">Units Sold</div><div class="value">{{ $report['total_units_sold'] }}</div></td>
        </tr>
        <tr>
            <td><div class="label">Total Orders</div><div class="value">{{ $report['total_orders'] }}</div></td>
            <td><div class="label">Returned Orders</div><div class="value">{{ $report['returned_orders'] }}</div></td>
            <td><div class="label">Current Stock</div><div class="value">{{ $report['current_stock'] }}</div></td>
            <td><div class="label">Production Capacity</div><div class="value">{{ $report['production_capacity'] }}</div></td>
        </tr>
        <tr>
            <td><div class="label">Best-Selling Size</div><div class="value">{{ $report['best_selling_size'] ?? '—' }}</div></td>
            <td><div class="label">Best-Selling Color</div><div class="value">{{ $report['best_selling_color'] ?? '—' }}</div></td>
            <td><div class="label">Total Cost</div><div class="value">{{ number_format($report['total_cost'], 2) }}</div></td>
            <td><div class="label">Total Revenue</div><div class="value">{{ number_format($report['total_revenue'], 2) }}</div></td>
        </tr>
    </table>

    <div class="section-title">Net Profit</div>
    <div class="profit">{{ number_format($report['net_profit'], 2) }}</div>

    @if ($report['material_consumption']->isNotEmpty())
        <div class="section-title">Raw Material Consumption (Total Produced)</div>
        <table class="items">
            <thead><tr><th>Material</th><th class="text-end">Consumed</th></tr></thead>
            <tbody>
                @foreach ($report['material_consumption'] as $row)
                    <tr>
                        <td>{{ $row['material']->name }}</td>
                        <td class="text-end">{{ rtrim(rtrim(number_format($row['consumed'], 2), '0'), '.') }} {{ $row['material']->unit }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
