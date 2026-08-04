<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Order Confirmation</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f4f4; font-family: Arial, sans-serif; color:#333;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f4f4; padding:30px 0;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background-color:#ffffff; border-radius:6px; overflow:hidden; box-shadow:0 1px 4px rgba(0,0,0,0.1);">

                    {{-- Logo Header --}}
                    <tr>
                        <td align="center" style="background-color:#7a1f2b; padding:20px;">
                            <img src="{{ asset('images/A.S_Jewellers_Logo-removebg-preview.png') }}" alt="A.S Jewellers" style="max-height:60px;">
                        </td>
                    </tr>

                    {{-- Title --}}
                    <tr>
                        <td style="padding:25px 30px 0 30px;">
                            <h2 style="margin:0; color:#7a1f2b;">Thank you for your order, {{ $order->user->name ?? 'Customer' }}!</h2>
                            <p style="color:#666; margin-top:8px;">Your order has been confirmed and is being processed.</p>
                        </td>
                    </tr>

                    {{-- Order Info --}}
                    <tr>
                        <td style="padding:20px 30px;">
                            <table width="100%" style="border-top:1px solid #eee; border-bottom:1px solid #eee; padding:12px 0;">
                                <tr>
                                    <td style="padding:6px 0; color:#666;">Order Number</td>
                                    <td style="padding:6px 0; text-align:right; font-weight:bold;">{{ $order->order_number }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:6px 0; color:#666;">Order Date</td>
                                    <td style="padding:6px 0; text-align:right;">{{ $order->created_at->format('d M Y, h:i A') }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:6px 0; color:#666;">Status</td>
                                    <td style="padding:6px 0; text-align:right;">{{ ucfirst($order->status) }}</td>
                                </tr>
                                @if($order->razorpay_payment_id)
                                <tr>
                                    <td style="padding:6px 0; color:#666;">Payment ID</td>
                                    <td style="padding:6px 0; text-align:right;">{{ $order->razorpay_payment_id }}</td>
                                </tr>
                                @endif
                            </table>
                        </td>
                    </tr>

                    {{-- Shipping Info --}}
                    <tr>
                        <td style="padding:0 30px 20px 30px;">
                            <h3 style="color:#7a1f2b; margin-bottom:8px;">Shipping Details</h3>
                            <table width="100%" style="background-color:#faf5f2; border-radius:4px; padding:12px;">
                                <tr>
                                    <td style="padding:10px 15px;">
                                        <strong>{{ $order->user->name ?? 'Customer' }}</strong><br>
                                        {{ $order->shipping_address }}<br>
                                        Phone: {{ $order->phone }}<br>
                                        Email: {{ $order->user->email ?? '' }}
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Items --}}
                    <tr>
                        <td style="padding:0 30px 10px 30px;">
                            <h3 style="color:#7a1f2b; margin-bottom:8px;">Items Ordered</h3>
                        </td>
                    </tr>

                    @foreach ($order->items as $item)
                    <tr>
                        <td style="padding:0 30px 15px 30px;">
                            <table width="100%" style="border-bottom:1px solid #eee; padding-bottom:12px;">
                                <tr>
                                    @if($item->product && $item->product->image)
                                    <td width="70" style="vertical-align:top;">
                                        <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" style="width:60px; height:60px; object-fit:cover; border-radius:4px;">
                                    </td>
                                    @endif
                                    <td style="vertical-align:top; padding-left:12px;">
                                        <strong>{{ $item->product->name ?? 'Product' }}</strong><br>
                                        <span style="color:#666; font-size:13px;">Qty: {{ $item->quantity }} &nbsp;|&nbsp; Price: ₹{{ number_format($item->price, 2) }}</span>
                                    </td>
                                    <td style="vertical-align:top; text-align:right; font-weight:bold;">
                                        ₹{{ number_format($item->price * $item->quantity, 2) }}
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    @endforeach

                    {{-- Total --}}
                    <tr>
                        <td style="padding:15px 30px 30px 30px;">
                            <table width="100%">
                                <tr>
                                    <td style="font-size:16px; font-weight:bold; color:#7a1f2b;">Total Amount</td>
                                    <td style="text-align:right; font-size:18px; font-weight:bold; color:#7a1f2b;">₹{{ number_format($order->total_amount, 2) }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td align="center" style="background-color:#f4f4f4; padding:20px; color:#999; font-size:12px;">
                            Thanks for shopping with A.S Jewellers.<br>
                            If you have any questions, just reply to this email.
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>