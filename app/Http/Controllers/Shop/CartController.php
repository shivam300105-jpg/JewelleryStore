<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = CartItem::with(['product.primaryImage', 'customDesignRequest'])
            ->where('user_id', Auth::id())
            ->get();

        $total = $cartItems->sum(fn($item) => $item->display_price * $item->quantity);

        return view('shop.cart', compact('cartItems', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'custom_design_request_id' => 'nullable|exists:custom_design_requests,id',
            'quantity' => 'nullable|integer|min:1',
        ]);

        $quantity = $request->quantity ?? 1;

        // Custom design wala item hamesha alag row banayega — merge nahi karenge,
        // kyunki har custom request ka apna alag price hota hai.
        if ($request->filled('custom_design_request_id')) {
            CartItem::create([
                'user_id' => Auth::id(),
                'product_id' => $request->product_id,
                'custom_design_request_id' => $request->custom_design_request_id,
                'quantity' => $quantity,
            ]);

            return redirect()->route('shop.cart')->with('success', 'Custom design added to cart.');
        }

        // Normal product — same product_id (bina custom design ke) already cart me hai toh quantity badhao
        $existing = CartItem::where('user_id', Auth::id())
            ->where('product_id', $request->product_id)
            ->whereNull('custom_design_request_id')
            ->first();

        if ($existing) {
            $existing->increment('quantity', $quantity);
        } else {
            CartItem::create([
                'user_id' => Auth::id(),
                'product_id' => $request->product_id,
                'quantity' => $quantity,
            ]);
        }

        return redirect()->route('shop.cart')->with('success', 'Product added to cart.');
    }

    public function update(Request $request, CartItem $cartItem)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);
        $cartItem->update(['quantity' => $request->quantity]);
        return back()->with('success', 'Cart updated.');
    }

    public function remove(CartItem $cartItem)
    {
        $cartItem->delete();
        return back()->with('success', 'Item removed from cart.');
    }
}