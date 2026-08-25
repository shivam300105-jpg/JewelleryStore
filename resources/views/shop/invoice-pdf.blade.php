<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: 'dejavu sans', sans-serif; font-size: 13px; color: #333; margin: 0; padding: 30px; }
        .header { display: table; width: 100%; margin-bottom: 30px; }
        .header .left { display: table-cell; width: 60%; vertical-align: top; }
        .header .right { display: table-cell; width: 40%; vertical-align: top; text-align: right; }
        .store-name { font-size: 20px; font-weight: bold; color: #a0442c; }
        .invoice-title { font-size: 22px; font-weight: bold; margin-bottom: 4px; }
        .muted { color: #777; }
        table.items { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table.items th { background: #f7f3ee; text-align: left; padding: 8px 10px; font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; color: #555; }
        table.items td { padding: 10px; border-bottom: 1px solid #eee; vertical-align: top; }
        table.items td.amount, table.items th.amount { text-align: right; }
        .totals { width: 40%; margin-left: 60%; margin-top: 15px; }
        .totals table { width: 100%; }
        .totals td { padding: 5px 0; }
        .totals td.amount { text-align: right; }
        .totals .grand-total td { font-weight: bold; font-size: 15px; border-top: 2px solid #333; padding-top: 8px; }
        .footer { margin-top: 50px; font-size: 11px; color: #999; text-align: center; }
    </style>
</head>
<body>

    <div class="header">
        <div class="left">
            @php
                $logoPath = public_path('images/A.S_Jewellers_Logo-removebg-preview.png');
                $logoBase64 = file_exists($logoPath) ? base64_encode(file_get_contents($logoPath)) : null;
            @endphp
            @if ($logoBase64)
                <img src="data:image/png;base64,{{ $logoBase64 }}" style="height: 50px; margin-bottom: 8px;">
            @else
                <div class="store-name">{{ config('app.name', 'Jewellery Store') }}</div>
            @endif
            <div class="muted">Tax Invoice</div>
        </div>
        <div class="right">
            <div class="invoice-title">INVOICE</div>
            <div class="muted">Order #{{ $order->order_number }}</div>
            <div class="muted">{{ $order->created_at->format('d M Y') }}</div>
        </div>
    </div>

    <div style="margin-bottom: 20px;">
        <strong>Billed To:</strong><br>
        {{ $order->user->name ?? '' }}<br>
        {{ $order->shipping_address }}<br>
        Phone: {{ $order->phone }}
    </div>

    <table class="items">
        <thead>
            <tr>
                <th>Item</th>
                <th>Qty</th>
                <th class="amount">Price</th>
                <th class="amount">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td>
                        {{ ($item->custom_design_request_id && $item->customDesignRequest) ? ($item->customDesignRequest->title ?? ($item->product->name ?? 'Custom Design')) : ($item->product->name ?? 'Product') }}
                        @if ($item->custom_design_request_id && $item->customDesignRequest)
                            <br><span class="muted" style="font-size: 11px;">Custom Design</span>
                        @endif
                    </td>
                    <td>{{ $item->quantity }}</td>
                    <td class="amount">₹{{ number_format($item->price, 2) }}</td>
                    <td class="amount">₹{{ number_format($item->price * $item->quantity, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals">
        <table>
            @isset($order->subtotal_amount)
                <tr>
                    <td>Subtotal</td>
                    <td class="amount">₹{{ number_format($order->subtotal_amount, 2) }}</td>
                </tr>
            @endisset
            @isset($order->discount_amount)
                @if ($order->discount_amount > 0)
                    <tr>
                        <td>Discount</td>
                        <td class="amount">-₹{{ number_format($order->discount_amount, 2) }}</td>
                    </tr>
                @endif
            @endisset
            <tr class="grand-total">
                <td>Total Paid</td>
                <td class="amount">₹{{ number_format($order->total_amount, 2) }}</td>
            </tr>
        </table>
    </div>

    <div style="margin-top: 20px;">
        Payment Status: <strong>{{ ucfirst($order->payment_status) }}</strong>
    </div>

    <div class="footer">
        Thank you for shopping with {{ config('app.name', 'us') }}.
    </div>

</body>
</html>