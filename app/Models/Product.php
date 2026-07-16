<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'name', 'slug', 'description', 'sku',
        'metal_type', 'purity', 'weight_grams', 'making_charges',
        'price', 'discount_price', 'stock', 'is_featured', 'is_active',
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

    // Final selling price = price + making charges - discount
    public function getFinalPriceAttribute()
    {
        $base = $this->discount_price ?? $this->price;
        return $base + $this->making_charges;
    }
}