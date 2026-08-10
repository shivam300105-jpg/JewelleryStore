<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    protected $fillable = ['user_id', 'product_id', 'quantity', 'custom_design_request_id'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function customDesignRequest()
    {
        return $this->belongsTo(CustomDesignRequest::class);
    }

    // Cart me dikhane wala final price — agar custom design hai toh uska price, warna product ka normal price
    public function getDisplayPriceAttribute()
    {
        if ($this->custom_design_request_id && $this->customDesignRequest) {
            return $this->customDesignRequest->grand_total;
        }

        return $this->product->discount_price ?? $this->product->price;
    }
}