<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\RecentlyViewedProduct;
use App\Services\ProductRecommendationService;
use Illuminate\Http\Request;

class WelcomeDrawerController extends Controller
{
    public function __construct(private ProductRecommendationService $recommender)
    {
    }

    // Returns recently viewed + similar styles for the drawer.
    // Guests pass their localStorage product ids as ?ids[]=1&ids[]=2
    public function data(Request $request)
    {
        $request->validate([
            'ids' => 'array',
            'ids.*' => 'integer',
        ]);

        if (auth()->check()) {
            $recentlyViewed = auth()->user()->recentlyViewedProducts()
                ->with('product.primaryImage', 'product.category')
                ->take(10)
                ->get()
                ->pluck('product')
                ->filter(fn ($p) => $p && $p->is_active)
                ->values();
        } else {
            $ids = $request->input('ids', []);
            $recentlyViewed = Product::with('primaryImage', 'category')
                ->where('is_active', true)
                ->whereIn('id', $ids)
                ->get()
                ->sortBy(fn ($p) => array_search($p->id, $ids))
                ->values();
        }

        $isFirstTime = $recentlyViewed->isEmpty();

        $similarStyles = collect();
        $trending = collect();

        if ($isFirstTime) {
            // Nothing viewed yet — show trending/featured picks instead of empty sections
            $trending = Product::with('primaryImage', 'category')
                ->where('is_active', true)
                ->orderByDesc('is_featured')
                ->latest()
                ->take(8)
                ->get();
        } else {
            $similarStyles = $this->recommender->similarTo(
                $recentlyViewed->first(),
                8,
                $recentlyViewed->pluck('id')->all()
            );
        }

        return response()->json([
            'is_first_time' => $isFirstTime,
            'user_name' => auth()->check() ? auth()->user()->name : null,
            'recently_viewed' => $recentlyViewed->map(fn ($p) => $this->cardData($p))->values(),
            'similar_styles' => $similarStyles->map(fn ($p) => $this->cardData($p))->values(),
            'trending' => $trending->map(fn ($p) => $this->cardData($p))->values(),
        ]);
    }

    // Merges guest localStorage recently-viewed ids into the DB once the user logs in.
    public function merge(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer|exists:products,id',
        ]);

        foreach ($request->input('ids') as $productId) {
            RecentlyViewedProduct::updateOrCreate(
                ['user_id' => auth()->id(), 'product_id' => $productId],
                []
            );
        }

        return response()->json(['status' => 'merged']);
    }

    private function cardData(Product $product): array
    {
        return [
            'id' => $product->id,
            'name' => $product->name,
            'url' => route('shop.product.show', $product),
            'image' => $product->primaryImage ? image_url($product->primaryImage->image_path) : null,
            'price' => $product->discount_price ?? $product->price,
        ];
    }
}