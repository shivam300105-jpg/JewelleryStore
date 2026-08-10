<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\CustomDesignRequest;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlistItems = Wishlist::with('product.primaryImage', 'product.category')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('shop.wishlist', compact('wishlistItems'));
    }

    public function toggle(Request $request, Product $product)
    {
        $existing = Wishlist::where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $status = 'removed';
        } else {
            Wishlist::create([
                'user_id' => auth()->id(),
                'product_id' => $product->id,
            ]);
            $status = 'added';
        }

        if ($request->wantsJson()) {
            return response()->json(['status' => $status]);
        }

        return back()->with('success', $status === 'added' ? 'Added to wishlist.' : 'Removed from wishlist.');
    }

    public function toggleCustom(Request $request, CustomDesignRequest $customDesignRequest)
    {
        abort_unless($customDesignRequest->user_id === auth()->id(), 403);

        $existing = Wishlist::where('user_id', auth()->id())
            ->where('custom_design_request_id', $customDesignRequest->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $status = 'removed';
        } else {
            Wishlist::create([
                'user_id' => auth()->id(),
                'product_id' => $customDesignRequest->product_id,
                'custom_design_request_id' => $customDesignRequest->id,
            ]);
            $status = 'added';
        }

        if ($request->wantsJson()) {
            return response()->json(['status' => $status]);
        }

        return back()->with('success', $status === 'added' ? 'Added to wishlist.' : 'Removed from wishlist.');
    }
}