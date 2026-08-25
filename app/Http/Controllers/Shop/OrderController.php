<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\CustomDesignRequest;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\CouponService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderController extends Controller
{
    public function checkout(CouponService $couponService)
    {
        $cartItems = CartItem::with([
            'product',
            'customDesignRequest'
        ])
            ->where('user_id', Auth::id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('shop.cart');
        }

        /*
        |--------------------------------------------------------------------------
        | Calculate subtotal
        |--------------------------------------------------------------------------
        */

        $subtotal = $cartItems->sum(
            fn ($item) => $item->display_price * $item->quantity
        );

        /*
        |--------------------------------------------------------------------------
        | Apply session coupon
        |--------------------------------------------------------------------------
        */

        $discount = 0;
        $total = $subtotal;
        $couponResult = null;

        $couponCode = session('applied_coupon_code');

        if ($couponCode) {

            $couponResult = $couponService->apply(
                $couponCode,
                $subtotal
            );

            if ($couponResult['success']) {

                $discount = $couponResult['discount'];

                $total = $couponResult['final_total'];

            } else {

                // Coupon invalid/expired/limit reached
                session()->forget('applied_coupon_code');

                $couponResult = null;
            }
        }

        return view('shop.checkout', compact(
            'cartItems',
            'subtotal',
            'discount',
            'total',
            'couponResult'
        ));
    }
    public function downloadInvoice(Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);

        $order->load(['items.product', 'items.customDesignRequest', 'user']);

        $pdf = Pdf::loadView('shop.invoice-pdf', compact('order'));

        return $pdf->download('Invoice-' . $order->order_number . '.pdf');
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string',
            'phone' => 'required|string',
        ]);

        $cartItems = CartItem::with([
            'product',
            'customDesignRequest'
        ])
            ->where('user_id', Auth::id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('shop.cart');
        }

        $order = DB::transaction(function () use ($cartItems, $request) {

            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                'total_amount' => $cartItems->sum(
                    fn ($i) => $i->display_price * $i->quantity
                ),
                'status' => 'pending',
                'payment_status' => 'unpaid',
                'shipping_address' => $request->shipping_address,
                'phone' => $request->phone,
            ]);

            foreach ($cartItems as $item) {

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'custom_design_request_id' => $item->custom_design_request_id,
                    'quantity' => $item->quantity,
                    'price' => $item->display_price,
                ]);

                if ($item->custom_design_request_id) {

                    CustomDesignRequest::where(
                        'id',
                        $item->custom_design_request_id
                    )->update([
                        'status' => 'ordered'
                    ]);
                }
            }

            CartItem::where('user_id', Auth::id())->delete();

            return $order;
        });

        return redirect()
            ->route('shop.orders.show', $order)
            ->with('success', 'Order placed successfully!');
    }


    public function myOrders()
    {
        $orders = Order::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('shop.orders', compact('orders'));
    }


    public function show(Order $order)
    {
        $order->load(
            'items.product.primaryImage',
            'items.customDesignRequest'
        );

        return view('shop.order-detail', compact('order'));
    }
}