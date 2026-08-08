<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Razorpay\Api\Api;
use App\Models\Order;
use App\Models\CartItem;
use App\Models\OrderItem;
use App\Mail\OrderConfirmationMail;
use App\Mail\AdminOrderNotificationMail;
use App\Services\BrevoMailer;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function createOrder(Request $request)
    {
        $api = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));

        $amountInPaise = $request->amount * 100;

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
            'total_amount'       => $request->amount,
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

            $order = Order::where('razorpay_order_id', $request->razorpay_order_id)->firstOrFail();
            $order->update([
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature'  => $request->razorpay_signature,
                'payment_status'      => 'paid',
                'status'              => 'processing',
            ]);

            // Cart items ko order_items table me copy karo (permanent record ke liye)
            $cartItems = CartItem::with('product')->where('user_id', $order->user_id)->get();

            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $item->product_id,
                    'quantity'   => $item->quantity,
                    'price'      => $item->product->price,
                ]);
            }

            // Order items save hone ke baad he cart clear karo
            CartItem::where('user_id', $order->user_id)->delete();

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
                    $cartItems = CartItem::with('product')->where('user_id', $order->user_id)->get();

                    foreach ($cartItems as $item) {
                        OrderItem::create([
                            'order_id'   => $order->id,
                            'product_id' => $item->product_id,
                            'quantity'   => $item->quantity,
                            'price'      => $item->product->price,
                        ]);
                    }

                    // Order items save hone ke baad he cart clear karo
                    CartItem::where('user_id', $order->user_id)->delete();
                }
            }

            return response()->json(['status' => 'ok']);

        } catch (\Exception $e) {
            return response()->json(['status' => 'invalid signature'], 400);
        }
    }
}