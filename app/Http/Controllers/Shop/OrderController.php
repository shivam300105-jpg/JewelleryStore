<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\CustomDesignRequest;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
class OrderController extends Controller
{
    public function checkout()
    {
        $cartItems = CartItem::with(['product', 'customDesignRequest'])->where('user_id', Auth::id())->get();
        if ($cartItems->isEmpty()) return redirect()->route('shop.cart');

        $total = $cartItems->sum(fn($i) => $i->display_price * $i->quantity);
        return view('shop.checkout', compact('cartItems', 'total'));
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string',
            'phone' => 'required|string',
        ]);

        $cartItems = CartItem::with(['product', 'customDesignRequest'])->where('user_id', Auth::id())->get();
        if ($cartItems->isEmpty()) return redirect()->route('shop.cart');

        $order = DB::transaction(function () use ($cartItems, $request) {
            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                'total_amount' => $cartItems->sum(fn($i) => $i->display_price * $i->quantity),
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
                    CustomDesignRequest::where('id', $item->custom_design_request_id)
                        ->update(['status' => 'ordered']);
                }
            }

            CartItem::where('user_id', Auth::id())->delete();
            return $order;
        });

        return redirect()->route('shop.orders.show', $order)->with('success', 'Order placed successfully!');
    }

    public function myOrders()
    {
        $orders = Order::where('user_id', Auth::id())->latest()->get();
        return view('shop.orders', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('items.product.primaryImage', 'items.customDesignRequest');
        return view('shop.order-detail', compact('order'));
    }
}