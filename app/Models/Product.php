<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'name', 'slug', 'description', 'sku',
        'metal_type', 'purity', 'weight_grams', 'making_charges',
        'price', 'discount_price', 'discount_amount', 'stock', 'is_featured', 'is_active', 'is_daily_wear',
        'metal_colour', 'size',
        'diamond_clarity', 'diamond_colour', 'diamond_count', 'diamond_setting', 'diamond_shape', 'diamond_weight_carat',
        'metal_weight', 'metal_rate_per_gram', 'stone_value', 'stone_weight_carat', 'gst_percentage',
        'stone_type', 'stone_count',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }
    public function stones()
    {
        return $this->hasMany(ProductStone::class)->orderBy('order');
    }
    // Final selling price = price + making charges - discount
    public function getFinalPriceAttribute()
    {
        $base = $this->discount_price ?? $this->price;
        return $base + ($this->making_charges ?? 0);
    }

    public function getMetalValueAttribute()
    {
        if (!$this->metal_weight || !$this->metal_rate_per_gram) return 0;
        return $this->metal_weight * $this->metal_rate_per_gram;
    }

    public function getSubtotalAttribute()
    {
        return $this->metal_value + ($this->stone_value ?? 0) + ($this->making_charges ?? 0);
    }

    public function getComputedDiscountAmountAttribute()
    {
        if (!$this->discount_price || !$this->price) return 0;
        $ratio = $this->discount_price / $this->price;
        return max(0, $this->subtotal - ($this->subtotal * $ratio));
    }

    public function getSubtotalAfterDiscountAttribute()
    {
        return $this->discount_price ? ($this->subtotal - $this->computed_discount_amount) : $this->subtotal;
    }

    public function getGstAmountAttribute()
    {
        return $this->subtotal_after_discount * (($this->gst_percentage ?? 3) / 100);
    }

    public function getGrandTotalAttribute()
    {
        return $this->subtotal_after_discount + $this->gst_amount;
    }

    public function getHasDiamondDetailsAttribute()
    {
        return !empty($this->diamond_clarity) || !empty($this->diamond_shape);
    }

    public function getHasStoneValueAttribute()
    {
        return (float) $this->stone_value > 0;
    }

    public function getHasStoneDetailsAttribute()
    {
        return $this->stones->count() > 0;
    }

    public function getHasPriceBreakupAttribute()
    {
        return (float) $this->metal_weight > 0
            || (float) $this->metal_rate_per_gram > 0
            || (float) $this->stone_value > 0
            || (float) $this->making_charges > 0;
    }

    public function customDesignRequests()
    {
        return $this->hasMany(CustomDesignRequest::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class)->latest();
    }

    public function getAverageRatingAttribute()
    {
        return round($this->reviews->avg('rating') ?? 0, 1);
    }

    public function getReviewsCountAttribute()
    {
        return $this->reviews->count();
    }

    // Kya current logged-in user ne ye product khareeda hai (koi bhi order me) — review dene ke liye zaroori
    public function getCanBeReviewedByAttribute()
    {
        if (!auth()->check()) return false;

        return \App\Models\OrderItem::whereHas('order', function ($q) {
                $q->where('user_id', auth()->id());
            })
            ->where('product_id', $this->id)
            ->exists();
    }

    public function getHasReviewedAttribute()
    {
        if (!auth()->check()) return false;

        return $this->reviews()->where('user_id', auth()->id())->exists();
    }

    public function calculateCustomPrice(array $options): array
    {
        $makingChargePercentage = config('custom_design.making_charge_percentage', 10);

        // Diamond value — diamond_carat is the TOTAL carat weight (not per-stone), so no multiplication by count
        $diamondValue = 0;
        $diamondWeightGrams = 0;
        if (!empty($options['wants_diamond'])) {
            $diamondRate = \App\Models\PricingSetting::getRate('diamond_rate_per_carat', 0);
            $diamondValue = ($options['diamond_carat'] ?? 0) * $diamondRate;
            $diamondWeightGrams = ($options['diamond_carat'] ?? 0) * 0.2; // 1 carat = 0.2 grams
        }

        // Stone value — stone type ke hisab se apna rate
        $stoneValue = 0;
        $stoneWeightGrams = 0;
        if (!empty($options['wants_stone'])) {
            $stoneType = strtolower($options['stone_type'] ?? 'other');
            $stoneRateKey = 'stone_rate_' . $stoneType;
            $stoneRate = \App\Models\PricingSetting::getRate($stoneRateKey, \App\Models\PricingSetting::getRate('stone_rate_other', 0));
            $stoneValue = ($options['stone_carat'] ?? 0) * $stoneRate;
            $stoneWeightGrams = ($options['stone_carat'] ?? 0) * 0.2;
        }

        // Metal value — gross weight me se diamond/stone ka weight minus karke net metal weight nikalte hain
        $metalType = $options['metal_type'] ?? 'gold';
        $metalRateKey = 'metal_rate_' . strtolower($metalType);
        $baseMetalRate = \App\Models\PricingSetting::getRate($metalRateKey, $this->metal_rate_per_gram ?? 0);

        // Purity ke hisaab se rate adjust karo (base rate 24K/999 fine ke liye hota hai)
        $purityFactors = [
            '24K' => 1.0,
            '22K' => 22 / 24,
            '18K' => 18 / 24,
            '14K' => 14 / 24,
        ];
        $purity = strtoupper($options['purity'] ?? '24K');
        $purityFactor = $purityFactors[$purity] ?? 1.0;
        $metalRate = $baseMetalRate * $purityFactor;

        $netMetalWeight = max(0, ($options['weight_grams'] ?? 0) - $diamondWeightGrams - $stoneWeightGrams);
        $metalValue = $netMetalWeight * $metalRate;

        $makingCharges = $metalValue * ($makingChargePercentage / 100);

        $subtotal = $metalValue + $diamondValue + $stoneValue + $makingCharges;
        $gstAmount = $subtotal * (($this->gst_percentage ?? 3) / 100);
        $grandTotal = $subtotal + $gstAmount;

        return [
            'metal_value'    => round($metalValue, 2),
            'diamond_value'  => round($diamondValue, 2),
            'stone_value'    => round($stoneValue, 2),
            'making_charges' => round($makingCharges, 2),
            'gst_amount'     => round($gstAmount, 2),
            'grand_total'    => round($grandTotal, 2),
        ];
    }
}