<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Mail\OrderStatusUpdateMail;
use App\Services\BrevoMailer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('user')->latest()->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('items.product.primaryImage', 'user');
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
        ]);

        $statusChanged = $order->status !== $request->status;

        $order->update(['status' => $request->status]);

        if ($statusChanged) {
            try {
                $order->load('user');
                if ($order->user && $order->user->email) {
                    BrevoMailer::send($order->user->email, $order->user->name ?? 'Customer', new OrderStatusUpdateMail($order));
                }
            } catch (\Exception $e) {
                Log::error('Order status update mail failed: ' . $e->getMessage());
            }
        }

        return back()->with('success', 'Order status updated successfully.');
    }
}