<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $order->order_no }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #1a1a1a; font-size: 13px; }
        .header { display: table; width: 100%; margin-bottom: 24px; }
        .header .brand { display: table-cell; vertical-align: middle; }
        .header .brand-name { font-size: 20px; font-weight: bold; color: #0d6efd; }
        .header .meta { display: table-cell; text-align: right; vertical-align: middle; }
        .section-title { font-size: 11px; text-transform: uppercase; color: #6b7688; letter-spacing: .05em; margin-bottom: 4px; }
        .addresses { display: table; width: 100%; margin-bottom: 24px; }
        .addresses .col { display: table-cell; width: 50%; }
        table.items { width: 100%; border-collapse: collapse; margin-top: 12px; }
        table.items th { background: #0d6efd; color: #fff; text-align: left; padding: 8px; font-size: 11px; text-transform: uppercase; }
        table.items td { padding: 8px; border-bottom: 1px solid #e3e8f0; }
        table.items tfoot td { border: none; font-weight: bold; }
        .text-end { text-align: right; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 10px; background: #e3e8f0; font-size: 11px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">
            <div class="brand-name">ECLO</div>
            <div>Inventory &amp; Order Management System</div>
        </div>
        <div class="meta">
            <div class="section-title">Invoice</div>
            <div><strong>{{ $order->order_no }}</strong></div>
            <div>{{ $order->created_at->format('Y-m-d') }}</div>
        </div>
    </div>

    <div class="addresses">
        <div class="col">
            <div class="section-title">Bill To</div>
            <div><strong>{{ $order->customer->name }}</strong></div>
            <div>{{ $order->customer->phone }}</div>
            <div>{{ $order->customer->address }}</div>
        </div>
        <div class="col">
            <div class="section-title">Order Status</div>
            <span class="badge">{{ ucfirst($order->status->value) }}</span>
            @if ($order->tracking_id)
                <div style="margin-top:6px;">Tracking ID: {{ $order->tracking_id }}</div>
            @endif
        </div>
    </div>

    <table class="items">
        <thead>
            <tr>
                <th>Dress</th>
                <th>Size</th>
                <th>Color</th>
                <th class="text-end">Price</th>
                <th class="text-end">Qty</th>
                <th class="text-end">Line Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td>{{ $item->design->dress_code }} &mdash; {{ $item->design->name }}</td>
                    <td>{{ $item->size }}</td>
                    <td>{{ $item->color }}</td>
                    <td class="text-end">{{ number_format($item->unit_price, 2) }}</td>
                    <td class="text-end">{{ $item->quantity }}</td>
                    <td class="text-end">{{ number_format($item->line_total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5" class="text-end">Total</td>
                <td class="text-end">{{ number_format($order->total, 2) }}</td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
