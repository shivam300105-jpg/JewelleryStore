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


}