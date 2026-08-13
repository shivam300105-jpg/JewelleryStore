<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
</head>
<body style="margin:0; padding:0; background-color:#f6f4f1; font-family: Arial, sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="padding: 30px 0;">
        <tr>
            <td align="center">
                <table width="500" cellpadding="0" cellspacing="0" style="background:#ffffff; border-radius:12px; overflow:hidden;">

                    <tr>
                        <td style="background:#8a1538; padding:24px; text-align:center;">
                            <img src="{{ asset('images/A.S_Jewellers_Logo-removebg-preview.png') }}" alt="A.S Jewellers" style="height:48px; width:auto; display:inline-block;">
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:30px;">
                            <h2 style="color:#333333; font-size:18px; margin-top:0;">Your order status has been updated</h2>
                            <p style="color:#666666; font-size:14px; line-height:1.6;">
                                Hi {{ $order->user->name ?? 'Customer' }},<br><br>
                                Your order <strong>{{ $order->order_number }}</strong> is now:
                            </p>

                            <div style="text-align:center; margin: 20px 0;">
                                <span style="display:inline-block; background:#8a1538; color:#ffffff; font-weight:bold; font-size:15px; padding:10px 24px; border-radius:999px;">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </div>

                            <table width="100%" cellpadding="8" cellspacing="0" style="border-top:1px solid #eeeeee; margin-top:20px; font-size:14px; color:#666666;">
                                <tr>
                                    <td>Order Number</td>
                                    <td align="right" style="color:#333333;">{{ $order->order_number }}</td>
                                </tr>
                                <tr>
                                    <td>Total Amount</td>
                                    <td align="right" style="color:#333333;">₹{{ number_format($order->total_amount, 2) }}</td>
                                </tr>
                            </table>

                            <p style="color:#999999; font-size:12px; margin-top:24px; text-align:center;">
                                Thank you for shopping with A.S Jewellers.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>