<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

class ProductRecommendationService
{
    /**
     * Rule-based "Similar Styles" recommendations.
     * Tries category + metal + price match first, then relaxes rules
     * until $limit products are found, closest price first.
     */
    public function similarTo(Product $product, int $limit = 8, array $excludeIds = []): Collection
    {
        $excludeIds = array_merge($excludeIds, [$product->id]);
        $basePrice = (float) ($product->discount_price ?? $product->price);
        $minPrice = $basePrice * 0.7;
        $maxPrice = $basePrice * 1.3;

        $results = collect();

        $tiers = [
            // Tier 1: same category + same metal + similar price
            fn ($q) => $q->where('category_id', $product->category_id)
                ->where('metal_type', $product->metal_type)
                ->whereBetween('price', [$minPrice, $maxPrice]),

            // Tier 2: same category + similar price
            fn ($q) => $q->where('category_id', $product->category_id)
                ->whereBetween('price', [$minPrice, $maxPrice]),

            // Tier 3: same metal + similar price
            fn ($q) => $q->where('metal_type', $product->metal_type)
                ->whereBetween('price', [$minPrice, $maxPrice]),

            // Tier 4: same category only
            fn ($q) => $q->where('category_id', $product->category_id),
        ];

        foreach ($tiers as $tier) {
            if ($results->count() >= $limit) {
                break;
            }

            $usedIds = array_merge($excludeIds, $results->pluck('id')->all());

            $found = $tier(
                Product::with('primaryImage', 'category')
                    ->where('is_active', true)
                    ->whereNotIn('id', $usedIds)
            )->get();

            $results = $results->merge($found);
        }

        return $results
            ->unique('id')
            ->sortBy(fn ($p) => abs((float) ($p->discount_price ?? $p->price) - $basePrice))
            ->take($limit)
            ->values();
    }
}