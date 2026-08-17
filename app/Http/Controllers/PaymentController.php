<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Razorpay\Api\Api;
use App\Models\Order;
use App\Models\CartItem;
use App\Models\OrderItem;
use App\Models\Coupon;
use App\Mail\OrderConfirmationMail;
use App\Mail\AdminOrderNotificationMail;
use App\Services\BrevoMailer;
use App\Services\CouponService;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function createOrder(Request $request, CouponService $couponService)
    {
        $api = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));

        // Cart ka actual subtotal server-side dobara calculate karo — client se bheja hua
        // amount kabhi trust nahi karte, warna koi bhi request tamper karke price kam kar sakta hai.
        $cartItems = CartItem::with('product', 'customDesignRequest')->where('user_id', auth()->id())->get();
        $subtotal = $cartItems->sum(fn ($item) => $item->display_price * $item->quantity);

        $discount = 0;
        $couponId = null;
        $couponCode = session('applied_coupon_code');

        if ($couponCode) {
            $result = $couponService->apply($couponCode, $subtotal);
            if ($result['success']) {
                $discount = $result['discount'];
                $couponId = $result['coupon_id'];
            } else {
                // Coupon ab invalid ho gaya (expire/limit) — silently ignore, session clear kar do
                session()->forget('applied_coupon_code');
            }
        }

        $finalAmount = round($subtotal - $discount, 2);
        $amountInPaise = (int) round($finalAmount * 100);

        $razorpayOrder = $api->order->create([
            'receipt'         => 'order_rcptid_' . uniqid(),
            'amount'          => $amountInPaise,
            'currency'        => 'INR',
            'payment_capture' => 1,
        ]);

        // Tumhare table me order_number bhi required hai (NOT NULL), 
        // isliye ye bhi generate karke bhejna hoga
        $order = Order::create([
            'user_id'            => auth()->id(),
            'order_number'       => 'ORD-' . strtoupper(uniqid()),
            'subtotal_amount'    => $subtotal,
            'coupon_id'          => $couponId,
            'discount_amount'    => $discount,
            'total_amount'       => $finalAmount,
            'status'             => 'pending',
            'payment_status'     => 'unpaid',
            'shipping_address'   => $request->shipping_address, // apne checkout form se
            'phone'              => $request->phone,
            'razorpay_order_id'  => $razorpayOrder->id,
        ]);

        return response()->json([
            'razorpay_order_id' => $razorpayOrder->id,
            'amount'            => $amountInPaise,
            'key'               => config('services.razorpay.key'),
            'order_db_id'       => $order->id,
        ]);
    }

    public function verify(Request $request)
    {
        $api = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));

        $attributes = [
            'razorpay_order_id'   => $request->razorpay_order_id,
            'razorpay_payment_id' => $request->razorpay_payment_id,
            'razorpay_signature'  => $request->razorpay_signature,
        ];

        try {
            $api->utility->verifyPaymentSignature($attributes);

            $order = Order::where('razorpay_order_id', $request->razorpay_order_id)
    ->firstOrFail();


        // Agar order already paid hai to dobara process mat karo
        if ($order->payment_status === 'paid') {
            return response()->json([
                'status' => 'success',
                'order_id' => $order->id,
            ]);
        }

        $order->update([
            'razorpay_payment_id' => $request->razorpay_payment_id,
            'razorpay_signature'  => $request->razorpay_signature,
            'payment_status'      => 'paid',
            'status'              => 'processing',
        ]);

            // Cart items ko order_items table me copy karo (permanent record ke liye)
            $cartItems = CartItem::with('product', 'customDesignRequest')->where('user_id', $order->user_id)->get();

            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id'                  => $order->id,
                    'product_id'                => $item->product_id,
                    'custom_design_request_id'  => $item->custom_design_request_id,
                    'quantity'                  => $item->quantity,
                    'price'                     => $item->display_price,
                ]);
            }

            // Order items save hone ke baad he cart clear karo
            CartItem::where('user_id', $order->user_id)->delete();

            // Coupon use ho gaya — usage count badhao aur session se hata do
            if ($order->coupon_id) {
                Coupon::where('id', $order->coupon_id)->increment('used_count');
            }
            session()->forget('applied_coupon_code');

            // Emails ko alag try/catch me rakho taaki mail fail hone se payment flow na tute
            try {
                if ($order->user && $order->user->email) {
                    BrevoMailer::send($order->user->email, $order->user->name ?? 'Customer', new OrderConfirmationMail($order));
                }
                BrevoMailer::send('shivam300105@gmail.com', 'Admin', new AdminOrderNotificationMail($order));
            } catch (\Exception $mailException) {
                Log::error('Order mail sending failed: ' . $mailException->getMessage());
            }

            return response()->json(['status' => 'success', 'order_id' => $order->id]);

        } catch (\Exception $e) {
            Log::error('Payment verification failed: ' . $e->getMessage());
            return response()->json(['status' => 'failed', 'message' => 'Payment verification failed'], 400);
        }
    }

    public function webhook(Request $request)
    {
        $webhookSecret = config('services.razorpay.webhook_secret');
        $webhookSignature = $request->header('X-Razorpay-Signature');

        $api = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));

        try {
            $api->utility->verifyWebhookSignature(
                $request->getContent(),
                $webhookSignature,
                $webhookSecret
            );

            $payload = json_decode($request->getContent(), true);

            if ($payload['event'] === 'payment.captured') {
                $razorpayOrderId = $payload['payload']['payment']['entity']['order_id'];
                $order = Order::where('razorpay_order_id', $razorpayOrderId)->first();
                if ($order && $order->payment_status !== 'paid') {
                    $order->update([
                        'payment_status' => 'paid',
                        'status' => 'processing',
                    ]);

                    // Cart items ko order_items table me copy karo (permanent record ke liye)
                    $cartItems = CartItem::with('product', 'customDesignRequest')->where('user_id', $order->user_id)->get();

                    foreach ($cartItems as $item) {
                        OrderItem::create([
                            'order_id'                  => $order->id,
                            'product_id'                => $item->product_id,
                            'custom_design_request_id'  => $item->custom_design_request_id,
                            'quantity'                  => $item->quantity,
                            'price'                     => $item->display_price,
                        ]);
                    }

                    // Order items save hone ke baad he cart clear karo
                    CartItem::where('user_id', $order->user_id)->delete();

                    // Coupon use ho gaya — usage count badhao
                    if ($order->coupon_id) {
                        Coupon::where('id', $order->coupon_id)->increment('used_count');
                    }
                }
            }

            return response()->json(['status' => 'ok']);

        } catch (\Exception $e) {
            return response()->json(['status' => 'invalid signature'], 400);
        }
    }
}