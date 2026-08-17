<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Product;
use App\Services\CouponService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Coupon;

class CartController extends Controller
{
    public function index(CouponService $couponService)
{
    $cartItems = CartItem::with([
        'product.primaryImage',
        'customDesignRequest'
    ])
        ->where('user_id', Auth::id())
        ->get();

    $subtotal = $cartItems->sum(
        fn ($item) => $item->display_price * $item->quantity
    );

    $availableCoupons = Coupon::query()
        ->where('is_active', true)

        // Expired coupons hide karo
        ->where(function ($query) {
            $query->whereNull('expires_at')
                ->orWhere('expires_at', '>=', now());
        })

        // Global usage limit check
        ->where(function ($query) {
            $query->whereNull('usage_limit')
                ->orWhereColumn('used_count', '<', 'usage_limit');
        })

        // Current user ne jo coupon already successfully use kiya hai,
        // usko Available Coupons se hata do
        ->whereDoesntHave('orders', function ($query) {
            $query->where('user_id', Auth::id())
                ->where('payment_status', 'paid');
        })

        // Current cart amount ke according minimum order check
        ->where(function ($query) use ($subtotal) {
            $query->whereNull('min_order_amount')
                ->orWhere('min_order_amount', '<=', $subtotal);
        })

        ->orderBy('created_at', 'desc')
        ->get();
    $couponResult = null;
    $discount = 0;
    $total = $subtotal;

    /*
    |--------------------------------------------------------------------------
    | Currently applied coupon
    |--------------------------------------------------------------------------
    */

    if (session('applied_coupon_code')) {

        $couponResult = $couponService->apply(
            session('applied_coupon_code'),
            $subtotal
        );

        if ($couponResult['success']) {

            $discount = $couponResult['discount'];
            $total = $couponResult['final_total'];

        } else {

            session()->forget('applied_coupon_code');
            $couponResult = null;
        }
    }

    return view('shop.cart', compact(
        'cartItems',
        'subtotal',
        'discount',
        'total',
        'couponResult',
        'availableCoupons'
    ));
}


    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'custom_design_request_id' => 'nullable|exists:custom_design_requests,id',
            'quantity' => 'nullable|integer|min:1',
        ]);

        $quantity = $request->quantity ?? 1;


        /*
        |--------------------------------------------------------------------------
        | Custom Design Product
        |--------------------------------------------------------------------------
        */

        if ($request->filled('custom_design_request_id')) {

            CartItem::create([
                'user_id' => Auth::id(),
                'product_id' => $request->product_id,
                'custom_design_request_id' => $request->custom_design_request_id,
                'quantity' => $quantity,
            ]);

            return redirect()
                ->route('shop.cart')
                ->with('success', 'Custom design added to cart.');
        }


        /*
        |--------------------------------------------------------------------------
        | Normal Product Stock Check
        |--------------------------------------------------------------------------
        */

        $product = Product::findOrFail($request->product_id);

        if ($product->stock <= 0) {
            return back()->with(
                'error',
                'This product is currently out of stock.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Check Existing Normal Product
        |--------------------------------------------------------------------------
        */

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


        return redirect()
            ->route('shop.cart')
            ->with('success', 'Product added to cart.');
    }


    public function update(Request $request, CartItem $cartItem)
    {
        abort_unless(
            $cartItem->user_id === Auth::id(),
            403
        );


        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);


        $cartItem->update([
            'quantity' => $request->quantity
        ]);


        return back()->with('success', 'Cart updated.');
    }


    public function remove(CartItem $cartItem)
    {
        abort_unless(
            $cartItem->user_id === Auth::id(),
            403
        );


        $cartItem->delete();


        return back()->with('success', 'Item removed from cart.');
    }


    public function applyCoupon(Request $request, CouponService $couponService)
    {
        $request->validate(['code' => 'required|string']);

        $cartItems = CartItem::where('user_id', Auth::id())->with('product', 'customDesignRequest')->get();
        $subtotal = $cartItems->sum(fn ($item) => $item->display_price * $item->quantity);

        $result = $couponService->apply($request->code, $subtotal);

        if (!$result['success']) {
            return back()->with('error', $result['message']);
        }

        session(['applied_coupon_code' => $result['code']]);

        return back()->with('success', 'Coupon applied! You saved ₹' . number_format($result['discount'], 2) . '.');
    }


    public function removeCoupon()
    {
        session()->forget('applied_coupon_code');
        return back()->with('success', 'Coupon removed.');
    }
}