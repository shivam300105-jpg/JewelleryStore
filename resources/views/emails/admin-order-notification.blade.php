<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; color: #2b2620; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: #fff; border-radius: 10px; padding: 24px; }
        .header { background: #8a1538; color: #fff; padding: 16px; border-radius: 8px; text-align: center; font-size: 18px; font-weight: bold; }
        .section-title { font-size: 13px; text-transform: uppercase; color: #8a1538; margin-top: 20px; margin-bottom: 8px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; }
        .item-row td { padding: 10px 0; border-bottom: 1px solid #eee; }
        .total-row td { padding-top: 14px; font-size: 16px; font-weight: bold; }
        .info-box { background: #FBF3E9; border-radius: 8px; padding: 14px; margin-top: 10px; }
        .info-box p { margin: 4px 0; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">🔔 New Order Received</div>

        <div class="section-title">Order Info</div>
        <p><strong>Order Number:</strong> {{ $order->order_number }}</p>
        <p><strong>Date:</strong> {{ $order->created_at->format('d M Y, h:i A') }}</p>
        <p><strong>Payment ID:</strong> {{ $order->razorpay_payment_id }}</p>

        <div class="section-title">Customer Info</div>
        <div class="info-box">
            <p><strong>Name:</strong> {{ $order->user->name ?? '-' }}</p>
            <p><strong>Email:</strong> {{ $order->user->email ?? '-' }}</p>
            <p><strong>Phone:</strong> {{ $order->phone }}</p>
            <p><strong>Address:</strong> {{ $order->shipping_address }}</p>
        </div>

        <div class="section-title">Items Ordered</div>
        <table>
            @foreach ($order->items as $item)
                <tr class="item-row">
                    <td>{{ $item->product->name }} (Qty: {{ $item->quantity }})</td>
                    <td style="text-align: right;">₹{{ number_format($item->price * $item->quantity, 2) }}</td>
                </tr>
            @endforeach
            <tr class="total-row">
                <td>Total</td>
                <td style="text-align: right;">₹{{ number_format($order->total_amount, 2) }}</td>
            </tr>
        </table>
    </div>
</body>
</html>